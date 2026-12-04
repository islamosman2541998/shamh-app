<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class]);
    }

    private function user(string $role = 'super-admin', array $attrs = []): User
    {
        return User::factory()->create(array_replace(['email' => 'staff@shamh.test', 'password' => 'secret-pass-1'], $attrs))->assignRole($role);
    }

    /** Re-register routes after changing login.path (the app normally clears the route cache). */
    private function reloadRoutes(): void
    {
        $router = $this->app['router'];
        $router->setRoutes(new \Illuminate\Routing\RouteCollection());
        $router->middleware('web')->group(base_path('routes/web.php'));
        $router->middleware(['web', 'admin.locale', 'auth', 'active', 'permission:dashboard.view'])->prefix('dashboard')->name('admin.')->group(base_path('routes/admin.php'));
        $router->getRoutes()->refreshNameLookups();
    }

    public function test_login_page_shows_configured_texts(): void
    {
        $this->get('/admin')->assertOk()
            ->assertSee('أهلاً بكِ في لوحة شامة')
            ->assertSee('name="email"', false)
            ->assertSee('name="remember"', false);
    }

    public function test_login_page_uses_configured_path(): void
    {
        settings()->set('login.path', 'staff-door');
        $this->reloadRoutes();

        $this->get('/staff-door')->assertOk()->assertSee('name="password"', false);
        $this->get('/admin')->assertNotFound();
    }

    public function test_valid_credentials_reach_dashboard(): void
    {
        $user = $this->user();

        $this->post(route('login.attempt'), ['email' => 'staff@shamh.test', 'password' => 'secret-pass-1'])
            ->assertRedirect(route('admin.home'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->get(route('admin.home'))->assertOk();
    }

    public function test_wrong_password_shows_arabic_error(): void
    {
        $this->user();

        $this->from('/admin')->post(route('login.attempt'), ['email' => 'staff@shamh.test', 'password' => 'nope'])
            ->assertRedirect('/admin')->assertSessionHasErrors(['email' => __('auth.failed')]);
        $this->assertGuest();
    }

    public function test_inactive_user_is_refused(): void
    {
        $this->user('super-admin', ['is_active' => false]);

        $this->post(route('login.attempt'), ['email' => 'staff@shamh.test', 'password' => 'secret-pass-1'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_deactivated_user_with_open_session_is_logged_out(): void
    {
        $user = $this->user();
        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $this->get(route('admin.home'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_lockout_after_configured_attempts(): void
    {
        settings()->set('login.max_attempts', 3);
        $this->user();

        for ($i = 0; $i < 3; $i++) {
            $this->post(route('login.attempt'), ['email' => 'staff@shamh.test', 'password' => 'bad']);
        }
        $res = $this->post(route('login.attempt'), ['email' => 'staff@shamh.test', 'password' => 'secret-pass-1']);

        $res->assertSessionHasErrors('email');
        $this->assertStringContainsString('محاولات كثيرة', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get(route('admin.home'))->assertRedirect(route('login'));
    }

    private function probe(): string
    {
        Route::get('/_probe/settings', fn () => 'ok')->middleware(['web', 'auth', 'active', 'permission:settings.manage']);

        return '/_probe/settings';
    }

    public function test_reception_cannot_open_settings_but_can_open_dashboard(): void
    {
        $this->actingAs($this->user('reception'));

        $this->get(route('admin.home'))->assertOk();
        $this->get($this->probe())->assertForbidden();
    }

    public function test_super_admin_passes_every_permission(): void
    {
        $this->actingAs($this->user('super-admin'));

        $this->get($this->probe())->assertOk();
    }

    public function test_remember_checkbox_hidden_when_disabled(): void
    {
        settings()->set('login.remember', false);

        $this->get('/admin')->assertDontSee('name="remember"', false);
    }

    public function test_forgot_password_link_follows_setting(): void
    {
        $this->get('/admin')->assertSee(route('password.request'), false);

        settings()->set('login.forgot', false);
        $this->reloadRoutes();
        $this->assertFalse(Route::has('password.request'));
        $this->get('/admin')->assertOk();
    }

    public function test_logout(): void
    {
        $this->actingAs($this->user());

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_roles_have_expected_permissions(): void
    {
        $reception = \Spatie\Permission\Models\Role::findByName('reception');
        $editor = \Spatie\Permission\Models\Role::findByName('editor');

        $this->assertTrue($reception->hasPermissionTo('requests.view'));
        $this->assertFalse($reception->hasPermissionTo('services.manage'));
        $this->assertTrue($editor->hasPermissionTo('pages.edit'));
        $this->assertFalse($editor->hasPermissionTo('settings.manage'));
    }
}
