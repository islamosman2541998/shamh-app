{{-- Primary form action. Sticky at the bottom on mobile. --}}
@props(['label' => null, 'target' => 'save'])
<div class="max-lg:fixed max-lg:inset-x-0 max-lg:bottom-0 max-lg:z-30 max-lg:bg-surface/95 max-lg:backdrop-blur max-lg:border-t max-lg:border-line max-lg:px-4 max-lg:py-3 lg:mt-6 flex items-center justify-end gap-3">
  {{ $slot }}
  <button type="submit" class="btn btn-primary max-lg:flex-1 min-h-12 lg:min-w-44" wire:loading.attr="disabled" wire:target="{{ $target }}">
    <span wire:loading.remove wire:target="{{ $target }}">{{ $label ?? __('admin.actions.save') }}</span>
    <span wire:loading wire:target="{{ $target }}">{{ __('admin.actions.saving') }}</span>
  </button>
</div>
