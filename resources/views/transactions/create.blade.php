@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
<h1>Tambah Transaksi Laundry</h1>
@stop

@section('content')

<form action="{{ route('transactions.store') }}" method="POST">
@csrf

<div class="card">

<div class="card-body">

<div class="mb-3">

<label>Pelanggan</label>

<select name="customer_id" class="form-control">

@foreach($customers as $customer)

<option value="{{ $customer->id }}">

{{ $customer->nama }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Paket Laundry</label>

<select name="package_id" class="form-control">

@foreach($packages as $package)

<option value="{{ $package->id }}">

{{ $package->nama_paket }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Berat (Kg)</label>

<input
type="number"
step="0.1"
name="berat"
class="form-control">

</div>

</div>

<div class="card-footer">

<button class="btn btn-success">

Simpan

</button>

</div>

</div>

</form>

@stop