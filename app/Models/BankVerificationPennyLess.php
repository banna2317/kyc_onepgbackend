<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankVerificationPennyLess extends Model
{
    use HasFactory;

      protected $table = 'bank_verification_penny_lesses';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'verification_id',
        'account_number',
        'ifsc_code',
        'account_exists',
        'upi_id',
        'full_name',
        'ifsc_details',
        'remarks',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'account_exists' => 'boolean',
        'ifsc_details'   => 'array',
    ];

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
