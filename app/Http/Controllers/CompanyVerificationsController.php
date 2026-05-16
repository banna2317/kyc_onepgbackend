<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Faker\Factory as Faker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\CompanyVerifications;
use App\Models\UserCustomApiCharges;
use Illuminate\Support\Facades\Http;
use App\Models\VerificationApiCharges;

class CompanyVerificationsController extends Controller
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
            'company_id' => 'required|string',
        ]);
        // $fees = VerificationApiCharges::where('api_name', 'CIN Verification')
        //     ->where('status', 'active')
        //     ->value('charge');

        $verifyapi = VerificationApiCharges::where('api_name', 'Company CIN Verification API')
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
        ])->post('https://api.quickekyc.com/api/v1/corporate/company-details', [
            'key'       => $apiKey,
            'id_number' => $request->company_id

        ]);

        $apiResponse = $response->json();
        Log::info('Company verification API response', ['response' => $response->body()]);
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
        // if (($apiResponse['status_code'] ?? null) === 422) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => $apiResponse['message'] ?? 'Unauthorized access',
        //     ], 402);
        // }

        if (($apiResponse['status_code'] ?? null) === 500) {
            return response()->json([
                'status' => false,
                'message' => 'Internal server error',
            ], 500);
        }

        $last = CompanyVerifications::orderBy('id', 'desc')->value('verification_id');


        if ($last) {
            $number = intval(substr($last, 2)); // VER000001 → 1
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

        $verificationId = "CV" . $formattedNumber;
        $faker = Faker::create();

        if (($apiResponse['status'] ?? '') === 'success') {
            $status  = 'success';
            $message = $apiResponse['message'] ??  'company verified successfully';
            $user->wallet -= $fees;
            $user->save();
        } else {
            $status  = 'failed';
            $message = $apiResponse['message'] ?? 'company   verification failed';
            $user->wallet -= $fees;
            $user->save();
        }




        $order = CompanyVerifications::create([
            "user_id"        => $userId,
            "verification_id" => $verificationId,
            "company_id" => $apiResponse['data']['company_id'] ?? $request->company_id,
            "company_type" =>  $apiResponse['data']['company_type'] ?? null,
            "company_name"  => $apiResponse['data']['company_name'] ?? null,
            "details"       => $apiResponse['data']['details'] ?? [],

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

        // $records = CompanyVerifications::where('user_id', $userId)
        //     ->orderBy('created_at', 'desc')

        //     ->paginate($perPage, ['id', 'created_at', 'verification_id', 'company_id', 'company_name', 'status']);

        $query = CompanyVerifications::where('user_id', $userId)
            ->select([
                'id',
                'created_at',
                'verification_id',
                'company_id',
                'company_name',
                'status'
            ]);

        if ($request->filled('search_value')) {
            $query->where(function ($q) use ($request) {
                $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                    ->orWhere('company_id', 'like', '%' . $request->search_value . '%');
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
            "message" => "Company verification records fetched successfully!",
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

        $data = CompanyVerifications::where('id', $id)->first();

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
