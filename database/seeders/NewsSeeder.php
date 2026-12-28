<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Pendaftaran Mahasiswa Baru Tahun Akademik 2027/2028 Dibuka',
                'slug' => 'pendaftaran-mahasiswa-baru-2027-2028',
                'body' => 'Fakultas Kedokteran resmi membuka pendaftaran mahasiswa baru untuk tahun akademik 2027/2028. Calon mahasiswa dapat mengikuti seluruh tahapan seleksi sesuai jadwal yang telah diumumkan.',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Mahasiswa Fakultas Kedokteran Raih Penghargaan Olimpiade Nasional',
                'slug' => 'mahasiswa-raih-penghargaan-olimpiade-nasional',
                'body' => 'Tim mahasiswa Fakultas Kedokteran berhasil meraih penghargaan pada olimpiade kedokteran tingkat nasional. Prestasi ini merupakan hasil kerja keras dan pembinaan yang berkelanjutan.',
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Workshop Penelitian Klinik untuk Dosen Muda',
                'slug' => 'workshop-penelitian-klinik-dosen-muda',
                'body' => 'Fakultas mengadakan workshop penelitian klinik bagi dosen muda untuk meningkatkan kapasitas riset dan publikasi ilmiah di bidang kesehatan.',
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Bakti Sosial Pemeriksaan Kesehatan Gratis di Desa Mitra',
                'slug' => 'bakti-sosial-pemeriksaan-kesehatan-gratis',
                'body' => 'Dosen dan mahasiswa menggelar bakti sosial berupa pemeriksaan tekanan darah, gula darah, dan penyuluhan gizi di desa mitra fakultas.',
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Simposium Kesehatan Masyarakat Akan Digelar Bulan Depan',
                'slug' => 'simposium-kesehatan-masyarakat-bulan-depan',
                'body' => 'Simposium tahunan kesehatan masyarakat akan menghadirkan pembicara dari berbagai institusi kesehatan. Informasi pendaftaran akan diumumkan melalui portal ini.',
                'published_at' => now()->subDays(28),
            ],
            [
                'title' => 'Draf Jadwal Kegiatan Akademik Semester Ganjil',
                'slug' => 'draf-jadwal-kegiatan-akademik-semester-ganjil',
                'body' => 'Draf jadwal kegiatan akademik semester ganjil sedang dalam tahap finalisasi dan belum dipublikasikan secara resmi.',
                'published_at' => null,
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'body' => $item['body'],
                    'image' => null,
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
