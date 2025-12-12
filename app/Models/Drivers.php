<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Drivers extends Model
{
    use HasFactory;
    protected $table = 'drivers';
    //
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

     public function car(): HasOne
     {
         return $this->hasOne(Car::class, 'driver_id');
     }
}
