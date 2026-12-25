@extends('layouts.app')

@section('title', 'Add Rate')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4>Add New Rate</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('rates.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Zone</label>
                    <input type="text" name="zone" class="form-control" value="{{ old('zone') }}">
                    @error('zone')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Rate per Unit</label>
                    <input type="number" step="0.01" name="rate_per_unit" class="form-control" value="{{ old('rate_per_unit') }}">
                    @error('rate_per_unit')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Effective From</label>
                    <input type="date" name="effective_from" class="form-control" value="{{ old('effective_from') }}">
                    @error('effective_from')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('rates.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
