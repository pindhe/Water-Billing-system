@extends('layouts.app')

@section('title', 'Add Meter Reading')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Add Meter Reading</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('meter-readings.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Consumer</label>
                    <select name="consumer_id" class="form-control">
                        @foreach($consumers as $consumer)
                            <option value="{{ $consumer->id }}">{{ $consumer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Previous Reading</label>
                    <input type="number" name="previous_reading" class="form-control" placeholder="Enter previous reading">
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Reading</label>
                    <input type="number" name="current_reading" class="form-control" placeholder="Enter current reading">
                </div>

                <div class="mb-3">
                    <label class="form-label">Reading Date</label>
                    <input type="date" name="reading_date" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Save</button>
                <a href="{{ route('meter-readings.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
