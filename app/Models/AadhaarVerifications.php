<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AadhaarVerifications extends Model
{
    use HasFactory;


    protected $table = 'aadhaar_verifications';

    protected $fillable = [
        'user_id',
        'aadhaar_number',
        'if_number',
        'valid_aadhaar',
        'verification_id',
        'full_name',
        'dob',
        'gender',
        'address',
        'face_status',
        'face_score',
        'zip',
        'profile_image',
        'has_image',
        'email_hash',
        'mobile_hash',
        'raw_xml',
        'zip_data',
        'care_of',
        'share_code',
        'mobile_verified',
        'reference_id',
        'aadhaar_pdf',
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
