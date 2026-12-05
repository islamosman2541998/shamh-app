<?php

namespace Tests\Feature;

use App\Events\BookingRequestCreated;
use App\Mail\BookingRequestMail;
use App\Models\BookingRequest;
use App\Models\Service;
use App\Models\User;
use App\Notifications\NewBookingRequest;
use App\Support\MailTester;
use Database\Seeders\ContentSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Permission;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingsSeeder::class);
        Permission::findOrCreate('requests.view');
    }

    public function test_new_request_notifies_staff_and_mails_recipients(): void
    {
        Mail::fake();
        Notification::fake();
        settings()->set('mail.recipients', ['owner@gmail.com', 'second@gmail.com']);
        $staff = User::factory()->create()->givePermissionTo('requests.view');
        $other = User::factory()->create();

        $req = BookingRequest::factory()->create(['type' => 'general']);
        event(new BookingRequestCreated($req));

        Notification::assertSentTo($staff, NewBookingRequest::class);
        Notification::assertNotSentTo($other, NewBookingRequest::class);
        Mail::assertSent(BookingRequestMail::class, fn ($m) => $m->hasTo('owner@gmail.com') && $m->hasTo('second@gmail.com'));
    }

    public function test_inactive_staff_get_no_notification(): void
    {
        Notification::fake();
        $staff = User::factory()->create(['is_active' => false])->givePermissionTo('requests.view');

        event(new BookingRequestCreated(BookingRequest::factory()->create()));

        Notification::assertNotSentTo($staff, NewBookingRequest::class);
    }

    public function test_bride_mail_skipped_when_toggle_off(): void
    {
        Mail::fake();
        settings()->setMany(['mail.recipients' => ['owner@gmail.com'], 'mail.notify_bride' => false]);

        event(new BookingRequestCreated(BookingRequest::factory()->bride()->create()));

        Mail::assertNothingSent();
    }

    public function test_no_mail_when_disabled_or_no_recipients(): void
    {
        Mail::fake();
        event(new BookingRequestCreated(BookingRequest::factory()->create())); // recipients []

        settings()->setMany(['mail.recipients' => ['owner@gmail.com'], 'mail.enabled' => false]);
        event(new BookingRequestCreated(BookingRequest::factory()->create()));

        Mail::assertNothingSent();
    }

    public function test_mail_content_has_request_details_and_links(): void
    {
        $req = BookingRequest::factory()->create(['name' => 'ريم', 'phone' => '+966512345678', 'notes' => 'أول زيارة']);

        $html = (new BookingRequestMail($req))->render();

        $this->assertStringContainsString('ريم', $html);
        $this->assertStringContainsString('+966 51 234 5678', $html);
        $this->assertStringContainsString('أول زيارة', $html);
        $this->assertStringContainsString('https://wa.me/966512345678', $html);
        $this->assertStringContainsString('dir="rtl"', $html);
    }

    public function test_mail_failure_keeps_request_and_logs_error(): void
    {
        $this->seed(ContentSeeder::class);
        settings()->set('mail.recipients', ['owner@gmail.com']);
        Mail::shouldReceive('to')->andThrow(new TransportException('auth failed'));

        $this->postJson(route('site.booking.store'), [
            'type' => 'general', 'locale' => 'ar', 'name' => 'سارة', 'phone' => '0505595750',
            'services' => [Service::inBookingForm()->value('id')],
        ])->assertCreated();

        $this->assertDatabaseCount('booking_requests', 1);
        $this->assertSame('auth failed', settings('mail.last_error')['message']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'mail.failed']);
    }

    public function test_mail_tester_reports_missing_env(): void
    {
        config(['mail.mailers.smtp.username' => null, 'mail.default' => 'smtp']);

        $this->assertSame(['ok' => false, 'error' => 'env_missing'], MailTester::send('owner@gmail.com'));
    }

    public function test_mail_tester_sends_with_log_mailer(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => 'smtp.gmail.com', 'mail.mailers.smtp.username' => 'owner@gmail.com']);

        $this->assertTrue(MailTester::send('owner@gmail.com')['ok']);
    }
}
