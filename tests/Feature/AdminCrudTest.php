<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Registration;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File as FakeFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    protected function setUp(): void
    {
        parent::setUp();

        config(['portal.upload_disk' => 'public']);
    }

    private function fakePng(string $name = 'gambar.png'): FakeFile
    {
        return FakeFile::createWithContent($name, base64_decode(self::PNG_BASE64));
    }

    public function test_admin_can_create_update_and_delete_news_with_an_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Berita dengan Gambar',
            'body' => 'Isi berita awal.',
            'published_at' => now()->toDateString(),
            'image' => $this->fakePng('sampul.png'),
        ])->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $news = News::query()->where('slug', 'berita-dengan-gambar')->firstOrFail();
        $oldImage = $news->image;

        $this->assertNotNull($oldImage);
        $this->assertSame('Isi berita awal.', $news->body);
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)->get(route('admin.news.edit', $news))
            ->assertOk()
            ->assertSee('Berita dengan Gambar');

        $this->actingAs($admin)->put(route('admin.news.update', $news), [
            'title' => 'Berita dengan Gambar',
            'body' => 'Isi berita yang sudah diperbarui.',
            'image' => $this->fakePng('sampul-baru.png'),
        ])->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $news->refresh();
        $newImage = $news->image;

        $this->assertSame('Isi berita yang sudah diperbarui.', $news->body);
        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_generated_slugs_are_unique_for_all_slugged_content(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (range(1, 2) as $attempt) {
            $this->actingAs($admin)->post(route('admin.news.store'), [
                'title' => 'Judul Kembar',
                'body' => 'Isi berita.',
            ])->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

            $this->actingAs($admin)->post(route('admin.announcements.store'), [
                'title' => 'Pengumuman Kembar',
                'body' => 'Isi pengumuman.',
            ])->assertRedirect(route('admin.announcements.index'))->assertSessionHasNoErrors();

            $this->actingAs($admin)->post(route('admin.study-programs.store'), [
                'name' => 'Pendidikan Dokter',
                'degree' => 'S1',
                'description' => 'Deskripsi program studi.',
            ])->assertRedirect(route('admin.study-programs.index'))->assertSessionHasNoErrors();

            $this->actingAs($admin)->post(route('admin.webinars.store'), [
                'title' => 'Webinar Kembar',
                'speaker' => 'dr. Pembicara',
                'description' => 'Deskripsi webinar.',
                'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
                'registration_deadline' => now()->addDays(8)->format('Y-m-d\TH:i'),
                'quota' => 50,
            ])->assertRedirect(route('admin.webinars.index'))->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('news', ['slug' => 'judul-kembar']);
        $this->assertDatabaseHas('news', ['slug' => 'judul-kembar-2']);
        $this->assertDatabaseHas('announcements', ['slug' => 'pengumuman-kembar']);
        $this->assertDatabaseHas('announcements', ['slug' => 'pengumuman-kembar-2']);
        $this->assertDatabaseHas('study_programs', ['slug' => 'pendidikan-dokter']);
        $this->assertDatabaseHas('study_programs', ['slug' => 'pendidikan-dokter-2']);
        $this->assertDatabaseHas('webinars', ['slug' => 'webinar-kembar']);
        $this->assertDatabaseHas('webinars', ['slug' => 'webinar-kembar-2']);
    }

    public function test_news_validation_rejects_missing_fields_and_invalid_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.news.store'), [])
            ->assertSessionHasErrors(['title', 'body']);

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Berita dengan Dokumen',
            'body' => 'Isi berita.',
            'image' => FakeFile::createWithContent('dokumen.pdf', 'bukan gambar'),
        ])->assertSessionHasErrors('image');

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Berita dengan Gambar Besar',
            'body' => 'Isi berita.',
            'image' => $this->fakePng('besar.png')->size(2049),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('news', 0);
    }

    public function test_admin_can_manage_announcements_and_study_programs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Baru',
            'body' => 'Isi pengumuman awal.',
            'published_at' => now()->toDateString(),
        ])->assertRedirect(route('admin.announcements.index'))->assertSessionHasNoErrors();

        $announcement = Announcement::query()->where('slug', 'pengumuman-baru')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.announcements.edit', $announcement))
            ->assertOk()
            ->assertSee('Pengumuman Baru');

        $this->actingAs($admin)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Baru',
            'body' => 'Isi pengumuman yang diperbarui.',
        ])->assertRedirect(route('admin.announcements.index'))->assertSessionHasNoErrors();

        $this->assertSame('Isi pengumuman yang diperbarui.', $announcement->fresh()->body);

        $this->actingAs($admin)
            ->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Profesi Dokter',
            'degree' => 'Profesi',
            'description' => 'Deskripsi program profesi.',
        ])->assertRedirect(route('admin.study-programs.index'))->assertSessionHasNoErrors();

        $studyProgram = StudyProgram::query()->where('slug', 'profesi-dokter')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.study-programs.edit', $studyProgram))
            ->assertOk()
            ->assertSee('Profesi Dokter');

        $this->actingAs($admin)->put(route('admin.study-programs.update', $studyProgram), [
            'name' => 'Profesi Dokter',
            'degree' => 'Profesi',
            'description' => 'Deskripsi program profesi yang diperbarui.',
        ])->assertRedirect(route('admin.study-programs.index'))->assertSessionHasNoErrors();

        $this->assertSame('Deskripsi program profesi yang diperbarui.', $studyProgram->fresh()->description);

        $this->actingAs($admin)
            ->delete(route('admin.study-programs.destroy', $studyProgram))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $studyProgram->id]);
    }

    public function test_admin_can_manage_facilities_with_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Anatomi',
            'description' => 'Laboratorium untuk pembelajaran anatomi.',
            'image' => $this->fakePng('lab.png'),
        ])->assertRedirect(route('admin.facilities.index'))->assertSessionHasNoErrors();

        $facility = Facility::query()->where('name', 'Laboratorium Anatomi')->firstOrFail();
        $oldImage = $facility->image;

        $this->assertNotNull($oldImage);
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)->get(route('admin.facilities.edit', $facility))
            ->assertOk()
            ->assertSee('Laboratorium Anatomi');

        $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Laboratorium Anatomi',
            'description' => 'Laboratorium anatomi yang diperbarui.',
            'image' => $this->fakePng('lab-baru.png'),
        ])->assertRedirect(route('admin.facilities.index'))->assertSessionHasNoErrors();

        $facility->refresh();
        $newImage = $facility->image;

        $this->assertSame('Laboratorium anatomi yang diperbarui.', $facility->description);
        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_can_manage_webinars_and_their_registrants(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.webinars.store'), [
            'title' => 'Webinar Kedokteran Terkini',
            'speaker' => 'Prof. dr. Pembicara',
            'description' => 'Deskripsi webinar terkini.',
            'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'registration_deadline' => now()->addDays(8)->format('Y-m-d\TH:i'),
            'quota' => 50,
            'poster' => $this->fakePng('poster.png'),
        ])->assertRedirect(route('admin.webinars.index'))->assertSessionHasNoErrors();

        $webinar = Webinar::query()->where('slug', 'webinar-kedokteran-terkini')->firstOrFail();
        $poster = $webinar->poster;

        $this->assertNotNull($poster);
        Storage::disk('public')->assertExists($poster);

        $this->actingAs($admin)->get(route('admin.webinars.edit', $webinar))
            ->assertOk()
            ->assertSee('Webinar Kedokteran Terkini');

        $this->actingAs($admin)->put(route('admin.webinars.update', $webinar), [
            'title' => 'Webinar Kedokteran Terkini',
            'speaker' => 'Prof. dr. Pembicara',
            'description' => 'Deskripsi webinar yang diperbarui.',
            'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'registration_deadline' => now()->addDays(8)->format('Y-m-d\TH:i'),
            'quota' => 75,
        ])->assertRedirect(route('admin.webinars.index'))->assertSessionHasNoErrors();

        $webinar->refresh();
        $this->assertSame(75, $webinar->quota);
        $this->assertSame($poster, $webinar->poster);

        foreach (range(1, 11) as $number) {
            Registration::factory()->for($webinar)->create([
                'name' => 'Peserta Nomor '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'email' => 'peserta'.$number.'@example.com',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.webinars.registrants.index', $webinar))
            ->assertOk()
            ->assertSee('Peserta Nomor 11')
            ->assertDontSee('Peserta Nomor 01')
            ->assertSee('dari 11 pendaftar');

        $this->actingAs($admin)
            ->get(route('admin.webinars.registrants.index', ['webinar' => $webinar, 'page' => 2]))
            ->assertOk()
            ->assertSee('Peserta Nomor 01');

        $registration = $webinar->registrations()->orderBy('id')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.webinars.registrants.index', $webinar))
            ->delete(route('admin.webinars.registrants.destroy', [$webinar, $registration]))
            ->assertRedirect(route('admin.webinars.registrants.index', $webinar))
            ->assertSessionHas('status', 'Data pendaftar berhasil dihapus.');

        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);

        $otherWebinar = Webinar::factory()->create();
        $otherRegistration = Registration::factory()->for($otherWebinar)->create();

        $this->actingAs($admin)
            ->delete(route('admin.webinars.registrants.destroy', [$webinar, $otherRegistration]))
            ->assertNotFound();

        $this->assertDatabaseHas('registrations', ['id' => $otherRegistration->id]);

        $this->actingAs($admin)
            ->delete(route('admin.webinars.destroy', $webinar))
            ->assertRedirect(route('admin.webinars.index'));

        $this->assertDatabaseMissing('webinars', ['id' => $webinar->id]);
        $this->assertDatabaseMissing('registrations', ['webinar_id' => $webinar->id]);
        Storage::disk('public')->assertMissing($poster);
    }

    public function test_admin_can_update_the_faculty_profile_settings(): void
    {
        $admin = User::factory()->admin()->create();

        SiteSetting::query()->create([
            'key' => 'hero_title',
            'value' => 'Judul Lama',
        ]);

        $payload = [
            'hero_title' => 'Judul Hero Baru',
            'hero_subtitle' => 'Subjudul hero baru.',
            'dean_welcome' => 'Sambutan dekan yang baru.',
            'vision' => 'Visi fakultas yang baru.',
            'mission' => "Misi pertama.\nMisi kedua.",
            'footer' => 'Teks footer yang baru.',
        ];

        $this->actingAs($admin)->put(route('admin.profile.update'), $payload)
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasNoErrors();

        foreach ($payload as $key => $value) {
            $this->assertDatabaseHas('site_settings', [
                'key' => $key,
                'value' => $value,
            ]);
        }

        $this->assertDatabaseCount('site_settings', 6);

        $this->actingAs($admin)->put(route('admin.profile.update'), [
            'hero_title' => '',
            'hero_subtitle' => '',
            'dean_welcome' => '',
            'vision' => '',
            'mission' => '',
            'footer' => '',
        ])->assertSessionHasErrors([
            'hero_title',
            'hero_subtitle',
            'dean_welcome',
            'vision',
            'mission',
            'footer',
        ]);
    }

    public function test_admin_can_manage_users_and_passwords(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor-baru@example.com',
            'password' => 'rahasia123',
            'role' => User::ROLE_EDITOR,
        ])->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors();

        $user = User::query()->where('email', 'editor-baru@example.com')->firstOrFail();

        $this->assertTrue($user->isEditor());
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($admin)->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Editor Baru');

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor-baru@example.com',
            'password' => '',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Editor Diperbarui', $user->name);
        $this->assertTrue($user->isAdmin());
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor-baru@example.com',
            'password' => 'sandiBaru123',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('sandiBaru123', $user->fresh()->password));

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Email Kembar',
            'email' => 'editor-baru@example.com',
            'password' => 'rahasia123',
            'role' => User::ROLE_EDITOR,
        ])->assertSessionHasErrors('email');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Sandi Pendek',
            'email' => 'sandi-pendek@example.com',
            'password' => '1234567',
            'role' => User::ROLE_EDITOR,
        ])->assertSessionHasErrors('password');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_cannot_delete_own_account_or_change_own_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => '',
            'role' => User::ROLE_EDITOR,
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => User::ROLE_ADMIN,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun sendiri.');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
