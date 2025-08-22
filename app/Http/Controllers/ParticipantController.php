<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ParticipantsImport;
use App\Exports\ParticipantsExport;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::latest()->paginate(10);
        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:255|unique:participants,nip',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:participants,phone',
            'department' => 'required|string|max:255',
            'branch' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        Participant::create($request->all());

        return redirect()->route('participants.index')->with('success', 'Participant created successfully.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $request->validate([
            'nip' => 'required|string|max:255|unique:participants,nip,' . $participant->id,
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:participants,phone,' . $participant->id,
            'department' => 'required|string|max:255',
            'branch' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        $participant->update($request->all());

        return redirect()->route('participants.index')->with('success', 'Participant updated successfully.');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();
        return redirect()->route('participants.index')->with('success', 'Participant deleted successfully.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new ParticipantsImport, $request->file('file'));
            return redirect()->route('participants.index')->with('success', 'Participants imported successfully.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = 'Row ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return redirect()->route('participants.index')->with('error', 'Import failed: ' . implode(' | ', $errorMessages));
        }
    }

    public function export()
    {
        return Excel::download(new ParticipantsExport, 'participants.xlsx');
    }
}
