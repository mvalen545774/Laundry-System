@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
    <div class="card-header">
        <h5 class="mb-0">✏️ Update Payment Status</h5>
    </div>
    <div class="card-body">

        {{-- Customer Info Display --}}
        <div class="alert alert-info mb-4">
            <strong>Customer:</strong>
            {{ $payment->transaction->customer->customer_code }} -
            {{ $payment->transaction->customer->first_name }}
            {{ $payment->transaction->customer->middle_name }}
            {{ $payment->transaction->customer->last_name }}
            <br>
            <strong>Amount:</strong> ₱{{ number_format($payment->amount, 2) }}
        </div>

        <form action="{{ route('payments.update', $payment->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Payment Date <span class="text-danger">*</span></label>
                <input type="date" name="payment_date"
                       class="form-control @error('payment_date') is-invalid @enderror"
                       value="{{ old('payment_date', $payment->payment_date) }}" required>
                @error('payment_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Payment Status <span class="text-danger">*</span></label>
                <select name="payment_status"
                        class="form-select @error('payment_status') is-invalid @enderror" required>
                    <option value="Pending"
                        {{ old('payment_status', $payment->payment_status) == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="Paid"
                        {{ old('payment_status', $payment->payment_status) == 'Paid' ? 'selected' : '' }}>
                        Paid
                    </option>
                    <option value="Unpaid"
                        {{ old('payment_status', $payment->payment_status) == 'Unpaid' ? 'selected' : '' }}>
                        Unpaid
                    </option>
                </select>
                @error('payment_status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning w-50">💾 Update Payment</button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary w-50">❌ Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection