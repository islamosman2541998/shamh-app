<?php

namespace App\Livewire\Admin\Gallery;

use App\Livewire\Admin\Concerns\EditsRows;
use App\Livewire\Admin\Concerns\SortsRecords;
use App\Livewire\Admin\Concerns\TogglesFields;
use App\Models\GalleryImage;
use App\Support\ActivityLogger;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use EditsRows, SortsRecords, TogglesFields, WithFileUploads;

    protected string $model = GalleryImage::class;

    protected array $toggleable = ['is_active', 'on_home', 'on_about', 'on_bride'];

    protected string $permission = 'gallery.manage';

    public array $uploads = [];

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $alt = ['ar' => '', 'en' => ''];

    public function mount(): void
    {
        $this->ensureCan('gallery.manage');
    }

    /** Files are stored as soon as they are picked. */
    public function updatedUploads(): void
    {
        $this->ensureCan('gallery.manage');
        $this->validate(['uploads' => ['array', 'max:12'], 'uploads.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192']], [], ['uploads.*' => __('admin.gallery.image')]);

        $sort = (int) GalleryImage::max('sort');
        foreach ($this->uploads as $file) {
            $site = (array) settings('general.site_name', []);
            $alt = ['ar' => trim(($site['ar'] ?? 'شامة').' — '.__('admin.gallery.default_alt', [], 'ar')), 'en' => trim(($site['en'] ?? 'Shamh').' — '.__('admin.gallery.default_alt', [], 'en'))];
            $img = GalleryImage::create(['image' => ImageStore::store($file, 'gallery'), 'alt' => $alt, 'sort' => ++$sort]);
            ActivityLogger::log('create', $img);
        }
        $count = count($this->uploads);
        $this->uploads = [];
        $this->toast('success', trans_choice('admin.gallery.uploaded', $count, ['count' => $count]));
    }

    public function edit(int $id): void
    {
        $img = GalleryImage::findOrFail($id);
        $this->editingId = $img->id;
        $this->alt = $img->getTranslations('alt') + self::emptyTrans();
        $this->resetValidation();
        $this->showForm = true;
    }

    public function saveAlt(): void
    {
        $this->ensureCan('gallery.manage');
        $this->validate(['alt.ar' => ['nullable', 'string', 'max:160'], 'alt.en' => ['nullable', 'string', 'max:160']]);
        $img = GalleryImage::findOrFail($this->editingId);
        $img->update(['alt' => self::trans($this->alt)]);
        ActivityLogger::log('update', $img);
        $this->showForm = false;
        $this->toast('success', __('admin.toast.saved'));
    }

    public function delete(int $id): void
    {
        $this->ensureCan('gallery.manage');
        $img = GalleryImage::findOrFail($id);
        $img->delete(); // soft: files stay until permanently deleted from the trash
        ActivityLogger::log('delete', $img);
        $this->toast('success', __('admin.gallery.deleted'));
    }

    public function render(): View
    {
        return view('livewire.admin.gallery.index', [
            'images' => GalleryImage::ordered()->get(),
            'current' => $this->editingId ? GalleryImage::find($this->editingId) : null,
        ])->title(__('admin.nav.gallery'));
    }
}
