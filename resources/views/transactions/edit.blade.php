@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
<h1>Edit Transaksi Laundry</h1>
@stop

@section('content')

<form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <label>Pelanggan</label>

                <select name="customer_id" class="form-control">
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ $transaction->customer_id == $customer->id ? 'selected' : '' }}>
                            {{ $customer->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Paket Laundry</label>

                <select name="package_id" class="form-control">
                    @foreach($packages as $package)
                        <option value="{{ $package->id }}"
                            {{ $transaction->package_id == $package->id ? 'selected' : '' }}>
                            {{ $package->nama_paket }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Berat (Kg)</label>

                <input type="number"
                       step="0.1"
                       name="berat"
                       value="{{ $transaction->berat }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Status</label>

                <select name="status" class="form-control">

                    <option value="Diterima"
                        {{ $transaction->status == 'Diterima' ? 'selected' : '' }}>
                        Diterima
                    </option>

                    <option value="Dicuci"
                        {{ $transaction->status == 'Dicuci' ? 'selected' : '' }}>
                        Dicuci
                    </option>

                    <option value="Disetrika"
                        {{ $transaction->status == 'Disetrika' ? 'selected' : '' }}>
                        Disetrika
                    </option>

                    <option value="Selesai"
                        {{ $transaction->status == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="Diambil"
                        {{ $transaction->status == 'Diambil' ? 'selected' : '' }}>
                        Diambil
                    </option>

                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('transactions.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</form>

@stop