@extends('adminlte::page')

@section('title', 'Data Paket Laundry')

@section('content_header')
<h1>Data Paket Laundry</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('packages.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Paket
</a>

<table class="table table-bordered table-striped">

<thead>

<tr>
    <th>No</th>
    <th>Nama Paket</th>
    <th>Jenis</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

</thead>

<tbody>

@forelse($packages as $package)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $package->nama_paket }}</td>

<td>{{ $package->jenis }}</td>

<td>Rp {{ number_format($package->harga,0,',','.') }}</td>

<td>

<a href="{{ route('packages.edit',$package->id) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('packages.destroy',$package->id) }}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

Belum ada data paket

</td>

</tr>

@endforelse

</tbody>

</table>

@stop