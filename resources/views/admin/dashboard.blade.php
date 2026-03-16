@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalOrders) }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Revenue</p>
                    <p class="text-2xl font-bold text-gray-800">Rs {{ number_format($totalRevenue, 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Pending Orders</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($pendingOrders) }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Products</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalProducts) }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Monthly Revenue Chart --}}
        <div class="lg:col-span-1 bg-white rounded-xl shadow-sm p-6" x-data="{
            months: {{ Js::from($chartLabels) }},
            values: {{ Js::from($chartData) }},
            get maxValue() { return Math.max(...this.values, 1); },
            shortMonth(label) {
                // Extract 3-letter month abbreviation from labels like 'Jan 2026' or 'January 2026'
                if (!label) return '';
                return label.substring(0, 3);
            }
        }">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Monthly Revenue</h2>
            <div class="overflow-x-auto -mx-2 px-2">
                <div class="flex items-end space-x-2 h-48" :style="'min-width: ' + Math.max(values.length * 40, 100) + 'px'">
                    <template x-for="(value, index) in values" :key="index">
                        <div class="flex-1 flex flex-col items-center justify-end h-full" style="min-width: 32px;">
                            <div class="w-full bg-secondary/80 rounded-t-sm hover:bg-secondary transition-colors relative group"
                                 :style="'height: ' + (value / maxValue * 100) + '%'">
                                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                                    Rs <span x-text="Number(value).toLocaleString()"></span>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500 mt-1 truncate max-w-full sm:[writing-mode:horizontal-tb] [writing-mode:horizontal-tb]"
                                  x-text="shortMonth(months[index])"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-secondary hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="pb-3 font-medium">Order #</th>
                            <th class="pb-3 font-medium">Customer</th>
                            <th class="pb-3 font-medium">Total</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 font-medium">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-secondary hover:underline font-medium">{{ $order->order_number }}</a>
                                </td>
                                <td class="py-3 text-gray-700">{{ $order->customer_name }}</td>
                                <td class="py-3 text-gray-700">Rs {{ number_format($order->total, 2) }}</td>
                                <td class="py-3">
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
                                </td>
                                <td class="py-3 text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
