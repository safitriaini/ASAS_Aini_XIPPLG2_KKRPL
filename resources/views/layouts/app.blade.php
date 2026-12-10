<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Portal Jurusan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @php
        $isAdmin = session('logged_in') === true
            && strtolower(trim((string) session('role'))) === 'admin';
    @endphp

    <nav class="navbar">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                @if($isAdmin)
                    Selamat datang, <strong>{{ session('username') ?? 'Admin' }}</strong>!
                    Status Akses:
                    <span style="background: #6a1b6a; color: #fff; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;">
                        Administrator
                    </span>
                @else
                    Selamat datang, <strong>Pengunjung</strong>!
                    Status Akses:
                    <span style="background: #fcebfd; color: #8b1e8b; border: 1px solid #e2bde2; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;">
                        Public / Siswa
                    </span>
                @endif
            </div>
        </div>

        <div>
            <h1>Jurusan PPLG</h1>
            <p>SMK Negeri 4 Tasikmalaya</p>
        </div>

        <div class="navbar-menu">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('data-guru') }}">Data Guru</a>
            <a href="{{ route('about') }}">About / Profil Pembuat</a>
            <a href="{{ route('login') }}" style="text-decoration: none; font-weight: 600;">
                Login Admin
            </a>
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