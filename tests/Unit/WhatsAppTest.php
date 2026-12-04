<?php

namespace Tests\Unit;

use App\Support\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_url_uses_settings_number_digits_only(): void
    {
        settings()->set('contact.whatsapp', '+966 50 559 5750');

        $this->assertSame('https://wa.me/966505595750?text='.rawurlencode('مرحبا'), WhatsApp::url('مرحبا'));
    }

    public function test_url_to_a_custom_number_without_text(): void
    {
        $this->assertSame('https://wa.me/966500000001', WhatsApp::url('', '+966500000001'));
    }

    public function test_service_url_names_the_service_in_current_locale(): void
    {
        settings()->set('contact.whatsapp', '+966505595750');

        app()->setLocale('ar');
        $this->assertSame(WhatsApp::url('مرحباً شامة، أودّ حجز حمّام شامة.'), WhatsApp::serviceUrl('حمّام شامة'));

        app()->setLocale('en');
        $this->assertSame(WhatsApp::url('Hello Shamh, I would like to book Shamh Hammam.'), WhatsApp::serviceUrl('Shamh Hammam'));
    }
}
