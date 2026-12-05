<?php

namespace App\Livewire\Admin\Menus;

use App\Livewire\Admin\Concerns\EditsRows;
use App\Livewire\Admin\Concerns\SortsRecords;
use App\Livewire\Admin\Concerns\TogglesFields;
use App\Models\MenuItem;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use EditsRows, SortsRecords, TogglesFields;

    protected string $model = MenuItem::class;

    protected array $toggleable = ['is_active'];

    protected string $permission = 'menus.manage';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [];

    public const PAGES = ['site.home', 'site.about', 'site.services', 'site.bride', 'site.contact'];

    public function mount(): void
    {
        $this->ensureCan('menus.manage');
        $this->form = ['location' => 'header', 'label' => self::emptyTrans(), 'link' => 'route:site.home', 'is_active' => true];
    }

    protected function sortScope($model): Builder
    {
        return MenuItem::where('location', $model->location);
    }

    public function create(string $location = 'header'): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->form = ['location' => in_array($location, MenuItem::LOCATIONS, true) ? $location : 'header', 'label' => self::emptyTrans(), 'link' => 'route:site.home', 'is_active' => true];
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $m = MenuItem::findOrFail($id);
        $this->resetValidation();
        $this->editingId = $m->id;
        $this->form = ['location' => $m->location, 'label' => $m->getTranslations('label') + self::emptyTrans(), 'link' => $m->link, 'is_active' => $m->is_active];
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->ensureCan('menus.manage');
        $this->validate([
            'form.location' => ['required', Rule::in(MenuItem::LOCATIONS)],
            'form.label.ar' => ['required', 'string', 'max:40'],
            'form.label.en' => ['nullable', 'string', 'max:40'],
            // page route, site path, in-page anchor, or an http(s)/tel/mailto URL — never javascript:
            'form.link' => ['required', 'string', 'max:255', 'regex:~^(route:site\.[a-z]+(#[\w-]+)?|/[^\s]*|#[\w-]+|https?://[^\s]+|tel:\+?[\d]+|mailto:[^\s]+)$~i'],
        ], [], ['form.label.ar' => __('admin.menus.f.label'), 'form.link' => __('admin.menus.f.link')]);

        $data = ['location' => $this->form['location'], 'label' => self::trans($this->form['label']), 'link' => trim($this->form['link']), 'is_active' => (bool) $this->form['is_active']];

        if ($this->editingId) {
            $item = tap(MenuItem::findOrFail($this->editingId))->update($data);
            ActivityLogger::log('update', $item);
        } else {
            $item = MenuItem::create($data + ['sort' => (int) MenuItem::where('location', $data['location'])->max('sort') + 1]);
            ActivityLogger::log('create', $item);
        }

        $this->showForm = false;
        $this->toast('success', __('admin.toast.saved'));
    }

    public function delete(int $id): void
    {
        $this->ensureCan('menus.manage');
        $m = MenuItem::findOrFail($id);
        $m->delete();
        ActivityLogger::log('delete', $m);
        $this->toast('success', __('admin.toast.deleted'));
    }

    public function render(): View
    {
        return view('livewire.admin.menus.index', [
            'menus' => MenuItem::ordered()->get()->groupBy('location'),
        ])->title(__('admin.nav.menus'));
    }
}
