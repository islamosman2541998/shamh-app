<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\WithToast;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

/** Every notification of the signed-in user (the bell shows only the latest 8). */
#[Layout('admin.layouts.app')]
class NotificationsPage extends Component
{
    use WithPagination, WithToast;

    public bool $unreadOnly = false;

    public function updatedUnreadOnly(): void
    {
        $this->resetPage();
    }

    public function markAllRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
        $this->toast('success', __('admin.notifications.all_read'));
    }

    public function open(string $id): mixed
    {
        $n = auth()->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        return $this->redirect($n->data['url'] ?? route('admin.home'), navigate: true);
    }

    public function render(): View
    {
        $q = $this->unreadOnly ? auth()->user()->unreadNotifications() : auth()->user()->notifications();

        return view('livewire.admin.notifications-page', [
            'items' => $q->latest()->paginate(20),
            'unread' => auth()->user()->unreadNotifications()->count(),
        ])->title(__('admin.nav.notifications'));
    }
}
