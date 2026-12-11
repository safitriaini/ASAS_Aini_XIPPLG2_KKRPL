@extends('layouts.app')

@section('title', 'About / Profil Pembuat')

@section('content')
@php
    $canManageAbout = $isAdmin ?? (session('logged_in') === true && strtolower(trim((string) session('role'))) === 'admin');

    $fotoPath = $profile['foto'] ?? null;
    if (empty($fotoPath) && file_exists(storage_path('app/about-profile.json'))) {
        $meta = json_decode(file_get_contents(storage_path('app/about-profile.json')), true);
        if (is_array($meta) && !empty($meta['foto'])) {
            $fotoPath = $meta['foto'];
        }
    }

    $fotoUrl = asset('images/fotoi.jpeg');
    if (!empty($fotoPath)) {
        if (str_starts_with($fotoPath, 'http://') || str_starts_with($fotoPath, 'https://')) {
            $fotoUrl = $fotoPath;
        } elseif (str_starts_with($fotoPath, 'images/') || str_starts_with($fotoPath, '/images/')) {
            $fotoUrl = asset(ltrim($fotoPath, '/'));
        } else {
            $cleanPath = preg_replace('#^storage/#', '', ltrim($fotoPath, '/'));
            $fotoUrl = asset('storage/' . $cleanPath);
        }
    }
@endphp

<div class="page-title">
    <h2>About / Profil Pembuat</h2>
    <p>Informasi Identitas Pembuat Aplikasi Web Profil Jurusan PPLG</p>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    @if(session('success'))
        <div style="background: #fcebfd; color: #8b1e8b; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 14px; border: 1px solid #e2bde2;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fff0f0; color: #a12020; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 14px; border: 1px solid #f5c2c2;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fff0f0; color: #a12020; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 13px; border: 1px solid #f5c2c2;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #f0e2f0; flex-wrap: wrap;">
        <img
            src="{{ $fotoUrl }}"
            alt="Foto Aini Nurul Safitri"
            style="width: 72px; height: 72px; object-fit: cover; border-radius: 12px; border: 1px solid #e6c6e6; flex-shrink: 0;"
        >

        <div style="flex: 1; min-width: 220px;">
            <h3 style="margin: 0; color: #5b225b; font-size: 20px;">Aini Nurul Safitri</h3>
            <p style="margin: 4px 0 0 0; color: #777; font-size: 14px;">Siswa Kelas XI PPLG 2 &bull; Pengembangan Perangkat Lunak dan Gim</p>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;">
            <span style="color: #8b3c8b; font-weight: 500;">Nama</span>
            <span style="color: #333;">Aini Nurul Safitri</span>
        </div>

        <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;">
            <span style="color: #8b3c8b; font-weight: 500;">Kelas / Jurusan</span>
            <span style="color: #333;">XI PPLG 2 / Pengembangan Perangkat Lunak dan Gim (PPLG)</span>
        </div>

        <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;">
            <span style="color: #8b3c8b; font-weight: 500;">Sekolah</span>
            <span style="color: #333;">SMK Negeri 4 Tasikmalaya</span>
        </div>

        <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;">
            <span style="color: #8b3c8b; font-weight: 500;">Informasi Singkat</span>
            <span style="color: #333; line-height: 1.5;">Siswa kelas XI PPLG 2 SMK Negeri 4 Tasikmalaya yang menyukai pengembangan perangkat lunak, pemrograman web, perancangan basis data, desain antarmuka (UI/UX), serta musik.</span>
        </div>

        <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; padding-top: 4px;">
            <span style="color: #8b3c8b; font-weight: 500;">Kontak</span>
            <div>
                <a href="mailto:safitriaini90@gmail.com" style="display: inline-block; background: #faeafd; color: #a12da1; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 500; text-decoration: none; border: 1px solid #f3cbf3;">
                    safitriaini90@gmail.com
                </a>
            </div>
        </div>
    </div>

    @if($canManageAbout)
        <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #f0e2f0;">
            <div style="font-size: 13px; font-weight: 600; color: #5b225b; margin-bottom: 10px;">
                Ubah Foto Profil (Admin)
            </div>
            <form action="{{ route('about.foto.update') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px;">
                @csrf
                <input
                    type="file"
                    name="foto"
                    accept="image/jpg,image/jpeg,image/png,image/webp"
                    required
                    style="flex: 1; min-width: 220px; padding: 8px 10px; border: 1px solid #e2bde2; border-radius: 10px; background: #fff; box-sizing: border-box;"
                >
                <button type="submit" style="background: #8b1e8b; color: #fff; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; cursor: pointer;">
                    Simpan Foto
                </button>
            </form>
        </div>
    @endif
</div>
@endsection