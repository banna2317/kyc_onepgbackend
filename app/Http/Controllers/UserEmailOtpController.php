<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserEmailOtp;
use App\Models\UserPhoneOtp;
use Illuminate\Http\Request;


class UserEmailOtpController extends Controller
{


    public function send_otp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)
            ->first();

        if ($user) {

            $userdetail = UserDetail::where('user_id', $user->id)
                ->first();

            if ($userdetail) {
                if ($userdetail->i_agree && $userdetail->is_verified) {
                    return response()->json([
                        'message' => 'Email already exists',
                    ], 404);
                }
            }
        }




        $otp = rand(100000, 999999);


        UserEmailOtp::updateOrCreate(
            ['email' => $request->email],

            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5),
                'status' => 'sended',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'otp' => $otp
        ]);
    }
    public function send_phone_otp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:15',
        ]);

        $user = User::where('phone_number', $request->phone)
            ->first();
        if ($user) {

            $userdetail = UserDetail::where('user_id', $user->id)
                ->first();

            if ($userdetail) {
                if ($userdetail->i_agree && $userdetail->is_verified) {
                    return response()->json([
                        'message' => 'Phone number already exists',
                    ], 404);
                }
            }
        }
        $otp = rand(100000, 999999);


        UserPhoneOtp::updateOrCreate(
            ['phone' => $request->phone],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5),
                'status' => 'sended',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'otp' => $otp
        ]);
    }

    public function submit_otp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'emailOtp' => 'required|digits:6',
        ]);

        $userOtp = UserEmailOtp::where('email', $request->email)
            ->where('otp', $request->emailOtp)
            ->where('expires_at', '>', now())
            ->where('status', 'sended')
            ->first();


        if (!$userOtp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP',
            ], 400);
        }

        $userOtp->status = 'verified';
        $userOtp->save();

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully',
        ]);
    }
    public function submit_phone_otp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:15',
            'phoneOtp' => 'required|digits:6',
        ]);

        $userOtp = UserPhoneOtp::where('phone', $request->phone)
            ->where('otp', $request->phoneOtp)
            ->where('expires_at', '>', now())
            ->where('status', 'sended')
            ->first();


        if (!$userOtp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP',
            ], 400);
        }

        $userOtp->status = 'verified';
        $userOtp->save();

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully',
        ]);
    }
}
