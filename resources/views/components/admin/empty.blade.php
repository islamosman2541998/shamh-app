@props(['icon' => 'inbox', 'title', 'text' => null])
<div class="card px-6 py-14 text-center">
  <span class="mx-auto mb-4 grid place-items-center size-14 rounded-2xl bg-brand-soft text-brand"><x-admin.icon :name="$icon" class="size-7"/></span>
  <p class="text-lg font-extrabold">{{ $title }}</p>
  @if ($text)<p class="mt-1 text-muted max-w-md mx-auto">{{ $text }}</p>@endif
  @if ($slot->isNotEmpty())<div class="mt-5 flex justify-center gap-2">{{ $slot }}</div>@endif
</div>
