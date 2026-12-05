<?php

namespace App\Livewire\Admin\Trash;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Livewire\Admin\Concerns\WithToast;
use App\Models\BookingRequest;
use App\Models\GalleryImage;
use App\Models\Service;
use App\Models\User;
use App\Support\ActivityLogger;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use AuthorizesPermission, WithToast;

    public const TYPES = [
        'services' => Service::class,
        'requests' => BookingRequest::class,
        'gallery' => GalleryImage::class,
        'users' => User::class,
    ];

    #[Url(except: 'services')]
    public string $type = 'services';

    public function mount(): void
    {
        $this->ensureCan('trash.manage');
    }

    protected function modelClass(): string
    {
        return self::TYPES[$this->type] ?? abort(404);
    }

    public function restore(int $id): void
    {
        $this->ensureCan('trash.manage');
        $m = ($this->modelClass())::onlyTrashed()->findOrFail($id);
        $m->restore();
        ActivityLogger::log('restore', $m);
        $this->toast('success', __('admin.toast.restored'));
    }

    public function forceDelete(int $id): void
    {
        $this->ensureCan('trash.manage');
        $m = ($this->modelClass())::onlyTrashed()->findOrFail($id);
        if (($m instanceof Service || $m instanceof GalleryImage) && $m->image) {
            ImageStore::delete($m->image);
        }
        ActivityLogger::log('force_delete', $m);
        $m->forceDelete();
        $this->toast('success', __('admin.trash.deleted_forever'));
    }

    public function render(): View
    {
        $counts = collect(self::TYPES)->map(fn ($c) => $c::onlyTrashed()->count());

        return view('livewire.admin.trash.index', [
            'items' => ($this->modelClass())::onlyTrashed()->latest('deleted_at')->limit(200)->get(),
            'counts' => $counts,
        ])->title(__('admin.nav.trash'));
    }
}
