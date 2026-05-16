<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Faker\Factory as Faker;
use Illuminate\Http\Request;
use App\Models\VoterVerifications;
use Illuminate\Support\Facades\Log;
use App\Models\UserCustomApiCharges;
use Illuminate\Support\Facades\Http;
use App\Models\VerificationApiCharges;

class VoterVerificationsController extends Controller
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
            'voter_id' => [
                'required',
                'string',
                'min:6',
                'max:10',
                'regex:/^[A-Z0-9]+$/i',
            ],
        ]);
        //    $fees = VerificationApiCharges::where('api_name', 'Voter ID Verification')
        //         ->where('status', 'active')
        //         ->value('charge');

        $verifyapi = VerificationApiCharges::where('api_name', 'Voter ID Verification')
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
        ])->post('https://api.quickekyc.com/api/v1/voter-id/voter-id', [
            'key'       => $apiKey,
            'id_number' => $request->voter_id,


        ]);
        $apiResponse = $response->json();
        Log::info('Voter ID verification API response', ['response' => $response->body()]);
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
            ($apiResponse['status_code'] ?? null) === 402 ||
            ($apiResponse['message'] ?? '') === 'Wallet Balance not found'
        ) {
            return response()->json([
                'status'  => false,
                'message' => $apiResponse['message'] ?? 'API authorization failed',
            ], 401);
        }

        $last = VoterVerifications::orderBy('id', 'desc')->value('verification_id');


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

        $verificationId = "VOV" . $formattedNumber;

        if ($apiResponse['status'] === 'success') {
            $status = 'success';
            $message = 'Voter ID verified successfully';
            $user->wallet -= $fees;
            $user->save();
        } else {
            $status = 'failed';
            $message = $apiResponse['message'] ?? 'Voter ID  verification failed';
            $user->wallet -= $fees;
            $user->save();
        }


        $faker = Faker::create();
        $order = VoterVerifications::create([
            "user_id"        => $userId,
            "voter_id" => $apiResponse['data']['epic_no'] ??  $request->voter_id,
            "verification_id" => $verificationId,

            "gender" => $apiResponse['data']['gender'] ?? null,
            "state" => $apiResponse['data']['state'] ?? null,
            "name" => $apiResponse['data']['name'] ?? null,
            "relation_name" => $apiResponse['data']['relation_name'] ?? null,
            "relation_type" => $apiResponse['data']['relation_type'] ?? null,
            "house_no" => $apiResponse['data']['house_no'] ?? null,

            "dob" => $apiResponse['data']['dob'] ?? null,
            "age" => $apiResponse['data']['age'] ?? null,
            "area" => $apiResponse['data']['area'] ?? null,
            "district" => $apiResponse['data']['district'] ?? null,

            "additional_check" => $apiResponse['data']['additional_check'] ?? null,
            "multiple" => $apiResponse['data']['multiple'] ?? false,

            "last_update" => $apiResponse['data']['last_update'] ?? null,

            "assembly_constituency" => $apiResponse['data']['assembly_constituency'] ?? null,
            "assembly_constituency_number" => $apiResponse['data']['assembly_constituency_number'] ?? null,
            "polling_station" => $apiResponse['data']['polling_station'] ?? null,
            "part_number" => $apiResponse['data']['part_number'] ?? null,
            "part_name" => $apiResponse['data']['part_name'] ?? null,
            "slno_inpart" => $apiResponse['data']['slno_inpart'] ?? null,

            "ps_lat_long" => $apiResponse['data']['ps_lat_long'] ?? null,

            "rln_name_v1" => $apiResponse['data']['rln_name_v1'] ?? null,
            "rln_name_v2" => $apiResponse['data']['rln_name_v2'] ?? null,
            "rln_name_v3" => $apiResponse['data']['rln_name_v3'] ?? null,

            "section_no" => $apiResponse['data']['section_no'] ?? null,

            "name_v1" => $apiResponse['data']['name_v1'] ?? null,
            "name_v2" => $apiResponse['data']['name_v2'] ?? null,
            "name_v3" => $apiResponse['data']['name_v3'] ?? null,

            "st_code" => $apiResponse['data']['polling_station'] ?? null,
            "parliamentary_constituency" => $apiResponse['data']['parliamentary_constituency'] ?? null,

            "vid" => $apiResponse['data']['id'] ?? null,


            "status" => $status,
            "message" => $message,
            "source" => $source,
            "request_id" =>  $apiResponse['request_id'] ?? null,
            'fees' => $fees,
        ]);

        return response()->json([
            "status" => true,
            "message" =>  "Voter Id verified successfully",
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

        // $records = VoterVerifications::where('user_id', $userId)
        //     ->orderBy('created_at', 'desc')
        //     ->paginate($perPage, ['id', 'created_at', 'verification_id', 'name', 'dob', 'voter_id', 'status']);

        $query = VoterVerifications::where('user_id', $userId)
            ->select([
                'id',
                'created_at',
                'verification_id',
                'name',
                'dob',
                'voter_id',
                'status'
            ]);

        if ($request->filled('search_value')) {
            $query->where(function ($q) use ($request) {
                $q->where('verification_id', 'like', '%' . $request->search_value . '%')
                    ->orWhere('voter_id', 'like', '%' . $request->search_value . '%');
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
            "message" => "Voter Id verification records fetched successfully!",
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

        $data = VoterVerifications::where('id', $id)->first();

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
