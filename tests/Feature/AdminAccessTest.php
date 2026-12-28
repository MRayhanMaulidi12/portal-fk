<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_any_admin_page(): void
    {
        foreach ([
            '/admin',
            '/admin/news',
            '/admin/news/create',
            '/admin/announcements',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/webinars',
            '/admin/profil-fakultas',
            '/admin/users',
            '/admin/users/create',
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_editor_can_manage_news_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.news.create'))->assertOk();

        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Berita dari Editor',
            'body' => 'Isi berita yang dibuat oleh editor fakultas.',
            'published_at' => now()->toDateString(),
        ])->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('news', [
            'title' => 'Berita dari Editor',
            'slug' => 'berita-dari-editor',
        ]);

        $news = News::query()->where('slug', 'berita-dari-editor')->firstOrFail();

        $this->actingAs($editor)->get(route('admin.news.edit', $news))
            ->assertOk()
            ->assertSee('Berita dari Editor');

        $this->actingAs($editor)->put(route('admin.news.update', $news), [
            'title' => 'Berita dari Editor',
            'body' => 'Isi berita hasil pembaruan editor.',
        ])->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $this->assertSame('Isi berita hasil pembaruan editor.', $news->fresh()->body);

        $this->actingAs($editor)->get(route('admin.announcements.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.announcements.create'))->assertOk();

        $this->actingAs($editor)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman dari Editor',
            'body' => 'Isi pengumuman yang dibuat oleh editor fakultas.',
        ])->assertRedirect(route('admin.announcements.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('announcements', [
            'title' => 'Pengumuman dari Editor',
            'slug' => 'pengumuman-dari-editor',
        ]);

        $announcement = Announcement::query()->where('slug', 'pengumuman-dari-editor')->firstOrFail();

        $this->actingAs($editor)->get(route('admin.announcements.edit', $announcement))
            ->assertOk()
            ->assertSee('Pengumuman dari Editor');

        $this->actingAs($editor)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman dari Editor',
            'body' => 'Isi pengumuman hasil pembaruan editor.',
        ])->assertRedirect(route('admin.announcements.index'))->assertSessionHasNoErrors();

        $this->assertSame('Isi pengumuman hasil pembaruan editor.', $announcement->fresh()->body);

        $this->actingAs($editor)
            ->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_editor_gets_forbidden_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();
        $otherUser = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.edit', $otherUser))->assertForbidden();

        $this->actingAs($editor)->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'pengguna-baru@example.com',
            'password' => 'rahasia123',
            'role' => User::ROLE_ADMIN,
        ])->assertForbidden();

        $this->actingAs($editor)->put(route('admin.users.update', $otherUser), [
            'name' => 'Nama Diubah',
            'email' => $otherUser->email,
            'password' => '',
            'role' => User::ROLE_ADMIN,
        ])->assertForbidden();

        $this->actingAs($editor)->delete(route('admin.users.destroy', $otherUser))->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'pengguna-baru@example.com']);
        $this->assertDatabaseHas('users', [
            'id' => $otherUser->id,
            'name' => $otherUser->name,
            'role' => User::ROLE_EDITOR,
        ]);
    }

    public function test_editor_gets_forbidden_on_other_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();
        $webinar = Webinar::factory()->create();
        $registration = $webinar->registrations()->create([
            'name' => 'Peserta',
            'email' => 'peserta@example.com',
            'phone' => '08123456789',
            'institution' => 'Institusi',
        ]);

        $urls = [
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.webinars.index'),
            route('admin.webinars.create'),
            route('admin.webinars.registrants.index', $webinar),
            route('admin.profile.edit'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)->post(route('admin.study-programs.store'), [
            'name' => 'Program Baru',
            'degree' => 'S1',
            'description' => 'Deskripsi program baru.',
        ])->assertForbidden();

        $this->actingAs($editor)->put(route('admin.profile.update'), [
            'hero_title' => 'Judul Baru',
            'hero_subtitle' => 'Subjudul baru',
            'dean_welcome' => 'Sambutan baru',
            'vision' => 'Visi baru',
            'mission' => 'Misi baru',
            'footer' => 'Footer baru',
        ])->assertForbidden();

        $this->actingAs($editor)->delete(
            route('admin.webinars.registrants.destroy', [$webinar, $registration])
        )->assertForbidden();

        $this->assertDatabaseCount('study_programs', 0);
        $this->assertDatabaseHas('registrations', ['id' => $registration->id]);
    }

    public function test_admin_can_open_all_admin_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $webinar = Webinar::factory()->create();

        foreach ([
            route('admin.dashboard'),
            route('admin.news.index'),
            route('admin.news.create'),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.webinars.index'),
            route('admin.webinars.create'),
            route('admin.webinars.registrants.index', $webinar),
            route('admin.profile.edit'),
            route('admin.users.index'),
            route('admin.users.create'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
