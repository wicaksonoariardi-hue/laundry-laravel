@extends('adminlte::page')

@section('title','Edit User')

@section('content_header')
<h1>Edit User</h1>
@stop

@section('content')

<form action="{{ route('users.update', $user->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="card">

        <div class="card-body">

            <div class="mb-3">
                <label>Nama</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ $user->name }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ $user->email }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Role</label>

                <select name="role" class="form-control">

                    <option value="admin"
                        {{ $user->role == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="kasir"
                        {{ $user->role == 'kasir' ? 'selected' : '' }}>
                        Kasir
                    </option>

                </select>

            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('users.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>

</form>

@stop