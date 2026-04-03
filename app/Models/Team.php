<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'sport_id',
        'coach_id',
        'description',
        'school_year_id',
        'department_id',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function athletes(): BelongsToMany
    {
        return $this->belongsToMany(
            Athlete::class,
            'team_athletes',
            'team_id',
            'athlete_id'
        );
    }

    public function homeMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'team_home_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'team_away_id');
    }

    public function isUsedInSystem(): bool
    {
        return $this->homeMatches()->exists() || $this->awayMatches()->exists();
    }
}
