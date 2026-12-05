{{-- One schema field. $f = definition, $path = Livewire path under "data", $value = current value. --}}
@php
    $label = __('admin.fields.'.$f['name']);
    $uploadKey = str_replace('.', '__', $path);
@endphp
@switch($f['type'])
  @case('text')
    <x-admin.trans-input :name="'data.'.$path" :label="$label" maxlength="200" />
    @break
  @case('textarea')
    <x-admin.trans-input :name="'data.'.$path" :label="$label" textarea rows="3" maxlength="2000" :hint="in_array($f['name'], ['title']) ? __('admin.fields.newline_hint') : null" />
    @break
  @case('image')
    <x-admin.image-upload :model="'uploads.'.$uploadKey" :current="data_get($this->data, $path) ?: null" :label="$label" remove="clearImage('{{ $path }}')" aspect="aspect-[16/9]" />
    @break
  @case('link')
    <div>
      <label class="label" for="lnk-{{ $uploadKey }}">{{ $label }}</label>
      <input id="lnk-{{ $uploadKey }}" type="text" dir="ltr" list="link-suggestions" wire:model="data.{{ $path }}" placeholder="route:site.services · #booking · https://…" class="field @error('data.'.$path) is-invalid @enderror">
      <p class="hint">{{ __('admin.fields.link_hint') }}</p>
      @error('data.'.$path)<p class="error" role="alert">{{ $message }}</p>@enderror
    </div>
    @break
  @case('icon')
    <div>
      <p class="label">{{ $label }}</p>
      <div class="flex flex-wrap gap-1.5" role="radiogroup" aria-label="{{ $label }}">
        @foreach (config('sections.icons') as $icon)
          <button type="button" role="radio" aria-checked="{{ data_get($this->data, $path) === $icon ? 'true' : 'false' }}" wire:click="$set('data.{{ $path }}', '{{ $icon }}')"
                  @class(['grid place-items-center size-10 rounded-xl border transition', 'border-brand bg-brand-soft text-brand' => data_get($this->data, $path) === $icon, 'border-line text-muted hover:border-brand' => data_get($this->data, $path) !== $icon]) title="{{ $icon }}">
            <svg class="size-5"><use href="#s-{{ $icon }}"/></svg>
          </button>
        @endforeach
      </div>
    </div>
    @break
  @case('repeater')
    @php($rows = data_get($this->data, $path, []))
    <div class="rounded-2xl border border-line bg-surface-2 p-3 sm:p-4">
      <div class="flex items-center justify-between mb-3">
        <p class="font-extrabold text-sm">{{ $label }} <span class="text-muted font-medium">({{ count($rows) }})</span></p>
        <button type="button" wire:click="addItem('{{ $f['name'] }}')" class="btn btn-soft btn-sm"><x-admin.icon name="plus" class="size-4"/>{{ __('admin.actions.add_row') }}</button>
      </div>
      <div class="space-y-3">
        @foreach ($rows as $i => $row)
          <div class="rounded-xl bg-surface border border-line p-3 space-y-3" wire:key="{{ $path }}-{{ $i }}-{{ count($rows) }}">
            <div class="flex items-center justify-between">
              <span class="chip bg-brand-soft text-ink">{{ $i + 1 }}</span>
              <div class="flex">
                <button type="button" class="icon-btn size-8" wire:click="moveItem('{{ $f['name'] }}', {{ $i }}, -1)" @disabled($i === 0) aria-label="{{ __('admin.fields.move_up') }}"><x-admin.icon name="chevron" class="size-4 -rotate-90"/></button>
                <button type="button" class="icon-btn size-8" wire:click="moveItem('{{ $f['name'] }}', {{ $i }}, 1)" @disabled($i === count($rows) - 1) aria-label="{{ __('admin.fields.move_down') }}"><x-admin.icon name="chevron" class="size-4 rotate-90"/></button>
                <button type="button" class="icon-btn size-8 text-bad" wire:click="removeItem('{{ $f['name'] }}', {{ $i }})" aria-label="{{ __('admin.actions.remove_row') }}"><x-admin.icon name="trash" class="size-4"/></button>
              </div>
            </div>
            @foreach ($f['fields'] as $sub)
              @include('livewire.admin.pages.field', ['f' => $sub, 'path' => $path.'.'.$i.'.'.$sub['name']])
            @endforeach
          </div>
        @endforeach
      </div>
    </div>
    @break
@endswitch
