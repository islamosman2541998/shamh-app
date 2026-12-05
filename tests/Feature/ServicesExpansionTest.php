<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Service;
use App\Models\ServiceCategory;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\ServicesExpansionSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesExpansionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, RolesSeeder::class, ContentSeeder::class]);
    }

    public function test_adds_hair_styling_and_treatment_categories_with_services(): void
    {
        $this->seed(ServicesExpansionSeeder::class);

        foreach (['hair', 'styling-makeup', 'hair-treatments'] as $slug) {
            $cat = ServiceCategory::where('slug', $slug)->first();
            $this->assertNotNull($cat, $slug);
            $this->assertSame('list', $cat->display);
            $this->assertTrue($cat->show_on_home);
            $this->assertGreaterThanOrEqual(5, $cat->services()->count(), $slug);
        }

        $this->assertSame('استشوار ويفي', Service::where('slug', 'blowdry-wavy')->first()->getTranslation('name', 'ar'));
        $this->assertSame('Protein treatment', Service::where('slug', 'protein-treatment')->first()->getTranslation('name', 'en'));
        $this->assertTrue(Service::where('slug', 'evening-makeup')->first()->in_booking_form);
    }

    public function test_running_twice_changes_nothing_and_keeps_dashboard_edits(): void
    {
        $this->seed(ServicesExpansionSeeder::class);
        $count = Service::count();
        $catCount = ServiceCategory::count();

        Service::where('slug', 'keratin')->first()->update(['name' => ['ar' => 'كيراتين برازيلي', 'en' => 'Brazilian keratin']]);
        $this->seed(ServicesExpansionSeeder::class);

        $this->assertSame($count, Service::count());
        $this->assertSame($catCount, ServiceCategory::count());
        $this->assertSame('كيراتين برازيلي', Service::where('slug', 'keratin')->first()->getTranslation('name', 'ar'));
        $this->assertCount(1, array_filter(Service::where('slug', 'kids-hammam')->first()->includes, fn ($i) => str_contains($i['ar'], '5 سنوات')));
    }

    public function test_existing_services_and_categories_are_left_alone(): void
    {
        $before = ServiceCategory::where('slug', 'massage')->first()->only(['name', 'sort', 'image']);
        $this->seed(ServicesExpansionSeeder::class);

        $this->assertSame($before, ServiceCategory::where('slug', 'massage')->first()->only(['name', 'sort', 'image']));
        $this->assertGreaterThan(ServiceCategory::where('slug', 'wax')->first()->sort, ServiceCategory::where('slug', 'hair')->first()->sort);
    }

    public function test_kids_services_say_safe_from_age_five(): void
    {
        $this->seed(ServicesExpansionSeeder::class);

        $hammam = Service::where('slug', 'kids-hammam')->first();
        $this->assertStringContainsString('من عمر 5 سنوات', collect($hammam->includes)->pluck('ar')->implode(' '));
        $this->assertStringContainsString('From age 5', collect($hammam->tags)->pluck('en')->implode(' '));
        $this->assertStringContainsString('5 سنوات', Service::where('slug', 'kids-nails')->first()->getTranslation('short', 'ar'));
        $this->assertStringContainsString('5 سنوات', Service::where('slug', 'kids-haircut')->first()->getTranslation('short', 'ar'));
        $this->assertStringContainsString('5 سنوات', Faq::where('question->ar', 'هل توجد خدمات للأطفال؟')->first()->getTranslation('answer', 'ar'));
    }

    public function test_an_edited_kids_faq_answer_is_not_overwritten(): void
    {
        $faq = Faq::where('question->ar', 'هل توجد خدمات للأطفال؟')->first();
        $faq->update(['answer' => ['ar' => 'نص كتبته الإدارة', 'en' => 'Admin text']]);

        $this->seed(ServicesExpansionSeeder::class);

        $this->assertSame('نص كتبته الإدارة', $faq->fresh()->getTranslation('answer', 'ar'));
    }

    public function test_services_and_home_pages_show_the_new_categories(): void
    {
        $this->seed(ServicesExpansionSeeder::class);

        $this->get('/services')->assertOk()->assertSee('خدمات الشعر')->assertSee('تساريح ومكياج')->assertSee('معالجات الشعر')
            ->assertSee('id="hair"', false)->assertSee('استشوار ويفي')->assertSee('بوتوكس الشعر');
        $this->get('/')->assertOk()->assertSee('خدمات الشعر')->assertSee('مكياج سهرة');
        $this->get('/en/services')->assertOk()->assertSee('Hair services')->assertSee('Styling &amp; makeup', false);
    }
}
