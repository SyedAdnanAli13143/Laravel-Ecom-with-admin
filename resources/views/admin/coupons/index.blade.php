@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')
    <div class="bg-white rounded-xl shadow-sm p-6" x-data="{ showDelete: false, deleteId: null, deleteCode: '' }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h2 class="text-lg font-semibold text-gray-800">All Coupons</h2>
            <a href="{{ route('admin.coupons.create') }}" class="inline-flex items-center px-4 py-2 bg-secondary text-white text-sm font-medium rounded-lg hover:bg-secondary/90 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Coupon
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3 font-medium">Code</th>
                        <th class="pb-3 font-medium">Type</th>
                        <th class="pb-3 font-medium">Value</th>
                        <th class="pb-3 font-medium">Min Order</th>
                        <th class="pb-3 font-medium">Usage</th>
                        <th class="pb-3 font-medium">Status</th>
                        <th class="pb-3 font-medium">Expires</th>
                        <th class="pb-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 font-mono font-medium text-gray-800">{{ $coupon->code }}</td>
                            <td class="py-3 text-gray-500 capitalize">{{ $coupon->type }}</td>
                            <td class="py-3 text-gray-700">
                                @if($coupon->type === 'percentage')
                                    {{ $coupon->value }}%
                                @else
                                    Rs {{ number_format($coupon->value, 2) }}
                                @endif
                            </td>
                            <td class="py-3 text-gray-500">{{ $coupon->min_order ? 'Rs ' . number_format($coupon->min_order, 2) : '-' }}</td>
                            <td class="py-3 text-gray-500">
                                {{ $coupon->used_count }} / {{ $coupon->usage_limit ?? 'Unlimited' }}
                            </td>
                            <td class="py-3">
                                @if($coupon->is_active)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Inactive</span>
                                @endif
                            </td>
                            <td class="py-3 text-gray-500">
                                {{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}
                            </td>
                            <td class="py-3">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-blue-600 hover:text-blue-800" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <button @click="showDelete = true; deleteId = {{ $coupon->id }}; deleteCode = '{{ $coupon->code }}'" class="text-red-500 hover:text-red-700" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">No coupons found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Delete Modal --}}
        <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="showDelete = false">
            <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4" @click.outside="showDelete = false">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Coupon</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete coupon <span class="font-mono font-medium" x-text="deleteCode"></span>?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                    <form :action="'{{ route('admin.coupons.index') }}/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
