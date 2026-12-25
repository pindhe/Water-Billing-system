@extends('layouts.app')

@section('title', 'Bill Details')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Bill #{{ $bill->id }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Consumer:</strong> {{ $bill->consumer->name }}</p>
            <p><strong>Amount:</strong> ${{ number_format($bill->amount, 2) }}</p>
            <p><strong>Due Date:</strong> {{ $bill->due_date }}</p>
            <p><strong>Status:</strong> {{ ucfirst($bill->status) }}</p>

            <a href="{{ route('bills.pdf', $bill->id) }}" class="btn btn-success mt-3">Download PDF</a>
            <a href="{{ route('bills.index') }}" class="btn btn-secondary mt-3">Back</a>
        </div>
    </div>
</div>
@endsection
