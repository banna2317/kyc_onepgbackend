<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankMobileUpiAdvance extends Model
{
    use HasFactory;

     protected $fillable = [
        'user_id',
        'upi_id',
        'phone_number',
        'verification_id',
        'ifsc_code',
        'branch_name',
        'branch_address',
        'name',
        'psp_name',
        'source',
        'status',
        'message',
        'request_id',
        'fees',
        'api_fees',
        
    ];

    /**
     * User Relation
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
