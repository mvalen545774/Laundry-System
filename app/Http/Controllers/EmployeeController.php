<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $role = $request->get('role');

        $employees = Employee::when($search, function ($query) use ($search) {
            $query->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('middle_name', 'like', "%$search%");
        })
        ->when($role, function ($query) use ($role) {
            $query->where('role', $role);
        })
        ->latest()
        ->paginate(10);

        return view('employees.index', compact('employees', 'search', 'role'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'  => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'required|string|max:255',
            'role'        => 'required|in:Staff,Manager,Admin',
        ]);

        Employee::create($request->only(['first_name', 'middle_name', 'last_name', 'role']));

        return redirect()->route('employees.index')
                         ->with('success', 'Employee added successfully!');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'first_name'  => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'required|string|max:255',
            'role'        => 'required|in:Staff,Manager',
        ]);

        $employee->update($request->only(['first_name', 'middle_name', 'last_name', 'role']));

        return redirect()->route('employees.index')
                         ->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
                         ->with('success', 'Employee deleted successfully!');
    }
}
