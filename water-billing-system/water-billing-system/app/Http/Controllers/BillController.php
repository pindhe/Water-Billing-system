<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Consumer;
use Barryvdh\DomPDF\Facade\Pdf;

class BillController extends Controller
{
    // =======================
    // Admin: List all bills
    // =======================
    public function index()
    {
        $bills = Bill::with('consumer')->latest()->get();
        return view('bills.index', compact('bills'));
    }

    // =======================
    // Admin: Show form to create new bill
    // =======================
    public function create()
    {
        $consumers = Consumer::all();
        return view('bills.create', compact('consumers'));
    }

    // =======================
    // Admin: Store new bill
    // =======================
    public function store(Request $request)
    {
        $request->validate([
            'consumer_id' => 'required|exists:consumers,id',
            'amount' => 'required|numeric',
            'due_date' => 'required|date',
            'status' => 'required|in:paid,unpaid',
        ]);

        Bill::create($request->all());
        return redirect()->route('bills.index')->with('success', 'Bill created successfully.');
    }

    // =======================
    // Admin: Show single bill
    // =======================
    public function show($id)
    {
        $bill = Bill::with('consumer')->findOrFail($id);
        return view('bills.show', compact('bill'));
    }

    // =======================
    // Admin: Edit / Update / Delete
    // =======================
    public function edit($id)
    {
        $bill = Bill::findOrFail($id);
        $consumers = Consumer::all();
        return view('bills.edit', compact('bill', 'consumers'));
    }

    public function update(Request $request, $id)
    {
        $bill = Bill::findOrFail($id);
        $request->validate([
            'consumer_id' => 'required|exists:consumers,id',
            'amount' => 'required|numeric',
            'due_date' => 'required|date',
            'status' => 'required|in:paid,unpaid',
        ]);
        $bill->update($request->all());
        return redirect()->route('bills.index')->with('success', 'Bill updated successfully.');
    }

    public function destroy($id)
    {
        $bill = Bill::findOrFail($id);
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Bill deleted successfully.');
    }

    // =======================
    // Admin & Consumer: PDF
    // =======================
    public function printPdf($id)
    {
        $bill = Bill::with('consumer')->findOrFail($id);
        $pdf = Pdf::loadView('bills.pdf', compact('bill'));
        return $pdf->download('bill_'.$bill->id.'.pdf');
    }

    // =======================
    // Guest: Show bill lookup form
    // =======================
    public function guestLookup()
    {
        return view('bills.guest-lookup'); 
    }

    // =======================
    // Guest: Process bill lookup
    // =======================
    public function guestLookupResult(Request $request)
    {
        $request->validate([
            'bill_id' => 'required|exists:bills,id',
        ]);

        $bill = Bill::with('consumer')->findOrFail($request->bill_id);
        return view('bills.guest-result', compact('bill'));
    }
}
