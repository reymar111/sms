<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatchResultRequest;
use App\Models\Game;
use App\Models\GameMatch;
use App\Models\MatchResult;
use App\Models\User;
use App\Services\BracketService;
use App\Services\StandingsService;
use App\Notifications\ScorePostedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class MatchController extends Controller
{
    public function scoreForm(GameMatch $match): Response
    {
        $match->load('homeTeam', 'awayTeam', 'game', 'result');

        return Inertia::render('Admin/Matches/ScoreEntry', [
            'match' => [
                'id' => $match->id,
                'round' => $match->round,
                'status' => $match->status,
                'home_team' => $match->homeTeam ? [
                    'id' => $match->homeTeam->id,
                    'name' => $match->homeTeam->name,
                ] : null,
                'away_team' => $match->awayTeam ? [
                    'id' => $match->awayTeam->id,
                    'name' => $match->awayTeam->name,
                ] : null,
                'game' => [
                    'id' => $match->game->id,
                    'name' => $match->game->name,
                ],
                'result' => $match->result ? [
                    'score_home' => $match->result->score_home,
                    'score_away' => $match->result->score_away,
                    'notes' => $match->result->notes,
                ] : null,
            ],
        ]);
    }

    public function storeScore(StoreMatchResultRequest $request, GameMatch $match): RedirectResponse
    {
        $scoreHome = $request->score_home;
        $scoreAway = $request->score_away;

        // Auto-compute winner_team_id
        $winnerTeamId = null;
        if ($scoreHome > $scoreAway) {
            $winnerTeamId = $match->team_home_id;
        } elseif ($scoreAway > $scoreHome) {
            $winnerTeamId = $match->team_away_id;
        }

        // Create or update match result
        MatchResult::updateOrCreate(
            ['match_id' => $match->id],
            [
                'score_home' => $scoreHome,
                'score_away' => $scoreAway,
                'winner_team_id' => $winnerTeamId,
                'recorded_by' => auth()->id(),
                'notes' => $request->string('notes', ''),
            ]
        );

        // Update match status to completed
        $match->update(['status' => 'completed']);

        // Recalculate standings
        (new StandingsService())->recalculate($match->game);

        // Advance winner to next round (for single elimination)
        (new BracketService())->advanceWinner($match);

        // Auto-declare game winner when match has a winner
        if ($winnerTeamId) {
            $this->declareWinner($match->game, $winnerTeamId);
        }

        return redirect()->route('admin.games.show', $match->game_id)
            ->with('success', 'Match score recorded successfully.');
    }

    private function declareWinner(Game $game, int $teamId): void
    {
        $teamExists = $game->matches()
            ->where(function ($query) use ($teamId) {
                $query->where('team_home_id', $teamId)
                    ->orWhere('team_away_id', $teamId);
            })
            ->exists();

        if ($teamExists) {
            $game->update([
                'winner_team_id' => $teamId,
                'winner_declared_at' => now(),
            ]);
        }
    }
}
