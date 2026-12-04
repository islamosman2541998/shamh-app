<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class NotificationBell extends Component
{
    public int $unread = 0;

    public function markAllRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function open(string $id): mixed
    {
        $n = auth()->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        return $this->redirect($n->data['url'] ?? route('admin.home'), navigate: false);
    }

    public function render(): View
    {
        $user = auth()->user();
        $this->unread = $user->unreadNotifications()->count();

        return view('livewire.admin.notification-bell', [
            'items' => $user->notifications()->latest()->limit(8)->get(),
        ]);
    }
}
