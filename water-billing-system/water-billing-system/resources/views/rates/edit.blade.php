@extends('layouts.app')

@section('title', 'Edit Rate')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4>Edit Rate</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('rates.update', $rate->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Zone</label>
                    <input type="text" name="zone" class="form-control" value="{{ old('zone', $rate->zone) }}">
                    @error('zone')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Rate per Unit</label>
                    <input type="number" step="0.01" name="rate_per_unit" class="form-control" value="{{ old('rate_per_unit', $rate->rate_per_unit) }}">
                    @error('rate_per_unit')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Effective From</label>
                    <input type="date" name="effective_from" class="form-control" value="{{ old('effective_from', $rate->effective_from) }}">
                    @error('effective_from')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('rates.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
