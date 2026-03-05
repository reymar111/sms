<?php

namespace App\Exports;

use App\Models\Athlete;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AthletesExport implements FromCollection, WithHeadings
{
    public function headings(): array
    {
        return ['Name', 'Department', 'Program', 'Year Level', 'Sports', 'Teams'];
    }

    public function collection(): Collection
    {
        $athletes = Athlete::with(['program.department', 'sports', 'teams'])->get();

        return $athletes->map(function ($athlete) {
            $sportsNames = $athlete->sports->pluck('name')->join(', ') ?: '—';
            $teamsNames = $athlete->teams->pluck('name')->join(', ') ?: '—';

            return [
                $athlete->name,
                $athlete->program?->department?->name ?? '—',
                $athlete->program?->name ?? '—',
                $athlete->year_level,
                $sportsNames,
                $teamsNames,
            ];
        });
    }
}
