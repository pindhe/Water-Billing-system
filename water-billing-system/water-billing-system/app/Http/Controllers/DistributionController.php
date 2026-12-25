<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribution;

class DistributionController extends Controller
{
    public function index()
    {
        $distributions = Distribution::all();
        return view('distributions.index', compact('distributions'));
    }

    public function create()
    {
        return view('distributions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'zone' => 'required|string',
            'distribution_date' => 'required|date',
            'consumer_count' => 'required|integer|min:1',
            'status' => 'required|string',
            'distribution_method' => 'nullable|string',
            'total_water_distributed' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        Distribution::create($request->all());

        return redirect()->route('distributions.index')->with('success', 'Distribution created successfully.');
    }

    public function edit($id)
    {
        $distribution = Distribution::findOrFail($id);
        return view('distributions.edit', compact('distribution'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'zone' => 'required|string',
            'distribution_date' => 'required|date',
            'consumer_count' => 'required|integer|min:1',
            'status' => 'required|string',
            'distribution_method' => 'nullable|string',
            'total_water_distributed' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $distribution = Distribution::findOrFail($id);
        $distribution->update($request->all());

        return redirect()->route('distributions.index')->with('success', 'Distribution updated successfully.');
    }

    public function destroy($id)
    {
        $distribution = Distribution::findOrFail($id);
        $distribution->delete();

        return redirect()->route('distributions.index')->with('success', 'Distribution deleted successfully.');
    }
}
