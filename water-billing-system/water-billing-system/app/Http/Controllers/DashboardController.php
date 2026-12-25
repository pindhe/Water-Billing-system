<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consumer;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\MeterReading;

class DashboardController extends Controller
{
    public function index()
    {
        // Tirada guud ee macluumaadka
        $totalConsumers = Consumer::count();
        $totalBills = Bill::count();
        $totalPayments = Payment::sum('amount_paid'); // ✅ sax
        $totalReadings = MeterReading::count();

        // Chart data (SQLite compatible)
        $monthlyPayments = Payment::selectRaw("strftime('%m', created_at) as month, SUM(amount_paid) as total")
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // U dir view-ka dashboard/index.blade.php
        return view('dashboard.index', compact(
            'totalConsumers',
            'totalBills',
            'totalPayments',
            'totalReadings',
            'monthlyPayments'
        ));
    }
}
