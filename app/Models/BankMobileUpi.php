<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankMobileUpi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'upi_id',
        'phone_number',
        'verification_id',
        'name',
        'psp_name',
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
