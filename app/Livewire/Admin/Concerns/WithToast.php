<?php

namespace App\Livewire\Admin\Concerns;

trait WithToast
{
    /** Show a toast in the dashboard: success | error | warning | info. */
    public function toast(string $type, string $message): void
    {
        $this->dispatch('toast', type: $type, message: $message);
    }
}
