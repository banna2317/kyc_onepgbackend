<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPhoneOtp extends Model
{
    use HasFactory;

    protected $table = 'user_phone_otps';
    
    protected $fillable = [
        'phone',
        'otp',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
