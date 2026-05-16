<?php

namespace App\Http\Controllers;

use App\Models\IpWhitelists;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IpWhitelistsController extends Controller
{


    public function add_IPAddress(Request $request)
    {

        $request->validate(
            [
                'ip_address' => ['required', 'ip'],
            ],
            [
                'ip_address.required' => 'IP address is required',
                'ip_address.ip' => 'Please enter a valid IPv4 or IPv6 address',
            ]
        );

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        $ipCount = IpWhitelists::where('user_id', $user->id)->count();

        if ($ipCount >= 4) {
            return response()->json([
                'status' => false,
                'message' => 'Maximum 4 IP allowed. Please remove an old IP first.'
            ], 422);
        }

        $exists = IpWhitelists::where('user_id', $user->id)
            ->where('ip_whitelist', $request->ip_address)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'IP address already exists'
            ], 409);
        }

        IpWhitelists::create([
            'user_id' => $user->id,
            'ip_whitelist' => $request->ip_address,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'IP address added successfully'
        ], 201);
    }

    public function list_IPAddress(Request $request)
    {

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }


        $ips = IpWhitelists::where('user_id', $user->id)->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $ips
        ]);
    }

    public function delete_IPAddress(Request $request)
    {

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }


        $Webhooks = IpWhitelists::where('user_id', $user->id)
            ->findOrFail($request->id);

        $Webhooks->delete();

        return response()->json([
            'success' => true,
            'message' => 'Webhooks deleted'
        ]);
    }
}
