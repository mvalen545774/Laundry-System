@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 520px;">
    <div class="card-header">
        <h5 class="mb-0">✏️ Update Customer Information</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Customer ID</label>
                <input type="text" class="form-control bg-light"
                       value="{{ $customer->customer_code }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name"
                       class="form-control @error('first_name') is-invalid @enderror"
                       value="{{ old('first_name', $customer->first_name) }}" required>
                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Middle Name <span class="text-muted small">(optional)</span></label>
                <input type="text" name="middle_name"
                       class="form-control @error('middle_name') is-invalid @enderror"
                       value="{{ old('middle_name', $customer->middle_name) }}">
                @error('middle_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name"
                       class="form-control @error('last_name') is-invalid @enderror"
                       value="{{ old('last_name', $customer->last_name) }}" required>
                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Contact Number <span class="text-danger">*</span></label>
                <input type="text" name="contact_number"
                       class="form-control @error('contact_number') is-invalid @enderror"
                       value="{{ old('contact_number', $customer->contact_number) }}" required>
                @error('contact_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning w-50">💾 Update</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary w-50">❌ Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection