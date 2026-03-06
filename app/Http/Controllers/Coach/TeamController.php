<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TeamController extends Controller
{
    public function index(Request $request): Response
    {
        $coach = $request->user();
        $team = Team::with(['sport', 'athletes' => function ($q) {
            $q->select('athletes.id', 'athletes.name', 'athletes.photo', 'athletes.year_level', 'athletes.program_id')
                ->with('program:id,name');
        }])
            ->where('coach_id', $coach->id)
            ->first();

        return Inertia::render('Coach/Team/Index', [
            'team' => $team,
        ]);
    }
}
