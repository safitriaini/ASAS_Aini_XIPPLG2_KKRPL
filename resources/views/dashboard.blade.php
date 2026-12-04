@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="page-title">
        <h2>Dashboard</h2>
        <p>Profil Singkat &amp; Informasi Laboratorium / Fasilitas Jurusan PPLG</p>
    </div>
    <div class="card">
        <h3>Profil Singkat Jurusan PPLG</h3>
        <p>Pengembangan Perangkat Lunak dan Gim (PPLG) merupakan salah satu dari 5 kompetensi keahlian unggulan di SMK Negeri 4 Tasikmalaya (Jl. Depok, Sukamenak, Kec. Purbaratu, Kota Tasikmalaya) bersama TJKT, TSM, TOI, dan DKV. Jurusan ini mempelajari analisis kebutuhan sistem, perancangan antarmuka pengguna (UI/UX), pengelolaan basis data, pemrograman aplikasi berbasis web dan perangkat bergerak (mobile), serta pengembangan gim interaktif.</p>
        <div class="grid-2" style="margin-top: 20px;">
            <div style="background: #faf4fa; padding: 15px; border-radius: 8px; border-left: 4px solid #b85db8;">
                <h4 style="margin-bottom: 5px; color: #5b225b; font-size: 15px;">Alamat Sekolah</h4>
                <p style="margin: 0; font-size: 14px; color: #444;">Jl. Depok RT 002 RW 005, Kelurahan Sukamenak, Kecamatan Purbaratu, Kota Tasikmalaya, Jawa Barat 46196.</p>
            </div>
            <div style="background: #faf4fa; padding: 15px; border-radius: 8px; border-left: 4px solid #b85db8;">
                <h4 style="margin-bottom: 5px; color: #5b225b; font-size: 15px;">Fasilitas Praktik</h4>
                <p style="margin: 0; font-size: 14px; color: #444;">5 Laboratorium Utama PPLG</p>
            </div>
        </div>
    </div>
    <div class="page-title" style="margin-top: 30px;">
        <h3>Laboratorium &amp; Fasilitas Jurusan</h3>
        <p>Daftar ruang praktik penunjang kompetensi keahlian siswa PPLG</p>
    </div>
    <div class="grid-3">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 10px 16px; border-radius: 12px;">
                    01
                </div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 13px; font-weight: 500; padding: 6px 16px; border-radius: 20px; background: #fffdfd;">
                    Lab Utama
                </div>
            </div>
            <h3 style="margin-top: 5px;">Lab Rekayasa Perangkat Lunak</h3>
            <p>Dilengkapi perangkat komputer praktik untuk pemrograman web (HTML, CSS, JavaScript, PHP, Laravel) serta perancangan dan manajemen basis data relasional.</p>
        </div>
        
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 10px 16px; border-radius: 12px;">
                    02
                </div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 13px; font-weight: 500; padding: 6px 16px; border-radius: 20px; background: #fffdfd;">
                    Lab Aplikasi
                </div>
            </div>
            <h3 style="margin-top: 5px;">Lab Pengembangan Web &amp; Mobile</h3>
            <p>Pengembangan aplikasi berbasis web dan android / mobile.</p>
        </div>
        
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 10px 16px; border-radius: 12px;">
                    03
                </div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 13px; font-weight: 500; padding: 6px 16px; border-radius: 20px; background: #fffdfd;">
                    Lab Database
                </div>
            </div>
            <h3 style="margin-top: 5px;">Lab Basis Data &amp; Cloud</h3>
            <p>Pengelolaan database, server, dan jaringan sistem aplikasi.</p>
        </div>
        
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 10px 16px; border-radius: 12px;">
                    04
                </div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 13px; font-weight: 500; padding: 6px 16px; border-radius: 20px; background: #fffdfd;">
                    Lab Mobile
                </div>
            </div>
            <h3 style="margin-top: 5px;">Lab Mobile &amp; Gim</h3>
            <p>Sarana praktik pembuatan aplikasi berbasis Android, pemrograman berorientasi objek (PBO), serta pengembangan aset dan logika gim 2D/3D.</p>
        </div>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 10px 16px; border-radius: 12px;">
                    05
                </div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 13px; font-weight: 500; padding: 6px 16px; border-radius: 20px; background: #fffdfd;">
                    Lab Gim
                </div>
            </div>
            <h3 style="margin-top: 5px;">Lab Gim Development</h3>
            <p>Fokus untuk pengembangan gim, pengujian perangkat lunak.</p>
        </div>
    </div>
@endsection