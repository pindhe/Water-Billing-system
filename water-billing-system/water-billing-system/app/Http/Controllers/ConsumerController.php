<?php

namespace App\Http\Controllers;

use App\Models\Consumer;
use Illuminate\Http\Request;

class ConsumerController extends Controller
{
    // ✅ Index with Search Functionality
    public function index(Request $request)
    {
        $search = $request->input('search');

        $consumers = Consumer::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('meter_number', 'like', "%{$search}%")
                      ->orWhere('zone', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('consumers.index', compact('consumers', 'search'));
    }

    // ✅ Create form
    public function create()
    {
        return view('consumers.create');
    }

    // ✅ Store new consumer
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'meter_number' => 'required|unique:consumers',
            'zone' => 'required',
        ]);

        Consumer::create($request->all());
        return redirect()->route('consumers.index')->with('success', 'Consumer added successfully.');
    }

    // ✅ Edit consumer
    public function edit(Consumer $consumer)
    {
        return view('consumers.edit', compact('consumer'));
    }

    // ✅ Update consumer
    public function update(Request $request, Consumer $consumer)
    {
        $request->validate([
            'name' => 'required',
            'meter_number' => 'required|unique:consumers,meter_number,' . $consumer->id,
            'zone' => 'required',
        ]);

        $consumer->update($request->all());
        return redirect()->route('consumers.index')->with('success', 'Consumer updated successfully.');
    }

    // ✅ Delete consumer
    public function destroy(Consumer $consumer)
    {
        $consumer->delete();
        return redirect()->route('consumers.index')->with('success', 'Consumer deleted successfully.');
    }
}
