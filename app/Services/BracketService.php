<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Support\Facades\DB;

/**
 * Single Elimination Service for 4-team tournaments.
 *
 * Match routing table (4 teams, 3 matches):
 * M1 (Round 1, Semi 1): A vs B
 * M2 (Round 1, Semi 2): C vs D
 * M3 (Round 2, Final):  winner(M1) vs winner(M2)
 *
 * Placement outcome:
 * 1st = M3 winner
 * 2nd = M3 loser
 * 3rd = M1 loser AND M2 loser (tied, both awarded 3rd place points)
 */
class BracketService
{
    public function generate(Game $game, array $teamIds): void
    {
        shuffle($teamIds);

        $scheduleTime = $game->start_date ? clone $game->start_date : now();

        DB::transaction(function () use ($game, $teamIds, $scheduleTime) {
            // M1 — Semi 1: A vs B
            GameMatch::create([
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

            // M2 — Semi 2: C vs D
            GameMatch::create([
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

            // M3 — Final: winner(M1) vs winner(M2)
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
        });
    }

    public function advanceWinner(GameMatch $match): void
    {
        if (!$match->result) {
            return;
        }

        $winnerId = $match->result->winner_team_id;
        if (!$winnerId) {
            return;
        }

        $matchNumber = $match->match_number;

        DB::transaction(function () use ($match, $winnerId, $matchNumber) {
            $allMatches = GameMatch::where('game_id', $match->game_id)
                ->orderBy('match_number')
                ->get()
                ->keyBy('match_number');

            switch ($matchNumber) {
                case 1:
                    // Winner → M3 home
                    $this->assignTeam($allMatches->get(3), 'home', $winnerId);
                    break;

                case 2:
                    // Winner → M3 away
                    $this->assignTeam($allMatches->get(3), 'away', $winnerId);
                    break;

                case 3:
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
     * Determine final placements (1st-3rd) after a single-elim game completes.
     * Returns array: [placement => team_id]. Both semi losers get placement 3.
     */
    public function determinePlacements(Game $game): array
    {
        $matches = GameMatch::where('game_id', $game->id)
            ->with('result')
            ->orderBy('match_number')
            ->get()
            ->keyBy('match_number');

        $placements = [];

        // 1st & 2nd from M3 (Final)
        $final = $matches->get(3);
        if ($final && $final->result) {
            $winnerId = $final->result->winner_team_id;
            $loserId = $this->getLoserId($final);
            if ($winnerId) $placements[1] = $winnerId;
            if ($loserId) $placements[2] = $loserId;
        }

        // 3rd: both semi losers (M1 + M2) — tied, both awarded 3rd
        $thirdPlaceTeams = [];
        foreach ([1, 2] as $matchNum) {
            $semi = $matches->get($matchNum);
            if ($semi && $semi->result) {
                $loserId = $this->getLoserId($semi);
                if ($loserId) $thirdPlaceTeams[] = $loserId;
            }
        }

        if (count($thirdPlaceTeams) > 0) {
            $placements[3] = $thirdPlaceTeams;
        }

        return $placements;
    }

    public function isTournamentComplete(Game $game): bool
    {
        $final = GameMatch::where('game_id', $game->id)
            ->where('match_number', 3)
            ->first();

        return $final && $final->status === 'completed' && $game->winner_team_id !== null;
    }

    private function assignTeam(?GameMatch $match, string $slot, int $teamId): void
    {
        if (!$match) return;

        $field = $slot === 'home' ? 'team_home_id' : 'team_away_id';
        $match->update([$field => $teamId]);

        // If both slots are now filled, set status to scheduled
        $match->refresh();
        if ($match->team_home_id && $match->team_away_id && $match->status === 'pending') {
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
