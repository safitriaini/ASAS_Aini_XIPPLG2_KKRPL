@extends('layouts.app')

@section('content')
@php
    $canManageLab = $isAdmin ?? (
        session('logged_in') === true
        && strtolower(trim((string) session('role'))) === 'admin'
    );

    $defaultLabs = [
        [
            'nomor' => '01',
            'badge' => 'Lab Utama',
            'nama' => 'Lab Rekayasa Perangkat Lunak',
            'deskripsi' => 'Dilengkapi perangkat komputer praktik untuk pemrograman web (HTML, CSS, JavaScript, PHP, Laravel) serta perancangan dan manajemen basis data relasional.',
        ],
        [
            'nomor' => '02',
            'badge' => 'Lab Aplikasi',
            'nama' => 'Lab Pengembangan Web & Mobile',
            'deskripsi' => 'Pengembangan aplikasi berbasis web dan android / mobile.',
        ],
        [
            'nomor' => '03',
            'badge' => 'Lab Database',
            'nama' => 'Lab Basis Data & Cloud',
            'deskripsi' => 'Pengelolaan database, server, dan jaringan sistem aplikasi.',
        ],
        [
            'nomor' => '04',
            'badge' => 'Lab Mobile',
            'nama' => 'Lab Mobile & Gim',
            'deskripsi' => 'Sarana praktik pembuatan aplikasi berbasis Android, pemrograman berorientasi objek (PBO), serta pengembangan aset dan logika gim 2D/3D.',
        ],
        [
            'nomor' => '05',
            'badge' => 'Lab Gim',
            'nama' => 'Lab Gim Development',
            'deskripsi' => 'Fokus untuk pengembangan gim, pengujian perangkat lunak.',
        ],
    ];

    $labsList = $labs ?? [];
    if (empty($labsList) && file_exists(storage_path('app/dashboard-labs.json'))) {
        $decodedLabs = json_decode(file_get_contents(storage_path('app/dashboard-labs.json')), true);
        if (is_array($decodedLabs)) {
            $labsList = $decodedLabs;
        }
    }
    if (empty($labsList) && !file_exists(storage_path('app/dashboard-labs.json'))) {
        $labsList = $defaultLabs;
    }

    $totalLabs = count($labsList);
@endphp

<div style="margin-bottom: 24px; padding: 14px 20px; background: #fcebfd; border-radius: 14px; border: 1px solid #efd5ef; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div>
        Selamat datang, <strong>{{ session('username', 'Pengunjung') }}</strong>!
        Status Akses:
        @if($canManageLab)
            <span style="background: #8b1e8b; color: white; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Administrator</span>
        @else
            <span style="background: #a12da1; color: white; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">Public / Siswa</span>
        @endif
    </div>
    <a href="{{ route('login') }}" style="color: #8b1e8b; font-size: 13px; font-weight: 600; text-decoration: none;">Keluar / Ganti Akun</a>
</div>

<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="color: #4a204a; margin: 0 0 4px 0; font-size: 26px; font-weight: 700;">Dashboard</h2>
        <p style="color: #666; font-size: 14px; margin: 0;">Profil Singkat &amp; Informasi Laboratorium / Fasilitas Jurusan PPLG</p>
    </div>

    @if($canManageLab)
        <button type="button" onclick="bukaModalTambahLab()" style="background: #8b1e8b; color: #ffffff; border: none; padding: 10px 18px; border-radius: 12px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            + Tambah Lab
        </button>
    @endif
</div>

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
                {{ $totalLabs }} Laboratorium Utama PPLG
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 40px;">
    @foreach($labsList as $index => $lab)
        @php
            $nomorLab = $lab['nomor'] ?? str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $badgeLab = $lab['badge'] ?? 'Lab PPLG';
            $namaLab = $lab['nama'] ?? '-';
            $deskripsiLab = $lab['deskripsi'] ?? '-';
            $labelUrutan = $nomorLab . ' / ' . str_pad((string) max($totalLabs, 1), 2, '0', STR_PAD_LEFT);
        @endphp
        <div class="card"
            onclick="bukaDetailLab(@js($labelUrutan), @js($namaLab), @js($badgeLab), @js($deskripsiLab))"
            style="cursor: pointer; background: #ffffff; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #f3d9f3; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s;"
            onmouseover="this.style.transform='translateY(-4px)'"
            onmouseout="this.style.transform='translateY(0)'">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 15px; flex-wrap: wrap;">
                    <div style="background: #fcebfd; color: #a12da1; font-weight: bold; font-size: 16px; padding: 8px 14px; border-radius: 12px;">{{ $nomorLab }}</div>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <div style="border: 1px solid #f0d0f0; color: #a12da1; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 20px; background: #fffdfd;">{{ $badgeLab }}</div>
                        @if($canManageLab)
                            <button
                                type="button"
                                onclick="event.stopPropagation(); bukaModalEditLab({{ $index }}, @js($nomorLab), @js($badgeLab), @js($namaLab), @js($deskripsiLab))"
                                style="background: #fcebfd; color: #8b1e8b; border: 1px solid #e2bde2; padding: 5px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;"
                            >
                                Edit
                            </button>
                            <form action="{{ route('dashboard.lab.destroy', $index) }}" method="POST" onclick="event.stopPropagation()" onsubmit="return confirm('Yakin ingin menghapus data lab ini?')" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #ffe8e8; color: #b42323; border: 1px solid #f5c2c2; padding: 5px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                <h4 style="margin: 0 0 10px 0; color: #8b1e8b; font-size: 18px; font-weight: 700;">{{ $namaLab }}</h4>
                <p style="margin: 0; color: #555; font-size: 13px; line-height: 1.5;">{{ $deskripsiLab }}</p>
            </div>
        </div>
    @endforeach
</div>

@if($canManageLab)
<div id="modalTambahLab" onclick="if(event.target.id === 'modalTambahLab') tutupModalTambahLab()" style="display: {{ $errors->any() ? 'flex' : 'none' }}; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 480px; border-radius: 20px; padding: 28px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border: 1px solid #f3d9f3;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.8px; color: #a12da1; text-transform: uppercase; margin-bottom: 6px;">
            KELOLA DASHBOARD PPLG
        </div>
        <h2 style="margin: 0 0 6px 0; color: #8b1e8b; font-size: 22px; font-weight: 700;">
            Tambah Lab
        </h2>
        <p style="margin: 0 0 18px 0; font-size: 13px; color: #555;">
            Tambahkan data laboratorium baru yang akan muncul di halaman Dashboard.
        </p>

        <form action="{{ route('dashboard.lab.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf

            <div style="display: grid; grid-template-columns: 110px 1fr; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Nomor</label>
                    <input type="text" name="nomor" value="{{ old('nomor', str_pad((string) ($totalLabs + 1), 2, '0', STR_PAD_LEFT)) }}" placeholder="06" style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Kategori / Badge *</label>
                    <input type="text" name="badge" value="{{ old('badge') }}" required placeholder="Contoh: Lab Jaringan" style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Nama Lab *</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Lab Jaringan & Keamanan" style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Deskripsi *</label>
                <textarea name="deskripsi" rows="3" required placeholder="Tuliskan fasilitas dan fungsi laboratorium..." style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box; resize: vertical;">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 4px;">
                <button type="submit" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
                    Simpan Lab
                </button>
                <button type="button" onclick="tutupModalTambahLab()" style="width: 100%; background: #f3e5f5; color: #4a204a; border: none; padding: 11px; border-radius: 12px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Tutup
                </button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditLab" onclick="if(event.target.id === 'modalEditLab') tutupModalEditLab()" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 480px; border-radius: 20px; padding: 28px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border: 1px solid #f3d9f3;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.8px; color: #a12da1; text-transform: uppercase; margin-bottom: 6px;">
            KELOLA DASHBOARD PPLG
        </div>
        <h2 style="margin: 0 0 6px 0; color: #8b1e8b; font-size: 22px; font-weight: 700;">
            Edit Lab
        </h2>
        <p style="margin: 0 0 18px 0; font-size: 13px; color: #555;">
            Perbarui informasi laboratorium lalu klik simpan perubahan.
        </p>

        <form id="formEditLab" action="" method="POST" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 110px 1fr; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Nomor</label>
                    <input id="editNomorLab" type="text" name="nomor" style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Kategori / Badge *</label>
                    <input id="editBadgeLab" type="text" name="badge" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Nama Lab *</label>
                <input id="editNamaLab" type="text" name="nama" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Deskripsi *</label>
                <textarea id="editDeskripsiLab" name="deskripsi" rows="3" required style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 4px;">
                <button type="submit" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
                    Simpan Perubahan
                </button>
                <button type="button" onclick="tutupModalEditLab()" style="width: 100%; background: #f3e5f5; color: #4a204a; border: none; padding: 11px; border-radius: 12px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endif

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
    const baseUpdateLabUrl = "{{ url('/dashboard/lab') }}";

    function bukaModalTambahLab() {
        const modal = document.getElementById('modalTambahLab');
        if (modal) modal.style.display = 'flex';
    }

    function tutupModalTambahLab() {
        const modal = document.getElementById('modalTambahLab');
        if (modal) modal.style.display = 'none';
    }

    function bukaModalEditLab(index, nomor, badge, nama, deskripsi) {
        const form = document.getElementById('formEditLab');
        const modal = document.getElementById('modalEditLab');
        if (form) form.action = `${baseUpdateLabUrl}/${index}`;
        document.getElementById('editNomorLab').value = nomor || '';
        document.getElementById('editBadgeLab').value = badge || '';
        document.getElementById('editNamaLab').value = nama || '';
        document.getElementById('editDeskripsiLab').value = deskripsi || '';
        if (modal) modal.style.display = 'flex';
    }

    function tutupModalEditLab() {
        const modal = document.getElementById('modalEditLab');
        if (modal) modal.style.display = 'none';
    }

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