@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<header class="d-flex justify-content-between align-items-center p-3 shadow-sm bg-white sticky-top rounded-bottom-3" style="z-index: 1000;">
    <div class="d-flex align-items-center gap-3">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" class="rounded-circle border">
        <h4 class="mb-0 fw-bold text-primary">💧 Water Billing System</h4>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="fw-semibold text-secondary">👋 Welcome, <strong>{{ Auth::user()->name }}</strong></span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger d-flex align-items-center gap-2 px-3 py-2 rounded-3 shadow-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</header>

<div class="container-fluid py-4" style="background-color: #f8fafc; min-height: 100vh;">
    <h2 class="text-primary fw-bold mb-4 mt-2">📊 Dashboard Overview</h2>

    <!-- Summary Cards -->
    <div class="row g-4">
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 text-center p-3" style="background: #007bff; color: #fff;">
                <h5>Consumers</h5>
                <h3>{{ $totalConsumers }}</h3>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 text-center p-3" style="background: #17a2b8; color: #fff;">
                <h5>Bills</h5>
                <h3>{{ $totalBills }}</h3>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 text-center p-3" style="background: #28a745; color: #fff;">
                <h5>Total Payments</h5>
                <h3>${{ number_format($totalPayments, 2) }}</h3>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 rounded-4 text-center p-3" style="background: #6c63ff; color: #fff;">
                <h5>Meter Readings</h5>
                <h3>{{ $totalReadings }}</h3>
            </div>
        </div>
    </div>

    <!-- Monthly Payments Chart -->
    <div class="card shadow-sm border-0 rounded-4 mt-5 p-4">
        <h4 class="fw-bold text-secondary mb-3">📈 Monthly Payments Overview</h4>
        <div style="position: relative; height:300px; width:100%;">
            <canvas id="paymentsChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const monthlyPayments = @json($monthlyPayments);

    const ctx = document.getElementById('paymentsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(monthlyPayments).map(m => 'Month ' + m),
            datasets: [{
                label: 'Total Payments ($)',
                data: Object.values(monthlyPayments),
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { color: '#444' } },
                x: { ticks: { color: '#444' } }
            },
            plugins: { legend: { display: true, labels: { color: '#333' } } }
        }
    });
</script>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Custom Styling -->
<style>
    header { position: sticky; top: 0; }

    @media (max-width: 768px) {
        header h4 { font-size: 1rem; }
        header span { display: none; }
        .btn { font-size: 0.85rem; }
    }

    button.btn-outline-danger:hover {
        background-color: #dc3545;
        color: #fff;
        transition: 0.3s ease-in-out;
    }
</style>
@endsection
