@php($tones = ['new' => 'info', 'contacted' => 'warn', 'booked' => 'ok', 'cancelled' => 'neutral'])
<x-admin.badge :tone="$tones[$status] ?? 'neutral'">{{ __('admin.requests.status.'.$status) }}</x-admin.badge>
