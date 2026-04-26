@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">💰 Payment Records</h5>

        {{-- Search & Filter --}}
        <form method="GET" action="{{ route('payments.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search by customer..."
                   value="{{ $search ?? '' }}" style="width: 200px;">

            <select name="status" class="form-select form-select-sm" style="width: 140px;">
                <option value="">All Status</option>
                <option value="Paid"    {{ ($status ?? '') == 'Paid'    ? 'selected' : '' }}>Paid</option>
                <option value="Unpaid"  {{ ($status ?? '') == 'Unpaid'  ? 'selected' : '' }}>Unpaid</option>
                <option value="Pending" {{ ($status ?? '') == 'Pending' ? 'selected' : '' }}>Pending</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if($search || $status)
                <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">Clear</a>
            @endif
        </form>
    </div>

    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Services</th>
                    <th>Amount (₱)</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>
                        <strong>{{ $payment->transaction->customer->customer_code }}</strong><br>
                        <small>
                            {{ $payment->transaction->customer->first_name }}
                            {{ $payment->transaction->customer->middle_name }}
                            {{ $payment->transaction->customer->last_name }}
                        </small>
                    </td>
                    <td>
                        @foreach($payment->transaction->details as $detail)
                            <span class="badge bg-info text-dark">
                                {{ $detail->service->service_name }}
                            </span>
                        @endforeach
                    </td>
                    <td>₱{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') }}</td>
                    <td>
                        <span class="badge
                            {{ $payment->payment_status == 'Paid'    ? 'bg-success' :
                               ($payment->payment_status == 'Unpaid' ? 'bg-danger'  : 'bg-warning text-dark') }}">
                            {{ $payment->payment_status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('payments.show', $payment->id) }}"
                           class="btn btn-info btn-sm text-white">👁️ View</a>
                        <a href="{{ route('payments.edit', $payment->id) }}"
                           class="btn btn-warning btn-sm">✏️ Update</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No payments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
    @endif
</div>
@endsection