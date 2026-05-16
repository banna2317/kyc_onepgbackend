<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\UserCustomApiCharges;
use Illuminate\Support\Facades\Http;
use App\Models\RcSpecialVerifications;
use App\Models\VerificationApiCharges;

class RcSpecialVerificationsController extends Controller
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
            'rc_number' => 'required|string|between:6,12',
        ]);
        // $fees = VerificationApiCharges::where('api_name', 'RC Verification Special')
        //     ->where('status', 'active')
        //     ->value('charge');

        $verifyapi = VerificationApiCharges::where('api_name', 'RC Verification Special')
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
        ])->post('https://api.quickekyc.com/api/v1/rc/rc_sp', [
            'key'       => $apiKey,
            'id_number' => $request->rc_number,
        ]);

        $apiResponse = $response->json();
        Log::info('RC special verification API response', ['response' => $response->body()]);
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

        $last = RcSpecialVerifications::orderBy('id', 'desc')->value('verification_id');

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
            $message = $apiResponse['message'] ??  'RC Book verified successfully';
            $user->wallet -= $fees;
            $user->save();
        } else {
            $status  = 'failed';
            $message = $apiResponse['message'] ?? 'RC Book verification failed';
            $user->wallet -= $fees;
            $user->save();
        }


        $verificationId = "RSV" . $formattedNumber;

        $order = RcSpecialVerifications::create([
            "user_id"        => $userId,
            "verification_id" => $verificationId,
            'rc_number' => $apiResponse['data']['rc_number'] ?? $request->rc_number,
            "fit_up_to" => !empty($apiResponse['data']['fit_up_to'])
                ? $apiResponse['data']['fit_up_to']
                : null,
            "registration_date" => !empty($apiResponse['data']['registration_date'])
                ? $apiResponse['data']['registration_date']
                : null,
            "owner_name" => $apiResponse['data']['owner_name'] ?? null,
            "father_name" => $apiResponse['data']['father_name'] ?? null,
            "present_address" => $apiResponse['data']['present_address'] ?? null,
            "permanent_address" => $apiResponse['data']['permanent_address'] ?? null,
            "mobile_number" => $apiResponse['data']['mobile_number'] ?? null,
            "vehicle_category" => $apiResponse['data']['vehicle_category'] ?? null,
            "vehicle_chasi_number" => $apiResponse['data']['vehicle_chasi_number'] ?? null,
            "vehicle_engine_number" => $apiResponse['data']['vehicle_engine_number'] ?? null,
            "maker_description" => $apiResponse['data']['maker_description'] ?? null,
            "maker_model" => $apiResponse['data']['maker_model'] ?? null,
            "body_type" => $apiResponse['data']['body_type'] ?? null,
            "fuel_type" => $apiResponse['data']['fuel_type'] ?? null,
            "color" => $apiResponse['data']['color'] ?? null,
            "norms_type" => $apiResponse['data']['norms_type'] ?? null,
            "financer" => $apiResponse['data']['financer'] ?? null,
            "financed" => $apiResponse['data']['financed'] ?? null,
            "insurance_company" => $apiResponse['data']['insurance_company'] ?? null,
            "insurance_policy_number" => $apiResponse['data']['insurance_policy_number'] ?? null,
            "insurance_upto" => !empty($apiResponse['data']['insurance_upto'])
                ? $apiResponse['data']['insurance_upto']
                : null,
            "manufacturing_date" => !empty($apiResponse['data']['manufacturing_date'])
                ? $apiResponse['data']['manufacturing_date']
                : null,
            "manufacturing_date_formatted" => !empty($apiResponse['data']['manufacturing_date_formatted'])
                ? $apiResponse['data']['manufacturing_date_formatted']
                : null,
            "registered_at" => $apiResponse['data']['registered_at'] ?? null,
            "latest_by" => !empty($apiResponse['data']['latest_by'])
                ? $apiResponse['data']['latest_by']
                : null,
            "less_info" => $apiResponse['data']['less_info'] ?? null,
            "tax_upto" => !empty($apiResponse['data']['tax_upto'])
                ? $apiResponse['data']['tax_upto']
                : null,
            "tax_paid_upto" => !empty($apiResponse['data']['tax_paid_upto'])
                ? $apiResponse['data']['tax_paid_upto']
                : null,
            "cubic_capacity" => $apiResponse['data']['cubic_capacity'] ?? null,
            "vehicle_gross_weight" => $apiResponse['data']['vehicle_gross_weight'] ?? null,
            "no_cylinders" => $apiResponse['data']['no_cylinders'] ?? null,
            "seat_capacity" => $apiResponse['data']['seat_capacity'] ?? null,
            "sleeper_capacity" => $apiResponse['data']['sleeper_capacity'] ?? null,
            "standing_capacity" => $apiResponse['data']['standing_capacity'] ?? null,
            "wheelbase" => $apiResponse['data']['wheelbase'] ?? null,
            "unladen_weight" => $apiResponse['data']['unladen_weight'] ?? null,
            "vehicle_category_description" => $apiResponse['data']['vehicle_category_description'] ?? null,
            "pucc_number" => $apiResponse['data']['pucc_number'] ?? null,
            "pucc_upto" => !empty($apiResponse['data']['pucc_upto'])
                ? $apiResponse['data']['pucc_upto']
                : null,
            "permit_number" => $apiResponse['data']['permit_number'] ?? null,
            "permit_issue_date" => !empty($apiResponse['data']['permit_issue_date'])
                ? $apiResponse['data']['permit_issue_date']
                : null,
            "permit_valid_from" => !empty($apiResponse['data']['permit_valid_from'])
                ? $apiResponse['data']['permit_valid_from']
                : null,
            "permit_valid_upto" => !empty($apiResponse['data']['permit_valid_upto'])
                ? $apiResponse['data']['permit_valid_upto']
                : null,
            "permit_type" => $apiResponse['data']['permit_type'] ?? null,
            "national_permit_number" => $apiResponse['data']['national_permit_number'] ?? null,
            "national_permit_upto" => !empty($apiResponse['data']['national_permit_upto'])
                ? $apiResponse['data']['national_permit_upto']
                : null,
            "national_permit_issued_by" => $apiResponse['data']['national_permit_issued_by'] ?? null,
            "non_use_status" => $apiResponse['data']['non_use_status'] ?? false,
            "non_use_from" => !empty($apiResponse['data']['non_use_from'])
                ? $apiResponse['data']['non_use_from']
                : null,
            "non_use_to" => !empty($apiResponse['data']['non_use_to'])
                ? $apiResponse['data']['non_use_to']
                : null,
            "blacklist_status" => $apiResponse['data']['blacklist_status'] ?? null,
            "noc_details" => $apiResponse['data']['noc_details'] ?? null,
            "challan_details" => $apiResponse['data']['challan_details'] ?? null,
            "owner_number" => $apiResponse['data']['owner_number'] ?? null,
            "rc_status" => $apiResponse['data']['rc_status'] ?? null,
            "masked_name" => $apiResponse['data']['masked_name'] ?? null,
            "variant" => $apiResponse['data']['variant'] ?? null,
            "rto_code" => $apiResponse['data']['rto_code'] ?? null,
            "status" => $status,
            "message" => $message,
            "request_id" =>  $apiResponse['request_id'] ?? null,
            "source"         => $source,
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
        // $records = RcSpecialVerifications::where('user_id', $userId)
        //     ->orderBy('created_at', 'desc')
        //     ->paginate($perPage, ['id', 'created_at', 'verification_id', 'rc_number', 'registration_date', 'owner_name', 'maker_model', 'rc_status', 'status']); 


        $query = RcSpecialVerifications::where('user_id', $userId)
            ->select([
                'id',
                'created_at',
                'verification_id',
                'rc_number',
                'registration_date',
                'owner_name',
                'maker_model',
                'rc_status',
                'status'
            ]);

        if ($request->filled('search_value')) {
            $query->where(function ($q) use ($request) {
                $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                    ->orWhere('rc_number', 'like', '%' . $request->search_value . '%');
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

        $data = RcSpecialVerifications::find($id);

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
