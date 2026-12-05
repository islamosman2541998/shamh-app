<?php

namespace App\Livewire\Admin\Faqs;

use App\Livewire\Admin\Concerns\EditsRows;
use App\Livewire\Admin\Concerns\SortsRecords;
use App\Livewire\Admin\Concerns\TogglesFields;
use App\Models\Faq;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use EditsRows, SortsRecords, TogglesFields;

    protected string $model = Faq::class;

    protected array $toggleable = ['is_active'];

    protected string $permission = 'faqs.manage';

    #[Url(except: 'services')]
    public string $placement = 'services';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [];

    public function mount(): void
    {
        $this->ensureCan('faqs.manage');
        $this->resetForm();
    }

    protected function sortScope($model): Builder
    {
        return Faq::where('placement', $model->placement);
    }

    protected function resetForm(): void
    {
        $this->form = ['question' => self::emptyTrans(), 'answer' => self::emptyTrans(), 'placement' => $this->placement, 'is_active' => true];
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
        $f = Faq::findOrFail($id);
        $this->resetForm();
        $this->editingId = $f->id;
        $this->form = ['question' => $f->getTranslations('question') + self::emptyTrans(), 'answer' => $f->getTranslations('answer') + self::emptyTrans(), 'placement' => $f->placement, 'is_active' => $f->is_active];
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->ensureCan('faqs.manage');
        $this->validate([
            'form.question.ar' => ['required', 'string', 'max:200'],
            'form.question.en' => ['nullable', 'string', 'max:200'],
            'form.answer.ar' => ['required', 'string', 'max:2000'],
            'form.answer.en' => ['nullable', 'string', 'max:2000'],
            'form.placement' => ['required', Rule::in(Faq::PLACEMENTS)],
        ], [], ['form.question.ar' => __('admin.faqs.f.question'), 'form.answer.ar' => __('admin.faqs.f.answer')]);

        $data = ['question' => self::trans($this->form['question']), 'answer' => self::trans($this->form['answer']), 'placement' => $this->form['placement'], 'is_active' => (bool) $this->form['is_active']];

        if ($this->editingId) {
            $faq = tap(Faq::findOrFail($this->editingId))->update($data);
            ActivityLogger::log('update', $faq);
        } else {
            $faq = Faq::create($data + ['sort' => (int) Faq::where('placement', $data['placement'])->max('sort') + 1]);
            ActivityLogger::log('create', $faq);
        }

        $this->showForm = false;
        $this->toast('success', __('admin.toast.saved'));
    }

    public function delete(int $id): void
    {
        $this->ensureCan('faqs.manage');
        $faq = Faq::findOrFail($id);
        $faq->delete();
        ActivityLogger::log('delete', $faq);
        $this->toast('success', __('admin.toast.deleted'));
    }

    public function render(): View
    {
        return view('livewire.admin.faqs.index', [
            'faqs' => Faq::where('placement', $this->placement)->ordered()->get(),
        ])->title(__('admin.nav.faqs'));
    }
}
