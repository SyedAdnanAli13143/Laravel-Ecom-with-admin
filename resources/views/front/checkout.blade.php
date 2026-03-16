@extends('layouts.app')

@section('title', 'Checkout - ' . $settings->get('site_name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-primary mb-8">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Shipping Info --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="font-semibold text-lg mb-4">Shipping Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                            @error('customer_name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                            @error('customer_email')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Phone Number <span class="text-red-500">*</span></label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                            @error('customer_phone')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">City <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                            @error('city')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1">Shipping Address <span class="text-red-500">*</span></label>
                            <textarea name="shipping_address" rows="2" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">State/Province</label>
                            <input type="text" name="state" value="{{ old('state') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Zip Code</label>
                            <input type="text" name="zip_code" value="{{ old('zip_code') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1">Order Notes</label>
                            <textarea name="notes" rows="2" placeholder="Any special instructions..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="bg-white rounded-xl shadow-sm p-6 mt-6">
                    <h3 class="font-semibold text-lg mb-4">Payment Method</h3>
                    <div class="flex items-center p-4 border-2 border-secondary rounded-lg bg-secondary/5">
                        <input type="radio" name="payment_method" value="cod" checked class="mr-3">
                        <div>
                            <p class="font-medium text-sm">Cash on Delivery (COD)</p>
                            <p class="text-xs text-muted">Pay when you receive your order</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div>
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h3 class="font-semibold text-lg mb-4">Your Order</h3>

                    <div class="space-y-3 mb-4">
                        @foreach($cart->getCart() as $item)
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center flex-1 min-w-0">
                                    <span class="truncate">{{ $item['name'] }}</span>
                                    <span class="text-muted mx-1">x{{ $item['quantity'] }}</span>
                                </div>
                                <span class="font-medium ml-2">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($item['price'] * $item['quantity']) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-4">

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-muted">Subtotal</span><span>{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($cart->subtotal()) }}</span></div>
                        <div class="flex justify-between"><span class="text-muted">Shipping</span><span>{{ $cart->getShippingCost() == 0 ? 'FREE' : $settings->get('currency_symbol', 'Rs.') . ' ' . number_format($cart->getShippingCost()) }}</span></div>
                        @if($cart->getDiscount() > 0)
                            <div class="flex justify-between text-green-600"><span>Discount</span><span>-{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($cart->getDiscount()) }}</span></div>
                        @endif
                    </div>

                    <hr class="my-4">

                    <div class="flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span>{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($cart->total()) }}</span>
                    </div>

                    <button type="submit" class="w-full bg-secondary text-white py-3.5 rounded-lg font-medium hover:bg-accent transition mt-6 text-sm">PLACE ORDER</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
