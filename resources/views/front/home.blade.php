@extends('layouts.app')

@section('title', $settings->get('site_name', 'Anabiya Collections') . ' - Premium Pakistani Fashion')

@section('content')
    {{-- Hero Slider --}}
    @if($sliders->count())
    <section x-data="{ current: 0, total: {{ $sliders->count() }} }" x-init="setInterval(() => current = (current + 1) % total, 5000)" class="relative overflow-hidden">
        <div class="relative" style="height: 70vh; min-height: 400px;">
            @foreach($sliders as $index => $slider)
                <div x-show="current === {{ $index }}" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0">
                    <img src="{{ asset('uploads/' . $slider->image) }}" alt="{{ $slider->title }}" class="w-full h-full object-cover">
                    @if($slider->title || $slider->subtitle)
                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                        <div class="text-center text-white px-4">
                            @if($slider->title)<h2 class="text-3xl lg:text-5xl font-serif font-bold mb-3">{{ $slider->title }}</h2>@endif
                            @if($slider->subtitle)<p class="text-lg lg:text-xl mb-6 font-light">{{ $slider->subtitle }}</p>@endif
                            @if($slider->link)<a href="{{ $slider->link }}" class="inline-block bg-secondary text-white px-8 py-3 text-sm font-medium hover:bg-accent transition">SHOP NOW</a>@endif
                        </div>
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
        {{-- Slider Controls --}}
        <button @click="current = (current - 1 + total) % total" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 text-primary w-10 h-10 rounded-full flex items-center justify-center hover:bg-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button @click="current = (current + 1) % total" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 text-primary w-10 h-10 rounded-full flex items-center justify-center hover:bg-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        {{-- Dots --}}
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
            @foreach($sliders as $index => $slider)
                <button @click="current = {{ $index }}" :class="current === {{ $index }} ? 'bg-secondary w-8' : 'bg-white/60 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Categories --}}
    @if($featuredCategories->count())
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl lg:text-3xl font-serif font-bold text-center mb-8">Shop by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
                @foreach($featuredCategories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="group relative overflow-hidden rounded-lg aspect-[3/4]">
                        @if($category->image)
                            <img src="{{ asset('uploads/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-light flex items-center justify-center">
                                <span class="text-gray-400 font-serif text-lg">{{ $category->name }}</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end">
                            <div class="p-4 w-full">
                                <h3 class="text-white font-serif font-semibold text-lg">{{ $category->name }}</h3>
                                <span class="text-white/80 text-sm">{{ $category->products_count ?? $category->products->count() }} Products</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- New Arrivals --}}
    @if($newArrivals->count())
    <section class="py-12 lg:py-16 bg-light">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-8">
                <h2 class="text-2xl lg:text-3xl font-serif font-bold">New Arrivals</h2>
                <p class="text-muted mt-2">Discover our latest collection</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
                @foreach($newArrivals as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('shop', ['sort' => 'newest']) }}" class="inline-block border-2 border-primary text-primary px-8 py-3 text-sm font-medium hover:bg-primary hover:text-white transition">VIEW ALL</a>
            </div>
        </div>
    </section>
    @endif

    {{-- Best Sellers Banner --}}
    <section class="py-12 lg:py-16 bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-5xl font-serif font-bold mb-4">Best <span class="text-secondary italic">Sellers</span></h2>
            <p class="text-gray-400 mb-8 max-w-lg mx-auto">Our most loved pieces, chosen by our customers</p>
            <a href="{{ route('shop', ['sort' => 'bestsellers']) }}" class="inline-block bg-secondary text-white px-8 py-3 text-sm font-medium hover:bg-accent transition">SHOP NOW</a>
        </div>
    </section>

    {{-- Best Sellers Products --}}
    @if($bestSellers->count())
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
                @foreach($bestSellers as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Featured Collection --}}
    @if($featuredProducts->count())
    <section class="py-12 lg:py-16 bg-light">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl lg:text-3xl font-serif font-bold text-center mb-8">Featured Collection</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                @foreach($featuredProducts as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Newsletter --}}
    <section class="py-12 lg:py-16 bg-primary text-white">
        <div class="max-w-2xl mx-auto px-4 text-center">
            <h2 class="text-2xl lg:text-3xl font-serif font-bold mb-3">Stay Updated</h2>
            <p class="text-gray-400 mb-6">Subscribe to get special offers, free giveaways, and new arrivals.</p>
            <form action="{{ route('subscriber.store') }}" method="POST" class="flex max-w-md mx-auto">
                @csrf
                <input type="email" name="email" placeholder="Enter your email" required class="flex-1 px-4 py-3 rounded-l-lg bg-white text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-secondary border border-gray-300">
                <button type="submit" class="bg-secondary text-white px-6 py-3 rounded-r-lg text-sm font-medium hover:bg-accent transition whitespace-nowrap">SUBSCRIBE</button>
            </form>
        </div>
    </section>
@endsection

