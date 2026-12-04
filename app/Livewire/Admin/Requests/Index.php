<?php

namespace App\Livewire\Admin\Requests;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Livewire\Admin\Concerns\WithTable;
use App\Livewire\Admin\Concerns\WithToast;
use App\Models\BookingRequest;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use AuthorizesPermission, WithTable, WithToast;

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $type = '';

    #[Url(except: '')]
    public string $from = '';

    #[Url(except: '')]
    public string $to = '';

    protected array $sortable = ['created_at', 'name', 'status'];

    public function mount(): void
    {
        $this->ensureCan('requests.view');
    }

    public function updated(string $prop): void
    {
        if (in_array($prop, ['status', 'type', 'from', 'to'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset('status', 'type', 'from', 'to', 'search');
        $this->resetPage();
    }

    public function setStatus(int $id, string $status): void
    {
        $this->ensureCan('requests.update');
        if (! in_array($status, BookingRequest::STATUSES, true)) {
            return;
        }

        $r = BookingRequest::findOrFail($id);
        $old = $r->status;
        $r->update(['status' => $status, 'handled_by' => auth()->id(), 'handled_at' => now()]);
        ActivityLogger::log('request.status', $r, ['status' => ['from' => $old, 'to' => $status]]);

        $this->toast('success', __('admin.requests.status_saved', ['status' => __('admin.requests.status.'.$status)]));
    }

    public function delete(int $id): void
    {
        $this->ensureCan('requests.delete');

        $r = BookingRequest::findOrFail($id);
        $r->delete();
        ActivityLogger::log('delete', $r);
        $this->toast('success', __('admin.requests.deleted'));
    }

    public function render(): View
    {
        $q = BookingRequest::query()->with('handler:id,name')->latest('id')
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->type, fn ($q) => $q->where('type', $this->type))
            ->when($this->from, fn ($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to, fn ($q) => $q->whereDate('created_at', '<=', $this->to));

        $counts = BookingRequest::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('livewire.admin.requests.index', [
            'rows' => $this->applyTable($q, ['name', 'phone']),
            'counts' => $counts,
        ])->title(__('admin.nav.requests'));
    }
}
