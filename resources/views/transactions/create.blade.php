@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 700px;">
    <div class="card-header">
        <h5 class="mb-0">🧾 New Transaction</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">-- Select Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->customer_code }} - {{ $customer->first_name }} {{ $customer->last_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Employee <span class="text-danger">*</span></label>
                    <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                        <option value="">-- Select Employee --</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->role }})
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Transaction Date <span class="text-danger">*</span></label>
                    <input type="date" name="transaction_date" class="form-control"
                           value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="Pending">Pending</option>
                        <option value="Paid">Paid</option>
                        <option value="Unpaid">Unpaid</option>
                    </select>
                </div>
            </div>

            {{-- Services Section --}}
            <div class="mb-3">
                <label class="form-label fw-bold">🧺 Services <span class="text-danger">*</span></label>
                <div id="services-container">
                    <div class="row mb-2 service-row">
                        <div class="col-md-7">
                            <select name="services[]" class="form-select service-select" required>
                                <option value="">-- Select Service --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" data-price="{{ $service->price }}">
                                        {{ $service->service_name }} (₱{{ number_format($service->price, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="quantities[]"
                                   class="form-control quantity-input"
                                   value="1" min="1" placeholder="Qty" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-sm remove-service">✕</button>
                        </div>
                    </div>
                </div>
                <button type="button" id="add-service" class="btn btn-outline-primary btn-sm mt-1">
                    ➕ Add Service
                </button>
            </div>

            {{-- Supplies Section --}}
            <div class="mb-3">
                <label class="form-label fw-bold">🧼 Extra Charges (Supplies)
                    <span class="text-muted small">(optional)</span>
                </label>
                <div id="supplies-container"></div>
                <button type="button" id="add-supply" class="btn btn-outline-success btn-sm mt-1">
                    ➕ Add Supply
                </button>
            </div>

            {{-- Supply Row Template (hidden) --}}
            <template id="supply-template">
                <div class="row mb-2 supply-row">
                    <div class="col-md-7">
                        <select name="supply_ids[]" class="form-select supply-select">
                            <option value="">-- Select Supply --</option>
                            @foreach($supplies as $supply)
                                <option value="{{ $supply->id }}" data-price="{{ $supply->price }}">
                                    {{ $supply->supply_name }} (₱{{ number_format($supply->price, 2) }}/{{ $supply->unit }})
                                    — Stock: {{ $supply->stock }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="supply_quantities[]"
                               class="form-control supply-quantity"
                               value="1" min="1" placeholder="Qty">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-supply">✕</button>
                    </div>
                </div>
            </template>

            {{-- Total Amount --}}
            <div class="alert alert-info mt-3">
                <div class="row">
                    <div class="col-md-4">
                        🧺 Services: <strong>₱<span id="service-total">0.00</span></strong>
                    </div>
                    <div class="col-md-4">
                        🧼 Supplies: <strong>₱<span id="supply-total">0.00</span></strong>
                    </div>
                    <div class="col-md-4">
                        💰 Total: <strong>₱<span id="grand-total">0.00</span></strong>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary w-50">✅ Save Transaction</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary w-50">❌ Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    function calculateTotal() {
        let serviceTotal = 0;
        let supplyTotal  = 0;

        document.querySelectorAll('.service-row').forEach(row => {
            const select = row.querySelector('.service-select');
            const qty    = row.querySelector('.quantity-input');
            const price  = parseFloat(select.options[select.selectedIndex]?.dataset.price || 0);
            serviceTotal += price * parseInt(qty.value || 1);
        });

        document.querySelectorAll('.supply-row').forEach(row => {
            const select = row.querySelector('.supply-select');
            const qty    = row.querySelector('.supply-quantity');
            const price  = parseFloat(select.options[select.selectedIndex]?.dataset.price || 0);
            supplyTotal += price * parseInt(qty.value || 1);
        });

        document.getElementById('service-total').textContent = serviceTotal.toFixed(2);
        document.getElementById('supply-total').textContent  = supplyTotal.toFixed(2);
        document.getElementById('grand-total').textContent   = (serviceTotal + supplyTotal).toFixed(2);
    }

    function attachServiceListeners() {
        document.querySelectorAll('.remove-service').forEach(btn => {
            btn.onclick = () => {
                if (document.querySelectorAll('.service-row').length > 1) {
                    btn.closest('.service-row').remove();
                    calculateTotal();
                }
            };
        });
        document.querySelectorAll('.service-select, .quantity-input').forEach(el => {
            el.oninput = calculateTotal;
        });
    }

    function attachSupplyListeners() {
        document.querySelectorAll('.remove-supply').forEach(btn => {
            btn.onclick = () => {
                btn.closest('.supply-row').remove();
                calculateTotal();
            };
        });
        document.querySelectorAll('.supply-select, .supply-quantity').forEach(el => {
            el.oninput = calculateTotal;
        });
    }

    // Add service row
    document.getElementById('add-service').addEventListener('click', () => {
        const container = document.getElementById('services-container');
        const firstRow  = container.querySelector('.service-row');
        const newRow    = firstRow.cloneNode(true);
        newRow.querySelector('.service-select').value  = '';
        newRow.querySelector('.quantity-input').value  = 1;
        container.appendChild(newRow);
        attachServiceListeners();
    });

    // Add supply row
    document.getElementById('add-supply').addEventListener('click', () => {
        const template  = document.getElementById('supply-template');
        const clone     = template.content.cloneNode(true);
        document.getElementById('supplies-container').appendChild(clone);
        attachSupplyListeners();
    });

    attachServiceListeners();
</script>
@endsection