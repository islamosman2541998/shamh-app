<?php

namespace Tests\Feature;

use Database\Seeders\ContentSeeder;
use Database\Seeders\LocationSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
    }

    public function test_contact_page_shows_the_real_map_and_address(): void
    {
        $this->get('/contact')->assertOk()
            ->assertSee('maps.google.com/maps?q=18.293751,42.696976', false)
            ->assertSee('query=18.293751,42.696976', false)
            ->assertSee('مجمع العطاف، حي الضيافة، خميس مشيط')
            ->assertDontSee('24.7114', false);
        $this->get('/en/contact')->assertSee('Al Attaf Complex, Al Diyafa, Khamis Mushait');
    }

    public function test_google_business_data_has_khamis_mushait_coordinates(): void
    {
        preg_match('~<script type="application/ld\+json">(.+?)</script>~s', $this->get('/')->getContent(), $m);
        $data = json_decode($m[1], true);

        $this->assertSame(18.293751, $data['geo']['latitude']);
        $this->assertSame(42.696976, $data['geo']['longitude']);
        $this->assertSame('خميس مشيط', $data['address']['addressLocality']);
        $this->assertStringContainsString('طريق الإمام محمد بن سعود', $data['address']['streetAddress']);
    }

    public function test_location_seeder_updates_only_location_fields_on_a_live_site(): void
    {
        // A live site still holding the old placeholder, with other settings edited from the dashboard.
        settings()->setMany([
            'contact.map_embed' => 'https://maps.google.com/maps?q=24.7114,46.6744&z=15&output=embed',
            'contact.phone' => '+966500000000',
            'seo.business' => ['name' => ['ar' => 'اسم معدّل', 'en' => 'Edited'], 'type' => 'BeautySalon', 'lat' => '24.7114', 'lng' => '46.6744', 'city' => 'الرياض', 'hours' => 'Mo-Su 10:00-22:00'],
        ]);

        $this->seed(LocationSeeder::class);

        $this->assertSame(LocationSeeder::mapEmbed(), settings('contact.map_embed'));
        $this->assertSame('+966500000000', settings('contact.phone'));
        $b = settings('seo.business');
        $this->assertSame(['18.293751', '42.696976', 'خميس مشيط'], [$b['lat'], $b['lng'], $b['city']]);
        $this->assertSame(['BeautySalon', 'Mo-Su 10:00-22:00', 'Edited'], [$b['type'], $b['hours'], $b['name']['en']]);
    }
}
