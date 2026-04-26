<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lavazza Laundromat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #dce8f5; font-family: Arial, sans-serif; }
        .navbar-top { background-color: #3a6ea5; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        .navbar-top .brand { color: white; font-size: 1.6rem; font-weight: bold; }
        .navbar-top .address { color: #cce0ff; font-size: 0.85rem; }
        .sidebar { background-color: #b0c8e8; min-height: 100vh; padding: 15px; width: 220px; }
        .sidebar a { display: flex; align-items: center; gap: 8px; padding: 10px 12px; color: #1a3a5c; text-decoration: none; margin-bottom: 6px; border-radius: 6px; font-size: 0.9rem; }
        .sidebar a:hover, .sidebar a.active { background-color: #3a6ea5; color: white; }
        .main-content { flex: 1; padding: 24px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .card-header { background-color: white; border-bottom: 1px solid #e0e0e0; border-radius: 10px 10px 0 0 !important; padding: 16px 20px; }
        .btn-primary { background-color: #3a6ea5; border-color: #3a6ea5; }
        .btn-primary:hover { background-color: #2d5a8e; }
        .table thead { background-color: #b0c8e8; }
    </style>
</head>
<body>

{{-- Top Navbar --}}
<div class="navbar-top">
    <span class="brand">🧺 Lavazza Laundromat</span>
    <span class="address">Jr Lacuesta bldg, Unit 13 sentro, Ma-a, Davao City</span>
</div>

<div class="d-flex">
    <div class="sidebar">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <hr class="my-4">

        <a href="{{ route('customers.index') }}">Customer</a>
        <a href="{{ route('employees.index') }}">Staff</a>
        <a href="{{ route('transactions.index') }}">Transaction</a>
        <a href="{{ route('services.index') }}">Services </a>
        <a href="{{ route('supplies.index') }}">Supplies</a>
        <a href="{{ route('payments.index') }}">Payments</a>
        
        
        
       
    </div>

    {{-- Main Content --}}
    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ❌ {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>