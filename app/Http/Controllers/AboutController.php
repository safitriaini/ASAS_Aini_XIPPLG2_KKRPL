<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    private const PROFILE_META_PATH = 'about-profile.json';

    private function isAdmin(): bool
    {
        return session('logged_in') === true
            && strtolower(trim((string) session('role'))) === 'admin';
    }

    private function getProfileData(): array
    {
        $default = [
            'nama' => 'Aini Nurul Safitri',
            'status' => 'Siswa Kelas XI PPLG 2 • Pengembangan Perangkat Lunak dan Gim',
            'foto' => null,
        ];

        if (Storage::disk('local')->exists(self::PROFILE_META_PATH)) {
            $decoded = json_decode(Storage::disk('local')->get(self::PROFILE_META_PATH), true);
            if (is_array($decoded)) {
                return array_merge($default, $decoded);
            }
        }

        return $default;
    }

    private function saveProfileData(array $data): void
    {
        Storage::disk('local')->put(
            self::PROFILE_META_PATH,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    public function index()
    {
        $isAdmin = $this->isAdmin();
        $profile = $this->getProfileData();

        return view('about', compact('profile', 'isAdmin'));
    }

    public function updateFoto(Request $request)
    {
        if (!$this->isAdmin()) {
            return redirect()->back()->with('error', 'Hanya admin yang dapat mengubah foto profil.');
        }

        $validated = $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $profile = $this->getProfileData();

        if (!empty($profile['foto']) && Storage::disk('public')->exists($profile['foto'])) {
            Storage::disk('public')->delete($profile['foto']);
        }

        $profile['foto'] = $request->file('foto')->store('about-profile', 'public');
        $this->saveProfileData($profile);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}