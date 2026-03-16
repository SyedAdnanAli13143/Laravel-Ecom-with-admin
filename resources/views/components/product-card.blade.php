@props(['product'])

<div class="group">
    <a href="{{ route('product.show', $product->slug) }}" class="block">
        <div class="relative overflow-hidden bg-light rounded-lg aspect-[3/4]">
            @if($product->primaryImage)
                <img src="{{ asset('uploads/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            @endif

            {{-- Badges --}}
            <div class="absolute top-3 left-3 flex flex-col gap-1">
                @if($product->is_new_arrival)
                    <span class="bg-primary text-white text-xs px-2 py-1 font-medium">NEW</span>
                @endif
                @if($product->sale_price)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 font-medium">SALE</span>
                @endif
            </div>

            {{-- Quick Add --}}
            <div class="absolute bottom-0 left-0 right-0 p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <button onclick="event.preventDefault(); addToCart({{ $product->id }})" class="w-full bg-primary/90 text-white text-sm py-2.5 rounded hover:bg-primary transition font-medium">
                    Add to Cart
                </button>
            </div>
        </div>
    </a>

    <div class="mt-3 text-center">
        <a href="{{ route('product.show', $product->slug) }}" class="text-sm font-medium text-primary hover:text-secondary transition line-clamp-1">{{ $product->name }}</a>
        <div class="mt-1">
            @if($product->sale_price)
                <span class="text-sm font-semibold text-red-500">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($product->sale_price) }}</span>
                <span class="text-xs text-gray-400 line-through ml-1">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($product->price) }}</span>
            @else
                <span class="text-sm font-semibold text-primary">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($product->price) }}</span>
            @endif
        </div>
    </div>
</div>
