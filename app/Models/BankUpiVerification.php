<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankUpiVerification extends Model
{
    use HasFactory;

     protected $table = 'bank_upi_verifications';

    protected $fillable = [
        'user_id',
        'upi_id',
        'verification_id',
        'account_exists',
        'name_at_bank',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    protected $casts = [
        'account_exists' => 'boolean',
    ];

    /**
     * Relation: Bank UPI Verification belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
