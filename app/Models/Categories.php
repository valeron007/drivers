<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categories extends Model
{
    //
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'created_at',
    ];

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class, 'category_id', 'id');
    }

    public function jobTitle() : BelongsTo {
        return $this->belongsTo(JobTitle::class, "job_title_id");
    }

}
