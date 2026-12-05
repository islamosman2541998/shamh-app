<?php

namespace App\Livewire\Admin\Services;

use App\Livewire\Admin\Concerns\SortsRecords;
use App\Livewire\Admin\Concerns\TogglesFields;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use SortsRecords, TogglesFields;

    protected string $model = Service::class;

    protected array $toggleable = ['is_active', 'show_on_home', 'in_booking_form'];

    protected string $permission = 'services.manage';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $search = '';

    public function mount(): void
    {
        $this->ensureCan('services.manage');
        $this->category = $this->category ?: (string) ServiceCategory::ordered()->value('slug');
    }

    protected function sortScope($model): Builder
    {
        return Service::where('category_id', $model->category_id);
    }

    public function delete(int $id): void
    {
        $this->ensureCan('services.manage');
        $svc = Service::findOrFail($id);
        $svc->delete();
        ActivityLogger::log('delete', $svc);
        $this->toast('success', __('admin.services.deleted'));
    }

    public function render(): View
    {
        $categories = ServiceCategory::ordered()->withCount('services')->get();
        $current = $categories->firstWhere('slug', $this->category);
        $term = trim($this->search);

        $services = $current ? Service::where('category_id', $current->id)
            ->when($term !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%$term%")->orWhere('slug', 'like', "%$term%")))
            ->ordered()->get() : collect();

        return view('livewire.admin.services.index', compact('categories', 'current', 'services'))->title(__('admin.nav.services'));
    }
}
