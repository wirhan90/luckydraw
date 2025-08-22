<?php

namespace App\Imports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ParticipantsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Participant([
            'nip'        => $row['nip'],
            'name'       => $row['name'],
            'phone'      => $row['phone'],
            'department' => $row['department'],
            'branch'     => $row['branch'],
            'position'   => $row['position'],
        ]);
    }

    public function rules(): array
    {
        return [
            'nip' => 'required|unique:participants,nip',
            '*.nip' => 'required|unique:participants,nip',
        ];
    }
}
