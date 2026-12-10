@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; min-height: 75vh; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 450px; border-radius: 24px; padding: 35px; box-shadow: 0 10px 30px rgba(139, 30, 139, 0.08); border: 1px solid #f3d9f3; text-align: center;">

        <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; background: #fcebfd; border: 1px solid #e2bde2; border-radius: 18px; margin-bottom: 18px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#8b1e8b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                <polyline points="9 12 11 14 15 10"></polyline>
            </svg>
        </div>

        <div style="font-size: 11px; font-weight: 700; letter-spacing: 1px; color: #a12da1; text-transform: uppercase; margin-bottom: 6px;">
            PANEL KENDALI • JURUSAN PPLG
        </div>
        <h2 style="margin: 0 0 6px 0; color: #8b1e8b; font-size: 24px; font-weight: 700;">
            Login Administrator
        </h2>
        <p style="color: #666; font-size: 13px; margin: 0 0 22px 0;">
            Siswa dan public tidak perlu login. Halaman ini khusus untuk login admin.
        </p>

@if(session('logged_in') === true && strtolower(trim((string) session('role'))) === 'admin')
    <div style="background: #fdf7fd; border: 1px solid #efd5ef; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 13px;">
        <span>Sedang login sebagai <strong>{{ session('username') }}</strong></span>
        <a href="{{ route('logout') }}" style="color: #8b1e8b; font-weight: 700; text-decoration: none;">
            Keluar / Ganti Akun
        </a>
    </div>
@endif
        @if($errors->any())
            <div style="background: #fff0f0; color: #a12020; padding: 12px 14px; border-radius: 12px; margin-bottom: 16px; font-size: 13px; border: 1px solid #f5c2c2; text-align: left;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST" style="text-align: left;">
            @csrf
            <input type="hidden" name="role" value="admin">

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #4a204a; margin-bottom: 6px;">Username Admin</label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username admin" required style="width: 100%; padding: 12px 16px; border: 1px solid #efd5ef; border-radius: 12px; font-size: 14px; background: #fffdfd; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #4a204a; margin-bottom: 6px;">Password</label>
                <input type="password" name="password" placeholder="Masukkan password admin" required style="width: 100%; padding: 12px 16px; border: 1px solid #efd5ef; border-radius: 12px; font-size: 14px; background: #fffdfd; outline: none; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 14px; border-radius: 12px; font-size: 15px; font-weight: 600; cursor: pointer;">
                MASUK KE PANEL ADMIN
            </button>
        </form>

        <div style="margin-top: 22px; font-size: 13px;">
            <a href="{{ route('dashboard') }}" style="color: #8b1e8b; text-decoration: none; font-weight: 600;">← Lanjut ke Dashboard (Siswa / Public tanpa login)</a>
        </div>

    </div>
</div>
@endsection