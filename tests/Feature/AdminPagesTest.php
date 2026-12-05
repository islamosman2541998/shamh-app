<?php

namespace Tests\Feature;

use App\Livewire\Admin\Pages\Edit;
use App\Models\Page;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
        $this->actingAs(User::factory()->create()->assignRole('editor'));
    }

    private function page(string $key = 'home'): Page
    {
        return Page::where('key', $key)->first();
    }

    public function test_pages_index_lists_five_pages(): void
    {
        $this->get(route('admin.pages.index'))->assertOk()
            ->assertSee(__('admin.pages.names.home'))->assertSee(__('admin.pages.names.contact'));
        $this->get(route('admin.pages.edit', 'home'))->assertOk()->assertSee(__('admin.sections.names.hero'));
    }

    public function test_editing_hero_title_changes_home_page(): void
    {
        Livewire::test(Edit::class, ['page' => $this->page()])
            ->call('editSection', 'hero')
            ->assertSet('data.title_1.ar', 'حمّامكِ المغربي')
            ->set('data.title_1.ar', 'عنوان جديد للرئيسية')
            ->call('saveSection')->assertHasNoErrors()->assertDispatched('toast', type: 'success');

        $this->get('/')->assertSee('عنوان جديد للرئيسية');
    }

    public function test_repeater_add_and_remove_feature_card(): void
    {
        $c = Livewire::test(Edit::class, ['page' => $this->page()])->call('editSection', 'features')
            ->call('addItem', 'items')
            ->set('data.items.4.title.ar', 'ميزة خامسة')
            ->set('data.items.4.icon', 'spark')
            ->call('saveSection')->assertHasNoErrors();

        $this->assertCount(5, $this->page()->section('features')->data['items']);
        $this->get('/')->assertSee('ميزة خامسة');

        $c->call('editSection', 'features')->call('removeItem', 'items', 0)->call('saveSection');
        $this->assertCount(4, $this->page()->section('features')->data['items']);
        $this->get('/')->assertDontSee('مركز نسائي بالكامل، بخصوصية تامة');
    }

    public function test_repeater_rows_can_move(): void
    {
        Livewire::test(Edit::class, ['page' => $this->page()])->call('editSection', 'ritual')
            ->call('moveItem', 'steps', 4, -1)->call('saveSection');

        $titles = array_column($this->page()->section('ritual')->data['steps'], 'title');
        $this->assertSame('الاسترخاء', $titles[3]['ar']);
    }

    public function test_section_visibility_toggle_round_trip(): void
    {
        $section = $this->page()->section('gallery');

        Livewire::test(Edit::class, ['page' => $this->page()])->call('toggle', $section->id, 'is_visible');
        $this->assertFalse($section->fresh()->is_visible);
        $this->get('/')->assertDontSee('لحظات من الهدوء');

        Livewire::test(Edit::class, ['page' => $this->page()])->call('toggle', $section->id, 'is_visible');
        $this->get('/')->assertSee('لحظات من الهدوء');
    }

    public function test_sections_can_be_reordered(): void
    {
        $contact = $this->page()->section('contact');

        Livewire::test(Edit::class, ['page' => $this->page()])->call('sortItem', $contact->id, 1);

        $this->assertSame(['hero', 'contact'], array_slice($this->page()->sections()->pluck('key')->all(), 0, 2));
    }

    public function test_section_field_validation_rejects_overlong_text(): void
    {
        Livewire::test(Edit::class, ['page' => $this->page()])->call('editSection', 'hero')
            ->set('data.title_1.ar', str_repeat('ا', 201))->call('saveSection')
            ->assertHasErrors('data.title_1.ar');
    }

    public function test_link_field_rejects_javascript(): void
    {
        Livewire::test(Edit::class, ['page' => $this->page()])->call('editSection', 'hero')
            ->set('data.btn_link', 'javascript:alert(1)')->call('saveSection')
            ->assertHasErrors('data.btn_link');
    }

    public function test_section_image_upload_stores_webp(): void
    {
        Storage::fake('public');

        Livewire::test(Edit::class, ['page' => $this->page('about')])->call('editSection', 'hero')
            ->set('uploads.image', UploadedFile::fake()->image('hero.jpg', 1800, 1000))
            ->call('saveSection')->assertHasNoErrors();

        $base = $this->page('about')->section('hero')->data['image'];
        Storage::disk('public')->assertExists($base.'-1600.webp');
    }

    public function test_page_seo_saved_and_printed(): void
    {
        Livewire::test(Edit::class, ['page' => $this->page('about')])
            ->set('seo.title.ar', 'قصة شامة')->set('seo.description.ar', 'وصف قصير للصفحة.')
            ->set('seo.noindex', true)
            ->call('saveSeo')->assertHasNoErrors()->assertDispatched('toast');

        $page = $this->page('about');
        $this->assertSame('قصة شامة', $page->getTranslation('seo_title', 'ar'));
        $this->assertTrue($page->noindex);
        $this->get('/about')->assertSee('<title>قصة شامة', false);
    }

    public function test_home_page_cannot_be_switched_off(): void
    {
        Livewire::test(Edit::class, ['page' => $this->page()])->set('seo.is_active', false)->call('saveSeo');

        $this->assertTrue($this->page()->is_active);
    }

    public function test_reception_cannot_edit_pages(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('reception'));

        $this->get(route('admin.pages.edit', 'home'))->assertForbidden();
    }
}
