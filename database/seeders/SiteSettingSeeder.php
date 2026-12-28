<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'hero_title' => 'Mencetak Dokter Profesional dan Berintegritas',
            'hero_subtitle' => 'Portal resmi Fakultas Kedokteran untuk informasi akademik, penelitian, dan pengabdian masyarakat.',
            'dean_welcome' => 'Selamat datang di Portal Fakultas Kedokteran. Kami berkomitmen menyelenggarakan pendidikan kedokteran yang bermutu, beretika, dan berorientasi pada kebutuhan kesehatan masyarakat.',
            'vision' => 'Menjadi fakultas kedokteran unggul di tingkat nasional yang menghasilkan lulusan kompeten, berkarakter, dan peduli terhadap masyarakat.',
            'mission' => "Menyelenggarakan pendidikan kedokteran yang berkualitas.\nMengembangkan penelitian kesehatan yang bermanfaat.\nMelaksanakan pengabdian masyarakat secara berkelanjutan.",
            'footer' => '© 2026 Fakultas Kedokteran. Seluruh hak cipta dilindungi.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
