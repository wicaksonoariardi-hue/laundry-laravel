@extends('adminlte::page')

@section('title', 'Tambah Paket Laundry')

@section('content_header')
    <h1>Tambah Paket Laundry</h1>
@stop

@section('content')

<form action="{{ route('packages.store') }}" method="POST">
    @csrf

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <label>Nama Paket</label>
                <input type="text" name="nama_paket" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jenis</label>

                <select name="jenis" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Kiloan">Kiloan</option>
                    <option value="Satuan">Satuan</option>
                </select>

            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('packages.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</form>

@stop