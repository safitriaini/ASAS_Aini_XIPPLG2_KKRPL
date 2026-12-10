@extends('layouts.app')

@section('content')
@php
    $canManageGuru = $isAdmin ?? (session('logged_in') === true && strtolower(trim((string) session('role'))) === 'admin');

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
        <div style="display: flex; gap: 10px;">
            <button type="button" onclick="resetFilter()" id="btnReset" style="display: none; background: #fcebfd; color: #8b1e8b; border: 1px solid #e2bde2; padding: 10px 18px; border-radius: 12px; font-weight: 600; cursor: pointer;">
                Tampilkan Semua
            </button>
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

    @if($canManageGuru)
        {{-- Form Tambah / Edit Guru + Upload Foto (Khusus Admin) --}}
        <form
            action="{{ isset($editGuru) && $editGuru ? route('data-guru.update', $editGuru->id) : route('data-guru.store') }}"
            method="POST"
            enctype="multipart/form-data"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 24px; padding: 18px; background: #fdf7fd; border: 1px solid #efd5ef; border-radius: 16px;"
        >
            @csrf
            @if(isset($editGuru) && $editGuru)
                @method('PUT')
            @endif

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">NIP</label>
                <input type="text" name="nip" value="{{ old('nip', $editGuru->nip ?? '') }}" placeholder="NIP guru" style="width: 100%; padding: 10px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Nama Guru *</label>
                <input type="text" name="nama_guru" value="{{ old('nama_guru', $editGuru->nama_guru ?? '') }}" required placeholder="Nama lengkap guru" style="width: 100%; padding: 10px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Mata Pelajaran *</label>
                <input type="text" name="mapel" value="{{ old('mapel', $editGuru->mapel ?? '') }}" required placeholder="Contoh: Android / Laravel" style="width: 100%; padding: 10px; border: 1px solid #e2bde2; border-radius: 10px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; color: #4a204a;">Foto Guru</label>
                <input type="file" name="foto" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #e2bde2; border-radius: 10px; background: #fff; box-sizing: border-box;">
                @php
                    $editFotoUrl = (isset($editGuru) && $editGuru) ? $resolveFotoGuru($editGuru->foto) : null;
                @endphp
                @if($editFotoUrl)
                    <div style="margin-top: 6px; display: flex; align-items: center; gap: 8px;">
                        <img src="{{ $editFotoUrl }}" alt="Foto {{ $editGuru->nama_guru }}" style="width: 34px; height: 34px; object-fit: cover; border-radius: 50%;">
                        <span style="font-size: 12px; color: #666;">Foto saat ini</span>
                    </div>
                @endif
            </div>

            <div style="grid-column: 1 / -1; display: flex; gap: 10px; align-items: center;">
                <button type="submit" style="background: #8b1e8b; color: #fff; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; cursor: pointer;">
                    {{ (isset($editGuru) && $editGuru) ? 'Simpan Perubahan' : '+ Tambah Guru' }}
                </button>
                @if(isset($editGuru) && $editGuru)
                    <a href="{{ route('data-guru') }}" style="padding: 10px 14px; border-radius: 10px; background: #f3e5f5; color: #4a204a; text-decoration: none; font-size: 13px;">Batal Edit</a>
                @endif
            </div>
        </form>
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
                @endphp
                <tr class="baris-guru"
                    data-mapel="{{ $g->mapel }}"
                    onclick="bukaDetailGuru(@js($g->nama_guru), @js($g->nip ?? '-'), @js($g->mapel), @js($fotoUrl ?? ''))"
                    style="cursor: pointer; transition: background 0.2s;"
                    onmouseover="this.style.background='#fdf5fd'"
                    onmouseout="this.style.background='transparent'">
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td style="text-align: center;">
                        @if($fotoUrl)
                            <img src="{{ $fotoUrl }}" alt="Foto {{ $g->nama_guru }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%; margin: 0 auto; display: block;">
                        @else
                            <div style="width: 40px; height: 40px; background-color: #000000; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ffffff" style="width: 22px; height: 22px;">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        @endif
                    </td>
                    <td>{{ $g->nip ?? '-' }}</td>
                    <td><strong>{{ $g->nama_guru }}</strong></td>
                    <td>
                        <span style="background: #f3e2f3; color: #6a2a6a; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500;">
                            {{ $g->mapel }}
                        </span>
                    </td>
                    @if($canManageGuru)
                        <td style="text-align: center;" onclick="event.stopPropagation()">
                            <div style="display: inline-flex; gap: 6px; align-items: center; justify-content: center;">
                                <a href="{{ route('data-guru', ['edit' => $g->id]) }}" style="background: #fcebfd; color: #8b1e8b; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600;">
                                    Edit
                                </a>
                                <form action="{{ route('data-guru.destroy', $g->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data guru ini?')" style="margin: 0;">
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
        <p style="margin: 0 0 18px 0; font-size: 13px; color: #555;">
            Pilih kata kunci untuk mencoba pencarian berdasarkan mata pelajaran.
        </p>

        <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 18px;">
            <button type="button" onclick="filterMapel('Design Figma')" style="width: 100%; text-align: left; background: #fdf7fd; border: 1px solid #efd5ef; color: #8b1e8b; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Design Figma
            </button>
            <button type="button" onclick="filterMapel('Gim')" style="width: 100%; text-align: left; background: #fdf7fd; border: 1px solid #efd5ef; color: #8b1e8b; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Gim
            </button>
            <button type="button" onclick="filterMapel('Android')" style="width: 100%; text-align: left; background: #fdf7fd; border: 1px solid #efd5ef; color: #8b1e8b; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Android
            </button>
            <button type="button" onclick="filterMapel('Laravel')" style="width: 100%; text-align: left; background: #fdf7fd; border: 1px solid #efd5ef; color: #8b1e8b; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Laravel
            </button>
        </div>

        <div style="font-size: 12px; color: #888; margin-bottom: 18px;">
            Simulasi prototype • pilih kata kunci di atas.
        </div>

        <button type="button" onclick="tutupModalCari()" style="width: 100%; background: #8b1e8b; color: #ffffff; border: none; padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 600; cursor: pointer;">
            Tutup pencarian
        </button>
    </div>
</div>

<script>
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
    }

    function tutupModalCari() {
        document.getElementById('modalCariGuru').style.display = 'none';
    }

    function tutupModalLuar(event, modalId) {
        if (event.target.id === modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
    }

    function filterMapel(kataKunci) {
        const baris = document.querySelectorAll('.baris-guru');
        baris.forEach(row => {
            const mapel = (row.getAttribute('data-mapel') || '').toLowerCase();
            if (mapel.includes(kataKunci.toLowerCase())) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        document.getElementById('btnReset').style.display = 'inline-block';
        tutupModalCari();
    }

    function resetFilter() {
        const baris = document.querySelectorAll('.baris-guru');
        baris.forEach(row => {
            row.style.display = '';
        });
        document.getElementById('btnReset').style.display = 'none';
    }
</script>
@endsection