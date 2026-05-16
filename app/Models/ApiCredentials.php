<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiCredentials extends Model
{
    use HasFactory;

    protected $table = 'api_credentials';

    protected $fillable = [
        'user_id',
        'verification_id',
        'api_key',
        'api_secret',
        'environment',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
