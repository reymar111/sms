<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGameResultRequest;
use App\Models\Game;
use App\Models\GameResult;
use App\Services\BracketService;
use App\Services\StandingsService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class GameController extends Controller
{
    public function scoreForm(Game $game): Response
    {
        $this->authorize('view', [GameResult::class, $game]);

        $game->load('homeTeam', 'awayTeam', 'event', 'result');

        return Inertia::render('Coach/Games/ScoreEntry', [
            'game' => [
                'id' => $game->id,
                'round' => $game->round,
                'status' => $game->status,
                'home_team' => $game->homeTeam ? [
                    'id' => $game->homeTeam->id,
                    'name' => $game->homeTeam->name,
                ] : null,
                'away_team' => $game->awayTeam ? [
                    'id' => $game->awayTeam->id,
                    'name' => $game->awayTeam->name,
                ] : null,
                'event' => [
                    'id' => $game->event->id,
                    'name' => $game->event->name,
                ],
                'result' => $game->result ? [
                    'score_home' => $game->result->score_home,
                    'score_away' => $game->result->score_away,
                    'notes' => $game->result->notes,
                ] : null,
            ],
        ]);
    }

    public function storeScore(StoreGameResultRequest $request, Game $game): RedirectResponse
    {
        $this->authorize('create', [GameResult::class, $game]);

        $scoreHome = $request->integer('score_home');
        $scoreAway = $request->integer('score_away');

        // Auto-compute winner_team_id
        $winnerTeamId = null;
        if ($scoreHome > $scoreAway) {
            $winnerTeamId = $game->team_home_id;
        } elseif ($scoreAway > $scoreHome) {
            $winnerTeamId = $game->team_away_id;
        }

        // Create or update game result
        GameResult::updateOrCreate(
            ['game_id' => $game->id],
            [
                'score_home' => $scoreHome,
                'score_away' => $scoreAway,
                'winner_team_id' => $winnerTeamId,
                'recorded_by' => auth()->id(),
                'notes' => $request->string('notes', ''),
            ]
        );

        // Update game status to completed
        $game->update(['status' => 'completed']);

        // Recalculate standings
        (new StandingsService())->recalculate($game->event);

        // Advance winner to next round (always single elimination)
        (new BracketService())->advanceWinner($game);

        // Auto-declare event winner if this is the final game
        $nextRoundGames = $game->event->games()
            ->where('round', '>', $game->round)
            ->where('status', 'scheduled')
            ->count();

        if ($nextRoundGames === 0 && $winnerTeamId) {
            $game->event->update([
                'winner_team_id' => $winnerTeamId,
                'winner_declared_at' => now(),
            ]);
        }

        return redirect()->route('coach.dashboard')
            ->with('success', 'Game score recorded successfully.');
    }
}
