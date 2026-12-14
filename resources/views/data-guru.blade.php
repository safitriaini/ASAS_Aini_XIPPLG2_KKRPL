@extends('layouts.app')

@section('content')
@php
    $canManageGuru = $isAdmin ?? (session('logged_in') === true && strtolower(trim((string) session('role'))) === 'admin');
    $isEditing = isset($editGuru) && $editGuru;
    $bukaFormOtomatis = $canManageGuru && ($isEditing || $errors->any());

    $resolveFotoGuru = function (?string $foto): ?string {
        if (empty($foto)) {
            return null;
        }

        if (str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
            return $foto;
        }

        if (str_starts_with($foto, 'images/') || str_starts_with($foto, '/images/')) {
            return asset(ltrim($foto, '/'));
        }

        $cleanPath = preg_replace('#^storage/#', '', ltrim($foto, '/'));
        return asset('storage/' . $cleanPath);
    };
@endphp

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div>
            <h2 style="margin: 0; color: #4a204a;">Data Guru PPLG</h2>
            <p style="margin: 4px 0 0 0; color: #777; font-size: 14px;">Klik nama guru untuk melihat detail informasi</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" onclick="resetFilter()" id="btnReset" style="display: none; background: #fcebfd; color: #8b1e8b; border: 1px solid #e2bde2; padding: 10px 18px; border-radius: 12px; font-weight: 600; cursor: pointer;">
                Tampilkan Semua
            </button>
            @if($canManageGuru)
                <button type="button" onclick="bukaModalFormGuru()" style="background: #8b1e8b; color: white; border: none; padding: 10px 18px; border-radius: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                    + Tambah guru
                </button>
            @endif
            <button type="button" onclick="bukaModalCari()" style="background: #8b1e8b; color: white; border: none; padding: 10px 20px; border-radius: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                🔍 Cari guru
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #fcebfd; color: #8b1e8b; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; border: 1px solid #e2bde2;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fff0f0; color: #a12020; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; border: 1px solid #f5c2c2;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fff0f0; color: #a12020; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table id="tabelGuru">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 80px; text-align: center;">Foto</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                    @if($canManageGuru)
                        <th style="width: 140px; text-align: center;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($guru ?? [] as $index => $g)
                @php
                    $fotoUrl = $resolveFotoGuru($g->foto);
                    $namaGuruTampil = $g->nama_guru ?? '-';
                    $namaMapelTampil = optional($g->mapel)->nama_mapel ?? ($g->id_mapel ?? '-');
                @endphp
                <tr class="baris-guru"
                    data-nama="{{ $namaGuruTampil }}"
                    data-nip="{{ $g->nip ?? '' }}"
                    data-mapel="{{ $namaMapelTampil }}"
                    onclick="bukaDetailGuru(@js($namaGuruTampil), @js($g->nip ?? '-'), @js($namaMapelTampil), @js($fotoUrl ?? ''))"
                    style="cursor: pointer; transition: background 0.2s;"
                    onmouseover="this.style.background='#fdf5fd'"
                    onmouseout="this.style.background='transparent'">
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td style="text-align: center;">
                        @if($fotoUrl)
                            <img src="{{ $fotoUrl }}" alt="Foto {{ $namaGuruTampil }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; margin: 0 auto; display: block;">
                        @else
                            <div style="width: 40px; height: 40px; background-color: #000000; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ffffff" style="width: 22px; height: 22px;">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        @endif
                    </td>
                    <td>{{ $g->nip ?: '-' }}</td>
                    <td><strong>{{ $namaGuruTampil }}</strong></td>
                    <td>
                        <span style="background: #f3e2f3; color: #6a2a6a; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                            {{ $namaMapelTampil }}
                        </span>
                    </td>
                    @if($canManageGuru)
                        <td style="text-align: center;" onclick="event.stopPropagation()">
                            <div style="display: inline-flex; gap: 6px; align-items: center; justify-content: center;">
                                <a href="{{ route('data-guru', ['edit' => $g->id_guru]) }}" style="background: #fcebfd; color: #8b1e8b; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600;">
                                    Edit
                                </a>
                                <form action="{{ route('data-guru.destroy', $g->id_guru) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data guru ini?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #ffe8e8; color: #b42323; border: 1px solid #f5c2c2; padding: 6px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $canManageGuru ? 6 : 5 }}" style="text-align: center; color: #777; padding: 20px;">Belum ada data guru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($canManageGuru)
<div id="modalFormGuru" onclick="tutupModalLuar(event, 'modalFormGuru')" style="display: {{ $bukaFormOtomatis ? 'flex' : 'none' }}; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 9999; align-items: center; justify-content: center; padding: 20px; overflow-y: auto;">
    <div style="background: #ffffff; width: 100%; max-width: 540px; border-radius: 20px; padding: 28px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border: 1px solid #f3d9f3; max-height: 90vh; overflow-y: auto;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.8px; color: #a12da1; text-transform: uppercase; margin-bottom: 6px;">
            KELOLA DATA GURU PPLG
        </div>
        <h2 style="margin: 0 0 6px 0; color: #8b1e8b; font-size: 22px; font-weight: 700;">
            {{ $isEditing ? 'Edit data guru' : 'Tambah data guru' }}
        </h2>
        <p style="margin: 0 0 18px 0; font-size: 13px; color: #555;">
            {{ $isEditing ? 'Perbarui informasi guru lalu klik simpan perubahan.' : 'Isi formulir di bawah ini untuk menambahkan data guru baru.' }}
        </p>

        <form
            action="{{ $isEditing ? route('data-guru.update', $editGuru->id_guru) : route('data-guru.store') }}"
            method="POST"
            enctype="multipart/form-data"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px;"
        >
            @csrf
            @if($isEditing)
                @method('PUT')
            @endif

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">ID Guru *</label>
                <input type="text" name="id_guru" value="{{ old('id_guru', $editGuru->id_guru ?? '') }}" required placeholder="Contoh: G_010" style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">NIP</label>
                <input type="text" name="nip" value="{{ old('nip', $editGuru->nip ?? '') }}" placeholder="NIP guru" style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Nama Guru *</label>
                <input type="text" name="nama_guru" value="{{ old('nama_guru', $editGuru->nama_guru ?? '') }}" required placeholder="Nama lengkap guru" style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">ID Mapel</label>
                <input
                    type="text"
                    id="inputIdMapel"
                    name="id_mapel"
                    value="{{ old('id_mapel', $editGuru->id_mapel ?? '') }}"
                    placeholder="Contoh: M_010"
                    style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;"
                >
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Mata Pelajaran *</label>
                @php
                    $mapelDipilih = old('mata_pelajaran', optional($editGuru->mapel ?? null)->nama_mapel ?? ($editGuru->id_mapel ?? ''));
                @endphp
                <input
                    type="text"
                    id="inputNamaMapel"
                    name="mata_pelajaran"
                    list="daftarMapel"
                    autocomplete="off"
                    oninput="sinkronIdMapel(this.value)"
                    value="{{ $mapelDipilih }}"
                    required
                    placeholder="Pilih atau ketik mata pelajaran"
                    style="width: 100%; padding: 10px 12px; border: 1px solid #e2bde2; border-radius: 10px; background: #fff; box-sizing: border-box;"
                >
                <datalist id="daftarMapel">
                    @foreach(($mapels ?? []) as $m)
                        <option value="{{ $m->nama_mapel }}" data-id="{{ $m->id_mapel }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Foto Guru</label>
                <input type="file" name="foto" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #e2bde2; border-radius: 10px; background: #fff; box-sizing: border-box;">
                @php
                    $editFotoUrl = $isEditing ? $resolveFotoGuru($editGuru->foto) : null;
                @endphp
                @if($editFotoUrl)
                    <div style="margin-top: 6px; display: flex; align-items: center; gap: 8px;">
                        <img src="{{ $editFotoUrl }}" alt="Foto {{ $editGuru->nama_guru }}" style="width: 34px; height: 34px; object-fit: cover; border-radius: 50%;">
                        <span style="font-size: 12px; color: #666;">Foto saat ini</span>
                    </div>
                @endif
            </div>

            <div style="grid-column: 1 / -1; display: flex; flex-direction: column; gap: 10px; margin-top: 6px;">
                <button type="submit" style="width: 100%; background: #8b1e8b; color: #fff; border: none; padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
                    {{ $isEditing ? 'Simpan Perubahan' : '+ Tambah Guru' }}
                </button>
                @if($isEditing)
                    <a href="{{ route('data-guru') }}" style="width: 100%; text-align: center; padding: 11px; border-radius: 12px; background: #f3e5f5; color: #4a204a; text-decoration: none; font-size: 13px; font-weight: 600; box-sizing: border-box;">
                        Batal Edit
                    </a>
                @else
                    <button type="button" onclick="tutupModalFormGuru()" style="width: 100%; background: #f3e5f5; color: #4a204a; border: none; padding: 11px; border-radius: 12px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        Tutup form
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>
@endif

<div id="modalDetailGuru" onclick="tutupModalLuar(event, 'modalDetailGuru')" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 20px; padding: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border: 1px solid #f3d9f3;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.8px; color: #a12da1; text-transform: uppercase; margin-bottom: 8px;">
            DATA GURU PPLG
        </div>

        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 20px;">
            <img id="detailFotoGuru" src="" alt="Foto Guru" style="display: none; width: 64px; height: 64px; object-fit: cover; border-radius: 50%; border: 2px solid #efd5ef;">
            <h2 id="detailNamaGuru" style="margin: 0; color: #8b1e8b; font-size: 22px; font-weight: 700;">
                Nama Guru
            </h2>
        </div>

        <div style="margin-bottom: 14px;">
            <div style="font-size: 12px; color: #777; margin-bottom: 2px;">NIP</div>
            <div id="detailNipGuru" style="font-size: 14px; color: #333; font-weight: 500;">-</div>
        </div>

        <div style="margin-bottom: 18px;">
            <div style="font-size: 12px; color: #777; margin-bottom: 2px;">Mata pelajaran</div>
            <div id="detailMapelGuru" style="font-size: 14px; color: #333; font-weight: 500;">-</div>
        </div>

        <div style="font-size: 12px; color: #888; margin-bottom: 24px;">
            SMK Negeri 4 Tasikmalaya
        </div>

        <button type="button" onclick="tutupDetailGuru()" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
            Tutup detail
        </button>
    </div>
</div>

<div id="modalCariGuru" onclick="tutupModalLuar(event, 'modalCariGuru')" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.45); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 20px; padding: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); border: 1px solid #f3d9f3;">
        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.8px; color: #a12da1; text-transform: uppercase; margin-bottom: 8px;">
            PENCARIAN DATA GURU
        </div>
        <h2 style="margin: 0 0 8px 0; color: #8b1e8b; font-size: 24px; font-weight: 700;">
            Cari guru
        </h2>
        <p style="margin: 0 0 16px 0; font-size: 13px; color: #555;">
            Ketik nama guru, NIP, atau mata pelajaran untuk menyaring data.
        </p>

        <div style="margin-bottom: 18px;">
            <input
                type="text"
                id="inputCariGuru"
                oninput="filterGuruKetik(this.value)"
                placeholder="Ketik nama atau mata pelajaran..."
                style="width: 100%; padding: 12px 14px; border: 1px solid #e2bde2; border-radius: 12px; font-size: 14px; box-sizing: border-box; outline: none;"
            >
        </div>

        <button type="button" onclick="tutupModalCari()" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
            Tutup pencarian
        </button>
    </div>
</div>

<script>
    function bukaModalFormGuru() {
        const modal = document.getElementById('modalFormGuru');
        if (modal) {
            modal.style.display = 'flex';
        }
    }

    function tutupModalFormGuru() {
        const modal = document.getElementById('modalFormGuru');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    function bukaDetailGuru(nama, nip, mapel, fotoUrl = '') {
        document.getElementById('detailNamaGuru').innerText = nama;
        document.getElementById('detailNipGuru').innerText = nip;
        document.getElementById('detailMapelGuru').innerText = mapel;

        const fotoEl = document.getElementById('detailFotoGuru');
        if (fotoUrl) {
            fotoEl.src = fotoUrl;
            fotoEl.alt = 'Foto ' + nama;
            fotoEl.style.display = 'block';
        } else {
            fotoEl.removeAttribute('src');
            fotoEl.style.display = 'none';
        }

        document.getElementById('modalDetailGuru').style.display = 'flex';
    }

    function tutupDetailGuru() {
        document.getElementById('modalDetailGuru').style.display = 'none';
    }

    function bukaModalCari() {
        document.getElementById('modalCariGuru').style.display = 'flex';
        setTimeout(() => {
            const input = document.getElementById('inputCariGuru');
            if (input) input.focus();
        }, 50);
    }

    function tutupModalCari() {
        document.getElementById('modalCariGuru').style.display = 'none';
    }

    function tutupModalLuar(event, modalId) {
        if (event.target.id === modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
    }

    function filterGuruKetik(kataKunci) {
        const keyword = (kataKunci || '').toLowerCase().trim();
        const baris = document.querySelectorAll('.baris-guru');

        baris.forEach(row => {
            const nama = (row.getAttribute('data-nama') || '').toLowerCase();
            const nip = (row.getAttribute('data-nip') || '').toLowerCase();
            const mapel = (row.getAttribute('data-mapel') || '').toLowerCase();

            const cocok = !keyword
                || nama.includes(keyword)
                || nip.includes(keyword)
                || mapel.includes(keyword);

            row.style.display = cocok ? '' : 'none';
        });

        document.getElementById('btnReset').style.display = keyword ? 'inline-block' : 'none';
    }

    function resetFilter() {
        const input = document.getElementById('inputCariGuru');
        if (input) input.value = '';
        filterGuruKetik('');
    }
    function sinkronIdMapel(namaMapel) {
        const inputId = document.getElementById('inputIdMapel');
        const options = document.querySelectorAll('#daftarMapel option');
        if (!inputId) return;

        const keyword = (namaMapel || '').trim().toLowerCase();
        for (const opt of options) {
            if ((opt.value || '').trim().toLowerCase() === keyword) {
                inputId.value = opt.getAttribute('data-id') || '';
                return;
            }
        }
    }
</script>
@endsection