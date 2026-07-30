<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body{
    font-family: DejaVu Sans;
    font-size:14px;
}
table{
    width:100%;
    border-collapse:collapse;
}
td{
    padding:6px;
}
h2{
    text-align:center;
}
</style>
</head>
<body>

<h2>LAUNDRY EXPRESS</h2>

<hr>

<table>

<tr>
<td>Invoice</td>
<td>: {{ $transaction->invoice }}</td>
</tr>

<tr>
<td>Tanggal</td>
<td>: {{ $transaction->tanggal }}</td>
</tr>

<tr>
<td>Pelanggan</td>
<td>: {{ $transaction->customer->nama }}</td>
</tr>

<tr>
<td>Paket</td>
<td>: {{ $transaction->package->nama_paket }}</td>
</tr>

<tr>
<td>Berat</td>
<td>: {{ $transaction->berat }} Kg</td>
</tr>

<tr>
<td>Harga</td>
<td>: Rp {{ number_format($transaction->harga,0,',','.') }}</td>
</tr>

<tr>
<td>Total</td>
<td>: Rp {{ number_format($transaction->total,0,',','.') }}</td>
</tr>

<tr>
<td>Status</td>
<td>: {{ $transaction->status }}</td>
</tr>

</table>

<hr>

<p align="center">
Terima kasih telah menggunakan jasa Laundry Express
</p>

</body>
</html>