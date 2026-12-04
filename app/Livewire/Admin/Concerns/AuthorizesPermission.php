<?php

namespace App\Livewire\Admin\Concerns;

use Illuminate\Auth\Access\AuthorizationException;

trait AuthorizesPermission
{
    protected function ensureCan(?string $permission): void
    {
        if ($permission && ! auth()->user()?->can($permission)) {
            throw new AuthorizationException(__('admin.toast.forbidden'));
        }
    }
}
