@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Distribution</h3>

    <form action="{{ route('distributions.update', $distribution->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Zone</label>
            <input type="text" name="zone" class="form-control" value="{{ old('zone', $distribution->zone) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Distribution Date</label>
            <input type="date" name="distribution_date" class="form-control" value="{{ old('distribution_date', $distribution->distribution_date) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Consumer Count</label>
            <input type="number" name="consumer_count" class="form-control" value="{{ old('consumer_count', $distribution->consumer_count) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="Active" {{ $distribution->status == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ $distribution->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Distribution Method</label>
            <input type="text" name="distribution_method" class="form-control" value="{{ old('distribution_method', $distribution->distribution_method) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Total Water Distributed (m³)</label>
            <input type="number" name="total_water_distributed" class="form-control" value="{{ old('total_water_distributed', $distribution->total_water_distributed) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control">{{ old('notes', $distribution->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('distributions.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
