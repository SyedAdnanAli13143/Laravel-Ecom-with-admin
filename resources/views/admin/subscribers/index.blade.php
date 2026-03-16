@extends('layouts.admin')

@section('title', 'Subscribers')

@section('content')
    <div class="bg-white rounded-xl shadow-sm p-6" x-data="{ showDelete: false, deleteId: null, deleteEmail: '' }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Newsletter Subscribers</h2>
            <a href="{{ route('admin.subscribers.export') }}" class="inline-flex items-center px-4 py-2 bg-secondary text-white text-sm font-medium rounded-lg hover:bg-secondary/90 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export CSV
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3 font-medium">Email</th>
                        <th class="pb-3 font-medium">Status</th>
                        <th class="pb-3 font-medium">Subscribed Date</th>
                        <th class="pb-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($subscribers as $subscriber)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 font-medium text-gray-800">{{ $subscriber->email }}</td>
                            <td class="py-3">
                                @if($subscriber->is_active)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Inactive</span>
                                @endif
                            </td>
                            <td class="py-3 text-gray-500">{{ $subscriber->created_at->format('M d, Y') }}</td>
                            <td class="py-3">
                                <button @click="showDelete = true; deleteId = {{ $subscriber->id }}; deleteEmail = '{{ $subscriber->email }}'" class="text-red-500 hover:text-red-700" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-400">No subscribers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $subscribers->links() }}
        </div>

        {{-- Delete Modal --}}
        <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="showDelete = false">
            <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4" @click.outside="showDelete = false">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Subscriber</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to remove <span class="font-medium" x-text="deleteEmail"></span>?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                    <form :action="'{{ route('admin.subscribers.index') }}/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
