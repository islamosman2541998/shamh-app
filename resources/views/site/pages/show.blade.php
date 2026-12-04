@extends('site.layouts.app')

@section('content')
@foreach ($page->visibleSections() as $section)
@includeIf('site.sections.'.$pageKey.'.'.$section->key, ['section' => $section, 'page' => $page])
@endforeach
@endsection
