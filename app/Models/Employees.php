<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employees extends Model
{
    //

    public function user() : BelongsTo {
        return $this->belongsTo(User::class, "user_id");
    }

    public function jobTitle() : BelongsTo {
        return $this->belongsTo(JobTitle::class, "job_title_id");
    }

    public function rides(): HasMany
    {
        return $this->hasMany(Ride::class, 'employee_id', 'id');
    }

}
