<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('nip', 'like', "%{$cari}%")
                  ->orWhere('mata_pelajaran', 'like', "%{$cari}%");
            });
        }

        $gurus = $query->latest()->get();
        $editGuru = null;

        if ($request->filled('edit')) {
            $editGuru = Guru::find($request->edit);
        }

        return view('data-guru', compact('gurus', 'editGuru'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|max:50',
            'nama' => 'required|string|max:120',
            'mata_pelajaran' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-guru', 'public');
        }

        Guru::create($validated);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nip' => 'nullable|string|max:50',
            'nama' => 'required|string|max:120',
            'mata_pelajaran' => 'required|string|max:120',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($guru->foto && Storage::disk('public')->exists($guru->foto)) {
                Storage::disk('public')->delete($guru->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto-guru', 'public');
        }

        $guru->update($validated);

        return redirect()->route('data-guru')->with('success', 'Data guru berhasil diperbarui.');
    }
}