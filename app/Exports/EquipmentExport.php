<?php

namespace App\Exports;

use App\Models\Equipment;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EquipmentExport implements FromCollection, WithHeadings
{
    private $condition;

    public function __construct($condition = null)
    {
        $this->condition = $condition;
    }

    public function headings(): array
    {
        return ['Name', 'Sport', 'Quantity', 'Condition', 'Description'];
    }

    public function collection(): Collection
    {
        $query = Equipment::with('sport');

        if ($this->condition) {
            $query->where('condition', $this->condition);
        }

        $equipment = $query->get();

        return $equipment->map(function ($item) {
            return [
                $item->name,
                $item->sport?->name ?? 'General',
                $item->quantity,
                ucfirst($item->condition),
                $item->description ?? '—',
            ];
        });
    }
}
