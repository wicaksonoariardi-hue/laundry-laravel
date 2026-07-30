@extends('adminlte::page')

@section('title', 'Data Pelanggan')

@section('content_header')
    <h1>Data Pelanggan</h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('customers.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Pelanggan
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th width="60">No</th>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($customers as $customer)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $customer->nama }}</td>
            <td>{{ $customer->telepon }}</td>
            <td>{{ $customer->alamat }}</td>

            <td>
                <a href="{{ route('customers.edit', $customer->id) }}"
                   class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>

                <form action="{{ route('customers.destroy', $customer->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </button>

                </form>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="5" class="text-center">
                Belum ada data pelanggan
            </td>
        </tr>

    @endforelse

    </tbody>
</table>

@stop