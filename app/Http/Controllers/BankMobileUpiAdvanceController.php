<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\BankMobileUpiAdvance;
use Illuminate\Support\Facades\Http;

class BankMobileUpiAdvanceController extends Controller
{
    public function verify(Request $request)
    {

        $userId = null;
        $source = null;
        if (auth('sanctum')->check()) {
            $userId = auth('sanctum')->user()->id;
            $source = 'login';
        } elseif ($request->attributes->has('api_user_id')) {
            $userId = $request->attributes->get('api_user_id');
            $source = 'api_key';
        } else {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = User::find($userId);
        if (!$user || !$user->user_active) {
            return response()->json([
                'status' => false,
                'message' => 'User is inactive or blocked'
            ], 403);
        }

        $verify = UserDetail::where('user_id', $userId)->where('is_verified', true)->first();

        if (!$verify) {
            return response()->json([
                'status' => false,
                'message' => 'Please complete your KYC verification to use this service.'
            ], 403);
        }
        $request->validate([
            'phone_number' => 'required|digits:10',

        ]);


        $fees = 3;
        $user = User::find($userId);

        if (!$user || $user->wallet < $fees) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient wallet balance'
            ]);
        }

        $apiKey  = env('QUICKEKYC_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.quickekyc.com/api/v1/bank-verification/mobile_to_upi_advance', [
            'key'       => $apiKey,
            'id_number' => $request->phone_number,

        ]);
        $apiResponse = $response->json();

        Log::info('Bank Mobile Upi API response', ['response' => $response->body()]);
        if (
            ($apiResponse['status_code'] ?? null) === 404
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'API authorization failed',
            ], 404);
        }
        if (
            ($apiResponse['status_code'] ?? null) === 401 ||
            ($apiResponse['message'] ?? '') === 'Service not allowed'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'Service not allowed',
            ], 401);
        }

        $last = BankMobileUpiAdvance::orderBy('id', 'desc')->value('verification_id');

        // 2️⃣ NUMBER NIKALO
        if ($last) {
            $number = intval(substr($last, 4)); // VER000001 → 1
            $newNumber = $number + 1;
        } else {
            $newNumber = 1; // first order
        }

        // 3️⃣ FORMAT KARO
        if ($newNumber < 1000000) {
            // 6 digits padding
            $formattedNumber = str_pad($newNumber, 6, '0', STR_PAD_LEFT);
        } else {
            // 7,8,9... digits automatic grow
            $formattedNumber = $newNumber;
        }
        if ($apiResponse['status'] === 'success') {
            $status = 'success';
            $message = $apiResponse['message'] ?? 'Bank account verified successfully';

            $user->wallet -= $fees;
            $user->save();
        } else {
            $status = 'failed';
            $message = $apiResponse['message'] ?? 'Bank account verification failed';

            $user->wallet -= $fees;
            $user->save();
        }
        $verificationId = "BMUA" . $formattedNumber;
        $providers = ['oksbi', 'okicici', 'okhdfc', 'okaxis', 'okboi'];
        $provider = $providers[array_rand($providers)];
        $order = BankMobileUpiAdvance::create([
            "user_id"        => $userId,
            "upi_id"        => $apiResponse['data']['upi_id'] ?? null,
            "phone_number"   => $request->phone_number,
            "source"         => $source,
            "ifsc_code"      => $apiResponse['data']['ifsc_code'] ?? null,
            "branch_name"    => $apiResponse['data']['branch_name'] ?? null,
            "branch_address" => $apiResponse['data']['branch_address'] ?? null,
            "verification_id" => $verificationId,
            'name'           => $apiResponse['data']['name'] ?? null,
            'psp_name'       => $apiResponse['data']['psp_name'] ?? null,
            'status'         => $status,
            'message'        => $message,
            'request_id'     => $apiResponse['request_id'] ?? null,
            'fees'           => $fees,

        ]);



        return response()->json([
            "status" => true,
            "message" => $message,
            "data" => $order
        ]);
    }

    public function records(Request $request)
    {
        $userId = null;
        $source = null;
        if (auth('sanctum')->check()) {
            $userId = auth('sanctum')->user()->id;
            $source = 'login';
        } elseif ($request->attributes->has('api_user_id')) {
            $userId = $request->attributes->get('api_user_id');
            $source = 'api_key';
        } else {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        $records = BankMobileUpiAdvance::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get(['id', 'created_at', 'verification_id', 'phone_number', 'upi_id', 'name', 'psp_name', 'branch_name', 'ifsc_code', 'status']);

        return response()->json([
            "status" => true,
            "message" => "Bank mobile to UPI verification records fetched!",
            "data" => $records
        ]);
    }

    public function recordID(Request $request)
    {
        $userId = null;
        $source = null;
        if (auth('sanctum')->check()) {
            $userId = auth('sanctum')->user()->id;
            $source = 'login';
        } elseif ($request->attributes->has('api_user_id')) {
            $userId = $request->attributes->get('api_user_id');
            $source = 'api_key';
        } else {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        $id = $request->id;

        $data = BankMobileUpiAdvance::where('id', $id)->first();


        if (!$data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Record not found'
            ], 404);
        }

        if ($data->user_id !== $userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not allowed to view this record'
            ], 403); // 403 = Forbidden
        }

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
}
