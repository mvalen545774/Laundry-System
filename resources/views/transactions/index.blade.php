@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">🧾 Transaction Records</h5>
        <div class="d-flex gap-2">
            {{-- Search --}}
            <form method="GET" action="{{ route('transactions.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by customer name..."
                       value="{{ $search ?? '' }}" style="width: 240px;">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
                @if($search)
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                @endif
            </form>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">➕ New Transaction</a>
        </div>
    </div>

    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Employee</th>
                    <th>Services</th>
                    <th>Date</th>
                    <th>Total (₱)</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>
                        <strong>{{ $transaction->customer->customer_code }}</strong><br>
                        <small>{{ $transaction->customer->first_name }} {{ $transaction->customer->last_name }}</small>
                    </td>
                    <td>{{ $transaction->employee->first_name }} {{ $transaction->employee->last_name }}</td>
                    <td>
                        @foreach($transaction->details as $detail)
                            <span class="badge bg-info text-dark">{{ $detail->service->service_name }}</span>
                        @endforeach
                    </td>
                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('Y-m-d') }}</td>
                    <td>₱{{ number_format($transaction->total_amount, 2) }}</td>
                    <td>
                        <span class="badge 
                            {{ $transaction->status == 'Paid' ? 'bg-success' : 
                               ($transaction->status == 'Unpaid' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ $transaction->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('transactions.show', $transaction->id) }}"
                           class="btn btn-info btn-sm text-white">👁️ View</a>
                        <a href="{{ route('transactions.edit', $transaction->id) }}"
                           class="btn btn-warning btn-sm">✏️ Edit</a>
                        <form action="{{ route('transactions.destroy', $transaction->id) }}"
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this transaction?')">
                                🗑️ Del
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No transactions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
    <div class="card-footer bg-white">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection