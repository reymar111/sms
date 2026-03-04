<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AthleteProfile;
use App\Models\Equipment;
use App\Models\Event;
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
        $query = AthleteProfile::with(['user', 'sport']);

        if ($request->filled('sport_id')) {
            $query->where('sport_id', $request->integer('sport_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $athletes = $query->paginate(20);
        $sports = Sport::all();
        $events = Event::where('status', 'completed')->get();
        $equipment = Equipment::with('sport')->get();

        return Inertia::render('Admin/Reports/Index', [
            'athletes' => $athletes,
            'sports' => $sports,
            'events' => $events,
            'equipment' => $equipment,
            'filters' => [
                'sport_id' => $request->string('sport_id'),
                'status' => $request->string('status'),
            ],
        ]);
    }

    public function exportAthletesPDF(Request $request): Response
    {
        $query = AthleteProfile::with(['user', 'sport']);

        if ($request->filled('sport_id')) {
            $query->where('sport_id', $request->integer('sport_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $athletes = $query->get();
        $generatedAt = now()->format('Y-m-d H:i:s');

        $pdf = Pdf::loadView('reports.athletes', compact('athletes', 'generatedAt'));
        return $pdf->download('athletes_report.pdf');
    }

    public function exportAthletesExcel(Request $request)
    {
        return Excel::download(
            new AthletesExport(
                $request->integer('sport_id'),
                $request->string('status')
            ),
            'athletes_report.xlsx'
        );
    }

    public function resultsReport(Request $request)
    {
        $eventId = $request->integer('event_id');
        $event = Event::find($eventId);

        if (!$event) {
            $event = Event::where('status', 'completed')->first();
        }

        $games = $event ? $event->games()->with(['homeTeam', 'awayTeam', 'result'])->get() : collect();
        $sports = Sport::all();
        $events = Event::where('status', 'completed')->get();
        $athletes = AthleteProfile::with(['user', 'sport'])->get();
        $equipment = Equipment::with('sport')->get();

        return Inertia::render('Admin/Reports/Index', [
            'athletes' => $athletes,
            'sports' => $sports,
            'events' => $events,
            'equipment' => $equipment,
            'selectedEvent' => $event,
            'games' => $games,
            'filters' => [
                'event_id' => $eventId,
            ],
        ]);
    }

    public function exportResultsPDF(Request $request, Event $event): Response
    {
        $games = $event->games()->with(['homeTeam', 'awayTeam', 'result'])->get();
        $generatedAt = now()->format('Y-m-d H:i:s');

        $pdf = Pdf::loadView('reports.results', compact('event', 'games', 'generatedAt'));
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
        $events = Event::where('status', 'completed')->get();
        $athletes = AthleteProfile::with(['user', 'sport'])->paginate(20);

        return Inertia::render('Admin/Reports/Index', [
            'athletes' => $athletes,
            'sports' => $sports,
            'events' => $events,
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
