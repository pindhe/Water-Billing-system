@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <!-- Header -->
        <div class="card-header d-flex justify-content-between align-items-center text-white"
             style="background: linear-gradient(90deg, #007bff, #17a2b8);">
            <h4 class="mb-0 fw-bold">💳 Payments List</h4>
            <a href="{{ route('payments.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ➕ Add Payment
            </a>
        </div>

        <!-- Body -->
        <div class="card-body bg-light">
            {{-- ✅ Success Message --}}
            @if(session('success'))
                <div class="alert alert-success fw-semibold shadow-sm">{{ session('success') }}</div>
            @endif

            {{-- 📋 Payments Table --}}
            @if($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center bg-white rounded-3 shadow-sm">
                        <thead style="background-color: #007bff; color: #fff;">
                            <tr>
                                <th>#</th>
                                <th>Consumer</th>
                                <th>Amount Paid</th>
                                <th>Payment Date</th>
                                <th>Method</th>
                                <th>Reference</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <td class="fw-semibold">{{ $payment->id }}</td>
                                    <td>{{ $payment->bill->consumer->name ?? 'N/A' }}</td>
                                    <td class="fw-semibold text-primary">${{ number_format($payment->amount_paid, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</td>
                                    <td>{{ $payment->payment_method }}</td>
                                    <td>{{ $payment->payment_reference }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('payments.edit', $payment->id) }}" 
                                               class="btn btn-warning btn-sm text-dark shadow-sm">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Delete this payment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center fw-semibold my-4">No payments found. Add one using the button above.</p>
            @endif
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom Styling -->
<style>
    .table th, .table td {
        vertical-align: middle !important;
    }

    .card {
        border-radius: 1rem !important;
    }

    .btn {
        transition: all 0.25s ease-in-out;
    }

    .btn:hover {
        transform: scale(1.05);
    }

    .alert-success {
        background-color: #28a745 !important;
        color: #fff !important;
        border: none;
    }

    .table thead th {
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table tbody tr:hover {
        background-color: #f1f9ff !important;
        transition: background-color 0.3s ease;
    }
</style>
@endsection
