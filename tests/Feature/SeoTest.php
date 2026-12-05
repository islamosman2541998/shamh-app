<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Redirect;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
    }

    public function test_head_has_title_pattern_description_canonical_and_og(): void
    {
        $this->get('/about')->assertOk()
            ->assertSee('<title>عن شامة | شامة</title>', false)
            ->assertSee('<meta name="description" content="تعرّفي على شامة', false)
            ->assertSee('<link rel="canonical" href="'.url('/about').'">', false)
            ->assertSee('<meta property="og:title" content="عن شامة | شامة">', false)
            ->assertSee('<meta property="og:locale" content="ar_SA">', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false);
    }

    public function test_english_page_uses_english_title_and_locale(): void
    {
        $this->get('/en/about')->assertSee('<title>About Shamh | Shamh</title>', false)->assertSee('content="en_US"', false);
    }

    public function test_page_without_description_falls_back_to_site_description(): void
    {
        $this->get('/')->assertSee('<meta name="description" content="شامة: حمّام مغربي وسبا للسيدات', false);
    }

    public function test_hreflang_alternates_and_x_default(): void
    {
        $this->get('/services')
            ->assertSee('<link rel="alternate" hreflang="ar" href="'.url('/services').'">', false)
            ->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en/services').'">', false)
            ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/services').'">', false);
    }

    public function test_no_english_hreflang_when_disabled(): void
    {
        settings()->set('general.english_enabled', false);

        $this->get('/services')->assertDontSee('hreflang="en"', false);
    }

    public function test_noindex_page_gets_robots_meta(): void
    {
        Page::where('key', 'bride')->update(['noindex' => true]);

        $this->get('/bride')->assertSee('<meta name="robots" content="noindex,follow">', false);
        $this->get('/about')->assertDontSee('noindex', false);
    }

    public function test_sitemap_lists_pages_with_alternates_and_skips_noindex(): void
    {
        Page::where('key', 'bride')->update(['noindex' => true]);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();

        $this->assertStringContainsString('<loc>'.url('/about').'</loc>', $xml);
        $this->assertStringContainsString('hreflang="en" href="'.url('/en/about').'"', $xml);
        $this->assertStringContainsString('<loc>'.url('/').'</loc>', $xml);
        $this->assertStringNotContainsString(url('/bride'), $xml);
        $this->assertNotFalse(simplexml_load_string($xml));
    }

    public function test_sitemap_omits_english_when_disabled(): void
    {
        settings()->set('general.english_enabled', false);

        $this->assertStringNotContainsString('/en/', $this->get('/sitemap.xml')->getContent());
    }

    public function test_sitemap_cache_flushed_on_content_change(): void
    {
        $this->get('/sitemap.xml');
        Page::where('key', 'contact')->first()->update(['in_sitemap' => false]);

        $this->assertStringNotContainsString(url('/contact'), $this->get('/sitemap.xml')->getContent());
    }

    public function test_robots_appends_sitemap_line(): void
    {
        settings()->set('seo.robots', "User-agent: *\nDisallow: /dashboard");

        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /dashboard')->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_jsonld_has_dayspa_and_no_price(): void
    {
        $html = $this->get('/')->getContent();
        preg_match('~<script type="application/ld\+json">(.+?)</script>~s', $html, $m);
        $data = json_decode($m[1] ?? '{}', true);

        $this->assertSame('DaySpa', $data['@type'] ?? null);
        $this->assertSame('+966505595750', $data['telephone']);
        $this->assertArrayNotHasKey('priceRange', $data);
        $this->assertContains('https://www.snapchat.com/add/shamh5132', $data['sameAs']);
    }

    public function test_ga4_snippet_only_when_enabled(): void
    {
        settings()->set('seo.ga4', 'G-TEST123');
        $this->get('/')->assertDontSee('googletagmanager.com/gtag/js', false);

        settings()->set('seo.ga4_on', true);
        $this->get('/')->assertSee('googletagmanager.com/gtag/js?id=G-TEST123', false);
    }

    public function test_verification_meta_printed(): void
    {
        settings()->set('seo.google_verification', 'abc-123');

        $this->get('/')->assertSee('<meta name="google-site-verification" content="abc-123">', false);
    }

    public function test_maintenance_shows_503_to_guest_but_not_admin(): void
    {
        settings()->set('general.maintenance', true);

        $this->get('/services')->assertStatus(503)->assertSee('نجهّز الموقع حالياً');
        $this->get('/sitemap.xml')->assertOk(); // crawlers still get the sitemap

        $this->actingAs(User::factory()->create()->assignRole('editor'));
        $this->get('/services')->assertOk();
    }

    public function test_redirect_follows_and_increments_hits(): void
    {
        $r = Redirect::create(['from' => '/old-offers', 'to' => '/services', 'code' => 301]);

        $this->get('/old-offers')->assertStatus(301)->assertRedirect('/services');
        $this->assertSame(1, $r->fresh()->hits);

        $r->update(['is_active' => false]);
        $this->get('/old-offers')->assertNotFound();
    }

    public function test_inactive_page_is_not_found(): void
    {
        Page::where('key', 'bride')->update(['is_active' => false]);

        $this->get('/bride')->assertNotFound();
    }

    public function test_share_preview_uses_the_logo_image_by_default(): void
    {
        $this->get('/')->assertSee('<meta property="og:image" content="'.asset('images/brand/og-logo.jpg').'">', false)
            ->assertSee('<meta property="og:image:width" content="1200">', false);
        $this->get('/services')->assertSee('og-logo.jpg', false);
    }

    public function test_page_or_settings_share_image_still_wins(): void
    {
        settings()->set('design.og_default', 'images/brand/logo-gold.png');
        $this->get('/')->assertSee('<meta property="og:image" content="'.asset('images/brand/logo-gold.png').'">', false);

        Page::where('key', 'about')->first()->update(['og_image' => 'images/brand/logo-light.png']);
        $this->get('/about')->assertSee('<meta property="og:image" content="'.asset('images/brand/logo-light.png').'">', false);
    }
}
