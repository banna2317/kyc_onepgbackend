<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DinVerifications extends Model
{
    use HasFactory;

     protected $fillable = [
        'user_id',
        'verification_id',
        'din_number',
        'father_name',
        'full_name',
        'dob',
        'nationality',
        'present_address',
        'permanent_address',
        'email',
        'pan_number',
        'companies_associated',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
        
    ];

    protected $casts = [
        'companies_associated' => 'array',
        'dob' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
