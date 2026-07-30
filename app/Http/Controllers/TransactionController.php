<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Package;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi.
     */
    public function index()
    {
        $transactions = Transaction::with(['customer', 'package'])
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Form tambah transaksi.
     */
    public function create()
    {
        $customers = Customer::all();
        $packages = Package::all();

        return view('transactions.create', compact('customers', 'packages'));
    }

    /**
     * Simpan transaksi.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id'  => 'required|exists:packages,id',
            'berat'       => 'required|numeric|min:0.1',
        ]);

        $package = Package::findOrFail($request->package_id);

        Transaction::create([
            'invoice'     => 'INV' . date('YmdHis'),
            'customer_id' => $request->customer_id,
            'package_id'  => $request->package_id,
            'berat'       => $request->berat,
            'harga'       => $package->harga,
            'total'       => $request->berat * $package->harga,
            'status'      => 'Diterima',
            'tanggal'     => now(),
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    /**
     * Detail transaksi.
     */
    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Form edit transaksi.
     */
    public function edit(Transaction $transaction)
    {
        $customers = Customer::all();
        $packages = Package::all();

        return view('transactions.edit', compact(
            'transaction',
            'customers',
            'packages'
        ));
    }

    /**
     * Update transaksi.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id'  => 'required|exists:packages,id',
            'berat'       => 'required|numeric|min:0.1',
            'status'      => 'required',
        ]);

        $package = Package::findOrFail($request->package_id);

        $transaction->update([
            'customer_id' => $request->customer_id,
            'package_id'  => $request->package_id,
            'berat'       => $request->berat,
            'harga'       => $package->harga,
            'total'       => $request->berat * $package->harga,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Hapus transaksi.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Cetak Invoice PDF.
     */
    public function print(Transaction $transaction)
    {
        $pdf = Pdf::loadView('transactions.invoice', compact('transaction'));

        return $pdf->stream('Invoice-' . $transaction->invoice . '.pdf');
    }
}