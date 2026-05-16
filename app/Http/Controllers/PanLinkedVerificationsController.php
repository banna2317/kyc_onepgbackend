<?php

namespace App\Http\Controllers;

use App\Models\PanLinkedVerifications;
use App\Models\User;
use App\Models\UserCustomApiCharges;
use App\Models\UserDetail;
use App\Models\VerificationApiCharges;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PanLinkedVerificationsController extends Controller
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

        ]);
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
        $apiKey  = env('QUICKEKYC_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.quickekyc.com/api/v1/pan/pan_linked', [
            'key'       => $apiKey,
            'id_number' => $request->pancard_number,

        ]);

        $apiResponse = $response->json();

        Log::info('PAN verification API response', ['response' => $response->body()]);

        $last = PanLinkedVerifications::orderBy('id', 'desc')->value('verification_id');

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

        $verificationId = "PLV" . $formattedNumber;
        if ($apiResponse['status_code'] === 404) {
            return response()->json([
                "status" => false,
                "message" => $apiResponse['message']

            ]);
        }
        if ($apiResponse['status'] === 'success') {
            $status = 'success';
            $user->wallet -= $fees;
            $user->save();
            if (isset($apiResponse['message']) && !empty($apiResponse['message'])) {
                $message = $apiResponse['message'];
            } else {
                $message = 'PAN verification successfully';
            }
        } else {
            $user->wallet -= $fees;
            $user->save();
            $status = 'failed';
            $message = $apiResponse['message'] ?? 'PAN verification failed';
        }
        $order = PanLinkedVerifications::create([
            "user_id"        => $userId,
            "pancard_number"      => $request->pancard_number,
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

        $records = PanLinkedVerifications::where('user_id', $userId)->orderBy('created_at', 'desc')->take(10)
            ->get(['id', 'created_at', 'verification_id', 'pancard_number', 'is_linked', 'status']);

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

        $data = PanLinkedVerifications::where('id', $id)->first();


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
