<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['customer', 'package']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $transactions = $query->get();
        $total = $transactions->sum('total');

        return view('reports.index', compact(
            'transactions',
            'total'
        ));
    }

    public function pdf(Request $request)
    {
        $query = Transaction::with(['customer', 'package']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $transactions = $query->get();
        $total = $transactions->sum('total');

        $pdf = Pdf::loadView('reports.pdf', compact(
            'transactions',
            'total'
        ));

        return $pdf->stream('laporan-transaksi.pdf');
    }
}