<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Faker\Factory as Faker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\AadhaarVerifications;
use App\Models\UserCustomApiCharges;
use Illuminate\Support\Facades\Http;
use App\Models\VerificationApiCharges;

class AadhaarVerificationsController extends Controller
{

    public function send_otp(Request $request)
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
            'aadhaar_number' => 'required|digits:12|numeric',
        ]);
        // $fees = VerificationApiCharges::where('api_name', 'Aadhaar v2 Generate OTP')
        //     ->where('status', 'active')
        //     ->value('charge');

        $verifyapi = VerificationApiCharges::where('api_name', 'Aadhaar v2 Generate OTP')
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




        if (!$user || $user->wallet < $fees) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient wallet balance'
            ]);
        }
        $apiKey  = env('QUICKEKYC_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.quickekyc.com/api/v1/aadhaar-v2/generate-otp', [
            'key'       => $apiKey,
            'id_number' => $request->aadhaar_number,

        ]);


        $apiResponse = $response->json();
        Log::info('Aadhar verification API response', ['response' => $response->body()]);
        if (
            ($apiResponse['status_code'] ?? null) === 401 ||
            ($apiResponse['message'] ?? '') === 'Unauthorized Access, Please whitelist ip'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'API authorization failed',
            ], 401);
        }

        $last = AadhaarVerifications::orderBy('id', 'desc')->value('verification_id');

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

        $verificationId = "ADV" . $formattedNumber;
        $faker = Faker::create();

        if ($apiResponse['status'] === 'success') {
            $status = 'success';
            $message = $apiResponse['message'] ?? 'OTP sent successfully';
            $user->wallet -= $fees;
            $user->save();
        } else {
            $status = 'failed';
            $message = $apiResponse['message'] ?? 'OTP sending failed';
            $user->wallet -= $fees;
            $user->save();
        }

        $order = AadhaarVerifications::create([

            "user_id"        => $userId,
            "verification_id" => $verificationId,
            'aadhaar_number' => $request->aadhaar_number,
            'if_number' => $apiResponse['data']['if_number'] ?? false,
            'valid_aadhaar' => $apiResponse['data']['valid_aadhaar'] ?? false,
            'status'         => $status,
            'message'        => $message,
            'request_id'     => $apiResponse['request_id'] ?? null,
            'source' => $source,
            'fees' => $fees,
        ]);

        return response()->json([
            "status" => true,
            "message" =>  " otp send successfully",
            "verification_id" => $order->verification_id
        ]);
    }


    public function submit_otp(Request $request)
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

        $request->validate([
            'otp' => 'required|digits:6|numeric',
            'verification_id' => 'required',
        ]);


        $data = AadhaarVerifications::where('verification_id', $request->verification_id)->where('user_id', $userId)->first();

        if (!$data) {
            return response()->json([
                "status" => false,
                "message" => "Record not found",
            ]);
        }

        $apiKey  = env('QUICKEKYC_API_KEY');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.quickekyc.com/api/v1/aadhaar-v2/submit-otp', [
            'key'       => $apiKey,
            'request_id' => $data->request_id,
            'otp' => $request->otp
        ]);


        $apiResponse = $response->json();
        Log::info('Aadhar verification API response11', ['response' => $response->body()]);
        if (
            ($apiResponse['status_code'] ?? null) === 401 ||
            ($apiResponse['message'] ?? '') === 'Unauthorized Access, Please whitelist ip'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'API authorization failed',
            ], 401);
        }

        if (($apiResponse['status_code'] ?? null) === 500) {

            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'Internal server error at API end',
            ], 500);
        }



        if ($apiResponse['status'] === 'success') {
            $status = 'success';
            $message = 'Aadhaar verification successfully';
        } else {
            $status = 'failed';
            $message = $apiResponse['message'] ?? 'Aadhaar verification failed';
        }

        // Update Aadhaar record
        $data->update([
            'full_name'       => $apiResponse['data']['full_name'] ?? null,
            'dob'             => $apiResponse['data']['dob'] ?? null,
            'gender'          => $apiResponse['data']['gender'] ?? null,
            'address'         => json_encode($apiResponse['data']['address'] ?? []),
            'face_status'     => $apiResponse['data']['face_status'] ?? null,
            'face_score'      => $apiResponse['data']['face_score'] ?? null,
            'zip'             => $apiResponse['data']['zip'] ?? null,
            'profile_image'   => $apiResponse['data']['profile_image'] ?? null,
            'has_image'       => $apiResponse['data']['has_image'] ?? null,
            'email_hash'      => $apiResponse['data']['email_hash'] ?? null,
            'mobile_hash'     =>  $apiResponse['data']['mobile_hash'] ?? null,
            'raw_xml'         =>  $apiResponse['data']['raw_xml'] ?? null,
            'zip_data'        => $apiResponse['data']['zip_data'] ?? null,
            'care_of'         => $apiResponse['data']['care_of'] ?? null,
            'share_code'      => $apiResponse['data']['share_code'] ?? null,
            'mobile_verified' => $apiResponse['data']['mobile_verified'] ?? null,
            'reference_id'    => $apiResponse['data']['reference_id'] ?? null,
            'aadhaar_pdf'     => $apiResponse['data']['aadhaar_pdf'] ?? null,
            'status'          => $status,
            'message'         => $message,
            'request_id'      => $apiResponse['request_id'] ?? null,
        ]);

        return response()->json([
            "status" => true,
            "message" => "Aadhaar verified successfully",
            "data" => $data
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

        // $records = AadhaarVerifications::where('user_id', $userId)->orderBy('created_at', 'desc')
        //     ->paginate($perPage, ['id', 'created_at', 'verification_id', 'aadhaar_number', 'full_name', 'dob', 'status']);


        $query = AadhaarVerifications::where('user_id', $userId)
            ->select([
                'id',
                'created_at',
                'verification_id',
                'aadhaar_number',
                'full_name',
                'dob',
                'status'
            ]);

        if ($request->filled('search_value')) {
            $query->where(function ($q) use ($request) {
                $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                    ->orWhere('aadhaar_number', 'like', '%' . $request->search_value . '%');
            });
        }

        /* ✅ Status filter */
        if (
            $request->filled('statuses') &&
            is_array($request->statuses) &&
            count($request->statuses) > 0
        ) {
            $query->whereIn('status', $request->statuses);
        }

        /* 📄 Pagination */
        $records = $query
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            "status" => true,
            "message" => "Aadhar verification records fetched successfully!",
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

        $data = AadhaarVerifications::where('id', $id)->first();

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
