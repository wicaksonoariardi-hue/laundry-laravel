@extends('adminlte::page')

@section('title', 'Laporan')

@section('content_header')
<h1>Laporan Transaksi</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            @forelse($transactions as $transaction)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $transaction->invoice }}</td>

                    <td>{{ $transaction->customer->nama }}</td>

                    <td>{{ $transaction->package->nama_paket }}</td>

                    <td>{{ $transaction->berat }} Kg</td>

                    <td>
                        Rp {{ number_format($transaction->total,0,',','.') }}
                    </td>

                    <td>{{ $transaction->status }}</td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center">
                        Tidak ada data.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>
</div>

@stop