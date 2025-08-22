<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Prize;
use App\Models\Winner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\WinnersExport;
use Maatwebsite\Excel\Facades\Excel;

class LuckyDrawController extends Controller
{
    public function index()
    {
        $prizes = Prize::with('winners')->get()->filter(function ($prize) {
            return $prize->available_quantity > 0;
        });

        $winners = Winner::with('participant', 'prize')->latest('drawn_at')->get();
        $totalParticipants = Participant::count();
        $remainingParticipants = Participant::where('is_winner', false)->count();

        return view('dashboard', compact('prizes', 'winners', 'totalParticipants', 'remainingParticipants'));
    }

    public function getRandomParticipant()
    {
        $participant = Participant::where('is_winner', false)
            ->inRandomOrder()
            ->select('nip', 'name', 'department', 'position')
            ->first();

        return response()->json($participant);
    }

    public function draw(Request $request)
    {
        $request->validate(['prize_id' => 'required|exists:prizes,id']);

        $prize = Prize::find($request->prize_id);

        if ($prize->available_quantity <= 0) {
            return response()->json(['error' => 'This prize is already fully claimed.'], 422);
        }

        $winnerParticipant = Participant::where('is_winner', false)->inRandomOrder()->first();

        if (!$winnerParticipant) {
            return response()->json(['error' => 'No eligible participants left.'], 422);
        }

        DB::beginTransaction();
        try {
            $winner = Winner::create([
                'participant_id' => $winnerParticipant->id,
                'prize_id' => $prize->id,
            ]);

            $winnerParticipant->is_winner = true;
            $winnerParticipant->save();

            DB::commit();

            return response()->json($winner->load('participant', 'prize'));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred during the draw. Please try again.'], 500);
        }
    }

    public function resetWinner(Winner $winner)
    {
        DB::beginTransaction();
        try {
            $participant = $winner->participant;
            $participant->is_winner = false;
            $participant->save();

            $winner->delete();
            DB::commit();

            return response()->json(['success' => 'Winner has been reset.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to reset winner.'], 500);
        }
    }

    public function resetAll()
    {
        DB::beginTransaction();
        try {
            Winner::query()->delete();
            Participant::query()->update(['is_winner' => false]);
            DB::commit();

            return redirect()->route('dashboard')->with('success', 'All winners have been reset.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('dashboard')->with('error', 'Failed to reset all winners.');
        }
    }

    /**
     * Handle request to export winners list to an Excel file.
     */
    public function exportWinners()
    {
        // Define the filename for the downloaded file
        $fileName = 'lucky_draw_winners_' . now()->format('Ymd_His') . '.xlsx';

        // Trigger the download using the WinnersExport class
        return Excel::download(new WinnersExport, $fileName);
    }
}
