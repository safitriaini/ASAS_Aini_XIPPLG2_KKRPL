<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $gurus = [
            [
                'nip' => '198805122015031002',
                'nama_guru' => 'Lisye Diana Inggriani S.Kom',
                'mapel' => 'Android',
                'foto' => 'images/gurucewe.jpg',
            ],
            [
                'nip' => '199108202019022004',
                'nama_guru' => 'Andi Moh Permadi',
                'mapel' => 'Design Figma',
                'foto' => 'images/gurulaki.jpg',
            ],
            [
                'nip' => '198703152014021001',
                'nama_guru' => 'Bintang Anugrahing Widhi',
                'mapel' => 'Laravel',
                'foto' => 'images/gurulaki.jpg',
            ],
        ];

        foreach ($gurus as $guru) {
            Guru::updateOrCreate(
                ['nip' => $guru['nip']],
                [
                    'nama_guru' => $guru['nama_guru'],
                    'mapel' => $guru['mapel'],
                    'foto' => $guru['foto'],
                ]
            );
        }
    }
}