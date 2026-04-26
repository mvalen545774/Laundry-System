<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary Cards
        $totalCustomers    = Customer::count();
        $totalEmployees    = Employee::count();
        $totalServices     = Service::count();
        $totalTransactions = Transaction::count();

        // Payment Summary
        $totalRevenue  = Payment::where('payment_status', 'Paid')->sum('amount');
        $totalUnpaid   = Payment::where('payment_status', 'Unpaid')->sum('amount');
        $totalPending  = Payment::where('payment_status', 'Pending')->sum('amount');

        // Recent Transactions (latest 5)
        $recentTransactions = Transaction::with(['customer', 'employee', 'details.service', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCustomers',
            'totalEmployees',
            'totalServices',
            'totalTransactions',
            'totalRevenue',
            'totalUnpaid',
            'totalPending',
            'recentTransactions'
        ));
    }
}
