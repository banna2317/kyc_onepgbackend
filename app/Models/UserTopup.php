<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTopup extends Model
{
    use HasFactory;

      protected $fillable = [
        'user_id',
        'order_id',
        'invoice_id',
        'amount',
        'rzo_id',
        'rzp_id',
        'status',
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
