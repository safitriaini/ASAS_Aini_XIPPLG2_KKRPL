<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JurusanController extends Controller
{
    private function isAdmin(): bool
    {
        return session('logged_in') === true
            && strtolower(trim((string) session('role'))) === 'admin';
    }

    private function daftarGuruAwal(): array
    {
        return [
            [
                'id' => 'default-1',
                'nip' => '198805122015031002',
                'nama_guru' => 'Lisye Diana Inggriani S.Kom',
                'mapel' => 'Android',
                'foto' => null,
            ],
            [
                'id' => 'default-2',
                'nip' => '199108202019022004',
                'nama_guru' => 'Andi Moh Permadi',
                'mapel' => 'Design Figma',
                'foto' => null,
            ],
            [
                'id' => 'default-3',
                'nip' => '198703152014021001',
                'nama_guru' => 'Bintang Anugrahing Widhi',
                'mapel' => 'Laravel',
                'foto' => null,
            ],
            [
                'id' => 'default-4',
                'nip' => '199108202019022004',
                'nama_guru' => 'Suminar',
                'mapel' => 'Aplikasi',
                'foto' => null,
            ],
            [
                'id' => 'default-5',
                'nip' => '198703152014021001',
                'nama_guru' => 'Deni Maulana',
                'mapel' => 'Database',
                'foto' => null,
            ],
            [
                'id' => 'default-6',
                'nip' => '199108202019022004',
                'nama_guru' => 'Imas',
                'mapel' => 'Gim',
                'foto' => null,
            ],
            [
                'id' => 'default-7',
                'nip' => '198703152014021001',
                'nama_guru' => 'Adi Lasan S.T',
                'mapel' => 'Backend Frontend',
                'foto' => null,
            ],
            [
                'id' => 'default-8',
                'nip' => '199108202019022004',
                'nama_guru' => 'Taufik',
                'mapel' => 'Gim',
                'foto' => null,
            ],
            [
                'id' => 'default-9',
                'nip' => '198703152014021001',
                'nama_guru' => 'Zul',
                'mapel' => 'Software',
                'foto' => null,
            ],
        ];
    }

    private function ambilSemuaGuru()
    {
        $overrides = session('guru_default_overrides', []);
        $tambahan = session('guru_tambahan', []);
        $terhapus = session('guru_terhapus', []);

        $awal = collect($this->daftarGuruAwal())->map(function ($item) use ($overrides) {
            if (isset($overrides[$item['id']])) {
                return array_merge($item, $overrides[$item['id']]);
            }
            return $item;
        })->all();

        return collect(array_merge($awal, $tambahan))
            ->reject(function ($item) use ($terhapus) {
                return in_array($item['id'], $terhapus, true);
            })
            ->values()
            ->map(function ($item) {
                return (object) $item;
            });
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function dataGuru(Request $request)
    {
        $semuaGuru = $this->ambilSemuaGuru();
        $guru = $semuaGuru;
        $editGuru = null;
        $isAdmin = $this->isAdmin();

        if ($isAdmin && $request->filled('edit')) {
            $editGuru = $semuaGuru->firstWhere('id', $request->edit);
        }

        return view('data-guru', compact('guru', 'editGuru', 'isAdmin'));
    }

    public function storeGuru(Request $request)
    {
        if (! $this->isAdmin()) {
            return redirect()->route('data-guru')
                ->with('error', 'Hanya admin yang bisa menambahkan data guru.');
        }

        $request->validate([
            'nip' => 'nullable|string|max:50',
            'nama_guru' => 'required|string|max:120',
            'mapel' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-guru', 'public');
        }

        $tambahan = session('guru_tambahan', []);
        $tambahan[] = [
            'id' => 'guru-' . uniqid(),
            'nip' => $request->nip ?: '-',
            'nama_guru' => $request->nama_guru,
            'mapel' => $request->mapel,
            'foto' => $fotoPath,
        ];

        session(['guru_tambahan' => $tambahan]);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function updateGuru(Request $request, $id)
    {
        if (! $this->isAdmin()) {
            return redirect()->route('data-guru')
                ->with('error', 'Hanya admin yang bisa mengedit data guru.');
        }

        $request->validate([
            'nip' => 'nullable|string|max:50',
            'nama_guru' => 'required|string|max:120',
            'mapel' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $tambahan = session('guru_tambahan', []);
        foreach ($tambahan as &$item) {
            if ($item['id'] === $id) {
                $item['nip'] = $request->nip ?: '-';
                $item['nama_guru'] = $request->nama_guru;
                $item['mapel'] = $request->mapel;

                if ($request->hasFile('foto')) {
                    if (!empty($item['foto']) && Storage::disk('public')->exists($item['foto'])) {
                        Storage::disk('public')->delete($item['foto']);
                    }
                    $item['foto'] = $request->file('foto')->store('foto-guru', 'public');
                }

                session(['guru_tambahan' => $tambahan]);
                return redirect()->route('data-guru')->with('success', 'Data guru berhasil diperbarui.');
            }
        }
        unset($item);

        $overrides = session('guru_default_overrides', []);
        $currentOverride = $overrides[$id] ?? [];
        $fotoPath = $currentOverride['foto'] ?? null;

        if ($request->hasFile('foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('foto-guru', 'public');
        }

        $overrides[$id] = [
            'nip' => $request->nip ?: '-',
            'nama_guru' => $request->nama_guru,
            'mapel' => $request->mapel,
            'foto' => $fotoPath,
        ];

        session(['guru_default_overrides' => $overrides]);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroyGuru($id)
    {
        if (! $this->isAdmin()) {
            return redirect()->route('data-guru')
                ->with('error', 'Hanya admin yang bisa menghapus data guru.');
        }

        $tambahan = session('guru_tambahan', []);
        $sisaTambahan = [];
        $ditemukanDiTambahan = false;

        foreach ($tambahan as $item) {
            if ($item['id'] === $id) {
                $ditemukanDiTambahan = true;
                if (!empty($item['foto']) && Storage::disk('public')->exists($item['foto'])) {
                    Storage::disk('public')->delete($item['foto']);
                }
                continue;
            }
            $sisaTambahan[] = $item;
        }

        if ($ditemukanDiTambahan) {
            session(['guru_tambahan' => $sisaTambahan]);
            return redirect()->route('data-guru')->with('success', 'Data guru berhasil dihapus.');
        }

        $overrides = session('guru_default_overrides', []);
        if (!empty($overrides[$id]['foto']) && Storage::disk('public')->exists($overrides[$id]['foto'])) {
            Storage::disk('public')->delete($overrides[$id]['foto']);
        }
        unset($overrides[$id]);
        session(['guru_default_overrides' => $overrides]);

        $terhapus = session('guru_terhapus', []);
        if (!in_array($id, $terhapus, true)) {
            $terhapus[] = $id;
            session(['guru_terhapus' => $terhapus]);
        }

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil dihapus.');
    }

    public function about()
    {
        return view('about');
    }
}