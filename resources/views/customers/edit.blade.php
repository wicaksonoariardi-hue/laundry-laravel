@extends('adminlte::page')

@section('title', 'Edit Pelanggan')

@section('content_header')
    <h1>Edit Pelanggan</h1>
@stop

@section('content')

<form action="{{ route('customers.update', $customer->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $customer->nama }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Telepon</label>
                <input type="text"
                       name="telepon"
                       class="form-control"
                       value="{{ $customer->telepon }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"
                    required>{{ $customer->alamat }}</textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</form>

@stop