<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Package;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $customers = Customer::count();
        $packages = Package::count();
        $transactions = Transaction::count();

        // Ganti nama kolom jika bukan "total"
        $pendapatan = Transaction::sum('total');

        return view('dashboard', compact(
            'customers',
            'packages',
            'transactions',
            'pendapatan'
        ));
    }
}