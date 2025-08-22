<?php

namespace App\Http\Controllers;

use App\Models\Prize;
use Illuminate\Http\Request;

class PrizeController extends Controller
{
    public function index()
    {
        $prizes = Prize::latest()->paginate(10);
        return view('prizes.index', compact('prizes'));
    }

    public function create()
    {
        return view('prizes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        Prize::create($request->all());

        return redirect()->route('prizes.index')->with('success', 'Prize created successfully.');
    }

    public function edit(Prize $prize)
    {
        return view('prizes.edit', compact('prize'));
    }

    public function update(Request $request, Prize $prize)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        $prize->update($request->all());

        return redirect()->route('prizes.index')->with('success', 'Prize updated successfully.');
    }

    public function destroy(Prize $prize)
    {
        $prize->delete();
        return redirect()->route('prizes.index')->with('success', 'Prize deleted successfully.');
    }
}
