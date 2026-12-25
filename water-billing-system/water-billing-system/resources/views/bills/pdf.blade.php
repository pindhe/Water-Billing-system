<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bill #{{ $bill->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { margin-bottom: 10px; }
        .details strong { display: inline-block; width: 120px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Water Billing System</h2>
        <h4>Bill ID #{{ $bill->id }}</h4>
    </div>

    <div class="details">
        <p><strong>Consumer:</strong> {{ $bill->consumer->name }}</p>
        <p><strong>Amount:</strong> ${{ number_format($bill->amount, 2) }}</p>
        <p><strong>Due Date:</strong> {{ $bill->due_date }}</p>
        <p><strong>Status:</strong> {{ ucfirst($bill->status) }}</p>
    </div>
</body>
</html>
