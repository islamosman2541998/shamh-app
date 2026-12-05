<?php

namespace Tests\Feature;

use App\Livewire\Admin\Menus\Index as Menus;
use App\Livewire\Admin\Profile;
use App\Livewire\Admin\Requests\Index as Requests;
use App\Livewire\Admin\Roles\Index as Roles;
use App\Livewire\Admin\Settings\Index as Settings;
use App\Livewire\Admin\Users\Index as Users;
use App\Models\BookingRequest;
use App\Models\MenuItem;
use App\Models\Redirect;
use App\Models\User;
use App\Support\ImageStore;
use App\Support\MailTester;
use App\Support\PageCache;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** One test per finding of the final whole-project review. */
class FinalReviewFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
    }

    // #1 deactivated users keep no write access through Livewire
    public function test_deactivated_user_cannot_run_livewire_actions(): void
    {
        $u = User::factory()->create()->assignRole('reception');
        $r = BookingRequest::factory()->create();
        $this->actingAs($u);
        $screen = Livewire::test(Requests::class);   // dashboard tab already open
        $u->update(['is_active' => false]);         // then the account is switched off

        $screen->call('setStatus', $r->id, 'booked')->assertForbidden();
        $this->assertSame('new', $r->fresh()->status);
    }

    public function test_deactivated_super_admin_gets_no_gate_bypass(): void
    {
        $u = User::factory()->create(['is_active' => false])->assignRole('super-admin');

        $this->assertFalse($u->can('settings.manage'));
    }

    // #2 profile save only touches its own fields
    public function test_profile_save_ignores_injected_fields(): void
    {
        $u = User::factory()->create(['password' => 'Old-pass-123'])->assignRole('editor');
        $this->actingAs($u);

        Livewire::test(Profile::class)->set('form.password', 'Hacked-999')->set('form.is_active', false)->set('form.name', 'سما')->call('save');

        $u->refresh();
        $this->assertTrue(Hash::check('Old-pass-123', $u->password));
        $this->assertTrue($u->is_active);
        $this->assertSame('سما', $u->name);
    }

    // #3 users.manage cannot take over super-admin accounts
    public function test_non_super_admin_cannot_grant_super_admin_or_edit_one(): void
    {
        $owner = User::factory()->create()->assignRole('super-admin');
        $manager = User::factory()->create()->assignRole('editor');
        $manager->givePermissionTo('users.manage');
        $this->actingAs($manager);

        Livewire::test(Users::class)->call('edit', $manager->id)->set('form.role', 'super-admin')->call('save')->assertHasErrors('form.role');
        Livewire::test(Users::class)->call('edit', $owner->id)->set('form.email', 'mine@x.test')->call('save')->assertHasErrors('form.email');

        $this->assertFalse($manager->fresh()->hasRole('super-admin'));
        $this->assertNotSame('mine@x.test', $owner->fresh()->email);
    }

    public function test_roles_manager_cannot_grant_permissions_they_lack(): void
    {
        $manager = User::factory()->create()->assignRole('editor');
        $manager->givePermissionTo('roles.manage');
        $this->actingAs($manager);
        $editor = Role::findByName('editor');

        Livewire::test(Roles::class)->call('edit', $editor->id)->set('form.permissions', ['dashboard.view', 'settings.manage'])->call('save')->assertHasErrors('form.permissions');
        $this->assertFalse($editor->fresh()->hasPermissionTo('settings.manage'));
    }

    // #4 an unknown route: link never takes the site down
    public function test_unknown_route_link_is_rejected_and_never_crashes_the_site(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('editor'));
        Livewire::test(Menus::class)->call('create', 'header')->set('form.label', ['ar' => 'x', 'en' => 'x'])->set('form.link', 'route:site.gallery')->call('save')->assertHasErrors('form.link');

        MenuItem::create(['location' => 'header', 'label' => ['ar' => 'معطّل', 'en' => 'Broken'], 'link' => 'route:site.nope', 'is_active' => true]);
        auth()->logout();
        $this->get('/')->assertOk()->assertSee('معطّل');
    }

    // #5 CSV cells cannot run as spreadsheet formulas
    public function test_csv_export_neutralises_formulas(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('reception'));
        BookingRequest::factory()->create(['name' => '=HYPERLINK("https://x.test","click")', 'notes' => '+cmd']);

        $csv = $this->get(route('admin.requests.export'))->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString("'+cmd", $csv);
    }

    // #6 a log/array mailer is not "configured"
    public function test_log_mailer_counts_as_not_configured(): void
    {
        config(['mail.default' => 'log']);

        $this->assertSame(['ok' => false, 'error' => 'env_missing'], MailTester::send('owner@gmail.com'));
        $this->assertFalse(MailTester::configured());

        $this->actingAs(User::factory()->create()->assignRole('super-admin'));
        settings()->set('mail.recipients', ['owner@gmail.com']);
        $this->get(route('admin.home'))->assertSee(__('admin.mail.env_missing'));
    }

    // #7 admin seeding works with a cached config
    public function test_admin_seeder_reads_config_not_env(): void
    {
        config(['shamh.admin' => ['name' => 'المالكة', 'email' => 'owner@shamh.test', 'password' => 'Seed-pass-123']]);

        $this->seed(AdminSeeder::class);

        $u = User::where('email', 'owner@shamh.test')->firstOrFail();
        $this->assertTrue($u->hasRole('super-admin'));
    }

    // #8 flushing the page cache removes stored pages
    public function test_flush_removes_previous_cached_pages(): void
    {
        $req = Request::create('/services');
        PageCache::put($req, '<html>old</html>');
        $oldKey = PageCache::key($req);

        PageCache::flush();

        $this->assertFalse(Cache::has($oldKey));
    }

    // #9 big uploads get enough memory
    public function test_image_store_raises_memory_limit_for_big_images(): void
    {
        Storage::fake('public');
        ini_set('memory_limit', '128M');

        ImageStore::store(UploadedFile::fake()->image('big.jpg', 2400, 1600), 'gallery');

        $this->assertGreaterThanOrEqual(256 * 1024 * 1024, ImageStore::bytes(ini_get('memory_limit')));
    }

    // #10 Arabic redirect paths fire; the login path can't be shadowed
    public function test_arabic_redirect_paths_fire(): void
    {
        Redirect::create(['from' => '/خدماتنا', 'to' => '/services', 'code' => 301]);

        $this->get('/'.rawurlencode('خدماتنا'))->assertRedirect('/services');
    }

    public function test_redirect_cannot_shadow_login_or_loop(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('super-admin'));
        Redirect::create(['from' => '/b', 'to' => '/a', 'code' => 301]);

        Livewire::test(Settings::class, ['tab' => 'sitemap'])->set('redirect.from', '/admin')->set('redirect.to', '/x')->call('addRedirect')->assertHasErrors('redirect.from');
        Livewire::test(Settings::class, ['tab' => 'sitemap'])->set('redirect.from', '/a')->set('redirect.to', '/b')->call('addRedirect')->assertHasErrors('redirect.to');
    }

    // #11 booking form options are editable
    public function test_booking_options_are_editable_in_settings(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('super-admin'));

        Livewire::test(Settings::class, ['tab' => 'booking'])
            ->set('lists.days.ar', "الأحد\nالاثنين")->set('lists.days.en', "Sunday\nMonday")
            ->call('save', 'booking')->assertHasNoErrors();

        $this->assertSame(['ar' => ['الأحد', 'الاثنين'], 'en' => ['Sunday', 'Monday']], settings('booking.days'));
        auth()->logout();
        $this->get('/contact')->assertSee('الاثنين');
    }

    // #12 captcha secret encrypted at rest
    public function test_captcha_secret_is_encrypted_at_rest(): void
    {
        settings()->set('spam.secret_key', 'top-secret-value');

        $raw = DB::table('settings')->where('group', 'spam')->where('key', 'secret_key')->value('value');
        $this->assertStringNotContainsString('top-secret-value', (string) $raw);
        settings()->flush();
        $this->assertSame('top-secret-value', settings('spam.secret_key'));
    }

    // re-graded: cached pages follow the current asset build
    public function test_page_cache_key_follows_asset_build(): void
    {
        $req = Request::create('/services');
        $before = PageCache::key($req);
        PageCache::$assetVersion = 'build-2';

        $this->assertNotSame($before, PageCache::key($req));
        PageCache::$assetVersion = null;
    }
}
