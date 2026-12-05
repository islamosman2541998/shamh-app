<?php

namespace App\Livewire\Admin\Pages;

use App\Livewire\Admin\Concerns\AuthorizesPermission;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Index extends Component
{
    use AuthorizesPermission;

    public function mount(): void
    {
        $this->ensureCan('pages.edit');
    }

    public function render(): View
    {
        $order = ['home', 'about', 'services', 'bride', 'contact'];

        return view('livewire.admin.pages.index', [
            'pages' => Page::withCount(['sections', 'sections as visible_count' => fn ($q) => $q->where('is_visible', true)])
                ->get()->sortBy(fn ($p) => array_search($p->key, $order))->values(),
        ])->title(__('admin.nav.pages'));
    }
}
