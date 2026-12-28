<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Database\Seeder;

class WebinarSeeder extends Seeder
{
    public function run(): void
    {
        $webinars = [
            [
                'title' => 'Skrining Kanker Serviks: Peran Dokter Umum',
                'slug' => 'skrining-kanker-serviks-peran-dokter-umum',
                'speaker' => 'dr. Siti Rahmawati, Sp.OG',
                'description' => 'Webinar membahas peran dokter umum dalam skrining dan edukasi pencegahan kanker serviks.',
                'starts_at' => now()->addDays(10)->setTime(9, 0),
                'registration_deadline' => now()->addDays(7)->setTime(23, 59),
                'quota' => 100,
                'registrations' => [
                    ['name' => 'Andi Pratama', 'email' => 'andi.pratama@example.com', 'phone' => '081234567801', 'institution' => 'Universitas Nusantara'],
                    ['name' => 'Bunga Lestari', 'email' => 'bunga.lestari@example.com', 'phone' => '081234567802', 'institution' => 'Rumah Sakit Sejahtera'],
                ],
            ],
            [
                'title' => 'Menjaga Kesehatan Mental Mahasiswa Kedokteran',
                'slug' => 'menjaga-kesehatan-mental-mahasiswa-kedokteran',
                'speaker' => 'dr. Bagus Setiawan, Sp.KJ',
                'description' => 'Diskusi mengenai tantangan kesehatan mental mahasiswa kedokteran dan strategi pencegahan burnout.',
                'starts_at' => now()->addDays(20)->setTime(13, 0),
                'registration_deadline' => now()->addDays(15)->setTime(23, 59),
                'quota' => 75,
                'registrations' => [
                    ['name' => 'Citra Dewi', 'email' => 'citra.dewi@example.com', 'phone' => '081234567803', 'institution' => 'Universitas Harapan'],
                    ['name' => 'Dimas Saputra', 'email' => 'dimas.saputra@example.com', 'phone' => '081234567804', 'institution' => 'Universitas Harapan'],
                    ['name' => 'Eka Putri', 'email' => 'eka.putri@example.com', 'phone' => '081234567805', 'institution' => 'Akademi Kesehatan Mandiri'],
                ],
            ],
            [
                'title' => 'Update Tata Laksana Diabetes Melitus Tipe 2',
                'slug' => 'update-tata-laksana-diabetes-melitus-tipe-2',
                'speaker' => 'dr. Fajar Nugroho, Sp.PD',
                'description' => 'Pembaruan panduan diagnosis dan tata laksana diabetes melitus tipe 2 untuk praktik klinis sehari-hari.',
                'starts_at' => now()->addDays(35)->setTime(10, 0),
                'registration_deadline' => now()->addDays(30)->setTime(23, 59),
                'quota' => 50,
                'registrations' => [
                    ['name' => 'Gita Permata', 'email' => 'gita.permata@example.com', 'phone' => '081234567806', 'institution' => 'Puskesmas Kecamatan Melati'],
                ],
            ],
        ];

        foreach ($webinars as $data) {
            $registrations = $data['registrations'];
            unset($data['registrations']);

            $webinar = Webinar::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'speaker' => $data['speaker'],
                    'description' => $data['description'],
                    'starts_at' => $data['starts_at'],
                    'registration_deadline' => $data['registration_deadline'],
                    'quota' => $data['quota'],
                    'poster' => null,
                ]
            );

            foreach ($registrations as $registration) {
                Registration::updateOrCreate(
                    [
                        'webinar_id' => $webinar->id,
                        'email' => $registration['email'],
                    ],
                    [
                        'name' => $registration['name'],
                        'phone' => $registration['phone'],
                        'institution' => $registration['institution'],
                    ]
                );
            }
        }
    }
}
