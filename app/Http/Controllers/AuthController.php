<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserEmailOtp;
use App\Models\UserPhoneOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request)
    {

    Log::info('Login attempt', ['email' => $request->email]);

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // Email check
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email not found'
            ], 401);
        }

        // Password check
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Incorrect password'
            ], 401);
        }

        // Generate token (Sanctum)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login Successful',
            'token'   => $token,
            'user'    => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_verified' => optional($user->details)->is_verified ?? false
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $user->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ]);
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
            'phone_number' => 'required|string|max:15',
        ]);


        $emailverified = UserEmailOtp::where('email', $request->email)->where('status', 'verified')->exists();

        $phoneverified = UserPhoneOtp::where('phone', $request->phone_number)->where('status', 'verified')->exists();

        if (!$emailverified) {
            return response()->json([
                'status' => false,
                'message' => 'Email OTP not verified'
            ], 400);
        }

        if (!$phoneverified) {
            return response()->json([
                'status' => false,
                'message' => 'Phone OTP not verified'
            ], 400);
        }

        $user = User::updateOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'password' => Hash::make($request->password),
            ]
        );

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'User registered successfully',
            'token'   => $token,
            'user'    => $user
        ], 200);
    }
}
