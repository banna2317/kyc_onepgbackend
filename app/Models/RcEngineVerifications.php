<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RcEngineVerifications extends Model
{
    use HasFactory;


    protected $table = 'rc_engine_verifications';

    protected $fillable = [
        'user_id',
        'verification_id',
        'engine_no',
        'rc_no',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * Relation: Each verification belongs to one User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
