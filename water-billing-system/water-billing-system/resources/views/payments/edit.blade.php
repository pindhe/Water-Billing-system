@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Payment</h2>

    <a href="{{ route('payments.index') }}" class="btn btn-secondary mb-3">← Back</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('payments.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="bill_id" class="form-label">Select Bill</label>
            <select name="bill_id" id="bill_id" class="form-control" required>
                @foreach($bills as $bill)
                    <option value="{{ $bill->id }}" {{ $bill->id == $payment->bill_id ? 'selected' : '' }}>
                        Bill #{{ $bill->id }} - Consumer: {{ $bill->consumer->name ?? 'N/A' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="amount_paid" class="form-label">Amount Paid</label>
            <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control" value="{{ $payment->amount_paid }}" required>
        </div>

        <div class="mb-3">
            <label for="payment_date" class="form-label">Payment Date</label>
            <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ $payment->payment_date }}" required>
        </div>

        <div class="mb-3">
            <label for="payment_method" class="form-label">Payment Method</label>
            <select name="payment_method" id="payment_method" class="form-control">
                <option value="">-- Select Method --</option>
                <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="mobile_money" {{ $payment->payment_method == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                <option value="bank_transfer" {{ $payment->payment_method == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Payment</button>
    </form>
</div>
@endsection
