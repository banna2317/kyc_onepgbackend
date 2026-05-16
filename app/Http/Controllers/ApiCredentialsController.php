<?php

namespace App\Http\Controllers;

use App\Models\ApiCredentials;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ApiCredentialsController extends Controller
{

    public function sendOtp(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                "status" => false,
                "message" => "Unauthorized"
            ], 401);
        }


        return response()->json([
            "status" => true,
            "message" =>  "OTP sent successfully to your registered Email.",
            "data" => $user->email
        ]);
    }
    public function submitOtp(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                "status" => false,
                "message" => "Unauthorized"
            ], 401);
        }

        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $otp = $request->otp;

        if ($otp != 1234) {
            return response()->json([
                "status" => false,
                "message" => "Invalid OTP"
            ], 400);
        }

        $last = ApiCredentials::orderBy('id', 'desc')->value('verification_id');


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

        $verificationId = "AKV" . $formattedNumber;

        $apiKey = 'key_' . Str::random(20);
        $apiSecret = 'sec_' . Str::random(64);

        $apiCredential = ApiCredentials::create([
            'user_id'        => $user->id,
            'verification_id' => $verificationId,
            'api_key'        => $apiKey,
            'api_secret'     =>  Hash::make($apiSecret),
            'environment'    => 'sandbox',
            'is_active'      => true,
        ]);

        return response()->json([
            "status" => true,
            "message" => "OTP verified & API credentials generated",
            "data" => [
                "verification_id" => $verificationId,
                "api_key" => $apiKey,
                "api_secret" => $apiSecret,
                "environment" => "sandbox",
            ]
        ]);
    }

    public function records(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                "status" => false,
                "message" => "Unauthorized"
            ], 401);
        }

        $credentials = ApiCredentials::where('user_id', $user->id)->latest()->take(10)->get(['id', 'api_key', 'environment', 'is_active', 'created_at']);

        return response()->json([
            "status" => true,
            "message" => "API Credentials fetched successfully",
            "data" => $credentials
        ]);
    }

    public function deleted(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                "status" => false,
                "message" => "Unauthorized"
            ], 401);
        }

        $request->validate([
            'id' => 'required',
        ]);

        $credential = ApiCredentials::where('user_id', $user->id)->where('id', $request->id)->first();

        if (!$credential) {
            return response()->json([
                "status" => false,
                "message" => "API Credential not found"
            ], 404);
        }
        $credential->is_active = false;;
        $credential->save();
        return response()->json([
            "status" => true,
            "message" => "API Credential deactivated successfully"
        ]);
    }
}
