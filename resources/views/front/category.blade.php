@extends('layouts.app')

@section('title', $category->name . ' - ' . $settings->get('site_name', 'Anabiya Collections'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <nav class="text-sm text-muted mb-6">
        <a href="{{ route('home') }}" class="hover:text-secondary">Home</a>
        <span class="mx-2">/</span>
        @if($category->parent)
            <a href="{{ route('category.show', $category->parent->slug) }}" class="hover:text-secondary">{{ $category->parent->name }}</a>
            <span class="mx-2">/</span>
        @endif
        <span class="text-primary">{{ $category->name }}</span>
    </nav>

    {{-- Category Header --}}
    <div class="text-center mb-8">
        <h1 class="text-3xl font-serif font-bold text-primary">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-muted mt-2 max-w-2xl mx-auto">{{ $category->description }}</p>
        @endif
    </div>

    {{-- Subcategories --}}
    @if($category->children->count())
        <div class="flex flex-wrap justify-center gap-3 mb-8">
            @foreach($category->children as $child)
                <a href="{{ route('category.show', $child->slug) }}" class="px-4 py-2 border border-gray-300 rounded-full text-sm hover:border-secondary hover:text-secondary transition">{{ $child->name }}</a>
            @endforeach
        </div>
    @endif

    {{-- Sort --}}
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-muted">{{ $products->total() }} products</p>
        <select onchange="window.location.href=this.value" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-secondary">
            <option value="{{ route('category.show', ['slug' => $category->slug, 'sort' => 'newest']) }}" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest First</option>
            <option value="{{ route('category.show', ['slug' => $category->slug, 'sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
            <option value="{{ route('category.show', ['slug' => $category->slug, 'sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
        </select>
    </div>

    @if($products->count())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
            @foreach($products as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="mt-8">{{ $products->withQueryString()->links() }}</div>
    @else
        <div class="text-center py-20">
            <p class="text-muted">No products found in this category.</p>
        </div>
    @endif
</div>

@endsection
