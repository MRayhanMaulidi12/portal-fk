<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Panel Admin');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'editor@example.com',
            'password' => 'rahasia123',
        ]);

        $this->post('/login', [
            'email' => 'editor@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
        ]);

        $this->from('/login')
            ->post('/login', [
                'email' => 'admin@example.com',
                'password' => 'salah',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')
                ->post('/login', [
                    'email' => 'admin@example.com',
                    'password' => 'salah',
                ])
                ->assertSessionHasErrors('email');
        }

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/login')->assertSessionHasErrors('email');

        $messages = session('errors')->get('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', $messages[0]);
        $this->assertGuest();
    }
}
