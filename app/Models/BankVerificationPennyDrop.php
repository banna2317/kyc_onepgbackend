<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankVerificationPennyDrop extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_number',
        'ifsc_code',
        'full_name',
        'upi_id',
        'verification_id',
        'txn_ref_id',
        'request_id',
        'account_exists',
        'ifsc_details',
        'remarks',
        'message',
        'status',
        'source',
        'fees',
        'api_fees',
    ];

    protected $casts = [
      
        'account_exists' => 'boolean',
        'ifsc_details' => 'array',
    ];

    /**
     * Relationship: Each penny drop record belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
