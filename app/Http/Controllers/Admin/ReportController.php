<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\Equipment;
use App\Models\Game;
use App\Models\Sport;
use App\Exports\AthletesExport;
use App\Exports\EquipmentExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function athleteReport(Request $request)
    {
        $athletes = Athlete::with(['program.department', 'sports', 'teams'])->paginate(20);
        $sports = Sport::all();
        $games = Game::all();
        $equipment = Equipment::with('sport')->get();

        return Inertia::render('Admin/Reports/Index', [
            'activeTab' => 'athletes',
            'athletes' => $athletes,
            'sports' => $sports,
            'games' => $games,
            'equipment' => $equipment,
            'filters' => [],
        ]);
    }

    public function exportAthletesPDF(Request $request): Response
    {
        $athletes = Athlete::with(['program.department', 'sports'])->get();
        $generatedAt = now()->format('Y-m-d H:i:s');

        $pdf = Pdf::loadView('reports.athletes', compact('athletes', 'generatedAt'));
        return $pdf->download('athletes_report.pdf');
    }

    public function exportAthletesExcel(Request $request)
    {
        return Excel::download(
            new AthletesExport(),
            'athletes_report.xlsx'
        );
    }

    public function resultsReport(Request $request)
    {
        $gameId = $request->integer('game_id');
        $game = Game::find($gameId);

        if (!$game) {
            $game = Game::first();
        }

        $matches = $game ? $game->matches()->with(['homeTeam', 'awayTeam', 'result'])->get() : collect();
        $sports = Sport::all();
        $games = Game::all();
        $athletes = Athlete::with(['program.department', 'sports'])->paginate(20);
        $equipment = Equipment::with('sport')->get();

        return Inertia::render('Admin/Reports/Index', [
            'activeTab' => 'results',
            'athletes' => $athletes,
            'sports' => $sports,
            'games' => $games,
            'equipment' => $equipment,
            'selectedGame' => $game,
            'matches' => $matches,
            'filters' => [
                'game_id' => $gameId,
            ],
        ]);
    }

    public function exportResultsPDF(Request $request, Game $game): Response
    {
        $matches = $game->matches()->with(['homeTeam', 'awayTeam', 'result'])->get();
        $generatedAt = now()->format('Y-m-d H:i:s');

        $pdf = Pdf::loadView('reports.results', compact('game', 'matches', 'generatedAt'));
        return $pdf->download('results_report.pdf');
    }

    public function equipmentReport(Request $request)
    {
        $query = Equipment::with('sport');

        if ($request->filled('condition')) {
            $query->where('condition', $request->string('condition'));
        }

        $equipment = $query->get();
        $sports = Sport::all();
        $games = Game::all();
        $athletes = Athlete::with(['program.department', 'sports'])->paginate(20);

        return Inertia::render('Admin/Reports/Index', [
            'activeTab' => 'equipment',
            'athletes' => $athletes,
            'sports' => $sports,
            'games' => $games,
            'equipment' => $equipment,
            'filters' => [
                'condition' => $request->string('condition'),
            ],
        ]);
    }

    public function exportEquipmentPDF(Request $request): Response
    {
        $query = Equipment::with('sport');

        if ($request->filled('condition')) {
            $query->where('condition', $request->string('condition'));
        }

        $equipment = $query->get();
        $generatedAt = now()->format('Y-m-d H:i:s');

        $pdf = Pdf::loadView('reports.equipment', compact('equipment', 'generatedAt'));
        return $pdf->download('equipment_report.pdf');
    }

    public function exportEquipmentExcel(Request $request)
    {
        return Excel::download(
            new EquipmentExport($request->string('condition')),
            'equipment_report.xlsx'
        );
    }
}
