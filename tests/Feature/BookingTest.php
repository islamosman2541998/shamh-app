<?php

namespace Tests\Feature;

use App\Events\BookingRequestCreated;
use App\Models\BookingRequest;
use App\Models\Service;
use Database\Seeders\ContentSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, ContentSeeder::class]);
    }

    private function general(array $over = []): array
    {
        return array_replace([
            'type' => 'general', 'locale' => 'ar', 'source_page' => 'home',
            'name' => 'سارة', 'phone' => '٠٥٠٥٥٩٥٧٥٠',
            'services' => [Service::inBookingForm()->where('slug', 'shamh-hammam')->value('id')],
            'day' => 'الخميس', 'time' => 'مساءً',
        ], $over);
    }

    public function test_general_request_is_saved_and_returns_whatsapp_url(): void
    {
        Event::fake([BookingRequestCreated::class]);

        $res = $this->postJson(route('site.booking.store'), $this->general())->assertCreated()->assertJsonPath('ok', true);

        $this->assertStringStartsWith('https://wa.me/966505595750?text=', $res->json('whatsapp_url'));
        $text = rawurldecode(substr($res->json('whatsapp_url'), strpos($res->json('whatsapp_url'), '=') + 1));
        $this->assertStringContainsString('حمّام شامة', $text);
        $this->assertStringContainsString('سارة', $text);
        $this->assertDatabaseHas('booking_requests', ['name' => 'سارة', 'phone' => '+966505595750', 'status' => 'new', 'locale' => 'ar', 'type' => 'general', 'day' => 'الخميس']);
        Event::assertDispatched(BookingRequestCreated::class);
    }

    public function test_english_request_builds_english_message(): void
    {
        $res = $this->postJson(route('site.booking.store'), $this->general(['locale' => 'en', 'day' => 'Thursday', 'time' => 'Evening']))->assertCreated();

        $text = rawurldecode(substr($res->json('whatsapp_url'), strpos($res->json('whatsapp_url'), '=') + 1));
        $this->assertStringContainsString('Hello Shamh, I would like to book Shamh Hammam', $text);
    }

    public function test_honeypot_filled_is_rejected_without_saving(): void
    {
        $this->postJson(route('site.booking.store'), $this->general(['website' => 'http://spam.test']))->assertStatus(422);

        $this->assertDatabaseCount('booking_requests', 0);
    }

    public function test_invalid_phone_gets_a_clear_message(): void
    {
        $this->postJson(route('site.booking.store'), $this->general(['phone' => '0112345678']))
            ->assertStatus(422)->assertJsonPath('errors.phone.0', __('site.booking.phone_invalid'));
    }

    public function test_service_not_offered_in_form_is_rejected(): void
    {
        $hidden = Service::where('in_booking_form', false)->value('id');

        $this->postJson(route('site.booking.store'), $this->general(['services' => [$hidden]]))->assertStatus(422)->assertJsonValidationErrors('services.0');
    }

    public function test_unknown_day_is_rejected(): void
    {
        $this->postJson(route('site.booking.store'), $this->general(['day' => 'الأحد البعيد']))->assertStatus(422)->assertJsonValidationErrors('day');
    }

    public function test_sixth_request_in_a_minute_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('site.booking.store'), $this->general())->assertCreated();
        }

        $this->postJson(route('site.booking.store'), $this->general())->assertStatus(429)->assertJsonPath('message', __('site.booking.too_many'));
    }

    public function test_bride_request_requires_future_wedding_date(): void
    {
        $base = ['type' => 'bride', 'locale' => 'ar', 'source_page' => 'bride', 'name' => 'نورة', 'phone' => '0505595750', 'guests' => '٣ – ٥', 'extras' => ['إزالة الشعر']];

        $this->postJson(route('site.booking.store'), $base + ['wedding_date' => now()->subDay()->toDateString()])->assertStatus(422)->assertJsonValidationErrors('wedding_date');

        $res = $this->postJson(route('site.booking.store'), $base + ['wedding_date' => now()->addMonth()->toDateString(), 'notes' => 'نحتاج غرفة خاصة'])->assertCreated();
        $text = rawurldecode(substr($res->json('whatsapp_url'), strpos($res->json('whatsapp_url'), '=') + 1));
        $this->assertStringContainsString('باقة حمّام العروس', $text);
        $this->assertStringContainsString('إزالة الشعر', $text);
        $this->assertDatabaseHas('booking_requests', ['type' => 'bride', 'guests' => '٣ – ٥', 'notes' => 'نحتاج غرفة خاصة']);
    }

    public function test_plain_form_post_redirects_back_with_whatsapp_link(): void
    {
        // back to the form's own page (source_page), not to whatever the Referer says
        $this->from('https://elsewhere.test/x')->post(route('site.booking.store'), $this->general(['source_page' => 'contact']))
            ->assertRedirect(url('/contact').'#booking')->assertSessionHas('whatsapp_url');
    }

    public function test_captcha_is_checked_only_when_enabled(): void
    {
        settings()->setMany(['spam.captcha' => 'turnstile', 'spam.secret_key' => 'secret']);
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

        $this->postJson(route('site.booking.store'), $this->general(['captcha_token' => 'bad']))->assertStatus(422)->assertJsonValidationErrors('captcha_token');
        $this->assertDatabaseCount('booking_requests', 0);
    }

    public function test_booking_route_works_without_csrf_token_because_pages_are_cached(): void
    {
        $this->postJson(route('site.booking.store'), $this->general())->assertCreated();
        $this->assertSame(1, BookingRequest::count());
    }
}
