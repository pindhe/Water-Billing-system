<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Bill;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('bill.consumer')->get();
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $bills = Bill::all();
        return view('payments.create', compact('bills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bill_id' => 'required|exists:bills,id',
            'amount_paid' => 'required|numeric',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string'
        ]);

        Payment::create([
            'bill_id' => $request->bill_id,
            'amount_paid' => $request->amount_paid,
            'payment_date' => $request->payment_date,
            'payment_reference' => 'PAY-' . strtoupper(uniqid()),
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment added successfully.');
    }

    public function edit(string $id)
    {
        $payment = Payment::findOrFail($id);
        $bills = Bill::all();
        return view('payments.edit', compact('payment', 'bills'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'bill_id' => 'required|exists:bills,id',
            'amount_paid' => 'required|numeric',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string'
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update($request->all());

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(string $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }
}
