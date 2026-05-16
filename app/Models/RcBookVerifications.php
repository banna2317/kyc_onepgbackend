<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RcBookVerifications extends Model
{
    use HasFactory;

    protected $table = 'rc_book_verifications';

    protected $fillable = [
        'user_id',
        'verification_id',
        'client_id',
        'rc_number',
        'registration_date',
        'owner_name',
        'father_name',
        'present_address',
        'permanent_address',
        'mobile_number',
        'vehicle_category',
        'vehicle_chasi_number',
        'vehicle_engine_number',
        'maker_description',
        'maker_model',
        'body_type',
        'fuel_type',
        'color',
        'norms_type',
        'fit_up_to',
        'financer',
        'financed',
        'insurance_company',
        'insurance_policy_number',
        'insurance_upto',
        'manufacturing_date',
        'registered_at',
        'latest_by',
        'less_info',
        'tax_upto',
        'tax_paid_upto',
        'cubic_capacity',
        'vehicle_gross_weight',
        'no_cylinders',
        'seat_capacity',
        'sleeper_capacity',
        'standing_capacity',
        'wheelbase',
        'unladen_weight',
        'vehicle_category_description',
        'pucc_number',
        'pucc_upto',
        'permit_number',
        'permit_issue_date',
        'permit_valid_from',
        'permit_valid_upto',
        'permit_type',
        'national_permit_number',
        'national_permit_upto',
        'national_permit_issued_by',
        'non_use_status',
        'non_use_from',
        'non_use_to',
        'blacklist_status',
        'noc_details',
        'owner_number',
        'rc_status',
        'masked_name',
        'challan_details',
        'variant',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    protected $casts = [
        'financed' => 'boolean',
        'less_info' => 'boolean',
        'masked_name' => 'boolean',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
