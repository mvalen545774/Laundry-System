<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // READ - Show all payments
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $payments = Payment::with(['transaction.customer', 'transaction.details.service'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('transaction.customer', function ($q) use ($search) {
                    $q->where('first_name', 'like', "%$search%")
                      ->orWhere('last_name', 'like', "%$search%")
                      ->orWhere('customer_code', 'like', "%$search%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('payment_status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments', 'search', 'status'));
    }

    // SHOW - Single payment details
    public function show(Payment $payment)
    {
        $payment->load(['transaction.customer', 'transaction.employee', 'transaction.details.service']);
        return view('payments.show', compact('payment'));
    }

    // EDIT - Show update form
    public function edit(Payment $payment)
    {
        $payment->load(['transaction.customer']);
        return view('payments.edit', compact('payment'));
    }

    // UPDATE - Save payment status
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'payment_status' => 'required|in:Paid,Unpaid,Pending',
            'payment_date'   => 'required|date',
        ]);

        $payment->update([
            'payment_status' => $request->payment_status,
            'payment_date'   => $request->payment_date,
        ]);

        // Sync transaction status with payment status
        $payment->transaction->update([
            'status' => $request->payment_status,
        ]);

        return redirect()->route('payments.index')
                         ->with('success', 'Payment updated successfully!');
    }
}