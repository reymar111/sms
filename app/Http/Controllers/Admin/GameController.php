<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGameResultRequest;
use App\Models\Event;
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

        $scoreHome = $request->score_home;
        $scoreAway = $request->score_away;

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

        // Advance winner to next round (for single elimination)
        (new BracketService())->advanceWinner($game);

        // Auto-declare event winner when game has a winner
        if ($winnerTeamId) {
            $this->declareWinner($game->event, $winnerTeamId);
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

    /**
     * Helper method to declare event winner
     * Used by both score entry and manual winner declaration
     */
    private function declareWinner(Event $event, int $teamId): void
    {
        // Verify team is part of the event (check if team plays in any game)
        $teamExists = $event->games()
            ->where(function ($query) use ($teamId) {
                $query->where('team_home_id', $teamId)
                    ->orWhere('team_away_id', $teamId);
            })
            ->exists();

        if ($teamExists) {
            $event->update([
                'winner_team_id' => $teamId,
                'winner_declared_at' => now(),
            ]);
        }
    }
}
