<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseVerifications extends Model
{
    use HasFactory;

    protected $table = 'license_verifications';

    protected $fillable = [
        'user_id',
        'verification_id',
        'license_number',
        'dob',
        'state',
        'name',
        'permanent_address',
        'permanent_zip',
        'temporary_address',
        'temporary_zip',
        'citizenship',
        'ola_name',
        'ola_code',
        'gender',
        'father_or_husband_name',
        'doe',
        'transport_doe',
        'doi',
        'transport_doi',
        'initial_doi',
        'profile_image',
        'has_image',
        'blood_group',
        'vehicle_classes',
        'additional_check',
        'less_info',
        'status',
        'message',
        'request_id',
        'current_status',
        'source',
        'fees',
        'api_fees',
    ];

    protected $casts = [
        'dob' => 'date',
        'doe' => 'date',
        'transport_doe' => 'date',
        'doi' => 'date',
        'transport_doi' => 'date',
        'initial_doi' => 'date',

        'vehicle_classes' => 'array',
        'additional_check' => 'array',

        'has_image' => 'boolean',
        'less_info' => 'boolean',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
