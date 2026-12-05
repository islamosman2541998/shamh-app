<?php

namespace App\Livewire\Admin\Requests;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Livewire\Admin\Concerns\WithToast;
use App\Models\ActivityLog;
use App\Models\BookingRequest;
use App\Support\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Show extends Component
{
    use AuthorizesPermission, WithToast;

    public BookingRequest $bookingRequest;

    public string $note = '';

    public string $status = 'new';

    public function mount(BookingRequest $bookingRequest): void
    {
        $this->ensureCan('requests.view');
        $this->bookingRequest = $bookingRequest;
        $this->note = (string) $bookingRequest->admin_note;
        $this->status = $bookingRequest->status;
    }

    public function save(): void
    {
        $this->ensureCan('requests.update');
        $this->validate([
            'note' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(BookingRequest::STATUSES)],
        ]);

        $r = $this->bookingRequest;
        $changes = [];
        if ($r->status !== $this->status) {
            $changes['status'] = ['from' => $r->status, 'to' => $this->status];
        }
        if ((string) $r->admin_note !== $this->note) {
            $changes['admin_note'] = ['from' => $r->admin_note, 'to' => $this->note];
        }

        if ($changes) {
            $r->update(['status' => $this->status, 'admin_note' => $this->note ?: null, 'handled_by' => auth()->id(), 'handled_at' => now()]);
            ActivityLogger::log('request.update', $r, $changes);
        }

        $this->dispatch('saved');
        $this->toast('success', __('admin.toast.saved'));
    }

    public function render(): View
    {
        return view('livewire.admin.requests.show', [
            'r' => $this->bookingRequest->load('handler:id,name'),
            'history' => ActivityLog::with('user:id,name')
                ->where('subject_type', $this->bookingRequest->getMorphClass())
                ->where('subject_id', $this->bookingRequest->id)->latest()->limit(20)->get(),
        ])->title(__('admin.requests.request_from', ['name' => $this->bookingRequest->name]));
    }
}
