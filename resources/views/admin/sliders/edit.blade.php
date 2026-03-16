@extends('layouts.admin')

@section('title', 'Edit Slider')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Edit Slider</h2>
            <a href="{{ route('admin.sliders.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to Sliders</a>
        </div>

        <form action="{{ route('admin.sliders.update', $slider) }}" method="POST" enctype="multipart/form-data"
              x-data="{
                  imagePreview: null,
                  previewImage(event) {
                      const file = event.target.files[0];
                      if (file) {
                          const reader = new FileReader();
                          reader.onload = (e) => this.imagePreview = e.target.result;
                          reader.readAsDataURL(file);
                      }
                  }
              }">
            @csrf
            @method('PUT')
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" value="{{ old('title', $slider->title) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $slider->subtitle) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('subtitle') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link URL</label>
                        <input type="url" name="link" value="{{ old('link', $slider->link) }}" placeholder="https://"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('link') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order) }}" min="0"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('sort_order') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                        @if($slider->image)
                            <div class="mb-3">
                                <img src="{{ asset('uploads/' . $slider->image) }}" alt="{{ $slider->title }}" class="w-full max-w-md h-48 object-cover rounded-lg border border-gray-200">
                                <p class="text-xs text-gray-400 mt-1">Current image</p>
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" @change="previewImage($event)"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20">
                        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        <div x-show="imagePreview" class="mt-3">
                            <img :src="imagePreview" class="w-full max-w-md h-48 object-cover rounded-lg border border-gray-200">
                            <p class="text-xs text-gray-400 mt-1">New image preview</p>
                        </div>
                    </div>
                    <div>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-secondary focus:ring-secondary">
                            <span class="text-sm text-gray-700">Active</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                        Update Slider
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
