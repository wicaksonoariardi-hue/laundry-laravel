@extends('adminlte::page')

@section('title','Tambah User')

@section('content_header')
<h1>Tambah User</h1>
@stop

@section('content')

<form action="{{ route('users.store') }}" method="POST">

@csrf

<div class="card">

<div class="card-body">

<div class="mb-3">
<label>Nama</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">
<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">
<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Role</label>

<select
name="role"
class="form-control">

<option value="admin">Admin</option>

<option value="kasir">Kasir</option>

</select>

</div>

</div>

<div class="card-footer">

<button class="btn btn-success">

Simpan

</button>

<a
href="{{ route('users.index') }}"
class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</form>

@stop