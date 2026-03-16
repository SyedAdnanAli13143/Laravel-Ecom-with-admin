@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
    <div class="bg-white rounded-xl shadow-sm p-6" x-data="{ showDelete: false, deleteId: null }">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Product Reviews</h2>

        {{-- Filter Links --}}
        <div class="flex items-center space-x-4 mb-6 border-b border-gray-200 pb-3">
            <a href="{{ route('admin.reviews.index') }}"
               class="text-sm font-medium px-3 py-1.5 rounded-lg {{ !request('status') ? 'bg-primary text-white' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-100' }} transition-colors">
                All
            </a>
            <a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}"
               class="text-sm font-medium px-3 py-1.5 rounded-lg {{ request('status') === 'approved' ? 'bg-green-600 text-white' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-100' }} transition-colors">
                Approved
            </a>
            <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}"
               class="text-sm font-medium px-3 py-1.5 rounded-lg {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-100' }} transition-colors">
                Pending
            </a>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3 font-medium">Product</th>
                        <th class="pb-3 font-medium">Customer</th>
                        <th class="pb-3 font-medium">Rating</th>
                        <th class="pb-3 font-medium">Comment</th>
                        <th class="pb-3 font-medium">Status</th>
                        <th class="pb-3 font-medium">Date</th>
                        <th class="pb-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 font-medium text-gray-800">{{ $review->product->name ?? 'Deleted Product' }}</td>
                            <td class="py-3 text-gray-600">{{ $review->customer_name }}</td>
                            <td class="py-3">
                                <div class="flex items-center space-x-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </td>
                            <td class="py-3 text-gray-600 max-w-xs truncate">{{ Str::limit($review->comment, 50) }}</td>
                            <td class="py-3">
                                @if($review->is_approved)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Approved</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                                @endif
                            </td>
                            <td class="py-3 text-gray-500">{{ $review->created_at->format('M d, Y') }}</td>
                            <td class="py-3">
                                <div class="flex items-center space-x-2">
                                    {{-- Approve/Reject Toggle --}}
                                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        @if($review->is_approved)
                                            <button type="submit" class="text-yellow-600 hover:text-yellow-800" title="Reject">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            </button>
                                        @else
                                            <button type="submit" class="text-green-600 hover:text-green-800" title="Approve">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </button>
                                        @endif
                                    </form>

                                    {{-- Delete --}}
                                    <button @click="showDelete = true; deleteId = {{ $review->id }}" class="text-red-500 hover:text-red-700" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">No reviews found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $reviews->withQueryString()->links() }}
        </div>

        {{-- Delete Modal --}}
        <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="showDelete = false">
            <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4" @click.outside="showDelete = false">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Review</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete this review? This action cannot be undone.</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                    <form :action="'{{ route('admin.reviews.index') }}/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
