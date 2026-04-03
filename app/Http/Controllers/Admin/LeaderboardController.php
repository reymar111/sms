<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Services\LeaderboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeaderboardController extends Controller
{
    public function index(Request $request): Response
    {
        $schoolYearId = $request->school_year_id;
        $eventType = $request->event_type;

        if (!$schoolYearId) {
            $activeSchoolYear = SchoolYear::getActive();
            $schoolYearId = $activeSchoolYear?->id;
        }

        $leaderboard = (new LeaderboardService())->getLeaderboard($schoolYearId, $eventType ?: null);

        return Inertia::render('Admin/Leaderboard/Index', [
            'leaderboard' => $leaderboard,
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'sports' => Sport::all(),
            'filters' => [
                'school_year_id' => $schoolYearId,
                'event_type' => $eventType,
            ],
        ]);
    }
}
