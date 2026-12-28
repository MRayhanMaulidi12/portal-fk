<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Laboratorium Anatomi',
                'description' => 'Laboratorium untuk mempelajari struktur tubuh manusia dengan dukungan koleksi preparat dan alat peraga.',
            ],
            [
                'name' => 'Laboratorium Histologi',
                'description' => 'Laboratorium pemeriksaan jaringan dan mikroskopi untuk menunjang pembelajaran mahasiswa.',
            ],
            [
                'name' => 'Ruang Skills Lab',
                'description' => 'Ruang praktik keterampilan klinis dengan peralatan simulasi untuk latihan komunikasi dan pemeriksaan fisik.',
            ],
            [
                'name' => 'Perpustakaan Fakultas',
                'description' => 'Perpustakaan dengan koleksi buku kedokteran, jurnal ilmiah, dan ruang baca yang nyaman.',
            ],
        ];

        foreach ($items as $item) {
            Facility::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'image' => null,
                ]
            );
        }
    }
}
