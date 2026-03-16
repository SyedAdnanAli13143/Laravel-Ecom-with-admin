@extends('layouts.app')

@section('title', 'Shop - ' . $settings->get('site_name', 'Anabiya Collections'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-muted mb-6">
        <a href="{{ route('home') }}" class="hover:text-secondary">Home</a>
        <span class="mx-2">/</span>
        <span class="text-primary">Shop</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Sidebar Filters --}}
        <aside class="lg:w-64 flex-shrink-0" x-data="{ filtersOpen: false }">
            <button @click="filtersOpen = !filtersOpen" class="lg:hidden w-full flex items-center justify-between bg-light px-4 py-3 rounded-lg mb-4">
                <span class="font-medium">Filters</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div :class="filtersOpen ? 'block' : 'hidden lg:block'">
                {{-- Categories --}}
                <div class="mb-6">
                    <h3 class="font-semibold text-sm uppercase tracking-wider mb-3">Categories</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('shop') }}" class="text-sm {{ !request('category') ? 'text-secondary font-medium' : 'text-muted hover:text-primary' }}">All Products</a></li>
                        @foreach($categories as $cat)
                            <li><a href="{{ route('shop', ['category' => $cat->slug]) }}" class="text-sm {{ request('category') == $cat->slug ? 'text-secondary font-medium' : 'text-muted hover:text-primary' }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Price Range --}}
                <div class="mb-6">
                    <h3 class="font-semibold text-sm uppercase tracking-wider mb-3">Price Range</h3>
                    <form action="{{ route('shop') }}" method="GET" class="space-y-2">
                        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                        @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                            <span class="text-muted">-</span>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm">
                        </div>
                        <button type="submit" class="w-full bg-primary text-white text-sm py-2 rounded hover:bg-gray-800 transition">Apply</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Products Grid --}}
        <div class="flex-1">
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-muted">Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</p>
                <select onchange="window.location.href=this.value" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-secondary">
                    <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'newest'])) }}" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'name_asc'])) }}" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
                </select>
            </div>

            @if($products->count())
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 lg:gap-6">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-8">{{ $products->withQueryString()->links() }}</div>
            @else
                <div class="text-center py-20">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <p class="text-muted">No products found.</p>
                    <a href="{{ route('shop') }}" class="inline-block mt-4 text-secondary hover:underline">View all products</a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
