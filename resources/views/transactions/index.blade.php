@extends('adminlte::page')

@section('title', 'Data Transaksi')

@section('content_header')
<h1>Data Transaksi Laundry</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Transaksi
</a>

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Berat (Kg)</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($transactions as $transaction)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $transaction->invoice }}</td>

                    <td>{{ $transaction->customer->nama }}</td>

                    <td>{{ $transaction->package->nama_paket }}</td>

                    <td>{{ $transaction->berat }}</td>

                    <td>Rp {{ number_format($transaction->total,0,',','.') }}</td>

                    <td>
                        @switch($transaction->status)
                            @case('Diterima')
                                <span class="badge bg-primary">Diterima</span>
                                @break

                            @case('Dicuci')
                                <span class="badge bg-warning">Dicuci</span>
                                @break

                            @case('Disetrika')
                                <span class="badge bg-info">Disetrika</span>
                                @break

                            @case('Selesai')
                                <span class="badge bg-success">Selesai</span>
                                @break

                            @case('Diambil')
                                <span class="badge bg-dark">Diambil</span>
                                @break

                            @default
                                <span class="badge bg-secondary">{{ $transaction->status }}</span>
                        @endswitch
                    </td>

                    <td>

                        <a href="{{ route('transactions.show',$transaction->id) }}"
                           class="btn btn-success btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('transactions.edit',$transaction->id) }}"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('transactions.destroy',$transaction->id) }}"
                              method="POST"
                              style="display:inline-block">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                <i class="fas fa-trash"></i>
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada data transaksi.
                    </td>
                </tr>

            @endforelse

            </tbody>
        </table>

    </div>
</div>

@stop