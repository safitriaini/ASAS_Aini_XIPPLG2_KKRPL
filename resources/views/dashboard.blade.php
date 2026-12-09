@extends('layouts.app')

@section('content')
<div style="margin-bottom: 24px; padding: 14px 20px; background: #fcebfd; border-radius: 14px; border: 1px solid #efd5ef; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div>
        Selamat datang, <strong>{{ session('username', 'Pengunjung') }}</strong>! 
        Status Akses: 
        @if(session('role') == 'admin')
            <span style="background: #8b1e8b; color: white; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Administrator</span>
        @else
            <span style="background: #a12da1; color: white; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Public / Siswa</span>
        @endif
    </div>
    <a href="{{ route('login') }}" style="color: #8b1e8b; font-size: 13px; font-weight: 600; text-decoration: none;">Keluar / Ganti Akun</a>
</div>

<div style="margin-bottom: 24px;">
    <h2 style="color: #4a204a; margin: 0 0 4px 0; font-size: 26px; font-weight: 700;">Dashboard</h2>
    <p style="color: #666; font-size: 14px; margin: 0;">Profil Singkat &amp; Informasi Laboratorium / Fasilitas Jurusan PPLG</p>
</div>

<div style="background: #ffffff; border: 1px solid #f3d9f3; border-radius: 20px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 35px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 15px; margin-bottom: 18px;">
        <h3 style="margin: 0; color: #8b1e8b; font-size: 20px; font-weight: 700;">Profil Singkat Jurusan PPLG</h3>
        <span style="background: #fcebfd; color: #a12da1; border: 1px solid #e2bde2; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 600;">
            Kompetensi Keahlian • Terakreditasi A
        </span>
    </div>

    <p style="color: #444; font-size: 14px; line-height: 1.7; margin: 0 0 24px 0;">
        <strong>Pengembangan Perangkat Lunak dan Gim (PPLG)</strong> merupakan salah satu dari 5 kompetensi keahlian unggulan di <strong>SMK Negeri 4 Tasikmalaya</strong> (Jl. Depok, Sukamenak, Kec. Purbaratu, Kota Tasikmalaya) bersama <strong>TJKT, TSM, TOI,</strong> dan <strong>DKV</strong>. Jurusan ini mempelajari analisis kebutuhan sistem, perancangan antarmuka pengguna (UI/UX), pengelolaan basis data, pemrograman aplikasi berbasis web dan perangkat bergerak (<em>mobile</em>), serta pengembangan gim interaktif.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
        <div style="background: #fffdfd; border: 1px solid #f3d9f3; border-radius: 14px; padding: 18px;">
            <div style="font-size: 11px; font-weight: 700; color: #777; text-transform: uppercase; margin-bottom: 6px;">Alamat Sekolah</div>
            <div style="font-size: 13px; color: #8b1e8b; line-height: 1.5; font-weight: 500;">
                Jl. Depok RT 002 RW 005, Kelurahan Sukamenak, Kecamatan Purbaratu, Kota Tasikmalaya, Jawa Barat 46196.
            </div>
        </div>
        <div style="background: #fffdfd; border: 1px solid #f3d9f3; border-radius: 14px; padding: 18px;">
            <div style="font-size: 11px; font-weight: 700; color: #777; text-transform: uppercase; margin-bottom: 6px;">Fasilitas Praktik</div>
            <div style="font-size: 14px; color: #8b1e8b; font-weight: 600;">
                5 Laboratorium Utama PPLG
            </div>
        </div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3 style="color: #4a204a; font-size: 20px; font-weight: 700; margin: 0;">Laboratorium &amp; Fasilitas Jurusan</h3>
    @if(session('role') == 'admin')
        <button style="background: #8b1e8b; color: white; border: none; padding: 8px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;">
            + Tambah Lab (Admin)
        </button>
    @endif
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 40px;">
    <!-- Lab 01 -->
    <div class="card" onclick="bukaDetailLab('01 / 05', 'Lab Rekayasa Perangkat Lunak', 'Lab Utama', 'Dilengkapi perangkat komputer praktik untuk pemrograman web (HTML, CSS, JavaScript, PHP, Laravel) serta perancangan dan manajemen basis data relasional.')" style="cursor: pointer; background: #ffffff; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f3d9f3; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 8px 14px; border-radius: 12px;">01</div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 20px; background: #fffdfd;">Lab Utama</div>
            </div>
            <h4 style="margin: 0 0 10px 0; color: #8b1e8b; font-size: 18px; font-weight: 700;">Lab Rekayasa Perangkat Lunak</h4>
            <p style="margin: 0; color: #555; font-size: 13px; line-height: 1.5;">Dilengkapi perangkat komputer praktik untuk pemrograman web (HTML, CSS, JavaScript, PHP, Laravel) serta perancangan dan manajemen basis data relasional.</p>
        </div>
    </div>
    
    <!-- Lab 02 -->
    <div class="card" onclick="bukaDetailLab('02 / 05', 'Lab Pengembangan Web & Mobile', 'Lab Aplikasi', 'Sarana praktik pengembangan aplikasi berbasis web dinamis serta perancangan antarmuka pengguna (UI/UX) menggunakan Figma dan framework modern.')" style="cursor: pointer; background: #ffffff; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f3d9f3; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 8px 14px; border-radius: 12px;">02</div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 20px; background: #fffdfd;">Lab Aplikasi</div>
            </div>
            <h4 style="margin: 0 0 10px 0; color: #8b1e8b; font-size: 18px; font-weight: 700;">Lab Pengembangan Web &amp; Mobile</h4>
            <p style="margin: 0; color: #555; font-size: 13px; line-height: 1.5;">Pengembangan aplikasi berbasis web dan android / mobile.</p>
        </div>
    </div>
    
    <!-- Lab 03 -->
    <div class="card" onclick="bukaDetailLab('03 / 05', 'Lab Basis Data & Cloud', 'Lab Database', 'Digunakan untuk praktik pengelolaan sistem basis data (MySQL), arsitektur server, API, dan deployment aplikasi ke layanan cloud.')" style="cursor: pointer; background: #ffffff; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f3d9f3; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 8px 14px; border-radius: 12px;">03</div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 20px; background: #fffdfd;">Lab Database</div>
            </div>
            <h4 style="margin: 0 0 10px 0; color: #8b1e8b; font-size: 18px; font-weight: 700;">Lab Basis Data &amp; Cloud</h4>
            <p style="margin: 0; color: #555; font-size: 13px; line-height: 1.5;">Pengelolaan database, server, dan jaringan sistem aplikasi.</p>
        </div>
    </div>
    
    <!-- Lab 04 -->
    <div class="card" onclick="bukaDetailLab('04 / 05', 'Lab Mobile & Gim', 'Lab Mobile', 'Sarana praktik pembuatan aplikasi berbasis Android, pemrograman berorientasi objek (PBO), serta pengembangan aset dan logika gim 2D/3D.')" style="cursor: pointer; background: #ffffff; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f3d9f3; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 8px 14px; border-radius: 12px;">04</div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 20px; background: #fffdfd;">Lab Mobile</div>
            </div>
            <h4 style="margin: 0 0 10px 0; color: #8b1e8b; font-size: 18px; font-weight: 700;">Lab Mobile &amp; Gim</h4>
            <p style="margin: 0; color: #555; font-size: 13px; line-height: 1.5;">Sarana praktik pembuatan aplikasi berbasis Android, pemrograman berorientasi objek (PBO), serta pengembangan aset dan logika gim 2D/3D.</p>
        </div>
    </div>

    <!-- Lab 05 -->
    <div class="card" onclick="bukaDetailLab('05 / 05', 'Lab Gim Development', 'Lab Gim', 'Fokus pada pengembangan gim interaktif, pengujian kualitas perangkat lunak (software testing), dan simulasi proyek industri kreatif.')" style="cursor: pointer; background: #ffffff; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f3d9f3; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 8px 14px; border-radius: 12px;">05</div>
                <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 20px; background: #fffdfd;">Lab Gim</div>
            </div>
            <h4 style="margin: 0 0 10px 0; color: #8b1e8b; font-size: 18px; font-weight: 700;">Lab Gim Development</h4>
            <p style="margin: 0; color: #555; font-size: 13px; line-height: 1.5;">Fokus untuk pengembangan gim, pengujian perangkat lunak.</p>
        </div>
    </div>
</div>

<div id="modalDetailLab" onclick="if(event.target.id === 'modalDetailLab') tutupDetailLab()" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 460px; border-radius: 20px; padding: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border: 1px solid #f3d9f3;">
        <div id="detailNomorLab" style="font-size: 11px; font-weight: 700; letter-spacing: 0.8px; color: #a12da1; text-transform: uppercase; margin-bottom: 8px;">
            FASILITAS 01 / 05
        </div>
        <h2 id="detailNamaLab" style="margin: 0 0 8px 0; color: #8b1e8b; font-size: 22px; font-weight: 700;">
            Lab Rekayasa Perangkat Lunak
        </h2>
        <div id="detailKategoriLab" style="font-size: 13px; font-weight: 700; color: #8b1e8b; margin-bottom: 14px;">
            Lab Utama
        </div>
        <p id="detailDeskripsiLab" style="font-size: 14px; color: #444; line-height: 1.6; margin: 0 0 18px 0;">
            Deskripsi fasilitas lab.
        </p>
        <div style="font-size: 12px; color: #888; margin-bottom: 24px;">
            Jurusan PPLG • SMK Negeri 4 Tasikmalaya
        </div>
        <button onclick="tutupDetailLab()" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
            Tutup detail
        </button>
    </div>
</div>

<script>
    function bukaDetailLab(nomor, nama, kategori, deskripsi) {
        document.getElementById('detailNomorLab').innerText = 'FASILITAS ' + nomor;
        document.getElementById('detailNamaLab').innerText = nama;
        document.getElementById('detailKategoriLab').innerText = kategori;
        document.getElementById('detailDeskripsiLab').innerText = deskripsi;
        document.getElementById('modalDetailLab').style.display = 'flex';
    }

    function tutupDetailLab() {
        document.getElementById('modalDetailLab').style.display = 'none';
    }
</script>
@endsection