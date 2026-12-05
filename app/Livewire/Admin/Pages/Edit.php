<?php

namespace App\Livewire\Admin\Pages;

use App\Livewire\Admin\Concerns\SortsRecords;
use App\Livewire\Admin\Concerns\TogglesFields;
use App\Models\Page;
use App\Models\PageSection;
use App\Support\ActivityLogger;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Edits one page: its sections (rendered from config/sections.php) and its SEO.
 */
#[Layout('admin.layouts.app')]
class Edit extends Component
{
    use SortsRecords, TogglesFields, WithFileUploads;

    public const LINK_RULE = 'regex:~^(route:site\.[a-z]+(#[\w-]+)?|/[^\s]*|#[\w-]+|https?://[^\s]+|tel:\+?\d+|mailto:[^\s]+)?$~i';

    protected string $model = PageSection::class;

    protected array $toggleable = ['is_visible'];

    protected string $permission = 'pages.edit';

    public Page $page;

    public bool $showForm = false;

    public ?string $editingKey = null;

    public array $data = [];

    /** New images keyed by field path with dots replaced by "__" (e.g. image, steps__0__image). */
    public array $uploads = [];

    public array $seo = [];

    public $ogImage = null;

    public function mount(Page $page): void
    {
        $this->ensureCan('pages.edit');
        $this->page = $page;
        $this->fillSeo();
    }

    protected function sortScope($model): Builder
    {
        return PageSection::where('page_id', $model->page_id);
    }

    protected function schema(?string $key = null): array
    {
        return config('sections.'.$this->page->key.'.'.($key ?? $this->editingKey), ['fields' => []]);
    }

    // ------------------------------------------------------------ sections

    public function editSection(string $key): void
    {
        $section = $this->page->sections()->where('key', $key)->firstOrFail();
        $this->editingKey = $key;
        $this->data = self::normalize($this->schema()['fields'] ?? [], $section->data ?? []);
        $this->uploads = [];
        $this->resetValidation();
        $this->showForm = true;
    }

    public static function normalize(array $fields, array $data): array
    {
        $out = [];
        foreach ($fields as $f) {
            $v = $data[$f['name']] ?? null;
            $out[$f['name']] = match (true) {
                $f['type'] === 'repeater' => array_values(array_map(fn ($row) => self::normalize($f['fields'], is_array($row) ? $row : []), is_array($v) ? $v : [])),
                $f['translatable'] => ['ar' => (string) (is_array($v) ? ($v['ar'] ?? '') : ($v ?? '')), 'en' => (string) (is_array($v) ? ($v['en'] ?? '') : '')],
                default => is_string($v) ? $v : '',
            };
        }

        return $out;
    }

    protected function repeaterSchema(string $field): array
    {
        foreach ($this->schema()['fields'] ?? [] as $f) {
            if ($f['name'] === $field && $f['type'] === 'repeater') {
                return $f;
            }
        }
        abort(404);
    }

    public function addItem(string $field): void
    {
        $schema = $this->repeaterSchema($field);
        $rows = $this->data[$field] ?? [];
        if (count($rows) >= ($schema['max'] ?? 12)) {
            return;
        }
        $rows[] = self::normalize($schema['fields'], []);
        $this->data[$field] = $rows;
    }

    public function removeItem(string $field, int $index): void
    {
        $this->repeaterSchema($field);
        $rows = $this->data[$field] ?? [];
        unset($rows[$index]);
        $this->data[$field] = array_values($rows);
        $this->uploads = array_filter($this->uploads, fn ($k) => ! str_starts_with($k, $field.'__'), ARRAY_FILTER_USE_KEY);
    }

    public function moveItem(string $field, int $index, int $dir): void
    {
        $this->repeaterSchema($field);
        $rows = $this->data[$field] ?? [];
        $to = $index + $dir;
        if (! isset($rows[$index], $rows[$to])) {
            return;
        }
        [$rows[$index], $rows[$to]] = [$rows[$to], $rows[$index]];
        $this->data[$field] = $rows;
    }

    protected function sectionRules(): array
    {
        $rules = [];
        $add = function (array $f, string $prefix) use (&$rules, &$add) {
            $path = $prefix.$f['name'];
            switch ($f['type']) {
                case 'repeater':
                    $rules[$path] = ['array', 'max:'.($f['max'] ?? 12)];
                    foreach ($f['fields'] as $sub) {
                        $add($sub, $path.'.*.');
                    }
                    break;
                case 'text':
                    $rules[$path.'.ar'] = ['nullable', 'string', 'max:200'];
                    $rules[$path.'.en'] = ['nullable', 'string', 'max:200'];
                    break;
                case 'textarea':
                    $rules[$path.'.ar'] = ['nullable', 'string', 'max:2000'];
                    $rules[$path.'.en'] = ['nullable', 'string', 'max:2000'];
                    break;
                case 'link':
                    $rules[$path] = ['nullable', 'string', 'max:255', \App\Support\Links::rule()];
                    break;
                case 'icon':
                    $rules[$path] = ['nullable', Rule::in(config('sections.icons'))];
                    break;
                case 'image':
                    $rules[$path] = ['nullable', 'string', 'max:500'];
                    break;
            }
        };
        foreach ($this->schema()['fields'] ?? [] as $f) {
            $add($f, 'data.');
        }
        $rules['uploads.*'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'];

        return $rules;
    }

    public function saveSection(): void
    {
        $this->ensureCan('pages.edit');
        $this->validate($this->sectionRules(), [], ['uploads.*' => __('admin.fields.image')]);

        $section = $this->page->sections()->where('key', $this->editingKey)->firstOrFail();
        $old = $section->data ?? [];
        $data = $this->data;

        foreach ($this->uploads as $key => $file) {
            if ($file) {
                data_set($data, str_replace('__', '.', $key), ImageStore::store($file, 'pages'));
            }
        }

        $section->update(['data' => $data]);

        // Delete only images that were stored for this section and are no longer used by it.
        $images = fn (array $d) => collect(\Illuminate\Support\Arr::dot($d))->filter(fn ($v) => is_string($v) && ImageStore::size($v) !== null)->values()->all();
        foreach (array_diff($images($old), $images($data)) as $gone) {
            ImageStore::delete($gone);
        }
        ActivityLogger::log('update', $section, ['section' => $this->page->key.'.'.$this->editingKey]);

        $this->uploads = [];
        $this->showForm = false;
        $this->dispatch('saved');
        $this->toast('success', __('admin.pages.section_saved'));
    }

    public function clearImage(string $path): void
    {
        data_set($this->data, $path, '');
        unset($this->uploads[str_replace('.', '__', $path)]);
    }

    // ----------------------------------------------------------------- SEO

    protected function fillSeo(): void
    {
        $p = $this->page;
        $this->seo = [
            'title' => ($p->getTranslations('seo_title') ?: []) + ['ar' => '', 'en' => ''],
            'description' => ($p->getTranslations('seo_description') ?: []) + ['ar' => '', 'en' => ''],
            'noindex' => (bool) $p->noindex,
            'in_sitemap' => (bool) $p->in_sitemap,
            'is_active' => (bool) $p->is_active,
        ];
    }

    public function saveSeo(): void
    {
        $this->ensureCan('pages.edit');
        $this->validate([
            'seo.title.ar' => ['nullable', 'string', 'max:120'],
            'seo.title.en' => ['nullable', 'string', 'max:120'],
            'seo.description.ar' => ['nullable', 'string', 'max:300'],
            'seo.description.en' => ['nullable', 'string', 'max:300'],
            'ogImage' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $data = [
            'seo_title' => array_map('trim', $this->seo['title']),
            'seo_description' => array_map('trim', $this->seo['description']),
            'noindex' => (bool) $this->seo['noindex'],
            'in_sitemap' => (bool) $this->seo['in_sitemap'],
            // The home page is the site itself; it cannot be switched off.
            'is_active' => $this->page->key === 'home' ? true : (bool) $this->seo['is_active'],
        ];
        if ($this->ogImage) {
            $data['og_image'] = ImageStore::store($this->ogImage, 'seo');
            ImageStore::delete($this->page->og_image);
        }

        $this->page->update($data);
        ActivityLogger::log('update', $this->page, ['seo' => true]);
        $this->ogImage = null;
        $this->fillSeo();
        $this->dispatch('saved');
        $this->toast('success', __('admin.toast.saved'));
    }

    public function render(): View
    {
        return view('livewire.admin.pages.edit', [
            'sections' => $this->page->sections()->get(),
            'editingSchema' => $this->editingKey ? $this->schema() : null,
        ])->title(__('admin.pages.edit_title', ['page' => __('admin.pages.names.'.$this->page->key)]));
    }
}
