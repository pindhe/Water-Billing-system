@extends('layouts.app')

@section('title', 'Bills')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <!-- Header -->
        <div class="card-header d-flex justify-content-between align-items-center text-white"
             style="background: linear-gradient(90deg, #007bff, #17a2b8);">
            <h4 class="mb-0 fw-bold">💵 All Bills</h4>
            <a href="{{ route('bills.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ➕ Add New Bill
            </a>
        </div>

        <!-- Body -->
        <div class="card-body bg-light">
            {{-- ✅ Success Message --}}
            @if(session('success'))
                <div class="alert alert-success fw-semibold shadow-sm">{{ session('success') }}</div>
            @endif

            {{-- 📋 Bills Table --}}
            @if($bills->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center bg-white rounded-3 shadow-sm">
                        <thead style="background-color: #007bff; color: #fff;">
                            <tr>
                                <th>ID</th>
                                <th>Consumer</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bills as $bill)
                                <tr>
                                    <td class="fw-semibold">{{ $bill->id }}</td>
                                    <td>{{ $bill->consumer->name }}</td>
                                    <td class="fw-semibold text-primary">${{ number_format($bill->amount, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($bill->due_date)->format('Y-m-d') }}</td>
                                    <td>
                                        <span class="badge {{ $bill->status == 'paid' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($bill->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('bills.show', $bill->id) }}" 
                                               class="btn btn-info btn-sm shadow-sm">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            <a href="{{ route('bills.edit', $bill->id) }}" 
                                               class="btn btn-warning btn-sm text-dark shadow-sm">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <form action="{{ route('bills.destroy', $bill->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Are you sure?');">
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
                <p class="text-muted text-center fw-semibold my-4">No bills found. Add one using the button above.</p>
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
