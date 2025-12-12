<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobTitle extends Model
{
    public function categories() {
        return $this->hasMany(Categories::class);
    }
}
