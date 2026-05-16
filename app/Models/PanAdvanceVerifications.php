<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanAdvanceVerifications extends Model
{
    use HasFactory;


        protected $table = 'pan_advance_verifications';

    protected $fillable = [
        'user_id',
        'verification_id',
        'pancard_number',
        'full_name',
        'category',
        'sub_dist',
        'dist',
        'state',
        'dob',
        'gender',
        'mobile_no',
        'email',
        'address_line_1',
        'address_line_2',
        'address_line_3',
        'address_line_4',
        'address_line_5',
        'pincode',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * Relationship: Each PAN verification belongs to one user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
