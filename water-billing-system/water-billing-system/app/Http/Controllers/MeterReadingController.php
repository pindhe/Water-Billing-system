<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MeterReading;
use App\Models\Consumer;

class MeterReadingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $readings = MeterReading::with('consumer')->get();
        return view('meter-readings.index', compact('readings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $consumers = Consumer::all();
        return view('meter-readings.create', compact('consumers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'consumer_id' => 'required|exists:consumers,id',
            'previous_reading' => 'required|integer',
            'current_reading' => 'required|integer',
            'reading_date' => 'required|date',
        ]);

        MeterReading::create($request->all());

        return redirect()->route('meter-readings.index')
                         ->with('success', 'Meter reading added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reading = MeterReading::findOrFail($id);
        $consumers = Consumer::all();
        return view('meter-readings.edit', compact('reading', 'consumers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'consumer_id' => 'required|exists:consumers,id',
            'reading' => 'required|integer',
            'date' => 'required|date',
        ]);

        $reading = MeterReading::findOrFail($id);
        $reading->update($request->all());

        return redirect()->route('meter-readings.index')
                         ->with('success', 'Meter reading updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reading = MeterReading::findOrFail($id);
        $reading->delete();

        return redirect()->route('meter-readings.index')
                         ->with('success', 'Meter reading deleted successfully.');
    }
}
