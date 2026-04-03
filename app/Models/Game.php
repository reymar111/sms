<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'name',
        'sport_id',
        'event_type',
        'status',
        'start_date',
        'end_date',
        'venue',
        'created_by',
        'winner_team_id',
        'winner_declared_at',
        'school_year_id',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'winner_declared_at' => 'datetime',
    ];

    protected $appends = [
        'formatted_start_date',
        'formatted_end_date',
    ];


    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function winnerTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'game_id');
    }

    public function standings(): HasMany
    {
        return $this->hasMany(Standing::class, 'game_id');
    }

    public function placements(): HasMany
    {
        return $this->hasMany(DepartmentPlacement::class, 'game_id');
    }

    protected function winnerDeclaredAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('M d, Y \a\t g:i A') : null,
        );
    }

    protected function formattedStartDate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->start_date ? \Carbon\Carbon::parse($this->start_date)->format('M d, Y g:i A') : null,
        );
    }

    protected function formattedEndDate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->end_date ? \Carbon\Carbon::parse($this->end_date)->format('M d, Y g:i A') : null,
        );
    }

    public function getGameStartAttribute(): Attribute
    {

        return Attribute::make(
            get: fn ($value) => $value ? \Carbon\Carbon::parse($value)->format('M d, Y \a\t g:i A') : null,
        );

    }

    public function getStandingsLeader()
    {
        return $this->standings()
            ->with('team')
            ->orderByDesc('points')
            ->orderByRaw('(goals_for - goals_against) DESC')
            ->orderByDesc('goals_for')
            ->first();
    }

    public function updateMatchSchedules(): void
    {
        if (!$this->start_date) {
            return;
        }

        $scheduleTime = clone $this->start_date;
        $matchIndex = 0;

        foreach ($this->matches()->orderBy('id')->get() as $match) {
            $matchScheduleTime = (clone $scheduleTime)->addHours($matchIndex * 2);
            $match->update([
                'scheduled_at' => $matchScheduleTime,
                'venue' => $this->venue,
            ]);
            $matchIndex++;
        }
    }
}
