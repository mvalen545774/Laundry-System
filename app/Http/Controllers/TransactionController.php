<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\TransactionSupply;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\Supply;
use App\Models\Payment;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $transactions = Transaction::with(['customer', 'employee', 'details.service', 'supplies.supply', 'payment'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('first_name', 'like', "%$search%")
                      ->orWhere('last_name', 'like', "%$search%")
                      ->orWhere('customer_code', 'like', "%$search%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions', 'search'));
    }

    public function create()
    {
        $customers = Customer::all();
        $employees = Employee::all();
        $services  = Service::all();
        $supplies  = Supply::where('stock', '>', 0)->get();
        return view('transactions.create', compact('customers', 'employees', 'services', 'supplies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'employee_id'      => 'required|exists:employees,id',
            'transaction_date' => 'required|date',
            'status'           => 'required|in:Pending,Paid,Unpaid',
            'services'         => 'required|array|min:1',
            'services.*'       => 'exists:services,id',
            'quantities'       => 'required|array|min:1',
            'quantities.*'     => 'integer|min:1',
        ]);

        // Create transaction
        $transaction = Transaction::create([
            'customer_id'      => $request->customer_id,
            'employee_id'      => $request->employee_id,
            'transaction_date' => $request->transaction_date,
            'status'           => $request->status,
        ]);

        // Save services
        $totalAmount = 0;
        foreach ($request->services as $index => $service_id) {
            $service  = Service::find($service_id);
            $quantity = $request->quantities[$index];
            $subtotal = $service->price * $quantity;
            $totalAmount += $subtotal;

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'service_id'     => $service_id,
                'quantity'       => $quantity,
                'subtotal'       => $subtotal,
            ]);
        }

        // Save supplies
        if ($request->has('supply_ids')) {
            foreach ($request->supply_ids as $index => $supply_id) {
                if ($supply_id) {
                    $supply   = Supply::find($supply_id);
                    $quantity = $request->supply_quantities[$index] ?? 1;
                    $subtotal = $supply->price * $quantity;
                    $totalAmount += $subtotal;

                    TransactionSupply::create([
                        'transaction_id' => $transaction->id,
                        'supply_id'      => $supply_id,
                        'quantity'       => $quantity,
                        'subtotal'       => $subtotal,
                    ]);

                    // Deduct from stock
                    $supply->decrement('stock', $quantity);
                }
            }
        }

        // Auto-create payment
        Payment::create([
            'transaction_id' => $transaction->id,
            'amount'         => $totalAmount,
            'payment_date'   => $request->transaction_date,
            'payment_status' => $request->status,
        ]);

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaction created successfully!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'employee', 'details.service', 'supplies.supply', 'payment']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load(['details', 'supplies']);
        $customers = Customer::all();
        $employees = Employee::all();
        $services  = Service::all();
        $supplies  = Supply::all();
        return view('transactions.edit', compact('transaction', 'customers', 'employees', 'services', 'supplies'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'employee_id'      => 'required|exists:employees,id',
            'transaction_date' => 'required|date',
            'status'           => 'required|in:Pending,Paid,Unpaid',
            'services'         => 'required|array|min:1',
            'services.*'       => 'exists:services,id',
            'quantities'       => 'required|array|min:1',
            'quantities.*'     => 'integer|min:1',
        ]);

        $transaction->update([
            'customer_id'      => $request->customer_id,
            'employee_id'      => $request->employee_id,
            'transaction_date' => $request->transaction_date,
            'status'           => $request->status,
        ]);

        // Restore old supply stocks before deleting
        foreach ($transaction->supplies as $oldSupply) {
            $oldSupply->supply->increment('stock', $oldSupply->quantity);
        }

        // Delete old details and supplies
        $transaction->details()->delete();
        $transaction->supplies()->delete();

        // Save new services
        $totalAmount = 0;
        foreach ($request->services as $index => $service_id) {
            $service  = Service::find($service_id);
            $quantity = $request->quantities[$index];
            $subtotal = $service->price * $quantity;
            $totalAmount += $subtotal;

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'service_id'     => $service_id,
                'quantity'       => $quantity,
                'subtotal'       => $subtotal,
            ]);
        }

        // Save new supplies
        if ($request->has('supply_ids')) {
            foreach ($request->supply_ids as $index => $supply_id) {
                if ($supply_id) {
                    $supply   = Supply::find($supply_id);
                    $quantity = $request->supply_quantities[$index] ?? 1;
                    $subtotal = $supply->price * $quantity;
                    $totalAmount += $subtotal;

                    TransactionSupply::create([
                        'transaction_id' => $transaction->id,
                        'supply_id'      => $supply_id,
                        'quantity'       => $quantity,
                        'subtotal'       => $subtotal,
                    ]);

                    $supply->decrement('stock', $quantity);
                }
            }
        }

        // Update payment
        $transaction->payment()->updateOrCreate(
            ['transaction_id' => $transaction->id],
            [
                'amount'         => $totalAmount,
                'payment_date'   => $request->transaction_date,
                'payment_status' => $request->status,
            ]
        );

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaction updated successfully!');
    }

    public function destroy(Transaction $transaction)
    {
        // Restore supply stocks
        foreach ($transaction->supplies as $supply) {
            $supply->supply->increment('stock', $supply->quantity);
        }

        $transaction->details()->delete();
        $transaction->supplies()->delete();
        $transaction->payment()->delete();
        $transaction->delete();

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaction deleted successfully!');
    }
}