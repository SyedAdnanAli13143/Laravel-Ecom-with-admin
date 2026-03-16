@extends('layouts.app')

@section('title', 'Search: ' . $query . ' - ' . $settings->get('site_name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-serif font-bold text-primary">Search Results</h1>
        <p class="text-muted mt-1">{{ $products->total() }} results for "<strong>{{ $query }}</strong>"</p>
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
            <p class="text-muted mb-4">No products found matching your search.</p>
            <a href="{{ route('shop') }}" class="inline-block bg-primary text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-800 transition">Browse All Products</a>
        </div>
    @endif
</div>

@endsection
