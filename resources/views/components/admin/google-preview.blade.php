{{-- Live preview of a Google result. Bind Alpine values: title, desc, url. --}}
@props(['url'])
<div class="rounded-2xl border border-line bg-surface-2 p-4" dir="auto">
  <p class="text-xs text-muted mb-2">{{ __('admin.seo.google_preview') }}</p>
  <div class="rounded-xl bg-white p-4 text-start" dir="ltr" style="font-family:Arial,sans-serif">
    <p class="text-[12px] text-[#4d5156] truncate">{{ $url }}</p>
    <p class="text-[18px] leading-6 text-[#1a0dab] truncate mt-0.5" dir="auto" x-text="title || @js(__('admin.seo.no_title'))"></p>
    <p class="text-[13px] leading-5 text-[#4d5156] mt-1 line-clamp-2" dir="auto" x-text="desc || @js(__('admin.seo.no_desc'))"></p>
  </div>
</div>
