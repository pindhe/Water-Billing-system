@extends('layouts.app')

@section('title', 'Bill Result')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Bill Details for ID #{{ $bill->id }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Consumer:</strong> {{ $bill->consumer->name }}</p>
            <p><strong>Amount:</strong> ${{ number_format($bill->amount, 2) }}</p>
            <p><strong>Due Date:</strong> {{ $bill->due_date }}</p>
            <p><strong>Status:</strong> 
                <span class="badge {{ $bill->status == 'paid' ? 'bg-success' : 'bg-danger' }}">
                    {{ ucfirst($bill->status) }}
                </span>
            </p>

            <a href="{{ route('bills.pdf', $bill->id) }}" target="_blank" class="btn btn-primary mt-3">
                🖨️ Print / Download PDF
            </a>
            <a href="{{ route('bills.guest') }}" class="btn btn-secondary mt-3">Check Another Bill</a>
        </div>
    </div>
</div>
@endsection
