<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function dashboard() {
        return view('dashboard');
    }

    public function dataGuru() {
        $guru = [
            (object)['nip' => '198805122015031002', 'nama_guru' => 'Lisye Diana Inggriani S.Kom', 'mapel' => 'Android'],
            (object)['nip' => '199108202019022004', 'nama_guru' => 'Andi Moh Permadi', 'mapel' => 'Design Figma'],
            (object)['nip' => '198703152014021001', 'nama_guru' => 'Bintang Anugrahing Widhi', 'mapel' => 'Laravel'],
            (object)['nip' => '199108202019022004', 'nama_guru' => 'Suminar', 'mapel' => 'Aplikasi'],
            (object)['nip' => '198703152014021001', 'nama_guru' => 'Deni Maulana', 'mapel' => 'Database'],
            (object)['nip' => '199108202019022004', 'nama_guru' => 'Imas', 'mapel' => 'Gim'],
            (object)['nip' => '198703152014021001', 'nama_guru' => 'Adi Lasan S.T', 'mapel' => 'Backend Frontend'],
            (object)['nip' => '199108202019022004', 'nama_guru' => 'Taufik', 'mapel' => 'Gim'],
            (object)['nip' => '198703152014021001', 'nama_guru' => 'Zul', 'mapel' => 'Software'],
        ];

        return view('data-guru', compact('guru'));
    }

    public function about() {
        return view('about');
    }
}