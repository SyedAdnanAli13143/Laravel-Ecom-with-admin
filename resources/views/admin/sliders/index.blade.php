@extends('layouts.admin')

@section('title', 'Sliders')

@section('content')
    <div class="bg-white rounded-xl shadow-sm p-6" x-data="{ showDelete: false, deleteId: null, deleteTitle: '' }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h2 class="text-lg font-semibold text-gray-800">All Sliders</h2>
            <a href="{{ route('admin.sliders.create') }}" class="inline-flex items-center px-4 py-2 bg-secondary text-white text-sm font-medium rounded-lg hover:bg-secondary/90 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Slider
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3 font-medium">Image</th>
                        <th class="pb-3 font-medium">Title</th>
                        <th class="pb-3 font-medium">Link</th>
                        <th class="pb-3 font-medium">Sort Order</th>
                        <th class="pb-3 font-medium">Status</th>
                        <th class="pb-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sliders as $slider)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3">
                                @if($slider->image)
                                    <img src="{{ asset('uploads/' . $slider->image) }}" alt="{{ $slider->title }}" class="w-24 h-14 object-cover rounded-lg">
                                @else
                                    <div class="w-24 h-14 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3">
                                <div class="font-medium text-gray-800">{{ $slider->title ?: '-' }}</div>
                                @if($slider->subtitle)
                                    <div class="text-xs text-gray-400">{{ Str::limit($slider->subtitle, 50) }}</div>
                                @endif
                            </td>
                            <td class="py-3 text-gray-500">{{ $slider->link ? Str::limit($slider->link, 30) : '-' }}</td>
                            <td class="py-3 text-gray-500">{{ $slider->sort_order }}</td>
                            <td class="py-3">
                                @if($slider->is_active)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Inactive</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.sliders.edit', $slider) }}" class="text-blue-600 hover:text-blue-800" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <button @click="showDelete = true; deleteId = {{ $slider->id }}; deleteTitle = '{{ addslashes($slider->title) }}'" class="text-red-500 hover:text-red-700" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">No sliders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Delete Modal --}}
        <div x-show="showDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="showDelete = false">
            <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4" @click.outside="showDelete = false">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Slider</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete this slider?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button>
                    <form :action="'{{ route('admin.sliders.index') }}/' + deleteId" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
