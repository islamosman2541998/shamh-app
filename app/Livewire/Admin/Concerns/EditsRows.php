<?php

namespace App\Livewire\Admin\Concerns;

use Illuminate\Support\Arr;

/** add/remove rows of repeatable fields bound to nested array properties. */
trait EditsRows
{
    public function addRow(string $path, array $row = ['ar' => '', 'en' => '']): void
    {
        $rows = data_get($this, $path, []) ?: [];
        $rows[] = $row;
        data_set($this, $path, array_values($rows));
    }

    public function removeRow(string $path, int $index): void
    {
        $rows = data_get($this, $path, []) ?: [];
        unset($rows[$index]);
        data_set($this, $path, array_values($rows));
    }

    /** Drop empty {ar,en} rows before saving. */
    protected static function cleanRows(?array $rows): array
    {
        return array_values(array_filter(array_map(
            fn ($r) => ['ar' => trim((string) ($r['ar'] ?? '')), 'en' => trim((string) ($r['en'] ?? ''))],
            $rows ?? []
        ), fn ($r) => $r['ar'] !== '' || $r['en'] !== ''));
    }

    protected static function trans(?array $v): array
    {
        return ['ar' => trim((string) ($v['ar'] ?? '')), 'en' => trim((string) ($v['en'] ?? ''))];
    }

    protected static function emptyTrans(): array
    {
        return ['ar' => '', 'en' => ''];
    }
}
