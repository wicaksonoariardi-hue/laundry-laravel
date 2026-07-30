@extends('adminlte::page')

@section('title', 'Tambah Pelanggan')

@section('content_header')
    <h1>Tambah Pelanggan</h1>
@stop

@section('content')

<form action="{{ route('customers.store') }}" method="POST">
    @csrf

    <div class="card">
        <div class="card-body">

            <div class="form-group mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label>Telepon</label>
                <input type="text" name="telepon" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</form>

@stop