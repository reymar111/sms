<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMatchResultRequest;
use App\Models\Game;
use App\Models\GameMatch;
use App\Models\MatchResult;
use App\Models\User;
use App\Services\BracketService;
use App\Services\DoubleEliminationService;
use App\Services\LeaderboardService;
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
                'bracket' => $match->bracket,
                'match_number' => $match->match_number,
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

        // Auto-compute winner_team_id (no draws in elimination)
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

        // Reload result relationship
        $match->load('result');

        // Recalculate standings
        (new StandingsService())->recalculate($match->game);

        // Determine bracket service to use based on sport format
        $sport = $match->game->sport()->first();
        $isSingleElim = $sport && $sport->format === 'single_elimination';
        $bracketService = $isSingleElim ? new BracketService() : new DoubleEliminationService();

        // Advance winner through the appropriate bracket
        $bracketService->advanceWinner($match);

        // Reload game to check if tournament is complete
        $match->game->refresh();

        // Record leaderboard placements if tournament is complete
        if ($bracketService->isTournamentComplete($match->game)) {
            (new LeaderboardService())->recordPlacements($match->game);
        }

        // Notify coaches of score
        $coachIds = collect([$match->homeTeam?->coach_id, $match->awayTeam?->coach_id])
            ->filter()
            ->unique();
        $coaches = \App\Models\User::whereIn('id', $coachIds)->get();
        if ($coaches->count() > 0) {
            Notification::send($coaches, new ScorePostedNotification($match));
        }

        return redirect()->route('admin.games.show', $match->game_id)
            ->with('success', 'Match score recorded successfully.');
    }
}
