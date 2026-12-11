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
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('id_guru', 'like', "%{$cari}%")
                  ->orWhere('id_mapel', 'like', "%{$cari}%")
                  ->orWhere('nama', 'like', "%{$cari}%")
                  ->orWhere('nip', 'like', "%{$cari}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$cari}%")
                  ->orWhereHas('mapel', function ($m) use ($cari) {
                      $m->where('nama_mata_pelajaran', 'like', "%{$cari}%");
                  });
            });
        }

        $guru = $query->orderBy('id_guru')->get();
        $mapels = Mapel::orderBy('id_mapel')->get();
        $editGuru = null;

        if ($isAdmin && $request->filled('edit')) {
            $editGuru = Guru::find($request->query('edit'));
        }

        return view('data-guru', compact('guru', 'mapels', 'editGuru', 'isAdmin'));
    }

    public function store(Request $request)
    {
        if (!$this->isAdmin()) {
            return redirect()->route('data-guru')->with('error', 'Hanya admin yang dapat menambah data guru.');
        }

        $validated = $request->validate([
            'id_guru' => 'required|string|max:20|unique:gurus,id_guru',
            'id_mapel' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:50',
            'nama' => 'required|string|max:120',
            'mata_pelajaran' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['id_guru'] = trim($validated['id_guru']);
        $validated['id_mapel'] = !empty($validated['id_mapel']) ? trim($validated['id_mapel']) : null;
        $validated['mata_pelajaran'] = trim($validated['mata_pelajaran']);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-guru', 'public');
        }

        Guru::create($validated);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        if (!$this->isAdmin()) {
            return redirect()->route('data-guru')->with('error', 'Hanya admin yang dapat mengubah data guru.');
        }

        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'id_guru' => 'required|string|max:20|unique:gurus,id_guru,' . $guru->id_guru . ',id_guru',
            'id_mapel' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:50',
            'nama' => 'required|string|max:120',
            'mata_pelajaran' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['id_guru'] = trim($validated['id_guru']);
        $validated['id_mapel'] = !empty($validated['id_mapel']) ? trim($validated['id_mapel']) : null;
        $validated['mata_pelajaran'] = trim($validated['mata_pelajaran']);

        if ($request->hasFile('foto')) {
            if (!empty($guru->foto) && Storage::disk('public')->exists($guru->foto)) {
                Storage::disk('public')->delete($guru->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto-guru', 'public');
        }

        $guru->update($validated);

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