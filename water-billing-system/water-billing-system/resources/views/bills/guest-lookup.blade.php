@extends('layouts.app')

@section('title', 'Check Your Bill')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Check Your Water Bill</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('bills.guest.result') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="bill_id" class="form-label">Bill ID</label>
                    <input type="number" name="bill_id" id="bill_id" class="form-control" placeholder="Enter your Bill ID" required>
                    @error('bill_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-success">Check Bill</button>
            </form>
        </div>
    </div>
</div>
@endsection
