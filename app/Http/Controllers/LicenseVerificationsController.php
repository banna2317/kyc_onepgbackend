<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Faker\Factory as Faker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LicenseVerifications;
use App\Models\UserCustomApiCharges;
use Illuminate\Support\Facades\Http;
use App\Models\VerificationApiCharges;

class LicenseVerificationsController extends Controller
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
            'license_number' => ['required', 'string', 'max:50'],
            'dob' => ['required', 'date'],
        ]);

        // $fees = VerificationApiCharges::where('api_name', 'DL Verification')
        //     ->where('status', 'active')
        //     ->value('charge');

        $verifyapi = VerificationApiCharges::where('api_name', 'DL Verification')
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
        ])->post('https://api.quickekyc.com/api/v1/driving-license/driving-license', [
            'key'       => $apiKey,
            'id_number' => $request->license_number,
            'dob' => $request->dob

        ]);
        $apiResponse = $response->json();
        Log::info('License verification API response', ['response' => $response->body()]);
        if (
            ($apiResponse['status_code'] ?? null) === 401 ||
            ($apiResponse['message'] ?? '') === 'Unauthorized Access, Please whitelist ip'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'API authorization failed',
            ], 401);
        }


        $last = LicenseVerifications::orderBy('id', 'desc')->value('verification_id');


        if ($last) {
            $number = intval(substr($last, 3)); // VER000001 → 1
            $newNumber = $number + 1;
        } else {
            $newNumber = 1;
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
            $user->wallet -= $fees;
            $user->save();
            $message = !empty($apiResponse['message'])
                ? $apiResponse['message']
                : 'License Verification successful';
        } else {
            $status = 'failed';
            $user->wallet -= $fees;
            $user->save();
            $message = !empty($apiResponse['message'])
                ? $apiResponse['message']
                : 'License Verification failed';
        }

        $verificationId = "LIV" . $formattedNumber;
        $data = $apiResponse['data'] ?? [];

        $order = LicenseVerifications::create([
            "user_id" => $userId,
            "verification_id" => $verificationId,

            "license_number" => $request->license_number ?? ($data['license_number'] ?? null),

            "dob" => !empty($request->dob)
                ? $request->dob
                : (!empty($data['dob']) ? $data['dob'] : null),

            "state" => $data['state'] ?? null,
            "name" => $data['name'] ?? null,

            "permanent_address" => $data['permanent_address'] ?? null,
            "permanent_zip" => $data['permanent_zip'] ?? null,
            "temporary_address" => $data['temporary_address'] ?? null,
            "temporary_zip" => $data['temporary_zip'] ?? null,

            "citizenship" => $data['citizenship'] ?? null,
            "ola_name" => $data['ola_name'] ?? null,
            "ola_code" => $data['ola_code'] ?? null,

            "gender" => !empty($data['gender']) ? $data['gender'] : null,

            "father_or_husband_name" => $data['father_or_husband_name'] ?? null,

            // ✅ DATE FIXES (MOST IMPORTANT)
            "doi" => !empty($data['doi']) ? $data['doi'] : null,
            "doe" => !empty($data['doe']) ? $data['doe'] : null,

            "transport_doi" => !empty($data['transport_doi']) ? $data['transport_doi'] : null,
            "transport_doe" => !empty($data['transport_doe']) ? $data['transport_doe'] : null,

            "initial_doi" => !empty($data['initial_doi']) ? $data['initial_doi'] : null,

            "profile_image" => $data['profile_image'] ?? null,
            "has_image" => $data['has_image'] ?? false,
            "blood_group" => $data['blood_group'] ?? null,

            // Arrays → JSON
            "vehicle_classes" => !empty($data['vehicle_classes'])
                ? json_encode($data['vehicle_classes'])
                : null,

            "additional_check" => !empty($data['additional_check'])
                ? json_encode($data['additional_check'])
                : null,

            "less_info" => $data['less_info'] ?? false,
            "current_status" => $data['current_status'] ?? null,

            "status" => $status,
            "message" => $message,
            "request_id" => $apiResponse['request_id'] ?? null,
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

        // $records = LicenseVerifications::where('user_id', $userId)
        //     ->orderBy('created_at', 'desc')

        //     ->paginate($perPage, ['id', 'created_at', 'verification_id', 'license_number', 'dob', 'name', 'status']);


        $query = LicenseVerifications::where('user_id', $userId)
            ->select([
                'id',
                'created_at',
                'verification_id',
                'license_number',
                'dob',
                'name',
                'status'
            ]);

        if ($request->filled('search_value')) {
            $query->where(function ($q) use ($request) {
                $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                    ->orWhere('license_number', 'like', '%' . $request->search_value . '%');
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
            "message" => "License verification records fetched successfully!",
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

        $data = LicenseVerifications::where('id', $id)->first();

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
            ], 403);
        }

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
}
