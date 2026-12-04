<?php

namespace Tests\Feature;

use App\Livewire\Admin\Home;
use App\Livewire\Admin\Requests\Index;
use App\Livewire\Admin\Requests\Show;
use App\Models\BookingRequest;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminRequestsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class]);
    }

    private function as(string $role): User
    {
        $u = User::factory()->create()->assignRole($role);
        $this->actingAs($u);

        return $u;
    }

    public function test_index_page_renders_for_reception(): void
    {
        $this->as('reception');
        BookingRequest::factory()->create(['name' => 'لمى']);

        $this->get(route('admin.requests.index'))->assertOk()->assertSee('لمى');
    }

    public function test_filters_by_status_type_and_search(): void
    {
        $this->as('reception');
        BookingRequest::factory()->create(['name' => 'أمل', 'status' => 'new']);
        BookingRequest::factory()->create(['name' => 'جود', 'status' => 'booked', 'phone' => '+966511111111']);
        BookingRequest::factory()->bride()->create(['name' => 'دانة']);

        Livewire::test(Index::class)->set('status', 'booked')->assertSee('جود')->assertDontSee('أمل');
        Livewire::test(Index::class)->set('type', 'bride')->assertSee('دانة')->assertDontSee('جود');
        Livewire::test(Index::class)->set('search', '511111')->assertSee('جود')->assertDontSee('أمل');
    }

    public function test_status_change_records_handler_and_toasts(): void
    {
        $u = $this->as('reception');
        $r = BookingRequest::factory()->create();

        Livewire::test(Index::class)->call('setStatus', $r->id, 'contacted')->assertDispatched('toast', type: 'success');

        $r->refresh();
        $this->assertSame('contacted', $r->status);
        $this->assertSame($u->id, $r->handled_by);
        $this->assertNotNull($r->handled_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'request.status', 'subject_id' => $r->id]);
    }

    public function test_invalid_status_is_ignored(): void
    {
        $this->as('reception');
        $r = BookingRequest::factory()->create();

        Livewire::test(Index::class)->call('setStatus', $r->id, 'hacked');

        $this->assertSame('new', $r->fresh()->status);
    }

    public function test_csv_export_has_bom_and_arabic_names(): void
    {
        $this->as('reception');
        BookingRequest::factory()->create(['name' => 'سلمى']);

        $res = $this->get(route('admin.requests.export'))->assertOk();
        $csv = $res->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('سلمى', $csv);
        $this->assertStringContainsString('text/csv', $res->headers->get('content-type'));
    }

    public function test_editor_cannot_open_requests(): void
    {
        $this->as('editor');

        $this->get(route('admin.requests.index'))->assertForbidden();
    }

    public function test_reception_cannot_delete(): void
    {
        $this->as('reception');
        $r = BookingRequest::factory()->create();

        Livewire::test(Index::class)->call('delete', $r->id)->assertForbidden();
        $this->assertNotSoftDeleted($r);
    }

    public function test_super_admin_soft_deletes(): void
    {
        $this->as('super-admin');
        $r = BookingRequest::factory()->create();

        Livewire::test(Index::class)->call('delete', $r->id)->assertDispatched('toast');
        $this->assertSoftDeleted($r);
    }

    public function test_show_page_saves_note_and_status(): void
    {
        $this->as('reception');
        $r = BookingRequest::factory()->create(['notes' => 'تفضّل المساء']);

        $this->get(route('admin.requests.show', $r))->assertOk()->assertSee('تفضّل المساء')->assertSee('https://wa.me/', false);

        Livewire::test(Show::class, ['bookingRequest' => $r])
            ->set('note', 'اتصلت بها وتم التأكيد')->set('status', 'booked')->call('save')
            ->assertDispatched('toast', type: 'success');

        $this->assertSame('booked', $r->fresh()->status);
        $this->assertSame('اتصلت بها وتم التأكيد', $r->fresh()->admin_note);
    }

    public function test_home_shows_counts_latest_and_mail_alert(): void
    {
        $this->as('super-admin');
        BookingRequest::factory()->count(3)->create(['status' => 'new']);
        BookingRequest::factory()->create(['status' => 'booked', 'name' => 'آخر طلب']);

        Livewire::test(Home::class)
            ->assertViewHas('stats', fn ($s) => $s['new'] === 3 && $s['month'] === 4)
            ->assertSee('آخر طلب')
            ->assertSee(__('admin.home.alert_no_recipients'));
    }

    public function test_home_hides_request_widgets_from_editor(): void
    {
        $this->as('editor');
        BookingRequest::factory()->create(['name' => 'ريتاج-خاص']);

        $this->get(route('admin.home'))->assertOk()->assertDontSee('ريتاج-خاص');
    }
}
