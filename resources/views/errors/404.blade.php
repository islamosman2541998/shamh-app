@php
    if ((str_starts_with(request()->path(), 'en/') || request()->path() === 'en') && \App\Support\Locale::englishEnabled()) {
        app()->setLocale('en');
    }
    $pageTitle = __('site.404.title');
@endphp
@extends('site.layouts.app')

@section('content')
<section class="e404">
  <div>
    <b>404</b>
    <h1>{{ __('site.404.title') }}</h1>
    <p>{{ __('site.404.text') }}</p>
    <a class="btn btn-primary" href="{{ lroute('site.home') }}">{{ __('site.404.home') }}</a>
  </div>
</section>
@endsection
