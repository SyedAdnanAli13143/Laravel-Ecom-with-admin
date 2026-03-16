@extends('layouts.app')

@section('title', 'Shopping Cart - ' . $settings->get('site_name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-primary mb-8">Shopping Cart</h1>

    @if(count($cartItems) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Cart Items --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-left text-xs font-medium text-muted uppercase tracking-wider px-6 py-3">Product</th>
                                <th class="text-center text-xs font-medium text-muted uppercase tracking-wider px-4 py-3">Quantity</th>
                                <th class="text-right text-xs font-medium text-muted uppercase tracking-wider px-6 py-3">Total</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($cartItems as $key => $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-16 h-20 bg-light rounded overflow-hidden flex-shrink-0">
                                                @if($item['image'])
                                                    <img src="{{ asset('uploads/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <p class="text-sm font-medium text-primary">{{ $item['name'] }}</p>
                                                @if($item['variant_info'])
                                                    <p class="text-xs text-muted mt-1">{{ $item['variant_info'] }}</p>
                                                @endif
                                                <p class="text-sm text-secondary mt-1">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($item['price']) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center justify-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="key" value="{{ $key }}">
                                            <div class="flex items-center border border-gray-300 rounded">
                                                <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" class="px-2 py-1 text-gray-500 hover:text-primary">-</button>
                                                <span class="px-3 py-1 text-sm border-x border-gray-300">{{ $item['quantity'] }}</span>
                                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-2 py-1 text-gray-500 hover:text-primary">+</button>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium">
                                        {{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($item['price'] * $item['quantity']) }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <form action="{{ route('cart.remove', $key) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Order Summary --}}
            <div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-semibold text-lg mb-4">Order Summary</h3>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-muted">Subtotal</span>
                            <span class="font-medium">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($cart->subtotal()) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted">Shipping</span>
                            <span class="font-medium">
                                @if($cart->getShippingCost() == 0)
                                    <span class="text-green-600">FREE</span>
                                @else
                                    {{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($cart->getShippingCost()) }}
                                @endif
                            </span>
                        </div>
                        @if($cart->getDiscount() > 0)
                            <div class="flex justify-between text-green-600">
                                <span>Discount</span>
                                <span>-{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($cart->getDiscount()) }}</span>
                            </div>
                        @endif
                        <hr>
                        <div class="flex justify-between text-base font-bold">
                            <span>Total</span>
                            <span>{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($cart->total()) }}</span>
                        </div>
                    </div>

                    {{-- Coupon --}}
                    @if(!session('coupon'))
                        <form action="{{ route('cart.applyCoupon') }}" method="POST" class="mt-4">
                            @csrf
                            <div class="flex gap-2">
                                <input type="text" name="code" placeholder="Coupon code" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-secondary">
                                <button type="submit" class="bg-light text-primary px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">Apply</button>
                            </div>
                            @if(session('coupon_error'))
                                <p class="text-red-500 text-xs mt-1">{{ session('coupon_error') }}</p>
                            @endif
                        </form>
                    @else
                        <div class="mt-4 flex items-center justify-between bg-green-50 p-3 rounded-lg">
                            <span class="text-sm text-green-700">Coupon: <strong>{{ session('coupon.code') }}</strong></span>
                            <form action="{{ route('cart.removeCoupon') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 text-sm hover:underline">Remove</button>
                            </form>
                        </div>
                    @endif

                    <a href="{{ route('checkout') }}" class="block w-full bg-primary text-white text-center py-3 rounded-lg font-medium hover:bg-gray-800 transition mt-6">PROCEED TO CHECKOUT</a>
                    <a href="{{ route('shop') }}" class="block text-center text-sm text-muted hover:text-secondary mt-3">Continue Shopping</a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20">
            <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <h2 class="text-xl font-medium text-primary mb-2">Your cart is empty</h2>
            <p class="text-muted mb-6">Looks like you haven't added anything yet.</p>
            <a href="{{ route('shop') }}" class="inline-block bg-primary text-white px-8 py-3 rounded-lg font-medium hover:bg-gray-800 transition">SHOP NOW</a>
        </div>
    @endif
</div>
@endsection
