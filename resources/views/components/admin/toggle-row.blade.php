@props(['path', 'label', 'hint' => null])
<div class="flex items-center justify-between gap-4 py-2.5">
  <div><p class="text-sm font-bold">{{ $label }}</p>@if ($hint)<p class="text-xs text-muted leading-5">{{ $hint }}</p>@endif</div>
  <x-admin.toggle :on="(bool) data_get($this, $path)" :label="$label" wire:click="$toggle('{{ $path }}')" />
</div>
