<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Registration;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        SiteSetting::factory()->create(['key' => 'footer', 'value' => 'Footer uji coba']);

        $studyProgram = StudyProgram::factory()->create(['name' => 'Pendidikan Dokter', 'slug' => 'pendidikan-dokter']);
        $facility = Facility::factory()->create();
        $news = News::factory()->create(['title' => 'Berita Terbit', 'slug' => 'berita-terbit']);
        $announcement = Announcement::factory()->create(['title' => 'Pengumuman Terbit', 'slug' => 'pengumuman-terbit']);
        $webinar = Webinar::factory()->create(['title' => 'Webinar Terbit', 'slug' => 'webinar-terbit']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Berita Terbit')
            ->assertSee('Pengumuman Terbit')
            ->assertSee('Webinar Terbit')
            ->assertSee('Footer uji coba');

        $this->get(route('visi-misi'))->assertOk();
        $this->get(route('study-programs.index'))->assertOk()->assertSee('Pendidikan Dokter');
        $this->get(route('study-programs.show', $studyProgram))->assertOk()->assertSee('Pendidikan Dokter');
        $this->get(route('facilities.index'))->assertOk()->assertSee($facility->name);
        $this->get(route('news.index'))->assertOk()->assertSee('Berita Terbit');
        $this->get(route('news.show', $news))->assertOk()->assertSee('Berita Terbit');
        $this->get(route('announcements.index'))->assertOk()->assertSee('Pengumuman Terbit');
        $this->get(route('announcements.show', $announcement))->assertOk()->assertSee('Pengumuman Terbit');
        $this->get(route('webinars.index'))->assertOk()->assertSee('Webinar Terbit');
        $this->get(route('webinars.show', $webinar))->assertOk()->assertSee('Webinar Terbit');
    }

    public function test_unpublished_and_future_content_is_hidden_from_the_public(): void
    {
        $draftNews = News::factory()->draft()->create(['title' => 'Berita Draf']);
        $futureNews = News::factory()->create(['title' => 'Berita Masa Depan', 'published_at' => now()->addDay()]);
        $draftAnnouncement = Announcement::factory()->draft()->create(['title' => 'Pengumuman Draf']);
        $futureAnnouncement = Announcement::factory()->create(['title' => 'Pengumuman Masa Depan', 'published_at' => now()->addDay()]);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertDontSee('Berita Draf')
            ->assertDontSee('Berita Masa Depan');

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertDontSee('Pengumuman Draf')
            ->assertDontSee('Pengumuman Masa Depan');

        $this->get(route('news.show', $draftNews))->assertNotFound();
        $this->get(route('news.show', $futureNews))->assertNotFound();
        $this->get(route('announcements.show', $draftAnnouncement))->assertNotFound();
        $this->get(route('announcements.show', $futureAnnouncement))->assertNotFound();
    }

    public function test_news_list_is_paginated_six_per_page(): void
    {
        News::factory()->count(8)->create();

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–6 dari 8 berita')
            ->assertSee('Berikutnya');

        $this->get(route('news.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 7–8 dari 8 berita')
            ->assertSee('Sebelumnya');
    }

    public function test_webinar_calendar_filters_by_month_and_shows_quota_status(): void
    {
        $january = Webinar::factory()->create([
            'title' => 'Webinar Januari',
            'starts_at' => now()->startOfMonth()->addMonths(2)->setTime(9, 0),
            'registration_deadline' => now()->addDays(5),
            'quota' => 1,
        ]);
        Registration::factory()->for($january)->create();

        $february = Webinar::factory()->create([
            'title' => 'Webinar Februari',
            'starts_at' => now()->startOfMonth()->addMonths(3)->setTime(9, 0),
            'registration_deadline' => now()->addDays(10),
        ]);

        $monthValue = $february->starts_at->format('Y-m');

        $this->get(route('webinars.index'))
            ->assertOk()
            ->assertSee('Webinar Januari')
            ->assertSee('Webinar Februari')
            ->assertSee('Kuota Penuh');

        $this->get(route('webinars.index', ['bulan' => $monthValue]))
            ->assertOk()
            ->assertSee('Webinar Februari')
            ->assertDontSee('Webinar Januari');
    }

    public function test_webinar_month_filter_does_not_overflow_on_day_29(): void
    {
        Carbon::setTestNow('2026-12-29');

        try {
            Webinar::factory()->create([
                'title' => 'Webinar Januari 2027',
                'starts_at' => '2027-01-15 09:00:00',
                'registration_deadline' => '2027-01-10 09:00:00',
            ]);

            Webinar::factory()->create([
                'title' => 'Webinar Februari 2027',
                'starts_at' => '2027-02-28 09:00:00',
                'registration_deadline' => '2027-02-20 09:00:00',
            ]);

            Webinar::factory()->create([
                'title' => 'Webinar Maret 2027',
                'starts_at' => '2027-03-01 09:00:00',
                'registration_deadline' => '2027-02-20 09:00:00',
            ]);

            $this->get(route('webinars.index'))
                ->assertOk()
                ->assertSee('Januari 2027')
                ->assertSee('Februari 2027')
                ->assertSee('Maret 2027');

            $this->get(route('webinars.index', ['bulan' => '2027-02']))
                ->assertOk()
                ->assertSee('Februari 2027')
                ->assertSee('Webinar Februari 2027')
                ->assertDontSee('Webinar Januari 2027')
                ->assertDontSee('Webinar Maret 2027');
        } finally {
            Carbon::setTestNow();
        }
    }
}
