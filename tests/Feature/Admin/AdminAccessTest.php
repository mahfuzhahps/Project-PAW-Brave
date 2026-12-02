<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;

class AdminAccessTest extends AdminTestCase
{
    /** @return array<string, array{string, string}> */
    public static function protectedRoutes(): array
    {
        return [
            'dashboard' => ['GET', '/admin/dashboard'],
            'event list' => ['GET', '/admin/events'],
            'event detail' => ['GET', '/admin/events/999999'],
            'event edit form' => ['GET', '/admin/events/999999/edit'],
            'event update' => ['PUT', '/admin/events/999999'],
            'event delete' => ['DELETE', '/admin/events/999999'],
            'event approve' => ['PATCH', '/admin/events/999999/approve'],
            'event reject' => ['PATCH', '/admin/events/999999/reject'],
            'note create form' => ['GET', '/admin/events/999999/note/create'],
            'note create' => ['POST', '/admin/events/999999/note'],
            'note edit form' => ['GET', '/admin/events/999999/note/edit'],
            'note update' => ['PUT', '/admin/events/999999/note'],
            'note delete' => ['DELETE', '/admin/events/999999/note'],
            'legacy dashboard' => ['GET', '/preview/admin/dashboard'],
            'legacy list' => ['GET', '/preview/admin/events'],
            'legacy detail' => ['GET', '/preview/admin/events/999999'],
        ];
    }

    #[DataProvider('protectedRoutes')]
    public function test_guests_are_redirected_before_private_record_lookup(string $method, string $uri): void
    {
        $this->call($method, $uri)->assertRedirect(route('login'));
    }

    #[DataProvider('protectedRoutes')]
    public function test_regular_users_are_forbidden_before_private_record_lookup(string $method, string $uri): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->call($method, $uri)->assertForbidden();
    }

    public function test_json_guest_receives_unauthorized(): void
    {
        $this->getJson('/admin/dashboard')->assertUnauthorized();
    }

    public function test_admin_can_login_and_reach_intended_page(): void
    {
        $admin = $this->admin();
        $this->get('/admin/events')->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'AdminTest123!',
        ])->assertRedirect(route('admin.events.index'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_shared_login_accepts_mahasiswa_without_allowing_a_forged_admin_role(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
            'role' => 'admin',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame('mahasiswa', $user->fresh()->role);
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_login_rejects_an_incorrect_password(): void
    {
        $admin = $this->admin();

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'WrongPassword123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => 'unknown@example.test',
                'password' => 'WrongPassword123!',
            ])->assertRedirect();
        }

        $this->post(route('login.store'), [
            'email' => 'unknown@example.test',
            'password' => 'WrongPassword123!',
        ])->assertTooManyRequests();
    }

    public function test_logout_ends_the_admin_session(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_shared_logout_redirects_a_guest_to_login(): void
    {
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_mahasiswa_can_logout_from_the_shared_session(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_sees_not_found_for_an_unknown_event(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/events/999999')->assertNotFound();
    }

    public function test_legacy_links_redirect_to_protected_database_pages(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();

        $this->actingAs($admin)->get('/preview/admin/events/'.$event->id)
            ->assertRedirect(route('admin.events.show', $event));
    }

    public function test_invalid_email_type_returns_a_readable_login_form(): void
    {
        $this->from(route('login'))->post(route('login.store'), [
            'email' => ['unexpected'],
            'password' => 'Password123!',
        ])->assertSessionHasErrors('email');

        $this->get(route('login'))->assertOk();
    }

    public function test_admin_command_does_not_promote_an_existing_user(): void
    {
        $user = User::factory()->create(['email' => 'existing@example.test']);
        $passwordHash = $user->password;

        $this->artisan('brave:admin')
            ->expectsQuestion('Nama admin', 'Admin Demo')
            ->expectsQuestion('Email admin', $user->email)
            ->expectsQuestion('Password admin (minimal 8 karakter, huruf dan angka)', 'AdminSecret123!')
            ->expectsQuestion('Ulangi password admin', 'AdminSecret123!')
            ->assertFailed();

        $this->assertSame('mahasiswa', $user->fresh()->role);
        $this->assertSame($passwordHash, $user->fresh()->password);
    }

    public function test_admin_command_creates_a_hashed_admin_account(): void
    {
        $this->artisan('brave:admin')
            ->expectsQuestion('Nama admin', 'Admin Demo')
            ->expectsQuestion('Email admin', 'admin@example.test')
            ->expectsQuestion('Password admin (minimal 8 karakter, huruf dan angka)', 'AdminSecret123!')
            ->expectsQuestion('Ulangi password admin', 'AdminSecret123!')
            ->assertSuccessful();

        $user = User::query()->where('email', 'admin@example.test')->firstOrFail();
        $this->assertSame('admin', $user->role);
        $this->assertTrue(password_verify('AdminSecret123!', $user->password));
        $this->assertNotSame('AdminSecret123!', $user->password);
    }

    public function test_shared_json_login_sends_admin_to_the_requested_private_page(): void
    {
        $admin = $this->admin();
        $event = Event::factory()->create();
        $this->get(route('admin.events.show', $event))->assertRedirect(route('login'));

        $this->postJson(route('login.store'), [
            'email' => $admin->email,
            'password' => 'AdminTest123!',
        ])->assertOk()->assertJsonPath('success', true)
            ->assertJsonPath('redirect', route('admin.events.show', $event));

        $this->get(route('admin.events.show', $event))->assertOk();
    }

    public function test_shared_login_sends_admin_to_the_final_dashboard_without_an_intended_page(): void
    {
        $admin = $this->admin();

        $this->postJson(route('login.store'), [
            'email' => $admin->email,
            'password' => 'AdminTest123!',
        ])->assertOk()->assertJsonPath('redirect', route('admin.dashboard'));

        $this->assertSame('/admin/dashboard', parse_url(route('admin.dashboard'), PHP_URL_PATH));
    }

    public function test_old_admin_login_url_redirects_to_the_shared_login_form(): void
    {
        $this->get('/admin/login')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Masuk Akun');
        $this->post('/admin/login')->assertMethodNotAllowed();
    }

    public function test_shared_json_logout_ends_access_to_private_admin_pages(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->postJson(route('logout'))
            ->assertOk()->assertJsonPath('redirect', route('login'));

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
