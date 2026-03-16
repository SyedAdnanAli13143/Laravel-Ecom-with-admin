@extends('layouts.app')

@section('title', $page->title . ' - ' . $settings->get('site_name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-serif font-bold text-primary text-center mb-8">{{ $page->title }}</h1>
    <div class="prose prose-lg max-w-none text-muted">
        {!! $page->content !!}
    </div>
</div>
@endsection
