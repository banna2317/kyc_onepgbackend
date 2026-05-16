<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanMaskedVerifications extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'verification_id',
        'pancard_number',
        'dob',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * Each verification belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
