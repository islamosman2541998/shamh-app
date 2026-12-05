<?php

namespace App\Livewire\Admin\ActivityLog;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use AuthorizesPermission, WithPagination;

    #[Url(except: '')]
    public string $user = '';

    #[Url(except: '')]
    public string $action = '';

    #[Url(except: '')]
    public string $from = '';

    #[Url(except: '')]
    public string $to = '';

    public function mount(): void
    {
        $this->ensureCan('logs.view');
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $logs = ActivityLog::with('user:id,name')->latest('id')
            ->when($this->user === 'system', fn ($q) => $q->whereNull('user_id'))
            ->when($this->user !== '' && $this->user !== 'system', fn ($q) => $q->where('user_id', (int) $this->user))
            ->when($this->action, fn ($q) => $q->where('action', $this->action))
            ->when($this->from, fn ($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to, fn ($q) => $q->whereDate('created_at', '<=', $this->to))
            ->paginate(25);

        return view('livewire.admin.activity-log.index', [
            'logs' => $logs,
            'users' => User::withTrashed()->orderBy('name')->get(['id', 'name']),
            'actions' => ActivityLog::query()->distinct()->orderBy('action')->pluck('action'),
        ])->title(__('admin.nav.logs'));
    }
}
