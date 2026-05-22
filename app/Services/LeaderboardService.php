<?php

namespace App\Services;

use App\Models\Department;
use App\Models\DepartmentPlacement;
use App\Models\Game;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Models\Team;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeaderboardService
{
    const PLACEMENT_POINTS = [1 => 10, 2 => 7, 3 => 4, 4 => 1];

    public function recordPlacements(Game $game): void
    {
        $sport = $game->sport;
        $isSingleElim = $sport && $sport->format === 'single_elimination';

        $placements = $isSingleElim
            ? (new BracketService())->determinePlacements($game)
            : (new DoubleEliminationService())->determinePlacements($game);

        if (empty($placements)) {
            return;
        }

        DB::transaction(function () use ($game, $placements) {
            foreach ($placements as $place => $teamIdOrIds) {
                $teamIds = is_array($teamIdOrIds) ? $teamIdOrIds : [$teamIdOrIds];
                $points = self::PLACEMENT_POINTS[$place] ?? 0;

                foreach ($teamIds as $teamId) {
                    $team = Team::find($teamId);
                    if (!$team || !$team->department_id) {
                        continue;
                    }

                    DepartmentPlacement::updateOrCreate(
                        ['game_id' => $game->id, 'department_id' => $team->department_id],
                        [
                            'placement' => $place,
                            'points' => $points,
                            'school_year_id' => $game->school_year_id,
                        ]
                    );
                }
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

    /**
     * Score matrix — rows = sports, columns = departments, cells = total points earned.
     * Returns sports list, departments list (only those with any points), and the matrix.
     */
    public function getScoreMatrix(?int $schoolYearId = null, ?string $eventType = null): array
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

        $allPlacements = $query->select('department_placements.*')->get();

        // Collect unique sports and departments that have placements
        $sportsMap = [];
        $deptsMap = [];
        $matrix = []; // [sport_id][department_id] = total points
        $totals = []; // [department_id] = total points

        foreach ($allPlacements as $p) {
            $sport = $p->game->sport ?? null;
            if (!$sport) continue;

            $sportId = $sport->id;
            $deptId = $p->department_id;
            $points = $p->points ?? 0;

            if (!isset($sportsMap[$sportId])) {
                $sportsMap[$sportId] = $sport->name;
            }

            if ($p->department && !isset($deptsMap[$deptId])) {
                $deptsMap[$deptId] = $p->department->name;
            }

            $matrix[$sportId][$deptId] = ($matrix[$sportId][$deptId] ?? 0) + $points;
            $totals[$deptId] = ($totals[$deptId] ?? 0) + $points;
        }

        // Sort departments by total points descending
        arsort($totals);

        $sports = collect($sportsMap)->map(fn($name, $id) => ['id' => $id, 'name' => $name])
            ->sortBy('name')->values();

        $departments = collect($deptsMap)->map(fn($name, $id) => [
            'id' => $id,
            'name' => $name,
            'total' => $totals[$id] ?? 0,
        ])->sortByDesc('total')->values();

        return [
            'sports' => $sports,
            'departments' => $departments,
            'matrix' => $matrix,
            'totals' => $totals,
        ];
    }

    /**
     * Per-sport medal tally — for each sport, return the gold/silver/bronze/4th
     * placing department (with team name). Sports without recorded placements
     * appear with null slots.
     */
    public function getPerSportMedalTally(?int $schoolYearId = null, ?string $eventType = null): Collection
    {
        $sports = Sport::orderBy('name')->get();

        $placementQuery = DepartmentPlacement::query()
            ->with(['department', 'game.sport', 'game'])
            ->join('games', 'department_placements.game_id', '=', 'games.id');

        if ($schoolYearId) {
            $placementQuery->where('department_placements.school_year_id', $schoolYearId);
        }

        if ($eventType) {
            $placementQuery->where('games.event_type', $eventType);
        }

        $allPlacements = $placementQuery->select('department_placements.*')->get();

        // Group placements by sport_id (via game.sport_id)
        $placementsBySport = $allPlacements->groupBy(fn($p) => $p->game->sport_id);

        return $sports->map(function ($sport) use ($placementsBySport) {
            $sportPlacements = $placementsBySport->get($sport->id, collect());

            // For each placement (1=gold, 2=silver, 3=bronze, 4=fourth), pick the
            // most recent placing department (handles multiple games per sport).
            $byPlace = function (int $place) use ($sportPlacements) {
                $matches = $sportPlacements
                    ->where('placement', $place)
                    ->sortByDesc(fn($p) => $p->game->end_date ?? $p->updated_at)
                    ->values();

                if ($matches->isEmpty()) return null;

                $first = $matches->first();
                return [
                    'department_id' => $first->department_id,
                    'department_name' => $first->department?->name ?? '—',
                ];
            };

            return [
                'sport_id' => $sport->id,
                'sport_name' => $sport->name,
                'gold' => $byPlace(1),
                'silver' => $byPlace(2),
                'bronze' => $byPlace(3),
                'fourth' => $byPlace(4),
            ];
        })->values();
    }
}
