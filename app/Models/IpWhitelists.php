<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpWhitelists extends Model
{
    use HasFactory;

    protected $table = 'ip_whitelists';

    protected $fillable = [
        'user_id',
        'ip_whitelist',
    ];

    /**
     * Relationship: IP belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
}
