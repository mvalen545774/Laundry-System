@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📋 Customer Records</h5>

        {{-- Search Bar and Add Button --}}
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" action="{{ route('customers.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search Customer ID or Name..."
                       value="{{ $search ?? '' }}" style="width: 260px;">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
                @if($search)
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                @endif
            </form>
            <a href="{{ route('customers.create') }}" class="btn btn-success btn-sm">➕ Add Customer</a>
        </div>
    </div>

    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Contact No.</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->customer_code }}</td>
                    <td>{{ $customer->first_name }}</td>
                    <td>{{ $customer->middle_name ?? '—' }}</td>
                    <td>{{ $customer->last_name }}</td>
                    <td>{{ $customer->contact_number }}</td>
                    <td class="text-center">
                        {{-- Edit --}}
                        <a href="{{ route('customers.edit', $customer->id) }}"
                           class="btn btn-warning btn-sm">✏️ Edit</a>

                        {{-- Delete --}}
                        <form action="{{ route('customers.destroy', $customer->id) }}"
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete {{ $customer->first_name }} {{ $customer->last_name }}?')">
                                🗑️ Del
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No customers found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($customers->hasPages())
    <div class="card-footer bg-white">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection