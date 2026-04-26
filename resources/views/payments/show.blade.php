@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 650px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">💰 Payment Details</h5>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
    <div class="card-body">

        {{-- Customer Info --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Customer:</strong></p>
                <p>
                    {{ $payment->transaction->customer->customer_code }} -
                    {{ $payment->transaction->customer->first_name }}
                    {{ $payment->transaction->customer->middle_name }}
                    {{ $payment->transaction->customer->last_name }}
                </p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Handled By:</strong></p>
                <p>
                    {{ $payment->transaction->employee->first_name }}
                    {{ $payment->transaction->employee->last_name }}
                    <span class="badge bg-primary">{{ $payment->transaction->employee->role }}</span>
                </p>
            </div>
        </div>

        {{-- Payment Info --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Payment Date:</strong></p>
                <p>{{ \Carbon\Carbon::parse($payment->payment_date)->format('F d, Y') }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Payment Status:</strong></p>
                <span class="badge
                    {{ $payment->payment_status == 'Paid'    ? 'bg-success' :
                       ($payment->payment_status == 'Unpaid' ? 'bg-danger'  : 'bg-warning text-dark') }}">
                    {{ $payment->payment_status }}
                </span>
            </div>
        </div>

        {{-- Services Table --}}
        <h6 class="fw-bold mt-3">Services Availed:</h6>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Service</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payment->transaction->details as $detail)
                <tr>
                    <td>{{ $detail->service->service_name }}</td>
                    <td>₱{{ number_format($detail->service->price, 2) }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>₱{{ number_format($detail->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr class="table-success">
                    <td colspan="3" class="text-end fw-bold">Total Amount:</td>
                    <td class="fw-bold">₱{{ number_format($payment->amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('payments.edit', $payment->id) }}"
               class="btn btn-warning">✏️ Update Payment</a>
        </div>
    </div>
</div>
@endsection