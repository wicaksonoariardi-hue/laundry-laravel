<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Laporan Transaksi Laundry</title>

    <style>

        body{
            font-family: Arial, Helvetica, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table,th,td{
            border:1px solid black;
        }

        th,td{
            padding:8px;
            text-align:left;
        }

        .total{
            margin-top:20px;
            text-align:right;
            font-weight:bold;
            font-size:14px;
        }

    </style>

</head>

<body>

<h2>LAPORAN TRANSAKSI LAUNDRY</h2>

@if(request('tanggal'))
<p>
    Tanggal :
    {{ request('tanggal') }}
</p>
@endif

<table>

    <thead>

        <tr>
            <th>No</th>
            <th>Invoice</th>
            <th>Pelanggan</th>
            <th>Paket</th>
            <th>Total</th>
            <th>Status</th>
        </tr>

    </thead>

    <tbody>

    @foreach($transactions as $transaction)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $transaction->invoice }}</td>

            <td>{{ $transaction->customer->nama }}</td>

            <td>{{ $transaction->package->nama_paket }}</td>

            <td>
                Rp {{ number_format($transaction->total,0,',','.') }}
            </td>

            <td>{{ $transaction->status }}</td>

        </tr>

    @endforeach

    </tbody>

</table>

<div class="total">

    Total Pendapatan :

    Rp {{ number_format($total,0,',','.') }}

</div>

</body>
</html>