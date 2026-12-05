<?php

namespace Tests\Feature;

use App\Livewire\Admin\ActivityLog\Index as Logs;
use App\Livewire\Admin\Profile;
use App\Livewire\Admin\Roles\Index as Roles;
use App\Livewire\Admin\Trash\Index as Trash;
use App\Livewire\Admin\Users\Index as Users;
use App\Models\ActivityLog;
use App\Models\BookingRequest;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
        $this->admin = User::factory()->create(['name' => 'المديرة'])->assignRole('super-admin');
        $this->actingAs($this->admin);
    }

    public function test_users_index_and_create_user_with_role(): void
    {
        $this->get(route('admin.users.index'))->assertOk()->assertSee('المديرة');

        Livewire::test(Users::class)->call('create')
            ->set('form.name', 'موظفة الاستقبال')->set('form.email', 'desk@shamh.test')
            ->set('form.password', 'Strong-pass-123')->set('form.role', 'reception')
            ->call('save')->assertHasNoErrors()->assertDispatched('toast');

        $u = User::where('email', 'desk@shamh.test')->firstOrFail();
        $this->assertTrue($u->hasRole('reception'));
        $this->assertTrue(Hash::check('Strong-pass-123', $u->password));
    }

    public function test_email_unique_and_password_rules(): void
    {
        Livewire::test(Users::class)->call('create')
            ->set('form.name', 'x')->set('form.email', $this->admin->email)->set('form.password', '123')->set('form.role', 'editor')
            ->call('save')->assertHasErrors(['form.email', 'form.password']);
    }

    public function test_editing_user_keeps_password_when_blank_and_logs_without_password(): void
    {
        $u = User::factory()->create()->assignRole('editor');
        $hash = $u->password;

        Livewire::test(Users::class)->call('edit', $u->id)->set('form.name', 'اسم جديد')->set('form.role', 'reception')->call('save')->assertHasNoErrors();

        $u->refresh();
        $this->assertSame('اسم جديد', $u->name);
        $this->assertSame($hash, $u->password);
        $this->assertTrue($u->hasRole('reception'));
        $log = ActivityLog::where('action', 'update')->where('subject_id', $u->id)->latest('id')->first();
        $this->assertArrayNotHasKey('password', $log->changes);
        $this->assertArrayHasKey('name', $log->changes);
    }

    public function test_cannot_deactivate_self(): void
    {
        Livewire::test(Users::class)->call('toggleActive', $this->admin->id)->assertDispatched('toast', type: 'error');

        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_cannot_remove_last_super_admin(): void
    {
        $other = User::factory()->create()->assignRole('editor');
        $this->actingAs(User::factory()->create()->assignRole('super-admin'));
        User::role('super-admin')->where('id', '!=', $this->admin->id)->first()->removeRole('super-admin');
        $this->actingAs($this->admin);

        // the only remaining super-admin cannot be demoted or deleted by anyone
        $second = User::factory()->create()->givePermissionTo('users.manage');
        $this->actingAs($second);
        Livewire::test(Users::class)->call('delete', $this->admin->id)->assertDispatched('toast', type: 'error');
        // a non-super-admin is now refused before the last-super-admin check even runs
        Livewire::test(Users::class)->call('edit', $this->admin->id)->set('form.role', 'editor')->call('save')->assertHasErrors('form.email');

        $this->assertTrue($this->admin->fresh()->hasRole('super-admin'));
        $this->assertNull($this->admin->fresh()->deleted_at);
        $this->assertNotNull($other);
    }

    public function test_role_permissions_sync_and_custom_role(): void
    {
        Livewire::test(Roles::class)->call('create')
            ->set('form.name', 'gallery-keeper')->set('form.permissions', ['dashboard.view', 'gallery.manage'])
            ->call('save')->assertHasNoErrors();

        $role = Role::findByName('gallery-keeper');
        $this->assertEqualsCanonicalizing(['dashboard.view', 'gallery.manage'], $role->permissions->pluck('name')->all());

        Livewire::test(Roles::class)->call('edit', $role->id)->set('form.permissions', ['dashboard.view'])->call('save');
        $this->assertSame(['dashboard.view'], $role->fresh()->permissions->pluck('name')->all());
    }

    public function test_super_admin_role_is_locked(): void
    {
        $role = Role::findByName('super-admin');

        Livewire::test(Roles::class)->call('edit', $role->id)->assertDispatched('toast', type: 'error');
        Livewire::test(Roles::class)->call('delete', $role->id)->assertDispatched('toast', type: 'error');
        $this->assertNotNull(Role::findByName('super-admin'));
    }

    public function test_activity_log_lists_and_filters(): void
    {
        ActivityLog::create(['user_id' => $this->admin->id, 'action' => 'settings.update', 'changes' => ['tab' => 'unique-tab-x']]);
        ActivityLog::create(['user_id' => null, 'action' => 'mail.failed', 'changes' => ['error' => 'boom']]);

        $this->get(route('admin.logs.index'))->assertOk()->assertSee(__('admin.logs.actions.settings.update'));
        Livewire::test(Logs::class)->set('action', 'mail.failed')->assertSee('boom')->assertDontSee('unique-tab-x');
    }

    public function test_restore_from_trash_brings_service_back_on_site(): void
    {
        $svc = Service::where('slug', 'brow-wax')->first();
        $svc->delete();
        $this->get('/services')->assertDontSee('شمع الحواجب');

        Livewire::test(Trash::class)->set('type', 'services')->assertSee('شمع الحواجب')->call('restore', $svc->id)->assertDispatched('toast');

        $this->get('/services')->assertSee('شمع الحواجب');
    }

    public function test_force_delete_removes_permanently(): void
    {
        $req = BookingRequest::factory()->create();
        $req->delete();

        Livewire::test(Trash::class)->set('type', 'requests')->call('forceDelete', $req->id);

        $this->assertNull(BookingRequest::withTrashed()->find($req->id));
    }

    public function test_password_change_requires_current_password(): void
    {
        $this->admin->update(['password' => 'Old-pass-123']);

        Livewire::test(Profile::class)->set('pw.current', 'wrong')->set('pw.password', 'New-pass-456')->set('pw.password_confirmation', 'New-pass-456')
            ->call('changePassword')->assertHasErrors('pw.current');

        Livewire::test(Profile::class)->set('pw.current', 'Old-pass-123')->set('pw.password', 'New-pass-456')->set('pw.password_confirmation', 'New-pass-456')
            ->call('changePassword')->assertHasNoErrors();
        $this->assertTrue(Hash::check('New-pass-456', $this->admin->fresh()->password));
    }

    public function test_profile_updates_name_locale_and_theme(): void
    {
        Livewire::test(Profile::class)->set('form.name', 'منى')->set('form.locale', 'en')->set('form.theme', 'dark')->call('save')->assertHasNoErrors();

        $u = $this->admin->fresh();
        $this->assertSame(['منى', 'en', 'dark'], [$u->name, $u->locale, $u->theme]);
    }

    public function test_editor_cannot_open_users_roles_logs_or_trash(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('editor'));

        foreach (['admin.users.index', 'admin.roles.index', 'admin.logs.index', 'admin.trash.index'] as $route) {
            $this->get(route($route))->assertForbidden();
        }
        $this->get(route('admin.profile'))->assertOk();
    }
}
