@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">🧼 Supplies Inventory</h5>
        <a href="{{ route('supplies.create') }}" class="btn btn-primary btn-sm">➕ Add Supply</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Supply Name</th>
                    <th>Price (₱)</th>
                    <th>Stock</th>
                    <th>Unit</th>
                    <th>Stock Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($supplies as $supply)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $supply->supply_name }}</td>
                    <td>₱{{ number_format($supply->price, 2) }}</td>
                    <td>{{ $supply->stock }}</td>
                    <td>{{ $supply->unit }}</td>
                    <td>
                        @if($supply->stock <= 0)
                            <span class="badge bg-danger">Out of Stock</span>
                        @elseif($supply->stock <= 5)
                            <span class="badge bg-warning text-dark">Low Stock</span>
                        @else
                            <span class="badge bg-success">In Stock</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('supplies.edit', $supply->id) }}"
                           class="btn btn-warning btn-sm">✏️ Edit</a>
                        <form action="{{ route('supplies.destroy', $supply->id) }}"
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete {{ $supply->supply_name }}?')">
                                🗑️ Del
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No supplies found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($supplies->hasPages())
    <div class="card-footer bg-white">{{ $supplies->links() }}</div>
    @endif
</div>
@endsection