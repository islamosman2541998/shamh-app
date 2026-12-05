@props(['upload', 'label', 'hint' => null, 'aspect' => 'aspect-[3/1]'])
@php($logo = str_contains($upload, 'logo') || str_contains($upload, 'favicon'))
@php($key = \App\Livewire\Admin\Settings\Index::IMAGES[$upload])
<x-admin.image-upload :model="'files.'.$upload" :current="settings($key)" :label="$label" :hint="$hint" :remove="'removeImage(\''.$upload.'\')'" :aspect="$aspect" :dark="$upload === 'design_logo_light'" :contain="$logo" />
