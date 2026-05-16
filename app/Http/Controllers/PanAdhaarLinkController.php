<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use App\Models\PanAdhaarLink;
use Illuminate\Support\Facades\Log;
use App\Models\UserCustomApiCharges;
use Illuminate\Support\Facades\Http;
use App\Models\VerificationApiCharges;

class PanAdhaarLinkController extends Controller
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
            'pancard_number' => 'required|string|size:10',
            'aadhaar_number' => 'required|digits:12',
        ]);
        // $fees = VerificationApiCharges::where('api_name', 'Pan Aadhaar Linked Check API')
        //     ->where('status', 'active')
        //     ->value('charge');

        $verifyapi = VerificationApiCharges::where('api_name', 'Pan Aadhaar Linked Check API')
            ->where('status', 'active')->first();

        $fees = null;
        if ($verifyapi) {

            $fees  = UserCustomApiCharges::where('user_id', $userId)->where('verification_api_charge_id', $verifyapi->id)->value('charge');

            if ($fees === null) {
                $fees = $verifyapi->charge;
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Api not allow'
            ]);
        }

        $user = User::find($userId);

        if (!$user || $user->wallet < $fees) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient wallet balance'
            ]);
        }
        $request->validate([
            'pancard_number' => 'required|string|size:10',
        ]);
        // 
        $apiKey  = env('QUICKEKYC_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.quickekyc.com/api/v1/pan/pan_aadhaar_linked', [
            'key'       => $apiKey,
            'id_number' => $request->pancard_number,
            'aadhaar_no' => $request->aadhaar_number,
        ]);

        // 
        $apiResponse = $response->json();
        Log::info('PAN Aadhar link verification API response', ['response' => $response->body()]);
        if (
            ($apiResponse['status_code'] ?? null) === 401 ||
            ($apiResponse['message'] ?? '') === 'Unauthorized Access, Please whitelist ip'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'API authorization failed',
            ], 401);
        }
        if (
            ($apiResponse['status_code'] ?? null) === 500 ||
            ($apiResponse['message'] ?? '') === 'Internal server error'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'Internal server error',
            ], 401);
        }


        $last = PanAdhaarLink::orderBy('id', 'desc')->value('verification_id');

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

        $verificationId = "PAV" . $formattedNumber;


        if ($apiResponse['status'] === 'success') {
            $status = 'success';
            $message = $apiResponse['data']['message'] ?? 'PAN Aadhar verification completed';
            $user->wallet -= $fees;
            $user->save();
        } else {
            $status = 'failed';
            $message = $apiResponse['message'] ?? $apiResponse['data']['message'] ?? 'PAN Aadhar verification failed';
            $user->wallet -= $fees;
            $user->save();
        }

        $order = PanAdhaarLink::create([
            "user_id"        => $userId,
            "pancard_number"      => $request->pancard_number,
            "aadhaar_number"      => $request->aadhaar_number,
            "is_linked"    => $apiResponse['data']['is_linked'] ?? false,
            "verification_id" => $verificationId,
            'status'         => $status,
            'message'        => $message,
            'request_id'     => $apiResponse['request_id'] ?? null,
            'source'         => $source,
            'fees'           => $fees,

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
        $perPage = 5;
        if (auth('sanctum')->check()) {
            $userId = auth('sanctum')->user()->id;
            $source = 'login';
        } elseif ($request->attributes->has('api_user_id')) {
            $userId = $request->attributes->get('api_user_id');
            $source = 'api_key';
        } else {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        $records = PanAdhaarLink::where('user_id', $userId)->orderBy('created_at', 'desc')
            ->paginate($perPage, ['id', 'created_at', 'verification_id', 'pancard_number', 'aadhaar_number', 'is_linked', 'status']);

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

        $data = PanAdhaarLink::where('id', $id)->first();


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
