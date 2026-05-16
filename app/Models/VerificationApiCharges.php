<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationApiCharges extends Model
{
    use HasFactory;

      protected $fillable = [
        'category',
        'api_name',
        'charge',
        'api_fees',
        'status',
        'subscription_required',
    ];

     protected $casts = [
        'charge' => 'decimal:2',
        'subscription_required' => 'boolean',
    ];

}
