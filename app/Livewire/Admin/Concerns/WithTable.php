<?php

namespace App\Livewire\Admin\Concerns;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

/** Search, sort, per-page and filters kept in the URL. */
trait WithTable
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $sortField = '';

    #[Url(except: 'desc')]
    public string $sortDir = 'desc';

    #[\Livewire\Attributes\Locked]
    public int $perPage = 15;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if (! in_array($field, $this->sortable ?? [], true)) {
            return;
        }
        $this->sortDir = $this->sortField === $field && $this->sortDir === 'asc' ? 'desc' : 'asc';
        $this->sortField = $field;
    }

    /** @param list<string> $searchable columns (JSON translation columns are searched as text) */
    protected function applyTable(Builder $q, array $searchable): LengthAwarePaginator
    {
        $term = trim($this->search);
        if ($term !== '' && $searchable) {
            $q->where(function (Builder $w) use ($term, $searchable) {
                foreach ($searchable as $col) {
                    $w->orWhere($col, 'like', '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%');
                }
            });
        }

        if ($this->sortField && in_array($this->sortField, $this->sortable ?? [], true)) {
            $q->reorder($this->sortField, $this->sortDir === 'asc' ? 'asc' : 'desc');
        }

        return $q->paginate($this->perPage);
    }
}
