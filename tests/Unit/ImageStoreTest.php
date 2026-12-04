<?php

namespace Tests\Unit;

use App\Support\ImageStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageStoreTest extends TestCase
{
    public function test_store_creates_webp_variants_not_wider_than_source(): void
    {
        Storage::fake('public');

        $base = ImageStore::store(UploadedFile::fake()->image('a.jpg', 1000, 600), 'services');

        $this->assertStringStartsWith('services/', $base);
        Storage::disk('public')->assertExists("$base-480.webp");
        Storage::disk('public')->assertExists("$base-960.webp");
        Storage::disk('public')->assertMissing("$base-1600.webp");
    }

    public function test_small_image_keeps_one_variant_at_its_own_width(): void
    {
        Storage::fake('public');

        $base = ImageStore::store(UploadedFile::fake()->image('tiny.png', 300, 200), 'gallery');

        $this->assertSame([300], array_keys(ImageStore::variants($base)));
        $this->assertStringEndsWith("$base-300.webp", ImageStore::url($base));
    }

    public function test_url_picks_closest_variant_at_or_above_requested_width(): void
    {
        Storage::fake('public');
        $base = ImageStore::store(UploadedFile::fake()->image('a.jpg', 2000, 1000), 'pages');

        $this->assertStringEndsWith("$base-960.webp", ImageStore::url($base, 700));
        $this->assertStringEndsWith("$base-1600.webp", ImageStore::url($base, 5000));
        $this->assertStringContainsString("$base-480.webp 480w", ImageStore::srcset($base));
    }

    public function test_url_passes_absolute_urls_through(): void
    {
        $this->assertSame('https://x.test/a.jpg', ImageStore::url('https://x.test/a.jpg'));
        $this->assertNull(ImageStore::url(null));
    }

    public function test_srcset_for_unsplash_urls_uses_width_param(): void
    {
        $src = ImageStore::srcset('https://images.unsplash.com/photo-1?w=1600&q=80&auto=format&fit=crop');

        $this->assertStringContainsString('w=480&q=80', $src);
        $this->assertStringContainsString('480w', $src);
    }

    public function test_static_brand_paths_resolve_to_asset_urls(): void
    {
        $this->assertSame(asset('images/brand/logo-light.png'), ImageStore::url('images/brand/logo-light.png'));
    }

    public function test_delete_removes_every_variant(): void
    {
        Storage::fake('public');
        $base = ImageStore::store(UploadedFile::fake()->image('a.jpg', 1000, 600), 'services');

        ImageStore::delete($base);

        Storage::disk('public')->assertMissing("$base-480.webp");
        Storage::disk('public')->assertMissing("$base-960.webp");
    }

    public function test_img_component_prints_lazy_srcset_and_size(): void
    {
        Storage::fake('public');
        $base = ImageStore::store(UploadedFile::fake()->image('a.jpg', 1000, 600), 'services');

        $html = (string) $this->blade('<x-img :src="$b" alt="حمّام" sizes="50vw" />', ['b' => $base]);

        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('width="1000" height="600"', $html);
        $this->assertStringContainsString('sizes="50vw"', $html);
        $this->assertStringContainsString('alt="حمّام"', $html);
        $this->assertStringContainsString('480w', $html);
    }

    public function test_img_component_eager_sets_fetchpriority(): void
    {
        $html = (string) $this->blade('<x-img src="https://images.unsplash.com/photo-1?w=1600&q=80" eager />');

        $this->assertStringContainsString('fetchpriority="high"', $html);
        $this->assertStringNotContainsString('loading="lazy"', $html);
    }

    public function test_img_component_renders_nothing_without_src(): void
    {
        $this->assertSame('', trim((string) $this->blade('<x-img :src="null" />')));
    }
}
