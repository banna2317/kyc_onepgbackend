<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserEmailOtp extends Model
{
    use HasFactory;

    protected $table = 'user_email_otps';

    protected $fillable = [
        'email',
        'otp',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
