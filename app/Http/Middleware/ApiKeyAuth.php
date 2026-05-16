<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\IpWhitelists;
use Illuminate\Http\Request;
use App\Models\ApiCredentials;
use Illuminate\Support\Facades\Hash;

class ApiKeyAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-KEY');
        $apiSecret = $request->header('X-API-SECRET');

        // Agar headers hi nahi aaye → silently skip
        if (!$apiKey || !$apiSecret) {
            return $next($request);
        }

        $credential = ApiCredentials::where('api_key', $apiKey)
            ->where('is_active', true)
            ->first();

        if (!$credential) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid API key'
            ], 401);
        }

        if (!Hash::check($apiSecret, $credential->api_secret)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid API secret'
            ], 401);
        }



        // 🔥 IMPORTANT

        $clientIp = $request->ip();

        $ipAllowed = IpWhitelists::where('user_id', $credential->user_id)
            ->where('ip_whitelist', $clientIp)
            
            ->exists();

        if (!$ipAllowed) {
            return response()->json([
                'status' => false,
                'message' => 'IP address not whitelisted',
                'ip' => $clientIp
            ], 403);
        }

        // 🔥 IMPORTANT

        $request->attributes->set('api_user_id', $credential->user_id);
        $request->attributes->set('api_credential_id', $credential->id);


        return $next($request);
    }
}
