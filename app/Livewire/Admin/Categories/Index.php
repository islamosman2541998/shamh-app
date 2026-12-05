<?php

namespace App\Livewire\Admin\Categories;

use App\Livewire\Admin\Concerns\EditsRows;
use App\Livewire\Admin\Concerns\SortsRecords;
use App\Livewire\Admin\Concerns\TogglesFields;
use App\Models\ServiceCategory;
use App\Support\ActivityLogger;
use App\Support\ImageStore;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use EditsRows, SortsRecords, TogglesFields, WithFileUploads;

    protected string $model = ServiceCategory::class;

    protected array $toggleable = ['is_active', 'show_on_home'];

    protected string $permission = 'services.manage';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [];

    public $photo = null;

    public function mount(): void
    {
        $this->ensureCan('services.manage');
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->form = ['name' => self::emptyTrans(), 'subtitle' => self::emptyTrans(), 'display' => 'list', 'is_active' => true, 'show_on_home' => true];
        $this->photo = null;
        $this->editingId = null;
        $this->resetValidation();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $c = ServiceCategory::findOrFail($id);
        $this->resetForm();
        $this->editingId = $c->id;
        $this->form = [
            'name' => $c->getTranslations('name') + self::emptyTrans(),
            'subtitle' => $c->getTranslations('subtitle') + self::emptyTrans(),
            'display' => $c->display, 'is_active' => $c->is_active, 'show_on_home' => $c->show_on_home,
        ];
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->ensureCan('services.manage');
        $this->validate([
            'form.name.ar' => ['required', 'string', 'max:80'],
            'form.name.en' => ['nullable', 'string', 'max:80'],
            'form.subtitle.ar' => ['nullable', 'string', 'max:120'],
            'form.subtitle.en' => ['nullable', 'string', 'max:120'],
            'form.display' => ['required', Rule::in(ServiceCategory::DISPLAYS)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [], ['form.name.ar' => __('admin.categories.f.name')]);

        $data = [
            'name' => self::trans($this->form['name']), 'subtitle' => self::trans($this->form['subtitle']),
            'display' => $this->form['display'], 'is_active' => (bool) $this->form['is_active'], 'show_on_home' => (bool) $this->form['show_on_home'],
        ];

        $cat = $this->editingId ? ServiceCategory::findOrFail($this->editingId) : null;
        if ($this->photo) {
            $data['image'] = ImageStore::store($this->photo, 'categories');
            if ($cat?->image) {
                ImageStore::delete($cat->image);
            }
        }

        if ($cat) {
            $cat->update($data);
            ActivityLogger::log('update', $cat);
        } else {
            $data['slug'] = Slug::unique(ServiceCategory::class, $data['name'], 'category');
            $data['sort'] = (int) ServiceCategory::max('sort') + 1;
            $cat = ServiceCategory::create($data);
            ActivityLogger::log('create', $cat);
        }

        $this->showForm = false;
        $this->toast('success', __('admin.toast.saved'));
    }

    public function delete(int $id): void
    {
        $this->ensureCan('services.manage');
        $cat = ServiceCategory::withCount(['services' => fn ($q) => $q->withTrashed()])->findOrFail($id);
        if ($cat->services_count > 0) {
            $this->toast('error', __('admin.categories.not_empty'));

            return;
        }
        ImageStore::delete($cat->image);
        $cat->delete();
        ActivityLogger::log('delete', $cat);
        $this->toast('success', __('admin.toast.deleted'));
    }

    public function render(): View
    {
        return view('livewire.admin.categories.index', [
            'categories' => ServiceCategory::ordered()->withCount('services')->get(),
            'current' => $this->editingId ? ServiceCategory::find($this->editingId) : null,
        ])->title(__('admin.categories.title'));
    }
}
