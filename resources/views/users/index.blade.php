@extends('adminlte::page')

@section('title', 'Data User')

@section('content_header')
<h1>Data User</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('users.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah User
</a>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($users as $user)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $user->name }}</td>

        <td>{{ $user->email }}</td>

        <td>

            @if($user->role=='admin')

                <span class="badge bg-danger">
                    Admin
                </span>

            @else

                <span class="badge bg-success">
                    Kasir
                </span>

            @endif

        </td>

        <td>

            <a href="{{ route('users.edit',$user->id) }}"
               class="btn btn-warning btn-sm">

                <i class="fas fa-edit"></i> Edit

            </a>

            <form
                action="{{ route('users.destroy',$user->id) }}"
                method="POST"
                style="display:inline">

                @csrf
                @method('DELETE')

                <button
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Hapus user?')">

                    <i class="fas fa-trash"></i> Hapus

                </button>

            </form>

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="5" class="text-center">

            Belum ada user

        </td>

    </tr>

    @endforelse

    </tbody>

</table>

@stop