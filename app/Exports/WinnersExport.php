<?php

namespace App\Exports;

use App\Models\Winner;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WinnersExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Eager load relationships to prevent N+1 query issues
        return Winner::with(['participant', 'prize'])->latest('drawn_at')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'NIP',
            'Name',
            'Phone',
            'Department',
            'Branch',
            'Position',
            'Prize Won',
            'Drawn At',
        ];
    }

    /**
     * @param Winner $winner
     * @return array
     */
    public function map($winner): array
    {
        return [
            $winner->participant->nip,
            $winner->participant->name,
            $winner->participant->phone,
            $winner->participant->department,
            $winner->participant->branch,
            $winner->participant->position,
            $winner->prize->name,
            $winner->drawn_at->format('d M Y, H:i:s'),
        ];
    }
}
