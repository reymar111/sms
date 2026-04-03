<?php

namespace App\Services;

use App\Models\Department;
use App\Models\DepartmentPlacement;
use App\Models\Game;
use App\Models\SchoolYear;
use App\Models\Team;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeaderboardService
{
    const PLACEMENT_POINTS = [1 => 10, 2 => 7, 3 => 4, 4 => 1];

    public function recordPlacements(Game $game): void
    {
        $placements = (new DoubleEliminationService())->determinePlacements($game);

        if (empty($placements)) {
            return;
        }

        DB::transaction(function () use ($game, $placements) {
            foreach ($placements as $place => $teamId) {
                $team = Team::find($teamId);
                if (!$team || !$team->department_id) {
                    continue;
                }

                $points = self::PLACEMENT_POINTS[$place] ?? 0;

                DepartmentPlacement::updateOrCreate(
                    ['game_id' => $game->id, 'department_id' => $team->department_id],
                    [
                        'placement' => $place,
                        'points' => $points,
                        'school_year_id' => $game->school_year_id,
                    ]
                );
            }
        });
    }

    public function getLeaderboard(?int $schoolYearId = null, ?string $eventType = null): Collection
    {
        $query = DepartmentPlacement::query()
            ->with(['department', 'game.sport'])
            ->join('games', 'department_placements.game_id', '=', 'games.id');

        if ($schoolYearId) {
            $query->where('department_placements.school_year_id', $schoolYearId);
        }

        if ($eventType) {
            $query->where('games.event_type', $eventType);
        }

        $placements = $query->select('department_placements.*')->get();

        // Group by department and compute totals + per-sport breakdown
        $grouped = $placements->groupBy('department_id');

        $leaderboard = $grouped->map(function ($items, $departmentId) {
            $department = $items->first()->department;
            $totalPoints = $items->sum('points');

            $bySport = $items->map(function ($item) {
                return [
                    'sport' => $item->game->sport->name ?? '—',
                    'placement' => $item->placement,
                    'points' => $item->points,
                ];
            })->values();

            return [
                'department_id' => $departmentId,
                'department' => $department,
                'total_points' => $totalPoints,
                'placements' => $bySport,
            ];
        });

        return $leaderboard->sortByDesc('total_points')->values();
    }
}
