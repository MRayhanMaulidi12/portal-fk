<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Jadwal Ujian Tengah Semester Ganjil',
                'slug' => 'jadwal-ujian-tengah-semester-ganjil',
                'body' => 'Ujian Tengah Semester ganjil dilaksanakan sesuai jadwal yang dapat diakses melalui bagian akademik. Mahasiswa wajib membawa kartu ujian.',
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Pembukaan Pendaftaran Webinar Kesehatan Mental',
                'slug' => 'pembukaan-pendaftaran-webinar-kesehatan-mental',
                'body' => 'Pendaftaran webinar kesehatan mental mahasiswa kedokteran telah dibuka. Pendaftaran ditutup saat kuota terpenuhi atau batas waktu berakhir.',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Pengisian Kuesioner Evaluasi Perkuliahan',
                'slug' => 'pengisian-kuesioner-evaluasi-perkuliahan',
                'body' => 'Seluruh mahasiswa diharapkan mengisi kuesioner evaluasi perkuliahan sebelum masa ujian dimulai.',
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Libur Nasional dan Cuti Bersama',
                'slug' => 'libur-nasional-dan-cuti-bersama',
                'body' => 'Kegiatan akademik diliburkan pada tanggal yang telah ditetapkan pemerintah. Informasi lebih lanjut akan diumumkan kemudian.',
                'published_at' => now()->addDays(5),
            ],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'body' => $item['body'],
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
