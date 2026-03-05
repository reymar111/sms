<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sport extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function athletes(): BelongsToMany
    {
        return $this->belongsToMany(
            Athlete::class,
            'athlete_sport',
            'sport_id',
            'athlete_id'
        )->withTimestamps();
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }
}
