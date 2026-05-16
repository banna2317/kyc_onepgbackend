<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoterVerifications extends Model
{
    use HasFactory;
      protected $table = 'voter_verifications';

     protected $fillable = [
        'user_id',
        'voter_id',
        'verification_id',
        'gender',
        'state',
        'name',
        'relation_name',
        'relation_type',
        'house_no',
        'dob',
        'age',
        'area',
        'district',
        'additional_check',
        'multiple',
        'last_update',
        'assembly_constituency',
        'assembly_constituency_number',
        'polling_station',
        'part_number',
        'part_name',
        'slno_inpart',
        'ps_lat_long',
        'rln_name_v1',
        'rln_name_v2',
        'rln_name_v3',
        'section_no',
        'name_v1',
        'name_v2',
        'name_v3',
        'st_code',
        'parliamentary_constituency',
        'vid',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
    ];

    protected $casts = [
        'additional_check' => 'array',
        'multiple' => 'boolean',
    ];

  
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
