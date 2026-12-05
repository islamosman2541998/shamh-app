<?php

namespace Tests\Feature;

use App\Livewire\Admin\Settings\Index as Settings;
use App\Models\Redirect;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
        $this->actingAs(User::factory()->create()->assignRole('super-admin'));
    }

    public function test_settings_page_renders_every_tab(): void
    {
        foreach (Settings::TABS as $tab) {
            $this->get(route('admin.settings', ['tab' => $tab]))->assertOk()->assertSee(__('admin.settings.tabs.'.$tab));
        }
    }

    public function test_saving_contact_updates_site(): void
    {
        Livewire::test(Settings::class, ['tab' => 'contact'])
            ->set('s.contact.snapchat', 'shamh.new')
            ->set('s.contact.address.ar', 'العنوان الجديد')
            ->call('save', 'contact')->assertHasNoErrors()->assertDispatched('toast', type: 'success');

        $this->assertSame('shamh.new', settings('contact.snapchat'));
        $this->get('/')->assertSee('shamh.new')->assertSee('العنوان الجديد');
    }

    public function test_whatsapp_number_is_normalised(): void
    {
        Livewire::test(Settings::class)->set('s.contact.whatsapp', '٠٥٠ ١١١ ٢٢٢٢')->call('save', 'contact')->assertHasNoErrors();

        $this->assertSame('+966501112222', settings('contact.whatsapp'));
    }

    public function test_map_embed_accepts_pasted_iframe_code(): void
    {
        Livewire::test(Settings::class)
            ->set('s.contact.map_embed', '<iframe src="https://www.google.com/maps/embed?pb=!1m18abc" width="600"></iframe>')
            ->call('save', 'contact')->assertHasNoErrors();

        $this->assertSame('https://www.google.com/maps/embed?pb=!1m18abc', settings('contact.map_embed'));

        Livewire::test(Settings::class)->set('s.contact.map_embed', 'https://evil.test/x')->call('save', 'contact')->assertHasErrors('s.contact.map_embed');
    }

    public function test_invalid_recipient_email_is_rejected(): void
    {
        Livewire::test(Settings::class, ['tab' => 'mail'])
            ->set('s.mail.recipients', ['owner@gmail.com', 'not-an-email'])
            ->call('save', 'mail')->assertHasErrors('s.mail.recipients.1');

        Livewire::test(Settings::class, ['tab' => 'mail'])
            ->set('s.mail.recipients', ['owner@gmail.com'])->call('save', 'mail')->assertHasNoErrors();
        $this->assertSame(['owner@gmail.com'], settings('mail.recipients'));
    }

    public function test_test_email_reports_env_missing(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.username' => null]);

        Livewire::test(Settings::class, ['tab' => 'mail'])->set('testTo', 'owner@gmail.com')->call('sendTest')
            ->assertDispatched('toast', type: 'error', message: __('admin.mail.env_missing'));
    }

    public function test_color_change_is_printed_and_bad_colors_rejected(): void
    {
        Livewire::test(Settings::class, ['tab' => 'site-design'])->set('s.design.color_taupe', '#123456')->call('save', 'site-design')->assertHasNoErrors();
        $this->get('/')->assertSee('--taupe:#123456', false);

        Livewire::test(Settings::class)->set('s.design.color_taupe', 'red;}body{display:none')->call('save', 'site-design')->assertHasErrors('s.design.color_taupe');
    }

    public function test_colors_reset_to_defaults(): void
    {
        settings()->set('design.color_taupe', '#000000');

        Livewire::test(Settings::class)->call('resetColors')->assertSet('s.design.color_taupe', '#7B6B57');
    }

    public function test_english_toggle_off_hides_language_switch(): void
    {
        Livewire::test(Settings::class)->set('s.general.english_enabled', false)->call('save', 'general')->assertHasNoErrors();

        $this->get('/services')->assertDontSee('href="'.url('/en/services').'"', false);
    }

    public function test_login_path_rejects_reserved_words(): void
    {
        foreach (['dashboard', 'en', 'services', 'a b'] as $bad) {
            Livewire::test(Settings::class, ['tab' => 'login'])->set('s.login.path', $bad)->call('save', 'login')->assertHasErrors('s.login.path');
        }

        Livewire::test(Settings::class, ['tab' => 'login'])->set('s.login.path', 'staff-door')->call('save', 'login')->assertHasNoErrors();
        $this->assertSame('staff-door', settings('login.path'));
    }

    public function test_logo_upload_saves_webp(): void
    {
        Storage::fake('public');

        Livewire::test(Settings::class, ['tab' => 'site-design'])->set('files.design_logo_light', UploadedFile::fake()->image('logo.png', 400, 160))
            ->call('save', 'site-design')->assertHasNoErrors();

        Storage::disk('public')->assertExists(settings('design.logo_light').'-400.webp');
    }

    public function test_redirect_crud_and_validation(): void
    {
        $c = Livewire::test(Settings::class, ['tab' => 'sitemap'])
            ->set('redirect.from', '/old-offers')->set('redirect.to', '/services')->call('addRedirect')->assertHasNoErrors();
        $this->assertTrue(Redirect::where('from', '/old-offers')->exists());

        $c->set('redirect.from', '/old-offers')->set('redirect.to', '/x')->call('addRedirect')->assertHasErrors('redirect.from');
        $c->set('redirect.from', 'no-slash')->set('redirect.to', '/x')->call('addRedirect')->assertHasErrors('redirect.from');

        $c->call('deleteRedirect', Redirect::first()->id);
        $this->assertSame(0, Redirect::count());
    }

    public function test_robots_reset_to_default(): void
    {
        Livewire::test(Settings::class, ['tab' => 'sitemap'])->set('s.seo.robots', 'User-agent: *')->call('resetRobots')
            ->assertSet('s.seo.robots', SettingsSeeder::defaults()['seo.robots']);
    }

    public function test_analytics_ids_are_validated(): void
    {
        Livewire::test(Settings::class, ['tab' => 'seo'])->set('s.seo.ga4', 'G-ABC123')->set('s.seo.ga4_on', true)->call('save', 'seo')->assertHasNoErrors();
        Livewire::test(Settings::class, ['tab' => 'seo'])->set('s.seo.ga4', '<script>')->call('save', 'seo')->assertHasErrors('s.seo.ga4');
    }

    public function test_editor_role_cannot_open_settings(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('editor'));

        $this->get(route('admin.settings'))->assertForbidden();
    }

    public function test_loader_switch_is_saved_from_site_design(): void
    {
        Livewire::test(Settings::class, ['tab' => 'site-design'])->set('s.design.preloader', false)->call('save', 'site-design')->assertHasNoErrors();

        $this->assertFalse(settings('design.preloader'));
    }
}
