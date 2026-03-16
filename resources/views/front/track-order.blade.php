@extends('layouts.app')

@section('title', 'Track Order - ' . $settings->get('site_name'))

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <h1 class="text-2xl lg:text-3xl font-serif font-bold text-primary text-center mb-8">Track Your Order</h1>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('track.order.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Order Number</label>
                <input type="text" name="order_number" value="{{ old('order_number') }}" placeholder="e.g. AC-20260312-XXXXX" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                @error('order_number')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email Address</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                @error('customer_email')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-gray-800 transition">TRACK ORDER</button>
        </form>

        @if(session('track_error'))
            <div class="mt-4 p-4 bg-red-50 text-red-600 rounded-lg text-sm">{{ session('track_error') }}</div>
        @endif
    </div>

    @if(isset($order))
        <div class="mt-8 bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <p class="text-sm text-muted">Order Number</p>
                    <p class="font-bold text-lg">{{ $order->order_number }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-medium
                    {{ $order->status == 'delivered' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $order->status == 'shipped' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $order->status == 'processing' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $order->status == 'confirmed' ? 'bg-indigo-100 text-indigo-700' : '' }}
                    {{ $order->status == 'pending' ? 'bg-gray-100 text-gray-700' : '' }}
                    {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                ">{{ ucfirst($order->status) }}</span>
            </div>

            {{-- Progress Tracker --}}
            @if($order->status != 'cancelled')
                @php
                    $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                    $currentStep = array_search($order->status, $steps);
                @endphp
                <div class="flex items-center justify-between mb-8">
                    @foreach($steps as $index => $step)
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $index <= $currentStep ? 'bg-secondary text-white' : 'bg-gray-200 text-gray-500' }}">
                                @if($index < $currentStep)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            <span class="text-xs mt-1 {{ $index <= $currentStep ? 'text-secondary font-medium' : 'text-muted' }}">{{ ucfirst($step) }}</span>
                        </div>
                        @if(!$loop->last)
                            <div class="flex-1 h-0.5 -mt-4 {{ $index < $currentStep ? 'bg-secondary' : 'bg-gray-200' }}"></div>
                        @endif
                    @endforeach
                </div>
            @endif

            {{-- Order Details --}}
            <h3 class="font-semibold mb-3">Order Items</h3>
            @foreach($order->items as $item)
                <div class="flex justify-between text-sm py-2 border-b border-gray-50">
                    <span>{{ $item->product_name }} @if($item->variant_info)({{ $item->variant_info }})@endif x{{ $item->quantity }}</span>
                    <span class="font-medium">{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($item->total_price) }}</span>
                </div>
            @endforeach
            <div class="flex justify-between font-bold mt-3 pt-2 border-t">
                <span>Total</span>
                <span>{{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format($order->total) }}</span>
            </div>
        </div>
    @endif
</div>
@endsection
