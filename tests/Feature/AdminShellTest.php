<?php

namespace Tests\Feature;

use App\Livewire\Admin\Concerns\SortsRecords;
use App\Livewire\Admin\Concerns\TogglesFields;
use App\Livewire\Admin\NotificationBell;
use App\Models\BookingRequest;
use App\Models\Faq;
use App\Models\User;
use App\Notifications\NewBookingRequest;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Component;
use Livewire\Livewire;
use Tests\TestCase;

class ToggleProbe extends Component
{
    use SortsRecords, TogglesFields;

    protected string $model = Faq::class;

    protected array $toggleable = ['is_active'];

    protected string $permission = 'faqs.manage';

    public function render(): string
    {
        return '<div></div>';
    }
}

class AdminShellTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class]);
    }

    private function as(string $role): User
    {
        $u = User::factory()->create()->assignRole($role);
        $this->actingAs($u);

        return $u;
    }

    public function test_dashboard_layout_sets_theme_before_styles(): void
    {
        $this->as('super-admin');

        $html = $this->get(route('admin.home'))->assertOk()->getContent();

        // The theme script runs inside <head>, before the stylesheet (Vite tags are off in tests).
        $this->assertLessThan(strpos($html, '</head>'), strpos($html, 'shamh-theme'));
        $this->assertStringContainsString('data-theme="light"', $html);
    }

    public function test_dashboard_uses_user_theme_and_language(): void
    {
        $u = $this->as('super-admin');
        $u->update(['theme' => 'dark', 'locale' => 'en']);

        $this->get(route('admin.home'))->assertSee('data-theme="dark"', false)->assertSee('dir="ltr"', false);
    }

    public function test_theme_endpoint_saves_user_choice(): void
    {
        $u = $this->as('reception');

        $this->postJson(route('admin.theme'), ['theme' => 'dark'])->assertNoContent();
        $this->assertSame('dark', $u->fresh()->theme);
        $this->postJson(route('admin.theme'), ['theme' => 'neon'])->assertStatus(422);
    }

    public function test_sidebar_hides_items_without_permission(): void
    {
        $this->as('reception');

        $this->get(route('admin.home'))->assertOk()
            ->assertSee(__('admin.nav.requests'))
            ->assertDontSee(__('admin.nav.settings'))
            ->assertDontSee(__('admin.nav.services'));
    }

    public function test_toggle_flips_whitelisted_field_and_toasts(): void
    {
        $this->as('editor');
        $faq = Faq::factory()->create(['is_active' => true]);

        Livewire::test(ToggleProbe::class)->call('toggle', $faq->id, 'is_active')
            ->assertDispatched('toast', type: 'success');

        $this->assertFalse($faq->fresh()->is_active);
    }

    public function test_toggle_rejects_fields_not_whitelisted(): void
    {
        $this->as('super-admin');
        $faq = Faq::factory()->create();

        Livewire::test(ToggleProbe::class)->call('toggle', $faq->id, 'placement')->assertForbidden();
        $this->assertSame('services', $faq->fresh()->placement);
    }

    public function test_toggle_requires_permission(): void
    {
        $this->as('reception');
        $faq = Faq::factory()->create();

        Livewire::test(ToggleProbe::class)->call('toggle', $faq->id, 'is_active')->assertForbidden();
        $this->assertTrue($faq->fresh()->is_active);
    }

    public function test_sort_item_moves_record_and_renumbers(): void
    {
        $this->as('editor');
        $a = Faq::factory()->create(['sort' => 1]);
        $b = Faq::factory()->create(['sort' => 2]);
        $c = Faq::factory()->create(['sort' => 3]);

        Livewire::test(ToggleProbe::class)->call('sortItem', $c->id, 0);

        $this->assertSame([$c->id, $a->id, $b->id], Faq::orderBy('sort')->pluck('id')->all());
        $this->assertSame([1, 2, 3], Faq::orderBy('sort')->pluck('sort')->all());
    }

    public function test_bell_shows_unread_count_and_marks_all_read(): void
    {
        $u = $this->as('reception');
        $u->notify(new NewBookingRequest(BookingRequest::factory()->create(['name' => 'هند'])));

        Livewire::test(NotificationBell::class)->assertSee('هند')->assertSet('unread', 1)
            ->call('markAllRead')->assertSet('unread', 0);
    }

    public function test_dashboard_loads_livewire_from_the_published_static_file(): void
    {
        // A static file works on any host; the hashed /livewire-xxxx/ route depends on APP_KEY and the route cache.
        $this->as('super-admin');

        $html = $this->get(route('admin.home'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('~src="[^"]*/vendor/livewire/livewire(\.min)?\.js~', $html);
        $this->assertDoesNotMatchRegularExpression('~src="[^"]*/livewire-[0-9a-f]{8}/livewire~', $html);
    }

    public function test_language_button_has_a_clear_label(): void
    {
        $u = $this->as('reception');

        $this->get(route('admin.home'))->assertSee('data-lang-switch', false)->assertSeeInOrder(['data-lang-switch', 'English'], false);

        $u->update(['locale' => 'en']);
        $this->get(route('admin.home'))->assertSeeInOrder(['data-lang-switch', 'العربية'], false);
    }

    public function test_mail_box_shows_only_when_email_is_not_configured(): void
    {
        $this->as('super-admin');

        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => 'mius.it.com', 'mail.mailers.smtp.username' => 'shamh@mius.it.com']);
        $this->get(route('admin.settings', ['tab' => 'mail']))->assertOk()->assertDontSee(__('admin.mail.env_ok'))->assertDontSee(__('admin.mail.env_hint'));

        config(['mail.mailers.smtp.username' => null]);
        $this->get(route('admin.settings', ['tab' => 'mail']))->assertSee(__('admin.mail.env_missing'));
    }
}
