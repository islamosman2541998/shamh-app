@props(['tone' => 'neutral'])
@php($tones = ['neutral' => 'bg-surface-2 text-muted border border-line', 'brand' => 'bg-brand-soft text-ink', 'ok' => 'bg-ok-soft text-ok', 'bad' => 'bg-bad-soft text-bad', 'warn' => 'bg-warn-soft text-warn', 'info' => 'bg-info-soft text-info'])
<span {{ $attributes->merge(['class' => 'chip '.($tones[$tone] ?? $tones['neutral'])]) }}>{{ $slot }}</span>
