<?php

namespace Tests\Feature;

use App\Events\SiteContentChanged;
use App\Livewire\Admin\Gallery\Index as Gallery;
use App\Livewire\Admin\NotificationsPage;
use App\Livewire\Admin\Pages\Edit as PageEdit;
use App\Livewire\Admin\Requests\Index as Requests;
use App\Livewire\Admin\Requests\Show as RequestShow;
use App\Livewire\Admin\Settings\Index as Settings;
use App\Livewire\Admin\Users\Index as Users;
use App\Models\BookingRequest;
use App\Models\GalleryImage;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use App\Notifications\NewBookingRequest;
use App\Support\ImageStore;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/** One test per deferred minor finding of the final review. */
class DeferredFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
    }

    private function as(string $role): User
    {
        $u = User::factory()->create()->assignRole($role);
        $this->actingAs($u);

        return $u;
    }

    // general booking form has a notes field
    public function test_general_booking_form_has_notes(): void
    {
        $html = $this->get('/contact')->getContent();
        $form = substr($html, strpos($html, 'id="composer"'));

        $this->assertStringContainsString('name="notes"', substr($form, 0, 6000));
    }

    // no-JS fallback: redirects to the form's own page and shows the errors
    public function test_plain_post_errors_are_shown_on_the_form_page(): void
    {
        $this->post(route('site.booking.store'), ['type' => 'general', 'locale' => 'ar', 'source_page' => 'contact', 'name' => '', 'phone' => '0112'])
            ->assertRedirect(url('/contact').'#booking');

        $this->get('/contact')->assertSee(__('site.booking.phone_invalid'));
    }

    // section save: only images that were really stored for this section are deleted
    public function test_section_save_deletes_only_its_own_replaced_images(): void
    {
        Storage::fake('public');
        $this->as('editor');
        $other = ImageStore::store(UploadedFile::fake()->image('other.jpg', 600, 400), 'pages');
        $about = Page::where('key', 'about')->first();

        // tampered client data points the field at another image, then a new upload replaces it
        Livewire::test(PageEdit::class, ['page' => $about])->call('editSection', 'hero')
            ->set('data.image', $other)->set('uploads.image', UploadedFile::fake()->image('new.jpg', 800, 500))->call('saveSection');

        Storage::disk('public')->assertExists($other.'-480.webp');
    }

    public function test_cleared_section_image_is_deleted(): void
    {
        Storage::fake('public');
        $this->as('editor');
        $about = Page::where('key', 'about')->first();
        Livewire::test(PageEdit::class, ['page' => $about])->call('editSection', 'hero')
            ->set('uploads.image', UploadedFile::fake()->image('a.jpg', 800, 500))->call('saveSection');
        $stored = $about->fresh()->section('hero')->data['image'];

        Livewire::test(PageEdit::class, ['page' => $about->fresh()])->call('editSection', 'hero')->call('clearImage', 'image')->call('saveSection');

        Storage::disk('public')->assertMissing($stored.'-480.webp');
    }

    // settings save stores only known keys
    public function test_settings_save_ignores_unknown_keys(): void
    {
        $this->as('super-admin');

        Livewire::test(Settings::class)->set('s.general.evil', 'x')->call('save', 'general')->assertHasNoErrors();

        $this->assertNull(settings('general.evil'));
    }

    // mail errors don't flush the site cache
    public function test_quiet_setting_does_not_fire_site_changed(): void
    {
        Event::fake([SiteContentChanged::class]);

        settings()->setQuietly('mail.last_error', ['message' => 'x', 'at' => now()->toIso8601String()]);

        Event::assertNotDispatched(SiteContentChanged::class);
        $this->assertSame('x', settings('mail.last_error')['message']);
    }

    // gallery uploads get a default description
    public function test_gallery_upload_gets_default_alt(): void
    {
        Storage::fake('public');
        $this->as('editor');

        Livewire::test(Gallery::class)->set('uploads', [UploadedFile::fake()->image('a.jpg', 800, 600)]);

        $img = GalleryImage::latest('id')->first();
        $this->assertNotSame('', $img->getTranslation('alt', 'ar'));
        $this->assertNotSame('', $img->getTranslation('alt', 'en'));
    }

    // notifications page
    public function test_notifications_page_lists_and_marks_read(): void
    {
        $u = $this->as('reception');
        $u->notify(new NewBookingRequest(BookingRequest::factory()->create(['name' => 'رهف'])));

        $this->get(route('admin.notifications'))->assertOk()->assertSee('رهف');
        Livewire::test(NotificationsPage::class)->call('markAllRead');
        $this->assertSame(0, $u->fresh()->unreadNotifications()->count());
    }

    // timezone from settings
    public function test_timezone_setting_is_applied(): void
    {
        settings()->set('general.timezone', 'Asia/Dubai');

        $this->get('/');

        $this->assertSame('Asia/Dubai', config('app.timezone'));
        $this->assertSame('Asia/Dubai', date_default_timezone_get());
    }

    // password reset uses the same strength rule as everywhere else
    public function test_password_reset_requires_letters_and_numbers(): void
    {
        $u = User::factory()->create(['email' => 'r@shamh.test']);
        $token = Password::createToken($u);

        $this->post(route('password.update'), ['token' => $token, 'email' => 'r@shamh.test', 'password' => 'abcdefgh', 'password_confirmation' => 'abcdefgh'])
            ->assertSessionHasErrors('password');
    }

    // a password change ends the user's other sessions
    public function test_password_change_ends_other_sessions(): void
    {
        config(['session.driver' => 'database']);
        $this->as('super-admin');
        $target = User::factory()->create()->assignRole('editor');
        DB::table('sessions')->insert(['id' => 'abc', 'user_id' => $target->id, 'payload' => 'x', 'last_activity' => time(), 'ip_address' => null, 'user_agent' => null]);

        Livewire::test(Users::class)->call('edit', $target->id)->set('form.password', 'Brand-new-123')->call('save')->assertHasNoErrors();

        $this->assertSame(0, DB::table('sessions')->where('user_id', $target->id)->count());
    }

    // one IP spraying many emails gets throttled
    public function test_login_is_throttled_per_ip_across_emails(): void
    {
        settings()->set('login.max_attempts', 2);

        for ($i = 0; $i < 8; $i++) {
            $this->post(route('login.attempt'), ['email' => "x$i@shamh.test", 'password' => 'nope']);
        }
        $res = $this->post(route('login.attempt'), ['email' => 'new@shamh.test', 'password' => 'nope']);
        $res->assertSessionHasErrors('email');
        $bag = $res->getSession()->get('errors');
        $text = is_object($bag) ? $bag->first('email') : json_encode($bag, JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('محاولات كثيرة', $text);
    }

    // 404 under /en stays Arabic when English is off
    public function test_english_404_falls_back_to_arabic_when_english_disabled(): void
    {
        settings()->set('general.english_enabled', false);

        $this->get('/en/nothing-here')->assertNotFound()->assertSee(__('site.404.title', [], 'ar'));
    }

    // perPage can't be raised by the client
    public function test_per_page_is_locked(): void
    {
        $this->as('reception');

        $this->expectException(\Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException::class);
        Livewire::test(Requests::class)->set('perPage', 100000);
    }

    // saving a request without changes doesn't claim it
    public function test_saving_unchanged_request_keeps_handler_empty(): void
    {
        $this->as('reception');
        $r = BookingRequest::factory()->create();

        Livewire::test(RequestShow::class, ['bookingRequest' => $r])->call('save');

        $this->assertNull($r->fresh()->handled_by);
    }

    // the booking form's mail is sent after the response on web requests
    public function test_booking_mail_goes_through_after_response_path(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        settings()->set('mail.recipients', ['owner@gmail.com']);

        $this->postJson(route('site.booking.store'), [
            'type' => 'general', 'locale' => 'ar', 'name' => 'سارة', 'phone' => '0505595750',
            'services' => [Service::inBookingForm()->value('id')],
        ])->assertCreated();

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\BookingRequestMail::class);
        $this->assertTrue(\App\Listeners\NotifyBookingRequest::$lastSentAfterResponse);
    }
}
