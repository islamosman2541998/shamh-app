<?php

namespace Tests\Feature;

use App\Events\SiteContentChanged;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\ServiceCategory;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_home_has_ten_ordered_sections(): void
    {
        $this->seed(ContentSeeder::class);

        $this->assertSame(
            ['hero', 'features', 'about', 'ritual', 'services', 'care', 'bride', 'gallery', 'booking', 'contact'],
            Page::where('key', 'home')->first()->sections()->orderBy('sort')->pluck('key')->all()
        );
    }

    public function test_every_page_section_has_a_schema(): void
    {
        $this->seed(ContentSeeder::class);

        foreach (Page::with('sections')->get() as $page) {
            foreach ($page->sections as $section) {
                $this->assertIsArray(config("sections.{$page->key}.{$section->key}"), "{$page->key}.{$section->key} has no schema");
            }
        }
        $this->assertSame(5, Page::count());
    }

    public function test_section_get_localises_with_fallback(): void
    {
        $this->seed(ContentSeeder::class);
        $hero = Page::where('key', 'home')->first()->section('hero');

        app()->setLocale('ar');
        $this->assertSame('حمّامكِ المغربي', $hero->get('title_1'));

        $hero->update(['data' => array_replace($hero->data, ['title_1' => ['ar' => 'عربي', 'en' => '']])]);
        app()->setLocale('en');
        $this->assertSame('عربي', $hero->fresh()->get('title_1'));
    }

    public function test_section_items_localise_repeater_rows(): void
    {
        $this->seed(ContentSeeder::class);
        app()->setLocale('en');

        $features = Page::where('key', 'home')->first()->section('features')->items('items');

        $this->assertCount(4, $features);
        $this->assertSame('Women only', $features[0]['title']);
        $this->assertSame('shield', $features[0]['icon']);
    }

    public function test_seeded_services_match_mockup_and_have_no_price_column(): void
    {
        $this->seed(ContentSeeder::class);

        $this->assertSame(6, Service::whereHas('category', fn ($q) => $q->where('slug', 'hammam'))->count());
        $this->assertSame(18, Service::count());
        $this->assertSame(4, ServiceCategory::count());
        $this->assertFalse(Schema::hasColumn('services', 'price'));
        $this->assertSame(8, Service::inBookingForm()->count());
    }

    public function test_service_tags_and_includes_localise(): void
    {
        $this->seed(ContentSeeder::class);
        $svc = Service::where('slug', 'shamh-hammam')->first();

        app()->setLocale('ar');
        $this->assertSame('حمّام شامة', $svc->name);
        $this->assertContains('كوماج', $svc->tagList());

        app()->setLocale('en');
        $this->assertSame('Shamh Hammam', $svc->name);
        $this->assertContains('Steam room', $svc->includeList());
    }

    public function test_scopes_filter_active_and_order(): void
    {
        $this->seed(ContentSeeder::class);
        Service::where('slug', 'classic-hammam')->update(['is_active' => false]);

        $this->assertNotContains('classic-hammam', Service::active()->pluck('slug'));
        $this->assertSame(6, Faq::active()->ordered()->count());
        $this->assertSame(5, GalleryImage::active()->where('on_home', true)->count());
        $this->assertSame(5, MenuItem::active()->where('location', 'header')->count());
    }

    public function test_saving_content_fires_site_changed(): void
    {
        Event::fake([SiteContentChanged::class]);

        Faq::factory()->create();

        Event::assertDispatched(SiteContentChanged::class);
    }
}
