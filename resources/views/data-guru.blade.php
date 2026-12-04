@extends('layouts.app')
@section('title', 'Data Guru')
@section('content')
    <div class="page-title">
        <h2>Data Guru</h2>
        <p>Daftar Identitas Guru Beserta Mata Pelajaran</p>
    </div>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h3 style="margin: 0;">Tabel Data Guru PPLG</h3>
            <input type="text" placeholder="Cari NIP, nama, atau mapel..." style="padding: 8px 12px; width: 250px; border: 1px solid #d8bdd8; border-radius: 6px; font-size: 13px; outline: none;">
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 80px; text-align: center;">Foto</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guru ?? [] as $index => $g)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                  <td style="text-align: center;">
    <div style="width: 40px; height: 40px; background-color: #000000; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ffffff" style="width: 22px; height: 22px;">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
    </div>
</td>
                    <td>{{ $g->nip }}</td>
                    <td><strong>{{ $g->nama_guru }}</strong></td>
                   <td><span style="background: #f3e2f3; color: #6a2a6a; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500;">{{ $g->mapel ?? $g->mata_pelajaran ?? $g->mapel_ajar ?? 'Mata Pelajaran' }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #777; padding: 20px;">Belum ada data guru di database.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection