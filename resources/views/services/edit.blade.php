@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 480px;">
    <div class="card-header">
        <h5 class="mb-0">✏️ Edit Service</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('services.update', $service->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Service Name <span class="text-danger">*</span></label>
                <input type="text" name="service_name"
                       class="form-control @error('service_name') is-invalid @enderror"
                       value="{{ old('service_name', $service->service_name) }}" required>
                @error('service_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Price (₱) <span class="text-danger">*</span></label>
                <input type="number" name="price" step="0.01"
                       class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $service->price) }}" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning w-50">💾 Update</button>
                <a href="{{ route('services.index') }}" class="btn btn-secondary w-50">❌ Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection