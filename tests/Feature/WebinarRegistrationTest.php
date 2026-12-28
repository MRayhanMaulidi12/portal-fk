<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebinarRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function openWebinar(array $overrides = []): Webinar
    {
        return Webinar::factory()->create(array_merge([
            'starts_at' => now()->addDays(10)->startOfSecond(),
            'registration_deadline' => now()->addDays(8)->startOfSecond(),
            'quota' => 20,
        ], $overrides));
    }

    /**
     * @return array{name: string, email: string, phone: string, institution: string}
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'dr. Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'institution' => 'RSUD Kota Contoh',
        ], $overrides);
    }

    public function test_webinar_detail_page_shows_registration_form(): void
    {
        $webinar = $this->openWebinar(['title' => 'Tatalaksana Hipertensi Resisten']);

        $this->get(route('webinars.show', $webinar))
            ->assertOk()
            ->assertSee('Tatalaksana Hipertensi Resisten')
            ->assertSee('Formulir Pendaftaran Webinar')
            ->assertSee('Daftar Sekarang');
    }

    public function test_guest_can_register_for_a_webinar(): void
    {
        $webinar = $this->openWebinar();

        $response = $this->post(route('webinars.register', $webinar), $this->validPayload([
            'email' => '  BUDI@Example.COM ',
        ]));

        $response
            ->assertRedirect(route('webinars.show', $webinar))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Pendaftaran berhasil. Data Anda telah tercatat.');

        $this->assertDatabaseHas('registrations', [
            'webinar_id' => $webinar->id,
            'name' => 'dr. Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'institution' => 'RSUD Kota Contoh',
        ]);
        $this->assertDatabaseCount('registrations', 1);

        $this->get(route('webinars.show', $webinar))
            ->assertOk()
            ->assertSee('Pendaftaran Berhasil');
    }

    public function test_duplicate_email_is_rejected_for_the_same_webinar(): void
    {
        $webinar = $this->openWebinar();

        Registration::factory()->for($webinar)->create([
            'email' => 'budi@example.com',
        ]);

        $response = $this->post(route('webinars.register', $webinar), $this->validPayload([
            'email' => 'BUDI@EXAMPLE.COM',
            'name' => 'Pendaftar Kedua',
        ]));

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('registrations', 1);
        $this->assertDatabaseHas('registrations', [
            'webinar_id' => $webinar->id,
            'email' => 'budi@example.com',
        ]);
        $this->assertDatabaseMissing('registrations', [
            'webinar_id' => $webinar->id,
            'name' => 'Pendaftar Kedua',
        ]);
    }

    public function test_same_email_can_register_for_a_different_webinar(): void
    {
        $firstWebinar = $this->openWebinar();
        $secondWebinar = $this->openWebinar();

        Registration::factory()->for($firstWebinar)->create([
            'email' => 'budi@example.com',
        ]);

        $this->post(route('webinars.register', $secondWebinar), $this->validPayload([
            'email' => 'budi@example.com',
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_registration_is_rejected_when_quota_is_full(): void
    {
        $webinar = $this->openWebinar(['quota' => 2]);

        Registration::factory()->count(2)->for($webinar)->create();

        $response = $this->post(route('webinars.register', $webinar), $this->validPayload([
            'email' => 'peserta-baru@example.com',
        ]));

        $response->assertSessionHasErrors('registration');
        $this->assertDatabaseCount('registrations', 2);
        $this->assertDatabaseMissing('registrations', [
            'webinar_id' => $webinar->id,
            'email' => 'peserta-baru@example.com',
        ]);

        $this->get(route('webinars.show', $webinar))
            ->assertOk()
            ->assertSee('Kuota Penuh')
            ->assertDontSee('Daftar Sekarang');
    }

    public function test_registration_is_rejected_after_the_deadline(): void
    {
        $webinar = $this->openWebinar([
            'registration_deadline' => now()->subMinute()->startOfSecond(),
            'starts_at' => now()->addDay()->startOfSecond(),
        ]);

        $response = $this->post(route('webinars.register', $webinar), $this->validPayload());

        $response->assertSessionHasErrors('registration');
        $this->assertDatabaseCount('registrations', 0);

        $this->get(route('webinars.show', $webinar))
            ->assertOk()
            ->assertSee('Pendaftaran Ditutup')
            ->assertDontSee('Daftar Sekarang');
    }

    public function test_registration_input_is_validated_on_the_server(): void
    {
        $webinar = $this->openWebinar();

        $this->post(route('webinars.register', $webinar), [
            'name' => '',
            'email' => 'bukan-email',
            'phone' => '',
            'institution' => '',
        ])->assertSessionHasErrors(['name', 'email', 'phone', 'institution']);

        $this->assertDatabaseCount('registrations', 0);

        $this->post(route('webinars.register', $webinar), $this->validPayload([
            'name' => str_repeat('a', 256),
            'phone' => str_repeat('1', 31),
            'institution' => str_repeat('b', 256),
        ]))->assertSessionHasErrors(['name', 'phone', 'institution']);

        $this->assertDatabaseCount('registrations', 0);
    }
}
