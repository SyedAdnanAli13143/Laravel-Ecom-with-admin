@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <div class="bg-white rounded-xl shadow-sm p-6" x-data="{ showDelete: false, deleteId: null, deleteNumber: '' }">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Orders</h2>

        {{-- Status Filter Tabs --}}
        <div class="flex flex-wrap gap-2 mb-6">
            @php
                $statuses = ['all' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
                $currentStatus = request('status', 'all');
                $tabColors = [
                    'all' => 'bg-gray-100 text-gray-700',
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'confirmed' => 'bg-blue-100 text-blue-700',
                    'processing' => 'bg-indigo-100 text-indigo-700',
                    'shipped' => 'bg-purple-100 text-purple-700',
                    'delivered' => 'bg-green-100 text-green-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                ];
            @endphp
            @foreach($statuses as $key => $label)
                <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'), $key !== 'all' ? ['status' => $key] : [])) }}"
                   class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ $currentStatus === $key ? $tabColors[$key] . ' ring-2 ring-offset-1 ring-gray-300' : 'bg-gray-50 text-gray-500 hover:bg-gray-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by order #, customer name or email..."
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
            </div>
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.orders.index', request('status') ? ['status' => request('status')] : []) }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors text-center">Clear</a>
            @endif
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3 font-medium">Order #</th>
                        <th class="pb-3 font-medium">Customer</th>
                        <th class="pb-3 font-medium">Items</th>
                        <th class="pb-3 font-medium">Total</th>
                        <th class="pb-3 font-medium">Status</th>
                        <th class="pb-3 font-medium">Date</th>
                        <th class="pb-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 font-medium text-gray-800">{{ $order->order_number }}</td>
                            <td class="py-3">
                                <div class="text-gray-800">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-400">{{ $order->customer_email }}</div>
                            </td>
                            <td class="py-3 text-gray-500">{{ $order->items_count }}</td>
                            <td class="py-3 text-gray-700 font-medium">Rs {{ number_format($order->total, 2) }}</td>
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
                            <td class="py-3">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800" title="View">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <button @click="showDelete = true; deleteId = {{ $order->id }}; deleteNumber = '{{ $order->order_number }}'" class="text-red-500 hover:text-red-700" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->withQueryString()->links() }}
        </div>

        {{-- Delete Confirmation Modal --}}
        <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="showDelete = false">
            <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4" @click.outside="showDelete = false">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Order</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete order <span class="font-medium" x-text="deleteNumber"></span>? This will also delete all order items. This action cannot be undone.</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                    <form :action="'{{ route('admin.orders.index') }}/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
