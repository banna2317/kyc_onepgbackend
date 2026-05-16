<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Faker\Factory as Faker;
use Illuminate\Http\Request;
use App\Models\FastagVerifications;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class FastagVerificationsController extends Controller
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
            'fastag' => 'required',
            'rc_no' => 'required|string|between:6,12',
        ]);
        $fees = 3;
      

        if (!$user || $user->wallet < $fees) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient wallet balance'
            ]);
        }
        $apiKey  = env('QUICKEKYC_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.quickekyc.com/api/v1/rc/fastag', [
            'key'       => $apiKey,
            'id_number' => $request->rc_no,
            'fastag_provider' => $request->fastag,
        ]);

        $apiResponse = $response->json();
        Log::info('Engine number verification API response', ['response' => $response->body()]);
        if (($apiResponse['status_code'] ?? null) === 404) {
            return response()->json([
                'status' => false,
                'message' => $apiResponse['message'] ?? 'Unauthorized access',
            ], 401);
        }
        if (($apiResponse['status_code'] ?? null) === 401) {
            return response()->json([
                'status' => false,
                'message' => $apiResponse['message'] ?? 'Unauthorized access',
            ], 401);
        }

        if (($apiResponse['status_code'] ?? null) === 402) {
            return response()->json([
                'status' => false,
                'message' => 'Wallet balance low',
            ], 402);
        }
        if (($apiResponse['status_code'] ?? null) === 422) {
            return response()->json([
                'status' => false,
                'message' => $apiResponse['message'] ?? 'Unauthorized access',
            ], 402);
        }

        if (($apiResponse['status_code'] ?? null) === 500) {
            return response()->json([
                'status' => false,
                'message' => 'Internal server error',
            ], 500);
        }

        $last = FastagVerifications::orderBy('id', 'desc')->value('verification_id');

        // 2️⃣ NUMBER NIKALO
        if ($last) {
            $number = intval(substr($last, 3)); // VER000001 → 1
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

        if (($apiResponse['status'] ?? '') === 'success') {
            $status  = 'success';
            $message = $apiResponse['message'] ??  'fastag verified successfully';
            $user->wallet -= $fees;
            $user->save();
        } else {
            $status  = 'failed';
            $message = $apiResponse['message'] ?? ' fastag verification failed';
            $user->wallet -= $fees;
            $user->save();
        }

        $verificationId = "FSV" . $formattedNumber;

        $order = FastagVerifications::create([
            "user_id"        => $userId,
            "verification_id" => $verificationId,
            'fastag' => $apiResponse['data']['fastag'] ?? $request->fastag,
            "rc_no" => $apiResponse['data']['rc_no'] ?? $request->rc_no,

            "min_recharge_amount" => $apiResponse['data']['min_recharge_amount'] ?? null,   // e.g. 120.50
            "max_recharge_amount" =>  $apiResponse['data']['max_recharge_amount'] ?? null,
            "biller_id"           =>  $apiResponse['data']['biller_id'] ?? null,
            "biller_name"         =>  $apiResponse['data']['biller_name'] ?? null,
            "balance"             =>  $apiResponse['data']['balance'] ?? 0.00,
            "owner_name"          =>  $apiResponse['data']['owner_name'] ?? null,

            "status" => $status,
            "message" => $message,
            "request_id" =>  $apiResponse['request_id'] ?? null,
            "source" => $source,
            'fees' => $fees,
        ]);

        return response()->json([
            "status" => true,
            "message" =>  $message,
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

        $records = FastagVerifications::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(10) // latest 10 records
            ->get(['id', 'created_at', 'verification_id', 'owner_name', 'fastag', 'rc_no', 'status']); // selected columns


        return response()->json([
            "status" => true,
            "message" => "PAN verification records fetched successfully!",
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

        $data = FastagVerifications::find($id);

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
