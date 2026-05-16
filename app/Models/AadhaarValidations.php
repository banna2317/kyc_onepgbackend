<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AadhaarValidations extends Model
{
    use HasFactory;

    protected $table = 'aadhaar_validations';

   
    protected $fillable = [
        'user_id',
        'aadhaar_number',
        'verification_id',
        'status',
        'state',
        'age_range',
        'gender',
        'masked_mobile_number',
        'aadhaar_status_code',
        'request_id',
        'message',
        'source',
        'fees',
        'api_fees'
    ];

    /**
     * The user this Aadhaar validation belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
