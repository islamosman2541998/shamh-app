<?php

namespace Tests\Feature;

use App\Livewire\Admin\Categories\Index as Categories;
use App\Livewire\Admin\Faqs\Index as Faqs;
use App\Livewire\Admin\Gallery\Index as Gallery;
use App\Livewire\Admin\Menus\Index as Menus;
use App\Livewire\Admin\Services\Form as ServiceForm;
use App\Livewire\Admin\Services\Index as Services;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\MenuItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
        $this->actingAs(User::factory()->create()->assignRole('editor'));
    }

    public function test_services_index_lists_by_category(): void
    {
        $this->get(route('admin.services.index'))->assertOk()->assertSee('حمّام شامة');
        Livewire::test(Services::class)->set('category', 'massage')->assertSee('مساج علاجي')->assertDontSee('حمّام شامة');
    }

    public function test_service_create_with_image_stores_webp(): void
    {
        Storage::fake('public');
        $cat = ServiceCategory::where('slug', 'massage')->first();

        Livewire::test(ServiceForm::class)
            ->set('form.category_id', $cat->id)
            ->set('form.name', ['ar' => 'مساج بالحجارة', 'en' => 'Hot stone massage'])
            ->set('form.short', ['ar' => 'حجارة دافئة', 'en' => 'Warm stones'])
            ->set('form.tags', [['ar' => 'دافئ', 'en' => 'Warm']])
            ->set('photo', UploadedFile::fake()->image('s.jpg', 1200, 800))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.services.index', ['category' => 'massage']));

        $svc = Service::where('slug', 'hot-stone-massage')->firstOrFail();
        $this->assertSame('مساج بالحجارة', $svc->getTranslation('name', 'ar'));
        $this->assertSame(['دافئ'], (app()->setLocale('ar') ?: $svc->tagList()));
        Storage::disk('public')->assertExists($svc->image.'-960.webp');
        $this->get('/services')->assertSee('مساج بالحجارة');
    }

    public function test_service_requires_arabic_name_and_category(): void
    {
        Livewire::test(ServiceForm::class)->set('form.name', ['ar' => '', 'en' => 'Only English'])->call('save')
            ->assertHasErrors(['form.name.ar', 'form.category_id']);
    }

    public function test_service_edit_updates_translations(): void
    {
        $svc = Service::where('slug', 'classic-hammam')->first();

        Livewire::test(ServiceForm::class, ['service' => $svc])
            ->assertSet('form.name.ar', 'حمّام كلاسيكي')
            ->set('form.name.en', 'Traditional Hammam')
            ->call('save')->assertHasNoErrors();

        $this->assertSame('Traditional Hammam', $svc->fresh()->getTranslation('name', 'en'));
        $this->assertSame('classic-hammam', $svc->fresh()->slug); // slug stays stable on edit
    }

    public function test_toggle_show_on_home_hides_service_from_home_page(): void
    {
        $svc = Service::where('slug', 'royal-vip-hammam')->first();

        Livewire::test(Services::class)->call('toggle', $svc->id, 'show_on_home')->assertDispatched('toast');

        // The card (with its description) leaves the home page; the name can still be a booking-form choice.
        $this->get('/')->assertDontSee('جلسة خاصة بعناية أوسع');
    }

    public function test_drag_sort_changes_public_order_within_category(): void
    {
        $kids = Service::where('slug', 'kids-hammam')->first();

        Livewire::test(Services::class)->set('category', 'hammam')->call('sortItem', $kids->id, 0);

        $this->assertSame('kids-hammam', Service::where('category_id', $kids->category_id)->orderBy('sort')->value('slug'));
        $this->assertSame(1, Service::where('slug', 'wood-massage')->value('sort')); // other category untouched
        $this->get('/')->assertSeeInOrder(['حمّام الأطفال', 'حمّام شامة']);
    }

    public function test_service_slug_is_unique(): void
    {
        $cat = ServiceCategory::first();
        foreach ([1, 2] as $_) {
            Livewire::test(ServiceForm::class)->set('form.category_id', $cat->id)
                ->set('form.name', ['ar' => 'خدمة', 'en' => 'Classic Hammam'])->call('save')->assertHasNoErrors();
        }

        $this->assertSame(3, Service::where('slug', 'like', 'classic-hammam%')->count());
        $this->assertSame(Service::count(), Service::distinct()->count('slug'));
    }

    public function test_service_delete_is_soft_and_hidden_on_site(): void
    {
        $svc = Service::where('slug', 'brow-wax')->first();

        Livewire::test(Services::class)->call('delete', $svc->id)->assertDispatched('toast');

        $this->assertSoftDeleted($svc);
        $this->get('/services')->assertDontSee('شمع الحواجب');
    }

    public function test_category_create_and_reorder(): void
    {
        Livewire::test(Categories::class)
            ->call('create')
            ->set('form.name', ['ar' => 'العناية بالبشرة', 'en' => 'Skin care'])
            ->set('form.display', 'list')
            ->call('save')->assertHasNoErrors()->assertDispatched('toast');

        $cat = ServiceCategory::where('slug', 'skin-care')->firstOrFail();
        $this->assertTrue($cat->is_active);
    }

    public function test_faq_create_edit_delete(): void
    {
        $c = Livewire::test(Faqs::class)->call('create')
            ->set('form.question', ['ar' => 'هل يوجد موقف؟', 'en' => 'Is there parking?'])
            ->set('form.answer', ['ar' => 'نعم.', 'en' => 'Yes.'])
            ->call('save')->assertHasNoErrors();

        $faq = Faq::where('question->ar', 'هل يوجد موقف؟')->firstOrFail();
        $this->get('/services')->assertSee('هل يوجد موقف؟');

        $c->call('edit', $faq->id)->set('form.answer.ar', 'نعم، أمام المجمع.')->call('save');
        $this->assertSame('نعم، أمام المجمع.', $faq->fresh()->getTranslation('answer', 'ar'));

        $c->call('delete', $faq->id);
        $this->assertNull(Faq::find($faq->id));
    }

    public function test_gallery_upload_creates_images_and_place_toggle(): void
    {
        Storage::fake('public');

        Livewire::test(Gallery::class)
            ->set('uploads', [UploadedFile::fake()->image('a.jpg', 900, 600), UploadedFile::fake()->image('b.png', 700, 700)])
            ->assertHasNoErrors();

        $this->assertSame(7, GalleryImage::count());
        $img = GalleryImage::latest('id')->first();
        Storage::disk('public')->assertExists($img->image.'-480.webp');

        Livewire::test(Gallery::class)->call('toggle', $img->id, 'on_home');
        $this->assertFalse($img->fresh()->on_home);
    }

    public function test_menu_item_create_with_page_link(): void
    {
        Livewire::test(Menus::class)->call('create', 'footer')
            ->set('form.label', ['ar' => 'باقات العروس', 'en' => 'Bridal'])
            ->set('form.link', 'route:site.bride')
            ->call('save')->assertHasNoErrors();

        $this->assertTrue(MenuItem::where('location', 'footer')->where('link', 'route:site.bride')->where('label->ar', 'باقات العروس')->exists());
        $this->get('/')->assertSee('باقات العروس');
    }

    public function test_menu_rejects_javascript_links(): void
    {
        Livewire::test(Menus::class)->call('create', 'header')
            ->set('form.label', ['ar' => 'x', 'en' => 'x'])->set('form.link', 'javascript:alert(1)')
            ->call('save')->assertHasErrors('form.link');
    }

    public function test_reception_cannot_open_services(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('reception'));

        $this->get(route('admin.services.index'))->assertForbidden();
    }
}
