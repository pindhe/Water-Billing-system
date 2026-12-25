@extends('layouts.app')

@section('title', 'Consumers')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <!-- Header -->
        <div class="card-header d-flex justify-content-between align-items-center text-white"
             style="background: linear-gradient(90deg, #007bff, #17a2b8);">
            <h4 class="mb-0 fw-bold">👥 All Consumers</h4>
            <a href="{{ route('consumers.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ➕ Add New Consumer
            </a>
        </div>

        <!-- Body -->
        <div class="card-body bg-light">
            {{-- ✅ Success Message --}}
            @if(session('success'))
                <div class="alert alert-success fw-semibold shadow-sm">{{ session('success') }}</div>
            @endif

            {{-- 🔍 Search Box --}}
            <form action="{{ route('consumers.index') }}" method="GET" class="mb-3 d-flex align-items-center">
                <input type="text" name="search" class="form-control me-2 shadow-sm"
                       placeholder="Search by name, meter number, or zone..."
                       value="{{ $search ?? '' }}">
                <button class="btn btn-primary shadow-sm fw-semibold px-4">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>

            {{-- 📋 Consumers Table --}}
            @if($consumers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center bg-white rounded-3 shadow-sm">
                        <thead style="background-color: #007bff; color: #fff;">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Meter Number</th>
                                <th>Zone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($consumers as $consumer)
                                <tr>
                                    <td class="fw-semibold">{{ $consumer->id }}</td>
                                    <td>{{ $consumer->name }}</td>
                                    <td class="fw-semibold text-primary">{{ $consumer->meter_number }}</td>
                                    <td>{{ $consumer->zone }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('consumers.edit', $consumer->id) }}" 
                                               class="btn btn-warning btn-sm text-dark shadow-sm">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <form action="{{ route('consumers.destroy', $consumer->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                    class="btn btn-danger btn-sm shadow-sm"
                                                    onclick="return confirm('Are you sure you want to delete this consumer?')">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $consumers->links() }}
                </div>
            @else
                <p class="text-muted text-center fw-semibold my-4">No consumers found. Add one using the button above.</p>
            @endif
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom Styling -->
<style>
    .table th, .table td {
        vertical-align: middle !important;
    }

    .card {
        border-radius: 1rem !important;
    }

    .btn {
        transition: all 0.25s ease-in-out;
    }

    .btn:hover {
        transform: scale(1.05);
    }

    .alert-success {
        background-color: #28a745 !important;
        color: #fff !important;
        border: none;
    }

    input.form-control {
        border-radius: 0.6rem !important;
    }

    .table thead th {
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endsection
