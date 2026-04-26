@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 520px;">
    <div class="card-header">
        <h5 class="mb-0">👤 New Customer Registration</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                       value="{{ old('first_name') }}" placeholder="Enter first name" required>
                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Middle Name <span class="text-muted small">(optional)</span></label>
                <input type="text" name="middle_name" class="form-control @error('middle_name') is-invalid @enderror"
                       value="{{ old('middle_name') }}" placeholder="Enter middle name">
                @error('middle_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                       value="{{ old('last_name') }}" placeholder="Enter last name" required>
                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Contact Number <span class="text-danger">*</span></label>
                <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror"
                       value="{{ old('contact_number') }}" placeholder="e.g. 09XX XXX XXXX" required>
                @error('contact_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary w-50">✅ Confirm & Submit</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary w-50">❌ Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection