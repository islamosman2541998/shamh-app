<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\MenuItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Collection;

/** Queries the public views need, memoised per request. */
class SiteData
{
    protected array $memo = [];

    protected function memo(string $key, callable $fn): mixed
    {
        return $this->memo[$key] ??= $fn();
    }

    public function menu(string $location): Collection
    {
        return $this->memo("menu.$location", fn () => MenuItem::active()->ordered()->where('location', $location)->get());
    }

    public function homeServices(): Collection
    {
        return $this->memo('homeServices', fn () => Service::active()->onHome()->ordered()
            ->whereHas('category', fn ($q) => $q->active())->get());
    }

    /** Active categories with their active services, in order. */
    public function categories(): Collection
    {
        return $this->memo('categories', fn () => ServiceCategory::active()->ordered()
            ->with(['services' => fn ($q) => $q->active()->ordered()])->get()
            ->filter(fn ($c) => $c->services->isNotEmpty())->values());
    }

    public function careCategories(): Collection
    {
        return $this->categories()->where('display', 'list')->where('show_on_home', true)->values();
    }

    public function gallery(string $place): Collection
    {
        abort_unless(in_array($place, GalleryImage::PLACES, true), 500);

        return $this->memo("gallery.$place", fn () => GalleryImage::active()->ordered()->where($place, true)->get());
    }

    public function faqs(string $placement): Collection
    {
        return $this->memo("faqs.$placement", fn () => Faq::active()->ordered()->where('placement', $placement)->get());
    }

    public function bookingServices(): Collection
    {
        return $this->memo('bookingServices', fn () => Service::inBookingForm()
            ->join('service_categories as c', 'c.id', '=', 'services.category_id')
            ->where('c.is_active', true)
            ->orderBy('c.sort')->orderBy('services.sort')->orderBy('services.id')
            ->select('services.*')->get());
    }

    /** Booking option lists from settings, in the current locale. */
    public function options(string $key): array
    {
        $value = settings('booking.'.$key, []);
        $list = $value[app()->getLocale()] ?? $value['ar'] ?? [];

        return array_values(array_filter((array) $list, fn ($v) => $v !== ''));
    }
}
