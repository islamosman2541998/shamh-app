@php
    $c = fn ($k, $d) => preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) settings('design.'.$k)) ? settings('design.'.$k) : $d;
    $fonts = ['tajawal' => 'Tajawal', 'cairo' => 'Cairo', 'almarai' => 'Almarai', 'ibm-plex-sans-arabic' => 'IBM Plex Sans Arabic'];
    $font = $fonts[settings('design.font', 'tajawal')] ?? 'Tajawal';
@endphp
<style>:root{--taupe:{{ $c('color_taupe', '#7B6B57') }};--taupe-d:{{ $c('color_taupe_dark', '#5E5042') }};--deep:{{ $c('color_deep', '#3B3128') }};--cream:{{ $c('color_cream', '#F7F2EC') }};--sand:{{ $c('color_sand', '#EFE6DB') }};--gold:{{ $c('color_gold', '#B89C78') }};--ink:{{ $c('color_ink', '#2F271F') }};--font:'{{ $font }}'}</style>
