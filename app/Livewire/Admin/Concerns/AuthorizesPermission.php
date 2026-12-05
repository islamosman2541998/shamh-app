<?php

namespace App\Livewire\Admin\Concerns;

use Illuminate\Auth\Access\AuthorizationException;

trait AuthorizesPermission
{
    protected function ensureCan(?string $permission): void
    {
        $user = auth()->user();
        // Livewire actions skip route middleware, so a switched-off account is refused here too.
        if (! $user || ! $user->is_active || ($permission && ! $user->can($permission))) {
            throw new AuthorizationException(__('admin.toast.forbidden'));
        }
    }
}
