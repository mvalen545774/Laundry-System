@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">👷 Employee List</h5>

        {{-- Search & Filter and Add Button --}}
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" action="{{ route('employees.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by name..."
                       value="{{ $search ?? '' }}" style="width: 200px;">

                <select name="role" class="form-select form-select-sm" style="width: 140px;">
                    <option value="">All Roles</option>
                    <option value="Manager" {{ ($role ?? '') == 'Manager' ? 'selected' : '' }}>Manager</option>
                    <option value="Staff" {{ ($role ?? '') == 'Staff' ? 'selected' : '' }}>Staff</option>
                    <option value="Admin" {{ ($role ?? '') == 'Admin' ? 'selected' : '' }}>Admin</option>
                </select>

                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                @if($search || $role)
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Clear</a>
                @endif
            </form>
            <a href="{{ route('employees.create') }}" class="btn btn-success btn-sm">➕ Add Employee</a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Role</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->middle_name ?? '—' }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>
                        <span class="badge 
                        {{($employee->role == 'Manager' ? 'bg-warning text-dark' : 'bg-primary') }}">
                            {{ $employee->role }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('employees.edit', $employee->id) }}"
                           class="btn btn-warning btn-sm">✏️ Edit</a>
                        <form action="{{ route('employees.destroy', $employee->id) }}"
                              method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete {{ $employee->first_name }}?')">
                                🗑️ Del
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
    <div class="card-footer bg-white">{{ $employees->links() }}</div>
    @endif
</div>
@endsection