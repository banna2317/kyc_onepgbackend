<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FastagVerifications extends Model
{
    use HasFactory;

    
    protected $table = 'fastag_verifications';

    protected $fillable = [
        'user_id',
        'verification_id',
        'rc_no',
        'fastag',
        'min_recharge_amount',
        'max_recharge_amount',
        'biller_id',
        'biller_name',
        'balance',
        'owner_name',
        'status',
        'message',
        'request_id',
        'source',
        'fees',
        'api_fees',
    ];

    /**
     * Relationships
     */

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
