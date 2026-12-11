<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private const LABS_META_PATH = 'dashboard-labs.json';

    private function isAdmin(): bool
    {
        return session('logged_in') === true
            && strtolower(trim((string) session('role'))) === 'admin';
    }

    private function defaultLabs(): array
    {
        return [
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
    }

    private function getLabsData(): array
    {
        $default = $this->defaultLabs();

        if (Storage::disk('local')->exists(self::LABS_META_PATH)) {
            $decoded = json_decode(Storage::disk('local')->get(self::LABS_META_PATH), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return $default;
    }

    private function saveLabsData(array $labs): void
    {
        Storage::disk('local')->put(
            self::LABS_META_PATH,
            json_encode(array_values($labs), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    public function index()
    {
        $isAdmin = $this->isAdmin();
        $labs = $this->getLabsData();

        return view('dashboard', compact('labs', 'isAdmin'));
    }

    public function storeLab(Request $request)
    {
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Hanya admin yang dapat menambahkan lab.');
        }

        $validated = $request->validate([
            'nomor' => 'nullable|string|max:10',
            'badge' => 'required|string|max:50',
            'nama' => 'required|string|max:120',
            'deskripsi' => 'required|string|max:500',
        ]);

        $labs = $this->getLabsData();
        $nextNomor = str_pad((string) (count($labs) + 1), 2, '0', STR_PAD_LEFT);

        $labs[] = [
            'nomor' => !empty(trim((string) ($validated['nomor'] ?? '')))
                ? trim((string) $validated['nomor'])
                : $nextNomor,
            'badge' => trim($validated['badge']),
            'nama' => trim($validated['nama']),
            'deskripsi' => trim($validated['deskripsi']),
        ];

        $this->saveLabsData($labs);

        return redirect()->back()->with('success', 'Data lab berhasil ditambahkan.');
    }

    public function updateLab(Request $request, int $index)
    {
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Hanya admin yang dapat mengubah data lab.');
        }

        $labs = $this->getLabsData();
        if (!array_key_exists($index, $labs)) {
            return redirect()->back()->with('error', 'Data lab tidak ditemukan.');
        }

        $validated = $request->validate([
            'nomor' => 'nullable|string|max:10',
            'badge' => 'required|string|max:50',
            'nama' => 'required|string|max:120',
            'deskripsi' => 'required|string|max:500',
        ]);

        $fallbackNomor = $labs[$index]['nomor'] ?? str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);

        $labs[$index] = [
            'nomor' => !empty(trim((string) ($validated['nomor'] ?? '')))
                ? trim((string) $validated['nomor'])
                : $fallbackNomor,
            'badge' => trim($validated['badge']),
            'nama' => trim($validated['nama']),
            'deskripsi' => trim($validated['deskripsi']),
        ];

        $this->saveLabsData($labs);

        return redirect()->back()->with('success', 'Data lab berhasil diperbarui.');
    }

    public function destroyLab(int $index)
    {
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Hanya admin yang dapat menghapus data lab.');
        }

        $labs = $this->getLabsData();
        if (!array_key_exists($index, $labs)) {
            return redirect()->back()->with('error', 'Data lab tidak ditemukan.');
        }

        array_splice($labs, $index, 1);
        $this->saveLabsData($labs);

        return redirect()->back()->with('success', 'Data lab berhasil dihapus.');
    }
}