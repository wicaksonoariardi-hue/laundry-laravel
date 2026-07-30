<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laundry App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Laundry App
        </a>

        <div>

            <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm">
                Pelanggan
            </a>

            <a href="{{ route('packages.index') }}" class="btn btn-light btn-sm">
                Paket
            </a>

            <a href="{{ route('transactions.index') }}" class="btn btn-light btn-sm">
                Transaksi
            </a>

        </div>

    </div>

</nav>

<div class="container mt-4">

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@yield('content')

</div>

</body>
</html>