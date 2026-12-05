<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['pagecache.enabled' => true]);
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
    }

    public function test_second_request_is_served_from_cache(): void
    {
        $this->get('/services')->assertOk()->assertHeader('X-Page-Cache', 'MISS');
        $this->get('/services')->assertOk()->assertHeader('X-Page-Cache', 'HIT')->assertSee('حمّام شامة');
    }

    public function test_each_language_is_cached_separately(): void
    {
        $this->get('/services');
        $this->get('/en/services')->assertHeader('X-Page-Cache', 'MISS')->assertSee('Shamh Hammam');
    }

    public function test_saving_a_service_clears_cache(): void
    {
        $this->get('/services');
        Service::where('slug', 'classic-hammam')->first()->update(['name' => ['ar' => 'حمّام بلدي', 'en' => 'Beldi Hammam']]);

        $this->get('/services')->assertHeader('X-Page-Cache', 'MISS')->assertSee('حمّام بلدي');
    }

    public function test_settings_change_clears_cache(): void
    {
        $this->get('/');
        settings()->set('contact.snapchat', 'new.snap');

        $this->get('/')->assertHeader('X-Page-Cache', 'MISS')->assertSee('new.snap');
    }

    public function test_signed_in_staff_bypass_cache(): void
    {
        $this->get('/services');
        $this->actingAs(User::factory()->create()->assignRole('editor'));

        $this->get('/services')->assertHeader('X-Page-Cache', 'BYPASS');
    }

    public function test_query_strings_and_flash_messages_bypass_cache(): void
    {
        $this->get('/services?utm_source=x')->assertHeader('X-Page-Cache', 'BYPASS');
        $this->withSession(['booking_ok' => 'ok'])->get('/contact')->assertHeader('X-Page-Cache', 'BYPASS');
    }

    public function test_cache_switch_in_settings(): void
    {
        settings()->set('performance.page_cache', false);

        $this->get('/services');
        $this->get('/services')->assertHeader('X-Page-Cache', 'BYPASS');
    }

    public function test_not_found_pages_are_not_cached(): void
    {
        \App\Models\Page::where('key', 'bride')->first()->update(['is_active' => false]);
        $this->get('/bride')->assertNotFound();
        \App\Models\Page::where('key', 'bride')->first()->update(['is_active' => true]);

        $this->get('/bride')->assertOk();
    }
}
