<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_public(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Entre na sua conta');
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_log_in_and_view_dashboard(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'senha-segura-123']);
        Product::factory()->create();

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'senha-segura-123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee('Produtos cadastrados');
    }

    public function test_non_admin_credentials_cannot_enter(): void
    {
        $user = User::factory()->create(['password' => 'senha-segura-123']);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'senha-segura-123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_session_cannot_view_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_log_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.store'), [
                'email' => 'blocked@example.test',
                'password' => 'senha-incorreta',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.store'), [
            'email' => 'blocked@example.test',
            'password' => 'senha-incorreta',
        ])->assertTooManyRequests();
    }

    public function test_create_admin_command_makes_only_an_admin_account(): void
    {
        $this->artisan('admin:create', [
            'email' => 'gestor@example.test',
            '--name' => 'Gestor',
            '--generate-password' => true,
        ])->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'email' => 'gestor@example.test',
            'is_admin' => true,
        ]);
    }
}
