<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;

    protected $table = 'user_details';

    protected $fillable = [
        'user_id',
        'business_type',
        'legal_name_of_business',
        'trade_name_of_business',
        'nature_of_business_activities',
        'principal_place_split_address',
        'additional_address_array',
        'principal_place_address',
        'gstin',
        'pancard_number',
        'pancard_name',
        'pancard_image',
        'dob',
        'aadhaar_front_image',
        'aadhaar_back_image',
        'aadhaar_number',
        'aadhaar_name',
        'account_number',
        'ifsc_code',
        'holder_name',
        'website_url',
        'services_products_offered',
        'use_case_for_kyc_api',
        'i_agree',
        'is_verified',
    ];

    protected $casts = [
        'nature_of_business_activities' => 'array',
        'principal_place_split_address' => 'array',
        'additional_address_array' => 'array',
        'i_agree' => 'boolean',
        'is_verified' => 'boolean',
        'dob' => 'date'
    ];

    /**
     * Relationship: UserDetail belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
