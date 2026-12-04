<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([\Database\Seeders\SettingsSeeder::class, \Database\Seeders\ContentSeeder::class]);
    }

    public function test_arabic_is_default_and_rtl(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('lang="ar"', false);
    }

    public function test_english_prefix_is_ltr(): void
    {
        $this->get('/en')->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('lang="en"', false);
    }

    public function test_every_page_has_an_english_twin(): void
    {
        foreach (['about', 'services', 'bride', 'contact'] as $page) {
            $this->get("/$page")->assertOk();
            $this->get("/en/$page")->assertOk();
        }
    }

    public function test_english_disabled_redirects_to_arabic_twin(): void
    {
        settings()->set('general.english_enabled', false);

        $this->get('/en/services')->assertRedirect('/services');
        $this->get('/en')->assertRedirect('/');
    }

    public function test_lroute_follows_current_locale(): void
    {
        app()->setLocale('en');
        $this->assertSame(url('/en/services'), lroute('site.services'));

        app()->setLocale('ar');
        $this->assertSame(url('/services'), lroute('site.services'));
        $this->assertSame(url('/en/services'), lroute('site.services', [], 'en'));
    }

    public function test_alternates_omit_english_when_disabled(): void
    {
        $this->get('/services');
        $this->assertSame(['ar', 'en'], array_keys(\App\Support\Locale::alternates()));

        settings()->set('general.english_enabled', false);
        $this->assertSame(['ar'], array_keys(\App\Support\Locale::alternates()));
    }

    public function test_t_field_falls_back_to_arabic(): void
    {
        app()->setLocale('en');
        $this->assertSame('حمّام', t_field(['ar' => 'حمّام', 'en' => '']));
        $this->assertSame('Hammam', t_field(['ar' => 'حمّام', 'en' => 'Hammam']));
        $this->assertSame('plain', t_field('plain'));
        $this->assertSame('', t_field(null));
    }
}
