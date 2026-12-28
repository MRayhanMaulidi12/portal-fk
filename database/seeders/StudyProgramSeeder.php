<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Pendidikan Dokter',
                'slug' => 'pendidikan-dokter',
                'degree' => 'S1',
                'description' => 'Program sarjana kedokteran yang mempersiapkan mahasiswa menguasai ilmu dasar kedokteran dan keterampilan klinis awal.',
            ],
            [
                'name' => 'Profesi Dokter',
                'slug' => 'profesi-dokter',
                'degree' => 'Profesi',
                'description' => 'Program profesi untuk mahasiswa lulusan sarjana kedokteran yang menempuh pendidikan klinik di rumah sakit pendidikan.',
            ],
            [
                'name' => 'Magister Ilmu Biomedik',
                'slug' => 'magister-ilmu-biomedik',
                'degree' => 'S2',
                'description' => 'Program magister yang berfokus pada penelitian biomedis untuk mendukung pengembangan ilmu kedokteran.',
            ],
        ];

        foreach ($items as $item) {
            StudyProgram::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'degree' => $item['degree'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
