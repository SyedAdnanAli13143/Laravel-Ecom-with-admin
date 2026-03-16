@extends('layouts.app')

@section('title', $product->meta_title ?: $product->name . ' - ' . $settings->get('site_name'))
@section('meta_description', $product->meta_description ?: $product->short_description)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-muted mb-6">
        <a href="{{ route('home') }}" class="hover:text-secondary">Home</a>
        <span class="mx-2">/</span>
        @if($product->category)
            <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-secondary">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
        @endif
        <span class="text-primary">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12" x-data="productPage()">
        {{-- Image Gallery --}}
        <div>
            <div class="relative overflow-hidden rounded-lg bg-light aspect-[3/4] mb-4">
                @if($product->images->count())
                    <img :src="currentImage" alt="{{ $product->name }}" class="w-full h-full object-cover object-center" id="mainImage">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>
            @if($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-2">
                    @foreach($product->images as $image)
                        <button @click="currentImage = '{{ asset('uploads/' . $image->image_path) }}'" class="aspect-square rounded-lg overflow-hidden border-2 transition" :class="currentImage === '{{ asset('uploads/' . $image->image_path) }}' ? 'border-secondary' : 'border-transparent hover:border-gray-300'">
                            <img src="{{ asset('uploads/' . $image->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div>
            <h1 class="text-2xl lg:text-3xl font-serif font-bold text-primary mb-2">{{ $product->name }}</h1>

            @if($product->sku)
                <p class="text-sm text-muted mb-3">SKU: {{ $product->sku }}</p>
            @endif

            {{-- Price --}}
            <div class="mb-6">
                @if($product->sale_price)
                    <span class="text-2xl font-bold text-red-500">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($product->sale_price) }}</span>
                    <span class="text-lg text-gray-400 line-through ml-2">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($product->price) }}</span>
                    <span class="ml-2 bg-red-100 text-red-600 text-sm px-2 py-0.5 rounded">{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% OFF</span>
                @else
                    <span class="text-2xl font-bold text-primary">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($product->price) }}</span>
                @endif
            </div>

            @if($product->short_description)
                <p class="text-muted text-sm leading-relaxed mb-6">{{ $product->short_description }}</p>
            @endif

            {{-- Variants --}}
            @if($product->variants->where('color', '!=', null)->unique('color')->count())
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Color</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->variants->where('color', '!=', null)->unique('color') as $variant)
                            <button @click="selectedColor = '{{ $variant->color }}'; updateVariant()" :class="selectedColor === '{{ $variant->color }}' ? 'ring-2 ring-secondary ring-offset-2' : ''" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:border-secondary transition" title="{{ $variant->color }}">
                                @if($variant->color_code)
                                    <span class="inline-block w-4 h-4 rounded-full mr-1 align-middle" style="background-color: {{ $variant->color_code }}"></span>
                                @endif
                                {{ $variant->color }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($product->variants->where('size', '!=', null)->unique('size')->count())
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Size</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->variants->where('size', '!=', null)->unique('size') as $variant)
                            <button @click="selectedSize = '{{ $variant->size }}'; updateVariant()" :class="selectedSize === '{{ $variant->size }}' ? 'bg-primary text-white' : 'hover:border-secondary'" class="px-4 py-2 border border-gray-300 rounded-lg text-sm transition">
                                {{ $variant->size }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Quantity & Add to Cart --}}
            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center border border-gray-300 rounded-lg">
                    <button @click="quantity = Math.max(1, quantity - 1)" class="px-3 py-2.5 text-gray-500 hover:text-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </button>
                    <input type="number" x-model="quantity" min="1" class="w-12 text-center border-x border-gray-300 py-2.5 text-sm focus:outline-none">
                    <button @click="quantity++" class="px-3 py-2.5 text-gray-500 hover:text-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>
                <button @click="addProductToCart()" class="flex-1 bg-primary text-white py-3 rounded-lg font-medium hover:bg-gray-800 transition text-sm">
                    ADD TO CART
                </button>
            </div>

            {{-- Stock Status --}}
            @if($product->stock_quantity > 0)
                <p class="text-sm text-green-600 mb-6">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    In Stock
                </p>
            @else
                <p class="text-sm text-red-500 mb-6">Out of Stock</p>
            @endif

            {{-- Tabs --}}
            <div x-data="{ tab: 'description' }" class="border-t border-gray-200 pt-6">
                <div class="flex space-x-6 border-b border-gray-200">
                    <button @click="tab = 'description'" :class="tab === 'description' ? 'border-secondary text-secondary' : 'border-transparent text-muted hover:text-primary'" class="pb-3 text-sm font-medium border-b-2 transition">Description</button>
                    <button @click="tab = 'reviews'" :class="tab === 'reviews' ? 'border-secondary text-secondary' : 'border-transparent text-muted hover:text-primary'" class="pb-3 text-sm font-medium border-b-2 transition">Reviews ({{ $product->reviews->count() }})</button>
                </div>
                <div class="py-4">
                    <div x-show="tab === 'description'" class="prose prose-sm max-w-none text-muted">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                    <div x-show="tab === 'reviews'">
                        {{-- Reviews List --}}
                        @forelse($product->reviews as $review)
                            <div class="border-b border-gray-100 py-4 {{ !$loop->first ? '' : '' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <span class="font-medium text-sm">{{ $review->customer_name }}</span>
                                        <div class="flex items-center mt-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <span class="text-xs text-muted">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                @if($review->comment)<p class="text-sm text-muted">{{ $review->comment }}</p>@endif
                            </div>
                        @empty
                            <p class="text-sm text-muted py-4">No reviews yet.</p>
                        @endforelse

                        {{-- Review Form --}}
                        <form action="{{ route('review.store', $product->id) }}" method="POST" class="mt-6 border-t border-gray-200 pt-6">
                            @csrf
                            <h4 class="font-medium text-sm mb-4">Write a Review</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <input type="text" name="customer_name" placeholder="Your Name" required class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                                <input type="email" name="customer_email" placeholder="Your Email" required class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm mb-2">Rating</label>
                                <select name="rating" required class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                                    <option value="5">5 Stars</option>
                                    <option value="4">4 Stars</option>
                                    <option value="3">3 Stars</option>
                                    <option value="2">2 Stars</option>
                                    <option value="1">1 Star</option>
                                </select>
                            </div>
                            <textarea name="comment" rows="3" placeholder="Your review..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary mb-4"></textarea>
                            <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-800 transition">Submit Review</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->count())
    <section class="mt-16 border-t border-gray-200 pt-12">
        <h2 class="text-2xl font-serif font-bold text-center mb-8">You May Also Like</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
            @foreach($relatedProducts as $relProduct)
                @include('components.product-card', ['product' => $relProduct])
            @endforeach
        </div>
    </section>
    @endif
</div>

@push('scripts')
<script>
function productPage() {
    return {
        quantity: 1,
        selectedColor: '',
        selectedSize: '',
        selectedVariantId: null,
        currentImage: '{{ $product->images->first() ? asset("uploads/" . $product->images->first()->image_path) : "" }}',
        variants: @json($product->variants),

        updateVariant() {
            const variant = this.variants.find(v =>
                (!this.selectedColor || v.color === this.selectedColor) &&
                (!this.selectedSize || v.size === this.selectedSize)
            );
            if (variant) this.selectedVariantId = variant.id;
        },

        addProductToCart() {
            window.addToCart({{ $product->id }}, this.quantity, this.selectedVariantId);
        }
    }
}
</script>
@endpush
@endsection
