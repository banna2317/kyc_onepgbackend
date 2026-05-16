<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankIfscVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'verification_id',
        'ifsc_code',
        'branch_name',
        'branch_address',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * Relationship: Each verification belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
