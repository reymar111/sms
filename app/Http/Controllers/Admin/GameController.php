<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGameResultRequest;
use App\Models\Game;
use App\Models\GameResult;
use App\Models\User;
use App\Services\BracketService;
use App\Services\StandingsService;
use App\Notifications\ScorePostedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class GameController extends Controller
{
    public function scoreForm(Game $game): Response
    {
        $game->load('homeTeam', 'awayTeam', 'event', 'result');

        return Inertia::render('Admin/Games/ScoreEntry', [
            'game' => $game,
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

        // For single elimination, advance winner to next round
        if ($game->event->format === 'single_elimination') {
            (new BracketService())->advanceWinner($game);
        }

        // Notify athletes of both teams about the score
        $athleteIds = collect([$game->team_home_id, $game->team_away_id])
            ->filter()
            ->flatMap(fn($teamId) => DB::table('team_athletes')->where('team_id', $teamId)->pluck('athlete_id'))
            ->unique();
        $athletes = User::whereIn('id', $athleteIds)->get();
        if ($athletes->isNotEmpty()) {
            Notification::send($athletes, new ScorePostedNotification($game->load('homeTeam', 'awayTeam', 'event')));
        }

        return redirect()->route('admin.events.show', $game->event_id)
            ->with('success', 'Game score recorded successfully.');
    }
}
