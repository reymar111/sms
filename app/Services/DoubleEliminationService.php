<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GameMatch;
use Illuminate\Support\Facades\DB;

/**
 * Double Elimination Service for 4-team tournaments.
 *
 * Match routing table (4 teams):
 * M1 (WB R1): A vs B
 * M2 (WB R1): C vs D
 * M3 (WB Final): winner(M1) vs winner(M2)
 * M4 (LB R1): loser(M1) vs loser(M2)
 * M5 (LB Final): loser(M3) vs winner(M4)
 * M6 (Grand Final): winner(M3) vs winner(M5)
 * M7 (Grand Final Reset): conditional — only if LB champ wins M6
 */
class DoubleEliminationService
{
    const PLACEMENT_POINTS = [1 => 10, 2 => 7, 3 => 4, 4 => 1];

    public function generate(Game $game, array $teamIds): void
    {
        shuffle($teamIds);

        $scheduleTime = $game->start_date ? clone $game->start_date : now();

        DB::transaction(function () use ($game, $teamIds, $scheduleTime) {
            // M1 — WB Semi 1: A vs B (match_number=1)
            $m1 = GameMatch::create([
                'game_id' => $game->id,
                'team_home_id' => $teamIds[0],
                'team_away_id' => $teamIds[1],
                'round' => 1,
                'bracket' => 'winners',
                'match_number' => 1,
                'scheduled_at' => (clone $scheduleTime)->addHours(0),
                'venue' => $game->venue,
                'status' => 'scheduled',
            ]);

            // M2 — WB Semi 2: C vs D (match_number=2)
            $m2 = GameMatch::create([
                'game_id' => $game->id,
                'team_home_id' => $teamIds[2],
                'team_away_id' => $teamIds[3],
                'round' => 1,
                'bracket' => 'winners',
                'match_number' => 2,
                'scheduled_at' => (clone $scheduleTime)->addHours(2),
                'venue' => $game->venue,
                'status' => 'scheduled',
            ]);

            // M3 — WB Final: winner(M1) vs winner(M2) — pending
            GameMatch::create([
                'game_id' => $game->id,
                'team_home_id' => null,
                'team_away_id' => null,
                'round' => 2,
                'bracket' => 'winners',
                'match_number' => 3,
                'scheduled_at' => (clone $scheduleTime)->addHours(4),
                'venue' => $game->venue,
                'status' => 'pending',
            ]);

            // M4 — LB Round 1: loser(M1) vs loser(M2) — pending
            GameMatch::create([
                'game_id' => $game->id,
                'team_home_id' => null,
                'team_away_id' => null,
                'round' => 1,
                'bracket' => 'losers',
                'match_number' => 4,
                'scheduled_at' => (clone $scheduleTime)->addHours(6),
                'venue' => $game->venue,
                'status' => 'pending',
            ]);

            // M5 — LB Final: loser(M3) vs winner(M4) — pending
            GameMatch::create([
                'game_id' => $game->id,
                'team_home_id' => null,
                'team_away_id' => null,
                'round' => 2,
                'bracket' => 'losers',
                'match_number' => 5,
                'scheduled_at' => (clone $scheduleTime)->addHours(8),
                'venue' => $game->venue,
                'status' => 'pending',
            ]);

            // M6 — Grand Final: winner(M3) vs winner(M5) — pending
            GameMatch::create([
                'game_id' => $game->id,
                'team_home_id' => null,
                'team_away_id' => null,
                'round' => 1,
                'bracket' => 'grand_final',
                'match_number' => 6,
                'scheduled_at' => (clone $scheduleTime)->addHours(10),
                'venue' => $game->venue,
                'status' => 'pending',
            ]);

            // M7 — Grand Final Reset — not created yet; activated conditionally after M6
        });
    }

    public function advanceWinner(GameMatch $match): void
    {
        if (!$match->result) {
            return;
        }

        $winnerId = $match->result->winner_team_id;
        $loserId = $this->getLoserId($match);

        if (!$winnerId) {
            return;
        }

        $matchNumber = $match->match_number;

        DB::transaction(function () use ($match, $winnerId, $loserId, $matchNumber) {
            $allMatches = GameMatch::where('game_id', $match->game_id)
                ->orderBy('match_number')
                ->get()
                ->keyBy('match_number');

            switch ($matchNumber) {
                case 1:
                    // Winner → M3 home
                    $this->assignTeam($allMatches->get(3), 'home', $winnerId);
                    // Loser → M4 home
                    if ($loserId) {
                        $this->assignTeam($allMatches->get(4), 'home', $loserId);
                    }
                    break;

                case 2:
                    // Winner → M3 away
                    $this->assignTeam($allMatches->get(3), 'away', $winnerId);
                    // Loser → M4 away
                    if ($loserId) {
                        $this->assignTeam($allMatches->get(4), 'away', $loserId);
                    }
                    break;

                case 3:
                    // Winner → M6 home
                    $this->assignTeam($allMatches->get(6), 'home', $winnerId);
                    // Loser → M5 home
                    if ($loserId) {
                        $this->assignTeam($allMatches->get(5), 'home', $loserId);
                    }
                    break;

                case 4:
                    // Winner → M5 away
                    $this->assignTeam($allMatches->get(5), 'away', $winnerId);
                    break;

                case 5:
                    // Winner → M6 away
                    $this->assignTeam($allMatches->get(6), 'away', $winnerId);
                    break;

                case 6:
                    // Determine if WB champion (M3 winner) or LB champion (M5 winner)
                    $m3 = $allMatches->get(3);
                    $wbChampionId = $m3?->result?->winner_team_id;

                    if ($winnerId === $wbChampionId) {
                        // WB champ wins → tournament over, no reset needed
                        $match->game->update([
                            'winner_team_id' => $winnerId,
                            'winner_declared_at' => now(),
                        ]);
                    } else {
                        // LB champ wins → activate M7 (reset match)
                        GameMatch::create([
                            'game_id' => $match->game_id,
                            'team_home_id' => $wbChampionId,
                            'team_away_id' => $winnerId, // LB champ becomes away
                            'round' => 2,
                            'bracket' => 'grand_final',
                            'match_number' => 7,
                            'scheduled_at' => $match->scheduled_at
                                ? (clone $match->scheduled_at)->addHours(2)
                                : now()->addHours(2),
                            'venue' => $match->venue,
                            'status' => 'scheduled',
                        ]);
                    }
                    break;

                case 7:
                    // Tournament over — winner is champion
                    $match->game->update([
                        'winner_team_id' => $winnerId,
                        'winner_declared_at' => now(),
                    ]);
                    break;
            }
        });
    }

    /**
     * Determine final placements (1st–4th) after a game is complete.
     * Returns array: [placement => team_id]
     */
    public function determinePlacements(Game $game): array
    {
        $matches = GameMatch::where('game_id', $game->id)
            ->with('result')
            ->orderBy('match_number')
            ->get()
            ->keyBy('match_number');

        $placements = [];

        // 1st and 2nd: from Grand Final (M6 or M7)
        $grandFinal = $matches->get(7) ?? $matches->get(6);
        if ($grandFinal && $grandFinal->result) {
            $winnerId = $grandFinal->result->winner_team_id;
            $loserId = $this->getLoserId($grandFinal);
            if ($winnerId) $placements[1] = $winnerId;
            if ($loserId) $placements[2] = $loserId;
        }

        // 3rd: LB Final loser (M5)
        $m5 = $matches->get(5);
        if ($m5 && $m5->result) {
            $loserId = $this->getLoserId($m5);
            if ($loserId) $placements[3] = $loserId;
        }

        // 4th: LB Round 1 loser (M4)
        $m4 = $matches->get(4);
        if ($m4 && $m4->result) {
            $loserId = $this->getLoserId($m4);
            if ($loserId) $placements[4] = $loserId;
        }

        return $placements;
    }

    /**
     * Check if all required matches are complete (tournament is done).
     */
    public function isTournamentComplete(Game $game): bool
    {
        $matches = GameMatch::where('game_id', $game->id)->get();

        // Tournament needs at minimum M1–M6 completed (M7 is conditional)
        $numbered = $matches->filter(fn($m) => $m->match_number !== null);

        // If M7 exists, it must be completed too
        $m7 = $matches->firstWhere('match_number', 7);
        if ($m7) {
            return $m7->status === 'completed';
        }

        // Otherwise M6 must be completed and winner must be set
        $m6 = $matches->firstWhere('match_number', 6);
        return $m6 && $m6->status === 'completed' && $game->winner_team_id !== null;
    }

    private function assignTeam(GameMatch $match = null, string $slot, int $teamId): void
    {
        if (!$match) return;

        $field = $slot === 'home' ? 'team_home_id' : 'team_away_id';
        $match->update([$field => $teamId]);

        // If both slots are now filled, set to scheduled
        $match->refresh();
        if ($match->team_home_id && $match->team_away_id) {
            $match->update(['status' => 'scheduled']);
        }
    }

    private function getLoserId(GameMatch $match): ?int
    {
        if (!$match->result || !$match->result->winner_team_id) {
            return null;
        }

        $winner = $match->result->winner_team_id;
        if ($match->team_home_id && $match->team_home_id !== $winner) {
            return $match->team_home_id;
        }
        if ($match->team_away_id && $match->team_away_id !== $winner) {
            return $match->team_away_id;
        }
        return null;
    }
}
