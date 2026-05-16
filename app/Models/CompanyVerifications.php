<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyVerifications extends Model
{
    use HasFactory;

      protected $fillable = [
        'user_id',
        'verification_id',
        'company_id',
        'company_type',
        'company_name',
        'details',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    // JSON cast
    protected $casts = [
        'details' => 'array',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
