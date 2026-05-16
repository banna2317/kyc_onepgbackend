<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\BankVerificationPennyDrop;
use App\Models\User;
use App\Models\UserCustomApiCharges;
use App\Models\UserDetail;
use App\Models\VerificationApiCharges;

class BankVerificationPennyDropController extends Controller
{
    public function verifyAccount(Request $request)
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
            'account_number' => 'required|digits_between:6,18',
            'ifsc_code'      => ['required', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],

        ]);

        $verifyapi = VerificationApiCharges::where('api_name', 'Bank Account Verification Penny Drop')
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


        // $fees = VerificationApiCharges::where('api_name', 'Bank Account Verification Penny Drop')
        //     ->where('status', 'active')
        //     ->value('charge');

        // $fees = 3;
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
        ])->post('https://api.quickekyc.com/api/v1/bank-verification/pd', [
            'key'       => $apiKey,
            'id_number' => $request->account_number,
            'ifsc'      => $request->ifsc_code,
        ]);
        $apiResponse = $response->json();
        Log::info('Bank verification API response', ['response' => $response->body()]);
        if (
            ($apiResponse['status_code'] ?? null) === 401 ||
            ($apiResponse['message'] ?? '') === 'Unauthorized Access, Please whitelist ip'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'API authorization failed',
            ], 401);
        }

        // 1️⃣ LAST ID LO
        $last = BankVerificationPennyDrop::orderBy('id', 'desc')->value('verification_id');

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

        $verificationId = "BPV" . $formattedNumber;


        $order = BankVerificationPennyDrop::create([
            "user_id"           => $userId,
            "source"            => $source,

            "account_number"    => $request->account_number,
            "ifsc_code"         => $request->ifsc_code,
            "full_name"          => $apiResponse['data']['full_name'] ?? null,
            "upi_id"            => $apiResponse['data']['upi_id'] ?? null,

            "verification_id"   => $verificationId,
            "txn_ref_id"        => $apiResponse['data']['txn_ref_id'] ?? null,
            "request_id"        => $apiResponse['request_id'] ?? null,
            "account_exists"    => $apiResponse['data']['account_exists'] ?? null,

            "message"           => $message,
            "status"            => $status,
            'fees' => $fees,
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
        $verify = UserDetail::where('user_id', $userId)->where('is_verified', true)->first();

        if (!$verify) {
            return response()->json([
                'status' => false,
                'message' => 'Please complete your KYC verification to use this service.'
            ], 403);
        }
        // $records = BankVerificationPennyDrop::where('user_id', $userId)
        //     ->orderBy('created_at', 'desc')
        //     ->paginate($perPage, [
        //         'id',
        //         'created_at',
        //         'verification_id',
        //         'account_number',
        //         'ifsc_code',
        //         'full_name',
        //         'account_exists',
        //         'status'
        //     ]);




        $query = BankVerificationPennyDrop::where('user_id', $userId)
            ->select([
                'id',
                'created_at',
                'verification_id',
                'account_number',
                'ifsc_code',
                'full_name',
                'account_exists',
                'status'
            ]);

        if ($request->filled('search_value')) {
            $query->where(function ($q) use ($request) {
                $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                    ->orWhere('account_number', 'like', '%' . $request->search_value . '%');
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
            "message" => "Penny drop verification records fetched successfully.",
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

        $data = BankVerificationPennyDrop::find($id);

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
