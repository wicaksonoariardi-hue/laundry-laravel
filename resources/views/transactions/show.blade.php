@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content_header')
<h1>Detail Transaksi</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th width="200">Invoice</th>
                <td>{{ $transaction->invoice }}</td>
            </tr>

            <tr>
                <th>Pelanggan</th>
                <td>{{ $transaction->customer->nama }}</td>
            </tr>

            <tr>
                <th>Paket</th>
                <td>{{ $transaction->package->nama_paket }}</td>
            </tr>

            <tr>
                <th>Berat</th>
                <td>{{ $transaction->berat }} Kg</td>
            </tr>

            <tr>
                <th>Total</th>
                <td>Rp {{ number_format($transaction->total,0,',','.') }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>{{ $transaction->status }}</td>
            </tr>

        </table>

        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>
</div>

@stop