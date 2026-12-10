<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SekadingStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">SekadingStore</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                @if(session('user_id'))
                    <li class="nav-item"><a class="nav-link" href="/keranjang">Keranjang</a></li>
                    <li class="nav-item"><a class="nav-link" href="/pesanan-saya">Pesanan Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="/profil">Profil</a></li>
                @endif
            </ul>
            @if(session('user_id'))
                <span class="navbar-text text-white me-3">Halo, {{ session('nama') }}</span>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            @else
                <a href="/login" class="btn btn-sm btn-light me-2">Login</a>
                <a href="/register" class="btn btn-sm btn-outline-light">Register</a>
            @endif
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    @yield('isi')
</div>

<p class="text-center text-muted mt-5 mb-3">&copy; {{ date('Y') }} SekadingStore</p>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
