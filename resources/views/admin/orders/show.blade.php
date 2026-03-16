@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number)

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Order {{ $order->order_number }}</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to Orders</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            {{-- Order Details --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Order Details</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Order Number</dt>
                        <dd class="font-medium text-gray-800">{{ $order->order_number }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Date</dt>
                        <dd class="text-gray-800">{{ $order->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Status</dt>
                        <dd>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'confirmed' => 'bg-blue-100 text-blue-700',
                                    'processing' => 'bg-indigo-100 text-indigo-700',
                                    'shipped' => 'bg-purple-100 text-purple-700',
                                    'delivered' => 'bg-green-100 text-green-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Payment</dt>
                        <dd class="text-gray-800">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Payment Status</dt>
                        <dd>
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Customer Info --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Customer Information</h3>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500">Name</dt>
                        <dd class="font-medium text-gray-800">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="text-gray-800">{{ $order->customer_email }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Phone</dt>
                        <dd class="text-gray-800">{{ $order->customer_phone }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Shipping Address --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Shipping Address</h3>
                <div class="text-sm text-gray-700 space-y-1">
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }}</p>
                    <p>{{ $order->zip_code }}</p>
                </div>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h3 class="text-md font-semibold text-gray-700 mb-4">Order Items</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="pb-3 font-medium">Product</th>
                            <th class="pb-3 font-medium">Variant</th>
                            <th class="pb-3 font-medium">Qty</th>
                            <th class="pb-3 font-medium">Price</th>
                            <th class="pb-3 font-medium text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3">
                                    <div class="flex items-center space-x-3">
                                        @if($item->product && $item->product->images->first())
                                            <img src="{{ asset('uploads/' . $item->product->images->first()->image_path) }}" alt="" class="w-10 h-10 object-cover rounded-lg">
                                        @else
                                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                            </div>
                                        @endif
                                        <span class="font-medium text-gray-800">{{ $item->product_name }}</span>
                                    </div>
                                </td>
                                <td class="py-3 text-gray-500">{{ $item->variant_info ?: '-' }}</td>
                                <td class="py-3 text-gray-700">{{ $item->quantity }}</td>
                                <td class="py-3 text-gray-700">Rs {{ number_format($item->unit_price, 2) }}</td>
                                <td class="py-3 text-gray-800 font-medium text-right">Rs {{ number_format($item->total_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Order Totals --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Order Totals</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Subtotal</dt>
                        <dd class="text-gray-800">Rs {{ number_format($order->subtotal, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Shipping</dt>
                        <dd class="text-gray-800">Rs {{ number_format($order->shipping_cost, 2) }}</dd>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Discount</dt>
                            <dd class="text-red-600">-Rs {{ number_format($order->discount, 2) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between pt-3 border-t border-gray-200">
                        <dt class="font-semibold text-gray-800">Total</dt>
                        <dd class="font-bold text-gray-800 text-lg">Rs {{ number_format($order->total, 2) }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Update Status --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Update Status</h3>
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex items-end space-x-3">
                    @csrf
                    @method('PATCH')
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                            @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                        Update
                    </button>
                </form>
                @if($order->notes)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <h4 class="text-sm font-medium text-gray-700 mb-1">Notes</h4>
                        <p class="text-sm text-gray-500">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
