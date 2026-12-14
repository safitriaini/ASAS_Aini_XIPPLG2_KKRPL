<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    private function isAdmin(): bool
    {
        return session('logged_in') === true
            && strtolower(trim((string) session('role'))) === 'admin';
    }

    public function index(Request $request)
    {
        $isAdmin = $this->isAdmin();
        $query = Guru::with('mapel');

        if ($request->filled('cari')) {
            $cari = trim((string) $request->cari);
            $query->where(function ($q) use ($cari) {
                $q->where('id_guru', 'like', "%{$cari}%")
                  ->orWhere('nip', 'like', "%{$cari}%")
                  ->orWhere('nama_guru', 'like', "%{$cari}%")
                  ->orWhereHas('mapel', function ($m) use ($cari) {
                      $m->where('nama_mapel', 'like', "%{$cari}%")
                        ->orWhere('id_mapel', 'like', "%{$cari}%");
                  });
            });
        }

        $guru = $query->orderBy('id_guru', 'asc')->get();
        $mapels = Mapel::orderBy('id_mapel', 'asc')->get();

        $editGuru = null;
        if ($isAdmin && $request->filled('edit')) {
            $editGuru = Guru::find($request->query('edit'));
        }

        return view('data-guru', compact('guru', 'mapels', 'editGuru', 'isAdmin'));
    }

    private function resolveOrCreateMapelId(?string $inputMapel, ?string $inputIdMapel = null): ?string
    {
        $idMapel = trim((string) ($inputIdMapel ?? ''));
        $namaMapel = trim((string) ($inputMapel ?? ''));

        // Cek apakah mapel sudah ada berdasarkan nama_mapel
        if ($namaMapel !== '') {
            $existingByName = Mapel::where('nama_mapel', $namaMapel)->first();
            if ($existingByName) {
                return $existingByName->id_mapel;
            }
        }

        // Cek apakah id_mapel sudah ada di tbl_mapel
        if ($idMapel !== '') {
            $existingById = Mapel::find($idMapel);
            if ($existingById) {
                return $existingById->id_mapel;
            }

            // Jika id_mapel & nama_mapel baru diisi, buat otomatis di tbl_mapel
            if ($namaMapel !== '') {
                Mapel::create([
                    'id_mapel' => $idMapel,
                    'nama_mapel' => $namaMapel,
                ]);
                return $idMapel;
            }
        }

        // Jika nama_mapel diisi sebagai kode id_mapel langsung
        if ($namaMapel !== '') {
            $existingDirect = Mapel::find($namaMapel);
            if ($existingDirect) {
                return $existingDirect->id_mapel;
            }
        }

        return null;
    }

    public function store(Request $request)
    {
        if (!$this->isAdmin()) {
            return redirect()->route('data-guru')->with('error', 'Hanya admin yang dapat menambah data guru.');
        }

        $validated = $request->validate([
            'id_guru' => 'required|string|max:20|unique:tbl_guru,id_guru',
            'id_mapel' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:50',
            'nama_guru' => 'required|string|max:120',
            'mata_pelajaran' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $idMapel = $this->resolveOrCreateMapelId($validated['mata_pelajaran'], $validated['id_mapel'] ?? null);
        if (!$idMapel) {
            return back()->withInput()->withErrors([
                'id_mapel' => 'Untuk mata pelajaran baru, isi juga ID Mapel (contoh: M_010).',
            ]);
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-guru', 'public');
        }

        Guru::create([
            'id_guru' => trim($validated['id_guru']),
            'nip' => !empty($validated['nip']) ? trim($validated['nip']) : null,
            'nama_guru' => trim($validated['nama_guru']),
            'id_mapel' => $idMapel,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        if (!$this->isAdmin()) {
            return redirect()->route('data-guru')->with('error', 'Hanya admin yang dapat mengubah data guru.');
        }

        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'id_guru' => 'required|string|max:20|unique:tbl_guru,id_guru,' . $guru->id_guru . ',id_guru',
            'id_mapel' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:50',
            'nama_guru' => 'required|string|max:120',
            'mata_pelajaran' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $idMapel = $this->resolveOrCreateMapelId($validated['mata_pelajaran'], $validated['id_mapel'] ?? null);
        if (!$idMapel) {
            return back()->withInput()->withErrors([
                'id_mapel' => 'Untuk mata pelajaran baru, isi juga ID Mapel (contoh: M_010).',
            ]);
        }

        $dataUpdate = [
            'id_guru' => trim($validated['id_guru']),
            'nip' => !empty($validated['nip']) ? trim($validated['nip']) : null,
            'nama_guru' => trim($validated['nama_guru']),
            'id_mapel' => $idMapel,
        ];

        if ($request->hasFile('foto')) {
            if (!empty($guru->foto) && Storage::disk('public')->exists($guru->foto)) {
                Storage::disk('public')->delete($guru->foto);
            }
            $dataUpdate['foto'] = $request->file('foto')->store('foto-guru', 'public');
        }

        $guru->update($dataUpdate);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->route('data-guru')->with('error', 'Hanya admin yang dapat menghapus data guru.');
        }

        $guru = Guru::findOrFail($id);
        if (!empty($guru->foto) && Storage::disk('public')->exists($guru->foto)) {
            Storage::disk('public')->delete($guru->foto);
        }
        $guru->delete();

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil dihapus.');
    }
}