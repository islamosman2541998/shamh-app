<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Home extends Component
{
    public function render(): View
    {
        return view('livewire.admin.home')->title(__('admin.nav.home'));
    }
}
