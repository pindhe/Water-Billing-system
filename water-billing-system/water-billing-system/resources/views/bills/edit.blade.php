@extends('layouts.app')

@section('title', 'Edit Bill')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Edit Bill #{{ $bill->id }}</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bills.update', $bill->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Consumer</label>
                    <select name="consumer_id" class="form-control" required>
                        <option value="">Select Consumer</option>
                        @foreach($consumers as $consumer)
                            <option value="{{ $consumer->id }}" {{ $bill->consumer_id == $consumer->id ? 'selected' : '' }}>{{ $consumer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount</label>
                    <input type="number" name="amount" class="form-control" step="0.01" value="{{ $bill->amount }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ $bill->due_date }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="unpaid" {{ $bill->status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid" {{ $bill->status == 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Update Bill</button>
                <a href="{{ route('bills.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
