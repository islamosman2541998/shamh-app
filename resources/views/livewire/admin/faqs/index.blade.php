<div>
  <x-admin.page-header :title="__('admin.nav.faqs')" :subtitle="__('admin.faqs.subtitle')">
    <x-slot:actions><button type="button" wire:click="create" class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.faqs.add') }}</button></x-slot:actions>
  </x-admin.page-header>

  <div class="flex gap-2 mb-4" role="tablist">
    @foreach (\App\Models\Faq::PLACEMENTS as $pl)
      <button type="button" role="tab" wire:click="$set('placement', '{{ $pl }}')" aria-selected="{{ $placement === $pl ? 'true' : 'false' }}"
              @class(['rounded-full px-4 min-h-10 text-sm font-bold border transition', 'bg-brand text-white border-brand dark:text-[#1C1814]' => $placement === $pl, 'bg-surface border-line text-muted hover:text-ink' => $placement !== $pl])>{{ __('admin.faqs.placement.'.$pl) }}</button>
    @endforeach
  </div>

  @if ($faqs->isEmpty())
    <x-admin.empty icon="help" :title="__('admin.faqs.empty_title')" :text="__('admin.faqs.empty_text')"><button type="button" wire:click="create" class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.faqs.add') }}</button></x-admin.empty>
  @else
    <ul class="space-y-2" wire:sort="sortItem">
      @foreach ($faqs as $faq)
        <li wire:key="faq-{{ $faq->id }}" wire:sort:item="{{ $faq->id }}" class="card flex items-start gap-3 p-4">
          <span class="max-md:hidden mt-1 text-muted cursor-grab" title="{{ __('admin.actions.drag') }}"><x-admin.icon name="grip" class="size-4"/></span>
          <div class="flex-1 min-w-0">
            <p class="font-bold">{{ $faq->getTranslation('question', 'ar') }}</p>
            <p class="text-sm text-muted line-clamp-2 mt-0.5">{{ $faq->getTranslation('answer', 'ar') }}</p>
            @unless ($faq->getTranslation('question', 'en', false))<x-admin.badge tone="warn" class="mt-2">{{ __('admin.form.missing_en') }}</x-admin.badge>@endunless
          </div>
          <div class="flex items-center gap-1 shrink-0">
            <x-admin.toggle :on="$faq->is_active" size="sm" :label="__('admin.faqs.f.is_active')" wire:click="toggle({{ $faq->id }}, 'is_active')"/>
            <button type="button" wire:click="edit({{ $faq->id }})" class="icon-btn size-9" aria-label="{{ __('admin.actions.edit') }}"><x-admin.icon name="edit" class="size-[18px]"/></button>
            <button type="button" class="icon-btn size-9 text-bad" aria-label="{{ __('admin.actions.delete') }}" @click="$store.confirm.ask({ title: @js(__('admin.faqs.delete_title')), body: @js(__('admin.faqs.delete_body')), confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $faq->id }}))"><x-admin.icon name="trash" class="size-[18px]"/></button>
          </div>
        </li>
      @endforeach
    </ul>
  @endif

  <x-admin.modal wire:model="showForm" :title="$editingId ? __('admin.faqs.edit') : __('admin.faqs.add')">
    <form wire:submit="save" id="faq-form" class="space-y-4">
      <x-admin.trans-input name="form.question" :label="__('admin.faqs.f.question')" maxlength="200" />
      <x-admin.trans-input name="form.answer" :label="__('admin.faqs.f.answer')" textarea rows="5" maxlength="2000" />
      <x-admin.select name="form.placement" :label="__('admin.faqs.f.placement')" :options="collect(\App\Models\Faq::PLACEMENTS)->mapWithKeys(fn ($p) => [$p => __('admin.faqs.placement.'.$p)])->all()" />
      <div class="flex items-center justify-between"><span class="text-sm font-bold">{{ __('admin.faqs.f.is_active') }}</span><x-admin.toggle :on="$form['is_active']" :label="__('admin.faqs.f.is_active')" wire:click="$toggle('form.is_active')"/></div>
    </form>
    <x-slot:footer>
      <button type="button" class="btn btn-outline" @click="open = false">{{ __('admin.actions.cancel') }}</button>
      <button type="submit" form="faq-form" class="btn btn-primary">{{ __('admin.actions.save') }}</button>
    </x-slot:footer>
  </x-admin.modal>
</div>
