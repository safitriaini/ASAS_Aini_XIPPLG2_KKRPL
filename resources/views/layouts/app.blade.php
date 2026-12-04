<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Jurusan PPLG</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <div class="logo-box">&lt;/&gt;</div>
            <div>
                <h1>Jurusan PPLG</h1>
                <p>SMK Negeri 4 Tasikmalaya</p>
            </div>
        </div>
        <div class="navbar-menu">
            <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ url('/data-guru') }}" class="{{ Request::is('data-guru') ? 'active' : '' }}">Data Guru</a>
            <a href="{{ url('/about') }}" class="{{ Request::is('about') ? 'active' : '' }}">About / Profil Pembuat</a>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
    <footer>
        &copy; 2026 Jurusan PPLG - SMK Negeri 4 Tasikmalaya &bull; Tugas Praktik ASAS
    </footer>
</body>
</html>