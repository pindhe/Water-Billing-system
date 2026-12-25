@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Add New Distribution</h3>

    <form action="{{ route('distributions.store') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">Zone</label>
            <input type="text" name="zone" class="form-control" value="{{ old('zone') }}">
            @error('zone') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Distribution Date</label>
            <input type="date" name="distribution_date" class="form-control" value="{{ old('distribution_date') }}">
            @error('distribution_date') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Consumer Count</label>
            <input type="number" name="consumer_count" class="form-control" value="{{ old('consumer_count') }}">
            @error('consumer_count') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Select Status</option>
                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Distribution Method</label>
            <input type="text" name="distribution_method" class="form-control" value="{{ old('distribution_method') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Total Water Distributed (m³)</label>
            <input type="number" name="total_water_distributed" class="form-control" value="{{ old('total_water_distributed') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('distributions.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
