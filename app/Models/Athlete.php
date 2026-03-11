<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Athlete extends Model
{
    protected $fillable = [
        'name',
        'email',
        'program_id',
        'year_level',
        'photo',
        'status',
        'school_year_id',
    ];

    protected $appends = ['photo_url'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function sports(): BelongsToMany
    {
        return $this->belongsToMany(
            Sport::class,
            'athlete_sport',
            'athlete_id',
            'sport_id'
        )->withTimestamps();
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(
            Team::class,
            'team_athletes',
            'athlete_id',
            'team_id'
        );
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }
}
