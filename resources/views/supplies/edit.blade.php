@extends('layouts.app')

@section('content')
<div class="card mx-auto" style="max-width: 500px;">
    <div class="card-header">
        <h5 class="mb-0">✏️ Edit Supply</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('supplies.update', $supply->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Supply Name <span class="text-danger">*</span></label>
                <input type="text" name="supply_name"
                       class="form-control @error('supply_name') is-invalid @enderror"
                       value="{{ old('supply_name', $supply->supply_name) }}" required>
                @error('supply_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Price per Use (₱) <span class="text-danger">*</span></label>
                <input type="number" name="price" step="0.01"
                       class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $supply->price) }}" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Stock Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="stock"
                           class="form-control @error('stock') is-invalid @enderror"
                           value="{{ old('stock', $supply->stock) }}" min="0" required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Unit <span class="text-danger">*</span></label>
                    <select name="unit" class="form-select @error('unit') is-invalid @enderror" required>
                        <option value="">-- Select Unit --</option>
                        <option value="sachet" {{ old('unit', $supply->unit) == 'sachet' ? 'selected' : '' }}>Sachet</option>
                        <option value="pc"     {{ old('unit', $supply->unit) == 'pc'     ? 'selected' : '' }}>Piece (pc)</option>
                        <option value="ml"     {{ old('unit', $supply->unit) == 'ml'     ? 'selected' : '' }}>Milliliter (ml)</option>
                        <option value="g"      {{ old('unit', $supply->unit) == 'g'      ? 'selected' : '' }}>Gram (g)</option>
                        <option value="bottle" {{ old('unit', $supply->unit) == 'bottle' ? 'selected' : '' }}>Bottle</option>
                        <option value="pack"   {{ old('unit', $supply->unit) == 'pack'   ? 'selected' : '' }}>Pack</option>
                    </select>
                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-warning w-50">💾 Update Supply</button>
                <a href="{{ route('supplies.index') }}" class="btn btn-secondary w-50">❌ Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection