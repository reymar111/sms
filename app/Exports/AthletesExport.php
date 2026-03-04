<?php

namespace App\Exports;

use App\Models\AthleteProfile;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AthletesExport implements FromCollection, WithHeadings
{
    private $sportId;
    private $status;

    public function __construct($sportId = null, $status = null)
    {
        $this->sportId = $sportId;
        $this->status = $status;
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Department', 'Year Level', 'Sport', 'Team', 'Status'];
    }

    public function collection(): Collection
    {
        $query = AthleteProfile::with(['user', 'sport', 'user.teams']);

        if ($this->sportId) {
            $query->where('sport_id', $this->sportId);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        $athletes = $query->get();

        return $athletes->map(function ($athlete) {
            $team = $athlete->user->teams()->first();

            return [
                $athlete->user->name,
                $athlete->user->email,
                $athlete->department,
                $athlete->year_level,
                $athlete->sport?->name ?? '—',
                $team?->name ?? '—',
                $athlete->status,
            ];
        });
    }
}
