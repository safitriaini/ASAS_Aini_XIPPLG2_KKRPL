<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Portal Jurusan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
<div style="display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: #ffffff; border: 1px solid #e2bde2; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow: hidden;">
    <svg width="36" height="36" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="pplgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#009688" />
                <stop offset="100%" stop-color="#26a69a" />
            </linearGradient>
        </defs>
        <rect x="20" y="14" width="22" height="92" rx="11" transform="rotate(-12 31 60)" fill="url(#pplgGrad)" />
        <circle cx="76" cy="44" r="28" fill="url(#pplgGrad)" />
    </svg>
</div>
            <div>
                <h1>Jurusan PPLG</h1>
                <p>SMK Negeri 4 Tasikmalaya</p>
            </div>
        </div>
        <div class="navbar-menu">
<a href="{{ route('dashboard') }}" style="...">Dashboard</a>
<a href="{{ route('data-guru') }}" style="...">Data Guru</a>
<a href="{{ route('about') }}" style="...">About / Profil Pembuat</a>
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