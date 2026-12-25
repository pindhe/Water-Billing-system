<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rate;

class RateController extends Controller
{
    public function index()
    {
        $rates = Rate::all();
        return view('rates.index', compact('rates'));
    }

    public function create()
    {
        return view('rates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'zone' => 'required|string',
            'rate_per_unit' => 'required|numeric',
            'effective_from' => 'required|date',
        ]);

        Rate::create($request->all());
        return redirect()->route('rates.index')->with('success', 'Rate created successfully.');
    }

    public function edit(string $id)
    {
        $rate = Rate::findOrFail($id);
        return view('rates.edit', compact('rate'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'zone' => 'required|string',
            'rate_per_unit' => 'required|numeric',
            'effective_from' => 'required|date',
        ]);

        $rate = Rate::findOrFail($id);
        $rate->update($request->all());

        return redirect()->route('rates.index')->with('success', 'Rate updated successfully.');
    }

    public function destroy(string $id)
    {
        $rate = Rate::findOrFail($id);
        $rate->delete();

        return redirect()->route('rates.index')->with('success', 'Rate deleted successfully.');
    }
}
