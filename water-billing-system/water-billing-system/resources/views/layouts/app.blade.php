<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Water Billing System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 250px;
            background-color: #04498dff;
            min-height: 100vh;
            transition: all 0.3s;
        }
        .sidebar h3 {
            color: #fff;
            text-align: center;
            padding: 20px 0;
            font-weight: bold;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 15px 20px;
            transition: all 0.3s;
        }
        .sidebar a i {
            margin-right: 10px;
        }
        .sidebar a:hover {
            background-color: #000000ff;
            padding-left: 25px;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Water Billing</h3>
        <a href="{{ route('dashboard') }}"><i class="fa fa-tachometer-alt"></i> Dashboard</a>
        <a href="{{ url('/consumers') }}"><i class="fa fa-users"></i> Consumers</a>
        <a href="{{ url('/meter-readings') }}"><i class="fa fa-tachometer-alt"></i> Meter Readings</a>
        <a href="{{ url('/bills') }}"><i class="fa fa-file-invoice"></i> Bills</a>
        <a href="{{ url('/payments') }}"><i class="fa fa-credit-card"></i> Payments</a>
        <a href="{{ url('/rates') }}"><i class="fa fa-dollar-sign"></i> Rates</a>
        <a href="{{ url('/distributions') }}"><i class="fa fa-water"></i> Distributions</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">@yield('title')</span>
            </div>
        </nav>

        <!-- Dashboard Content -->
        @yield('content')
    </div>

</body>
</html>
