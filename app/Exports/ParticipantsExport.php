<?php

namespace App\Exports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ParticipantsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Participant::all();
    }

    public function headings(): array
    {
        return [
            'NIP',
            'Name',
            'Phone',
            'Department',
            'Branch',
            'Position',
        ];
    }

    public function map($participant): array
    {
        return [
            $participant->nip,
            $participant->name,
            $participant->phone,
            $participant->department,
            $participant->branch,
            $participant->position,
        ];
    }
}
