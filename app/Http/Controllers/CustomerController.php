<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // READ - Show all customers
    public function index(Request $request)
    {
        $search = $request->get('search');

        $customers = Customer::when($search, function ($query) use ($search) {
            $query->where('customer_code', 'like', "%$search%")
                  ->orWhere('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('contact_number', 'like', "%$search%");
        })->latest()->paginate(10);

        return view('customers.index', compact('customers', 'search'));
    }

    // CREATE - Show form
    public function create()
    {
        $services = Service::all();
        return view('customers.create', compact('services'));
    }

    // CREATE - Save to database
    public function store(Request $request)
    {
        $request->validate([
            'first_name'     => 'required|string|max:255',
            'middle_name'    => 'nullable|string|max:255',
            'last_name'      => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
        ]);

        // Auto-generate customer code e.g. C01, C02
        $count = Customer::count() + 1;
        $customer_code = 'C' . str_pad($count, 2, '0', STR_PAD_LEFT);

        Customer::create([
            'customer_code'  => $customer_code,
            'first_name'     => $request->first_name,
            'middle_name'    => $request->middle_name,
            'last_name'      => $request->last_name,
            'contact_number' => $request->contact_number,
        ]);

        return redirect()->route('customers.index')
                         ->with('success', 'Customer added successfully!');
    }

    // SHOW - single customer (optional)
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    // UPDATE - Show edit form
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    // UPDATE - Save changes
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'first_name'     => 'required|string|max:255',
            'middle_name'    => 'nullable|string|max:255',
            'last_name'      => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
        ]);

        $customer->update([
            'first_name'     => $request->first_name,
            'middle_name'    => $request->middle_name,
            'last_name'      => $request->last_name,
            'contact_number' => $request->contact_number,
        ]);

        return redirect()->route('customers.index')
                         ->with('success', 'Customer updated successfully!');
    }

    // DELETE - Remove customer
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
                         ->with('success', 'Customer deleted successfully!');
    }
}