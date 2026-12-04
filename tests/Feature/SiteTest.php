<?php

namespace Tests\Feature;

use App\Models\Page;
use Database\Seeders\ContentSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, ContentSeeder::class]);
    }

    public function test_home_renders_seeded_sections_in_order(): void
    {
        $this->get('/')->assertOk()->assertSeeInOrder([
            'حمّامكِ المغربي', 'للسيدات فقط', 'خطوات الحمّام', 'باقات الحمّام', 'حمّام العروس', 'يسعدنا استقبالكِ',
        ]);
    }

    public function test_home_in_english_uses_english_content(): void
    {
        $this->get('/en')->assertOk()->assertSee('Your Moroccan hammam')->assertSee('Women only')->assertDontSee('حمّامكِ المغربي');
    }

    public function test_hidden_section_is_not_rendered(): void
    {
        Page::where('key', 'home')->first()->section('ritual')->update(['is_visible' => false]);

        $this->get('/')->assertOk()->assertDontSee('خطوات الحمّام المغربي في شامة');
    }

    public function test_home_lists_services_flagged_for_home_with_whatsapp_links(): void
    {
        $this->get('/')->assertSee('حمّام شامة')->assertSee('حمّام ملكي VIP')
            ->assertSee('https://wa.me/966505595750?text=', false);
    }

    public function test_nav_comes_from_menu_items_and_marks_current_page(): void
    {
        $this->get('/about')->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee(url('/services'), false);
    }

    public function test_language_switch_points_to_the_twin_page(): void
    {
        $this->get('/services')->assertSee('href="'.url('/en/services').'"', false);
        $this->get('/en/services')->assertSee('href="'.url('/services').'"', false);
    }

    public function test_language_switch_hidden_when_english_disabled(): void
    {
        settings()->set('general.english_enabled', false);

        $this->get('/services')->assertDontSee('href="'.url('/en/services').'"', false);
    }

    public function test_whatsapp_fab_follows_setting(): void
    {
        $this->get('/')->assertSee('class="fab"', false);

        settings()->set('design.wa_fab', false);
        $this->get('/')->assertDontSee('class="fab"', false);
    }

    public function test_theme_colours_come_from_settings(): void
    {
        settings()->set('design.color_taupe', '#112233');

        $this->get('/')->assertSee('--taupe:#112233', false);
    }

    public function test_site_loads_no_livewire_or_admin_assets(): void
    {
        $this->get('/')->assertDontSee('livewire', false)->assertDontSee('admin.css', false);
    }

    public function test_no_price_strings_on_home(): void
    {
        $this->get('/')->assertDontSee('ريال')->assertDontSee('SAR');
    }
}
