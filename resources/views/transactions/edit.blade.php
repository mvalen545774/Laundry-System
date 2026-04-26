@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 700px;">
    <div class="card-header">
        <h5 class="mb-0">✏️ Edit Transaction</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" class="form-select" required>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ $transaction->customer_id == $customer->id ? 'selected' : '' }}>
                                {{ $customer->customer_code }} - {{ $customer->first_name }} {{ $customer->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Employee <span class="text-danger">*</span></label>
                    <select name="employee_id" class="form-select" required>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                {{ $transaction->employee_id == $employee->id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->role }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Transaction Date <span class="text-danger">*</span></label>
                    <input type="date" name="transaction_date" class="form-control"
                           value="{{ $transaction->transaction_date }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="Pending" {{ $transaction->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Paid" {{ $transaction->status == 'Paid' ? 'selected' : '' }}>Paid</option>
                        <option value="Unpaid" {{ $transaction->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                    </select>
                </div>
            </div>

            {{-- Services Section --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Services <span class="text-danger">*</span></label>
                <div id="services-container">
                    @foreach($transaction->details as $detail)
                    <div class="row mb-2 service-row">
                        <div class="col-md-7">
                            <select name="services[]" class="form-select service-select" required>
                                <option value="">-- Select Service --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}"
                                        data-price="{{ $service->price }}"
                                        {{ $detail->service_id == $service->id ? 'selected' : '' }}>
                                        {{ $service->service_name }} (₱{{ number_format($service->price, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="quantities[]" class="form-control quantity-input"
                                   value="{{ $detail->quantity }}" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-row">✕</button>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" id="add-service" class="btn btn-outline-primary btn-sm mt-2">
                    ➕ Add Another Service
                </button>
            </div>

            {{-- Total Amount --}}
            <div class="alert alert-info">
                <strong>Total Amount: ₱<span id="total-amount">0.00</span></strong>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-warning w-50">💾 Update Transaction</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary w-50">❌ Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.service-row').forEach(function (row) {
            const select = row.querySelector('.service-select');
            const qty    = row.querySelector('.quantity-input');
            const price  = select.options[select.selectedIndex]?.dataset.price || 0;
            total       += parseFloat(price) * parseInt(qty.value || 1);
        });
        document.getElementById('total-amount').textContent = total.toFixed(2);
    }

    function attachListeners() {
        document.querySelectorAll('.remove-row').forEach(function (btn) {
            btn.onclick = function () {
                if (document.querySelectorAll('.service-row').length > 1) {
                    btn.closest('.service-row').remove();
                    calculateTotal();
                }
            };
        });
        document.querySelectorAll('.service-select, .quantity-input').forEach(function (el) {
            el.oninput = calculateTotal;
        });
    }

    document.getElementById('add-service').addEventListener('click', function () {
        const container = document.getElementById('services-container');
        const firstRow  = container.querySelector('.service-row');
        const newRow    = firstRow.cloneNode(true);
        newRow.querySelector('.service-select').value  = '';
        newRow.querySelector('.quantity-input').value  = 1;
        container.appendChild(newRow);
        attachListeners();
    });

    attachListeners();
    calculateTotal();
</script>
@endsection