<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ride extends Model
{
    protected $table = 'rides';

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employees::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

}
