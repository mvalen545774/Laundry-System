@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 650px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">🧾 Transaction Details</h5>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
    <div class="card-body">

        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Customer:</strong></p>
                <p>{{ $transaction->customer->customer_code }} -
                   {{ $transaction->customer->first_name }}
                   {{ $transaction->customer->middle_name }}
                   {{ $transaction->customer->last_name }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Handled By:</strong></p>
                <p>{{ $transaction->employee->first_name }} {{ $transaction->employee->last_name }}
                   <span class="badge bg-primary">{{ $transaction->employee->role }}</span>
                </p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Transaction Date:</strong></p>
                <p>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('F d, Y') }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Status:</strong></p>
                <span class="badge
                    {{ $transaction->status == 'Paid' ? 'bg-success' :
                       ($transaction->status == 'Unpaid' ? 'bg-danger' : 'bg-warning text-dark') }}">
                    {{ $transaction->status }}
                </span>
            </div>
        </div>

        {{-- Services --}}
        <h6 class="fw-bold mt-3">🧺 Services:</h6>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>Service</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($transaction->details as $detail)
                <tr>
                    <td>{{ $detail->service->service_name }}</td>
                    <td>₱{{ number_format($detail->service->price, 2) }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>₱{{ number_format($detail->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr class="table-light">
                    <td colspan="3" class="text-end fw-bold">Services Subtotal:</td>
                    <td class="fw-bold">₱{{ number_format($transaction->details->sum('subtotal'), 2) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Supplies --}}
        @if($transaction->supplies->count() > 0)
        <h6 class="fw-bold mt-3">🧼 Extra Charges (Supplies):</h6>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>Supply</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($transaction->supplies as $supply)
                <tr>
                    <td>{{ $supply->supply->supply_name }}</td>
                    <td>₱{{ number_format($supply->supply->price, 2) }}</td>
                    <td>{{ $supply->quantity }}</td>
                    <td>₱{{ number_format($supply->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr class="table-light">
                    <td colspan="3" class="text-end fw-bold">Supplies Subtotal:</td>
                    <td class="fw-bold">₱{{ number_format($transaction->supplies->sum('subtotal'), 2) }}</td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- Grand Total --}}
        <div class="alert alert-success text-end">
            <strong>💰 Grand Total: ₱{{ number_format($transaction->total_amount, 2) }}</strong>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-warning">✏️ Edit</a>
            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"
                    onclick="return confirm('Delete this transaction?')">🗑️ Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection