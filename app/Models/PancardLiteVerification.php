<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PancardLiteVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'verification_id',
        'pancard_number',
        'full_name',
        'category',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * Relationship: A PAN verification belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
