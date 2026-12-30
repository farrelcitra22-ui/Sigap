<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIGAP</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header>
    <div class="wrap nav">
        <a class="brand" href="/">SIGAP</a>
        <nav id="nav">
            <a href="/" class="{{ request()->is('/') ? 'on' : '' }}">Beranda</a>
            <a href="/info" class="{{ request()->is('info') ? 'on' : '' }}">Informasi Bencana</a>
            @if (auth()->user()?->roleName() !== 'Admin')
                <a href="/lapor" class="{{ request()->is('lapor') ? 'on' : '' }}">Lapor</a>
            @endif
            <a href="/donasi" class="{{ request()->is('donasi') ? 'on' : '' }}">Donasi</a>
            @guest
                <a href="/daftar" class="{{ request()->is('daftar') ? 'on' : '' }}">Relawan</a>
            @endguest
            @if (auth()->user()?->roleName() === 'Relawan')
                <a href="/relawan" class="{{ request()->is('relawan') ? 'on' : '' }}">Relawan</a>
            @endif
            @if (in_array(auth()->user()?->roleName(), ['Admin', 'Petugas']))
                <a href="/dashboard" class="{{ request()->is('dashboard') ? 'on' : '' }}">Dashboard</a>
            @endif
        </nav>
        @auth
            <form method="POST" action="/logout">@csrf <button class="btn s">Keluar</button></form>
        @else
            <a class="btn s" href="/login">Masuk</a>
        @endauth
        <button class="burger" onclick="document.getElementById('nav').classList.toggle('open')">Menu</button>
    </div>
</header>
<main class="wrap">
    @if (session('ok')) <div class="card ok">{{ session('ok') }}</div> @endif
    @if ($errors->any()) <div class="card err">{{ $errors->first() }}</div> @endif
    @yield('content')
</main>
<footer>© 2026 SIGAP – Sistem Informasi Gerakan Aksi Peduli Bencana</footer>
</body>
</html>