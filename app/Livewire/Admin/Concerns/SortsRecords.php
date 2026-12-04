<?php

namespace App\Livewire\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Drag-and-drop ordering with Livewire's wire:sort="sortItem".
 * Override sortScope() to order within a group (e.g. one category, one menu).
 */
trait SortsRecords
{
    use AuthorizesPermission, WithToast;

    public function sortItem(int|string $id, int $position): void
    {
        $this->ensureCan($this->permission ?? null);

        $model = ($this->model)::findOrFail($id);
        $ids = $this->sortScope($model)->orderBy('sort')->orderBy('id')->pluck('id')->reject(fn ($i) => $i == $model->getKey())->values()->all();
        array_splice($ids, max(0, min($position, count($ids))), 0, [$model->getKey()]);

        DB::transaction(function () use ($ids) {
            foreach ($ids as $i => $rowId) {
                ($this->model)::whereKey($rowId)->update(['sort' => $i + 1]);
            }
        });

        // One change event so the site cache is flushed once.
        $model->refresh()->touch();
        $this->toast('success', __('admin.toast.order_saved'));
    }

    protected function sortScope($model): Builder
    {
        return ($this->model)::query();
    }
}
