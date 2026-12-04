@props(['title', 'subtitle' => null])
<div class="mb-6 flex flex-col sm:flex-row sm:items-end gap-3 sm:justify-between">
  <div class="min-w-0">
    <h2 class="text-2xl font-extrabold leading-tight">{{ $title }}</h2>
    @if ($subtitle)<p class="mt-1 text-muted">{{ $subtitle }}</p>@endif
  </div>
  @isset($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endisset
</div>
