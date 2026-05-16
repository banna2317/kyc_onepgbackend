<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PancardVerifications extends Model
{
    use HasFactory;

    protected $table = 'pancard_verifications';

    protected $fillable = [
        'user_id',
        'verification_id',
        'pancard_number',
        'is_valid',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
