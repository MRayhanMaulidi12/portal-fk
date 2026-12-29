<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File as FakeFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadDiskTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    private function fakePng(string $name = 'gambar.png'): FakeFile
    {
        return FakeFile::createWithContent($name, base64_decode(self::PNG_BASE64));
    }

    public function test_images_use_the_configured_upload_disk_for_storage_urls_and_deletion(): void
    {
        config([
            'portal.upload_disk' => 's3',
            'filesystems.disks.s3.url' => 'https://storage.example.test/media',
        ]);

        Storage::fake('s3', ['url' => 'https://storage.example.test/media']);
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Berita Disk Khusus',
            'body' => 'Isi berita.',
            'published_at' => now()->toDateString(),
            'image' => $this->fakePng('sampul.png'),
        ])->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $news = News::query()->where('slug', 'berita-disk-khusus')->firstOrFail();
        $oldImage = $news->image;

        $this->assertNotNull($oldImage);
        Storage::disk('s3')->assertExists($oldImage);
        Storage::disk('public')->assertMissing($oldImage);
        $this->assertSame('https://storage.example.test/media/'.$oldImage, $news->imageUrl());

        $this->actingAs($admin)->put(route('admin.news.update', $news), [
            'title' => 'Berita Disk Khusus',
            'body' => 'Isi berita yang baru.',
            'image' => $this->fakePng('sampul-baru.png'),
        ])->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $news->refresh();
        $newImage = $news->image;

        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('s3')->assertMissing($oldImage);
        Storage::disk('s3')->assertExists($newImage);
        $this->assertSame('https://storage.example.test/media/'.$newImage, $news->imageUrl());

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'));

        Storage::disk('s3')->assertMissing($newImage);
    }
}
