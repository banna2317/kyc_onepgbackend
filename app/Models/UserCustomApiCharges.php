<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCustomApiCharges extends Model
{
    use HasFactory;

      protected $table = 'user_custom_api_charges';

    protected $fillable = [
        'user_id',
        'verification_api_charge_id',
        'charge',
        'api_fees',
    ];

    protected $casts = [
        'charge' => 'decimal:2',
        'api_fees' => 'decimal:2',
    ];

    /**
     * User relation
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Verification API Charge relation
     */
    public function verificationApiCharge()
    {
        return $this->belongsTo(VerificationApiCharges::class);
    }
}
