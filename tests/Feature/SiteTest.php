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

    public static function pages(): array
    {
        $out = [];
        foreach (['', 'about', 'services', 'bride', 'contact'] as $page) {
            $out["ar /$page"] = ["/$page"];
            $out["en /en/$page"] = [rtrim("/en/$page", '/')];
        }

        return $out;
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('pages')]
    public function test_each_page_returns_200_in_both_locales(string $url): void
    {
        $this->get($url)->assertOk()->assertSee('<h1', false);
    }

    public function test_about_page_shows_story_values_and_experience(): void
    {
        $this->get('/about')->assertSeeInOrder(['عن شامة', 'قصتنا', 'التفاصيل التي تهمّكِ', 'استقبال هادئ', 'جاهزة لجلستكِ القادمة؟']);
    }

    public function test_services_page_lists_all_active_categories_and_services(): void
    {
        $response = $this->get('/services')->assertOk();

        foreach (\App\Models\Service::all() as $service) {
            $response->assertSee($service->getTranslation('name', 'ar'));
        }
        $response->assertSee('href="#massage"', false)->assertSee('id="massage"', false)->assertSee('قبل أن تحجزي');
    }

    public function test_inactive_service_is_hidden(): void
    {
        \App\Models\Service::where('slug', 'wood-massage')->update(['is_active' => false]);

        $this->get('/services')->assertDontSee('مساج بالأخشاب');
    }

    public function test_bride_page_has_package_and_request_form(): void
    {
        $this->get('/bride')->assertOk()
            ->assertSee('مشمول في الباقة')->assertSee('إضافات تختارينها')
            ->assertSee('id="bride-form"', false)->assertSee('name="wedding_date"', false);
    }

    public function test_contact_page_has_four_channels_map_and_booking(): void
    {
        $this->get('/contact')->assertOk()
            ->assertSee('ct-grid four', false)->assertSee('tel:+966505595750', false)
            ->assertSee('loading="lazy"', false)->assertSee('id="map"', false)->assertSee('id="booking"', false);
    }

    public function test_unknown_url_shows_branded_404(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee(__('site.404.title'))->assertSee('class="nav"', false);
    }

    public function test_booking_chips_follow_category_then_service_order(): void
    {
        $names = app(\App\Support\SiteData::class)->bookingServices()->map(fn ($s) => $s->getTranslation('name', 'ar'))->all();

        $this->assertSame(['حمّام شامة', 'حمّام كلاسيكي', 'حمّام ملكي VIP', 'حمّام العروس', 'مساج استرخاء', 'مساج علاجي', 'بدكير أيدي', 'واكس للجسم'], $names);
    }

    public function test_home_shows_the_logo_loader(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('id="preloader"', false)
            ->assertSee(asset('images/brand/logo-dark.png'), false);
        $this->get('/en')->assertSee('id="preloader"', false);
    }

    public function test_loader_is_only_on_the_home_page(): void
    {
        $this->get('/services')->assertDontSee('id="preloader"', false);
        $this->get('/contact')->assertDontSee('id="preloader"', false);
    }

    public function test_loader_can_be_switched_off_in_settings(): void
    {
        settings()->set('design.preloader', false);

        $this->get('/')->assertDontSee('id="preloader"', false);
    }
}
