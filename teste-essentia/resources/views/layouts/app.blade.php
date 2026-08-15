<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .customer-photo {
            width: 50px;
            height: 50px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">
    <main class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0">{{ $title ?? 'Clientes' }}</h1>
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm">Lista de clientes</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
