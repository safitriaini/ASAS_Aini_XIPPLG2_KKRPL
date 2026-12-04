@extends('layouts.app')
@section('title', 'About / Profil Pembuat')
@section('content')
    <div class="page-title">
        <h2>About / Profil Pembuat</h2>
        <p>Informasi Identitas Pembuat Aplikasi Web Profil Jurusan PPLG</p>
    </div>
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #f0e2f0;">
            <div style="background: #fcebfd; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #a12da1; font-size: 24px;">👤</div>
            <div>
                <h3 style="margin: 0; color: #5b225b; font-size: 20px;">Aini Nurul Safitri</h3>
                <p style="margin: 4px 0 0 0; color: #777; font-size: 14px;">Siswa Kelas XI PPLG 2 &bull; Pengembangan Perangkat Lunak dan Gim</p>
            </div>
        </div>
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;"><span style="color: #8b3c8b; font-weight: 500;">Nama</span><span style="color: #333;">Aini Nurul Safitri</span></div>
            <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;"><span style="color: #8b3c8b; font-weight: 500;">Kelas / Jurusan</span><span style="color: #333;">XI PPLG 2 / Pengembangan Perangkat Lunak dan Gim (PPLG)</span></div>
            <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;"><span style="color: #8b3c8b; font-weight: 500;">Sekolah</span><span style="color: #333;">SMK Negeri 4 Tasikmalaya</span></div>
            <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; border-bottom: 1px solid #f9f0f9; padding-bottom: 12px;"><span style="color: #8b3c8b; font-weight: 500;">Informasi Singkat</span><span style="color: #333; line-height: 1.5;">Siswa kelas XI PPLG 2 SMK Negeri 4 Tasikmalaya yang menyukai pengembangan perangkat lunak, pemrograman web, perancangan basis data, desain antarmuka (UI/UX), serta musik.</span></div>
            <div style="display: grid; grid-template-columns: 180px 1fr; align-items: center; padding-top: 4px;"><span style="color: #8b3c8b; font-weight: 500;">Kontak</span><div><a href="mailto:safitriaini90@gmail.com" style="display: inline-block; background: #faeafd; color: #a12da1; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 500; text-decoration: none; border: 1px solid #f3cbf3;">safitriaini90@gmail.com</a></div></div>
        </div>
    </div>
@endsection