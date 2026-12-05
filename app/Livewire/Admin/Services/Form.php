<?php

namespace App\Livewire\Admin\Services;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Livewire\Admin\Concerns\EditsRows;
use App\Livewire\Admin\Concerns\WithToast;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\ActivityLogger;
use App\Support\ImageStore;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    use AuthorizesPermission, EditsRows, WithFileUploads, WithToast;

    public ?Service $service = null;

    public array $form = [];

    public $photo = null;

    public bool $removeImage = false;

    public function mount(?Service $service = null): void
    {
        $this->ensureCan('services.manage');
        $this->service = $service?->exists ? $service : null;
        $s = $this->service;

        $this->form = [
            'category_id' => $s?->category_id ?? (ServiceCategory::where('slug', request('category'))->value('id') ?: ''),
            'name' => $s ? $s->getTranslations('name') + self::emptyTrans() : self::emptyTrans(),
            'short' => $s ? $s->getTranslations('short') + self::emptyTrans() : self::emptyTrans(),
            'badge' => $s ? $s->getTranslations('badge') + self::emptyTrans() : self::emptyTrans(),
            'tags' => $s?->tags ?? [],
            'includes' => $s?->includes ?? [],
            'is_active' => $s?->is_active ?? true,
            'show_on_home' => $s?->show_on_home ?? false,
            'in_booking_form' => $s?->in_booking_form ?? true,
        ];
    }

    protected function rules(): array
    {
        return [
            'form.category_id' => ['required', 'exists:service_categories,id'],
            'form.name.ar' => ['required', 'string', 'max:120'],
            'form.name.en' => ['nullable', 'string', 'max:120'],
            'form.short.ar' => ['nullable', 'string', 'max:400'],
            'form.short.en' => ['nullable', 'string', 'max:400'],
            'form.badge.ar' => ['nullable', 'string', 'max:30'],
            'form.badge.en' => ['nullable', 'string', 'max:30'],
            'form.tags' => ['array', 'max:8'],
            'form.tags.*.ar' => ['nullable', 'string', 'max:40'],
            'form.tags.*.en' => ['nullable', 'string', 'max:40'],
            'form.includes' => ['array', 'max:12'],
            'form.includes.*.ar' => ['nullable', 'string', 'max:120'],
            'form.includes.*.en' => ['nullable', 'string', 'max:120'],
            'form.is_active' => ['boolean'],
            'form.show_on_home' => ['boolean'],
            'form.in_booking_form' => ['boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'form.category_id' => __('admin.services.f.category'),
            'form.name.ar' => __('admin.services.f.name').' (العربية)',
            'photo' => __('admin.services.f.image'),
        ];
    }

    public function updatedPhoto(): void
    {
        $this->validateOnly('photo');
        $this->removeImage = false;
    }

    public function clearImage(): void
    {
        $this->photo = null;
        $this->removeImage = true;
    }

    public function save(): mixed
    {
        $this->ensureCan('services.manage');
        $this->validate();
        $f = $this->form;

        $data = [
            'category_id' => (int) $f['category_id'],
            'name' => self::trans($f['name']),
            'short' => self::trans($f['short']),
            'badge' => self::trans($f['badge']),
            'tags' => self::cleanRows($f['tags']),
            'includes' => self::cleanRows($f['includes']),
            'is_active' => (bool) $f['is_active'],
            'show_on_home' => (bool) $f['show_on_home'],
            'in_booking_form' => (bool) $f['in_booking_form'],
        ];

        $old = $this->service?->image;
        if ($this->photo) {
            $data['image'] = ImageStore::store($this->photo, 'services');
        } elseif ($this->removeImage) {
            $data['image'] = null;
        }

        if ($this->service) {
            $before = $this->service->only(array_keys($data));
            $this->service->update($data);
            ActivityLogger::log('update', $this->service, array_keys(array_diff_assoc(array_map('json_encode', $data), array_map('json_encode', $before))));
            $svc = $this->service;
        } else {
            $data['slug'] = Slug::unique(Service::class, $data['name'], 'service');
            $data['sort'] = (int) Service::where('category_id', $data['category_id'])->max('sort') + 1;
            $svc = Service::create($data);
            ActivityLogger::log('create', $svc);
        }

        if (array_key_exists('image', $data) && $old && $old !== $data['image']) {
            ImageStore::delete($old);
        }

        session()->flash('success', $this->service ? __('admin.toast.saved') : __('admin.toast.created'));

        return $this->redirect(route('admin.services.index', ['category' => $svc->category->slug]), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.admin.services.form', [
            'categories' => ServiceCategory::ordered()->get(),
        ])->title($this->service ? __('admin.services.edit_title') : __('admin.services.create_title'));
    }
}
