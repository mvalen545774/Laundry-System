@extends('layouts.app')

@section('content')

{{-- Summary Cards Row 1 --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card text-white h-100" style="background-color: #3a6ea5;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Total Customers</div>
                    <div class="fs-2 fw-bold">{{ $totalCustomers }}</div>
                </div>
                <div class="fs-1 opacity-50">👥</div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('customers.index') }}"
                   class="text-white small text-decoration-none">View all →</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white h-100" style="background-color: #2e8b57;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Total Transactions</div>
                    <div class="fs-2 fw-bold">{{ $totalTransactions }}</div>
                </div>
                <div class="fs-1 opacity-50">🧾</div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('transactions.index') }}"
                   class="text-white small text-decoration-none">View all →</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white h-100" style="background-color: #c0392b;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Total Employees</div>
                    <div class="fs-2 fw-bold">{{ $totalEmployees }}</div>
                </div>
                <div class="fs-1 opacity-50">👷</div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('employees.index') }}"
                   class="text-white small text-decoration-none">View all →</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white h-100" style="background-color: #8e44ad;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Total Services</div>
                    <div class="fs-2 fw-bold">{{ $totalServices }}</div>
                </div>
                <div class="fs-1 opacity-50">🧴</div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('services.index') }}"
                   class="text-white small text-decoration-none">View all →</a>
            </div>
        </div>
    </div>
</div>

{{-- Revenue Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-success h-100">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Total Revenue (Paid)</div>
                <div class="fs-3 fw-bold text-success">
                    ₱{{ number_format($totalRevenue, 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger h-100">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Total Unpaid</div>
                <div class="fs-3 fw-bold text-danger">
                    ₱{{ number_format($totalUnpaid, 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-warning h-100">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Total Pending</div>
                <div class="fs-3 fw-bold text-warning">
                    ₱{{ number_format($totalPending, 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bottom Row --}}
<div class="row g-3">

    {{-- Recent Transactions --}}
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">🕒 Recent Transactions</h6>
                <a href="{{ route('transactions.index') }}"
                   class="btn btn-primary btn-sm">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Customer</th>
                            <th>Services</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr>
                            <td>
                                <small>
                                    {{ $transaction->customer->first_name }}
                                    {{ $transaction->customer->last_name }}
                                </small>
                            </td>
                            <td>
                                @foreach($transaction->details as $detail)
                                    <span class="badge bg-info text-dark" style="font-size:0.7rem;">
                                        {{ $detail->service->service_name }}
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <small>₱{{ number_format($transaction->total_amount, 2) }}</small>
                            </td>
                            <td>
                                <span class="badge
                                    {{ $transaction->status == 'Paid'    ? 'bg-success' :
                                       ($transaction->status == 'Unpaid' ? 'bg-danger'  : 'bg-warning text-dark') }}"
                                    style="font-size:0.7rem;">
                                    {{ $transaction->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                No transactions yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection