@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">🧴 Services List</h5>
        <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">➕ Add Service</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Service Name</th>
                    <th>Price (₱)</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $service->service_name }}</td>
                    <td>₱{{ number_format($service->price, 2) }}</td>
                    <td class="text-center">
                        <a href="{{ route('services.edit', $service->id) }}"
                           class="btn btn-warning btn-sm">✏️ Edit</a>
                        <form action="{{ route('services.destroy', $service->id) }}"
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete {{ $service->service_name }}?')">
                                🗑️ Del
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No services found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
    <div class="card-footer bg-white">{{ $services->links() }}</div>
    @endif
</div>
@endsection