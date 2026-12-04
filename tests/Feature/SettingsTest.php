<?php

namespace Tests\Feature;

use App\Events\SiteContentChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_returns_default_when_missing(): void
    {
        $this->assertSame('x', settings('general.nope', 'x'));
    }

    public function test_set_then_get_roundtrips_arrays_and_bools(): void
    {
        settings()->set('mail.recipients', ['a@gmail.com', 'b@gmail.com']);
        settings()->set('general.english_enabled', false);

        $this->assertSame(['a@gmail.com', 'b@gmail.com'], settings('mail.recipients'));
        $this->assertFalse(settings('general.english_enabled'));
    }

    public function test_set_flushes_cache_and_fires_site_changed(): void
    {
        Event::fake([SiteContentChanged::class]);

        settings('contact.whatsapp'); // warm the cache
        settings()->set('contact.whatsapp', '+966500000000');

        $this->assertSame('+966500000000', settings('contact.whatsapp'));
        Event::assertDispatched(SiteContentChanged::class);
    }

    public function test_group_returns_all_keys_of_a_group(): void
    {
        settings()->setMany(['login.path' => 'admin', 'login.max_attempts' => 5]);

        $this->assertSame(['max_attempts' => 5, 'path' => 'admin'], collect(settings()->group('login'))->sortKeys()->all());
    }

    public function test_seeder_writes_defaults_without_prices(): void
    {
        $this->seed(\Database\Seeders\SettingsSeeder::class);

        $this->assertSame('admin', settings('login.path'));
        $this->assertSame('+966505595750', settings('contact.whatsapp'));
        $this->assertSame([], settings('mail.recipients'));
        $this->assertTrue(settings('general.english_enabled'));
    }
}
