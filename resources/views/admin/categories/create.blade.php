@extends('layouts.admin')

@section('title', 'Add Category')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Add New Category</h2>
            <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to Categories</a>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data"
              x-data="{
                  name: '{{ old('name') }}',
                  slug: '{{ old('slug') }}',
                  imagePreview: null,
                  generateSlug() {
                      this.slug = this.name.toLowerCase()
                          .replace(/[^a-z0-9\s-]/g, '')
                          .replace(/\s+/g, '-')
                          .replace(/-+/g, '-')
                          .trim();
                  },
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

            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="name" @input="generateSlug()" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                        <input type="text" name="slug" x-model="slug" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('slug') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Parent Category</label>
                        <select name="parent_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                            <option value="">None (Top Level)</option>
                            @foreach($parentCategories as $cat)
                                <option value="{{ $cat->id }}" {{ old('parent_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('parent_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('sort_order') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">{{ old('description') }}</textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                        <input type="file" name="image" accept="image/*" @change="previewImage($event)"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20">
                        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        <div x-show="imagePreview" class="mt-3">
                            <img :src="imagePreview" class="w-32 h-32 object-cover rounded-lg border border-gray-200">
                        </div>
                    </div>
                    <div>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-secondary focus:ring-secondary">
                            <span class="text-sm text-gray-700">Active</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                        Create Category
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
