@extends('layouts.app')

@section('title', 'Order Confirmed - ' . $settings->get('site_name'))

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="bg-green-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>

    <h1 class="text-3xl font-serif font-bold text-primary mb-3">Thank You!</h1>
    <p class="text-muted mb-8">Your order has been placed successfully.</p>

    <div class="bg-white rounded-xl shadow-sm p-6 text-left mb-8">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-muted">Order Number</p>
                <p class="font-bold text-lg text-secondary">{{ $order->order_number }}</p>
            </div>
            <div>
                <p class="text-muted">Order Date</p>
                <p class="font-medium">{{ $order->created_at->format('d M, Y') }}</p>
            </div>
            <div>
                <p class="text-muted">Payment Method</p>
                <p class="font-medium">Cash on Delivery</p>
            </div>
            <div>
                <p class="text-muted">Total Amount</p>
                <p class="font-bold text-lg">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($order->total) }}</p>
            </div>
        </div>

        <hr class="my-4">

        <h3 class="font-semibold mb-3">Order Items</h3>
        @foreach($order->items as $item)
            <div class="flex justify-between text-sm py-2 border-b border-gray-50">
                <div>
                    <span>{{ $item->product_name }}</span>
                    @if($item->variant_info)<span class="text-muted"> ({{ $item->variant_info }})</span>@endif
                    <span class="text-muted"> x{{ $item->quantity }}</span>
                </div>
                <span class="font-medium">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($item->total_price) }}</span>
            </div>
        @endforeach

        <div class="mt-4 space-y-1 text-sm">
            <div class="flex justify-between"><span class="text-muted">Subtotal</span><span>{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($order->subtotal) }}</span></div>
            <div class="flex justify-between"><span class="text-muted">Shipping</span><span>{{ $order->shipping_cost == 0 ? 'FREE' : $settings->get('currency_symbol', 'Rs.') . ' ' . number_format($order->shipping_cost) }}</span></div>
            @if($order->discount > 0)
                <div class="flex justify-between text-green-600"><span>Discount</span><span>-{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($order->discount) }}</span></div>
            @endif
            <div class="flex justify-between font-bold text-base pt-2 border-t"><span>Total</span><span>{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($order->total) }}</span></div>
        </div>
    </div>

    <p class="text-sm text-muted mb-6">A confirmation email has been sent to <strong>{{ $order->customer_email }}</strong></p>

    <div class="flex items-center justify-center gap-4">
        <a href="{{ route('track.order') }}" class="border-2 border-primary text-primary px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-primary hover:text-white transition">TRACK ORDER</a>
        <a href="{{ route('shop') }}" class="bg-primary text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-800 transition">CONTINUE SHOPPING</a>
    </div>
</div>
@endsection
