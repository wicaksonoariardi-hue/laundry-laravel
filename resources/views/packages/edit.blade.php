@extends('adminlte::page')

@section('title', 'Edit Paket Laundry')

@section('content_header')
    <h1>Edit Paket Laundry</h1>
@stop

@section('content')

<form action="{{ route('packages.update', $package->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <label>Nama Paket</label>
                <input type="text"
                       name="nama_paket"
                       class="form-control"
                       value="{{ $package->nama_paket }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Jenis</label>

                <select name="jenis" class="form-control" required>
                    <option value="Kiloan"
                        {{ $package->jenis == 'Kiloan' ? 'selected' : '' }}>
                        Kiloan
                    </option>

                    <option value="Satuan"
                        {{ $package->jenis == 'Satuan' ? 'selected' : '' }}>
                        Satuan
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       value="{{ $package->harga }}"
                       required>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('packages.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</form>

@stop