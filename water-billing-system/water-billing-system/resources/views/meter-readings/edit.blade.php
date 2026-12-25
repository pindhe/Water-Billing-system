@extends('layouts.app')

@section('title', 'Edit Meter Reading')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4>Edit Meter Reading</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('meter-readings.update', $reading->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Consumer</label>
                    <select name="consumer_id" class="form-control">
                        @foreach($consumers as $consumer)
                            <option value="{{ $consumer->id }}" {{ $reading->consumer_id == $consumer->id ? 'selected' : '' }}>{{ $consumer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Previous Reading</label>
                    <input type="number" name="previous_reading" class="form-control" value="{{ $reading->previous_reading }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Reading</label>
                    <input type="number" name="current_reading" class="form-control" value="{{ $reading->current_reading }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Reading Date</label>
                    <input type="date" name="reading_date" class="form-control" value="{{ $reading->reading_date }}">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('meter-readings.index') }}" class="btn btn-secondary">Cancel</a>

                    <form action="{{ route('meter-readings.destroy', $reading->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
