<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function adminPages(): array
    {
        return array_map(fn ($uri) => [$uri], [
            '/admin', '/admin/users', '/admin/users/create', '/admin/videos', '/admin/videos/create',
            '/admin/partners', '/admin/partners/create', '/admin/posts', '/admin/posts/create',
            '/admin/faqs', '/admin/faqs/create', '/admin/messages',
        ]);
    }

    #[DataProvider('adminPages')]
    public function test_admin_can_open_every_page(string $uri): void
    {
        $this->actingAs(User::factory()->admin()->create())->get($uri)->assertOk();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_regular_users_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->create())->get('/admin/users')->assertForbidden();
    }

    public function test_admin_link_only_shows_for_admins(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertDontSee(route('admin.dashboard'));
        $this->actingAs(User::factory()->admin()->create())->get('/dashboard')->assertSee(route('admin.dashboard'));
    }

    public function test_registration_cannot_grant_admin(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky', 'email' => 'sneaky@example.com',
            'password' => 'password', 'password_confirmation' => 'password', 'is_admin' => 1,
        ]);

        $this->assertFalse(User::where('email', 'sneaky@example.com')->first()->is_admin);
    }
}
