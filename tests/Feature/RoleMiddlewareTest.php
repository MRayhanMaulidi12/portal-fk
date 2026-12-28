<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_area(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang');
    }

    public function test_editor_can_access_admin_dashboard(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Editor');
    }

    public function test_editor_gets_forbidden_on_admin_only_route(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])
            ->get('/_test/admin-only', fn () => 'khusus admin');

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get('/_test/admin-only')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_only_route(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])
            ->get('/_test/admin-only', fn () => 'khusus admin');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/_test/admin-only')
            ->assertOk();
    }
}
