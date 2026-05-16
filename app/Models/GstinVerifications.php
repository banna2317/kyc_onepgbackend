<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GstinVerifications extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'verification_id',
        'gstin',
        'pan_number',
        'business_name',
        'legal_name',
        'center_jurisdiction',
        'state_jurisdiction',
        'date_of_registration',
        'constitution_of_business',
        'taxpayer_type',
        'gstin_status',
        'date_of_cancellation',
        'field_visit_conducted',
        'nature_bus_activities',
        'nature_of_core_business_activity_code',
        'nature_of_core_business_activity_description',
        'filing_status',
        'address',
        'hsn_info',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * JSON fields casting
     */
    protected $casts = [
        'nature_bus_activities' => 'array',
        'filing_status' => 'array',
        'hsn_info' => 'array',
        'date_of_registration' => 'date',
        'date_of_cancellation' => 'date',
    ];

    /**
     * Relation with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
