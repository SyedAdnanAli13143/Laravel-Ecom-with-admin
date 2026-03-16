@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Add New Product</h2>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
                &larr; Back to Products
            </a>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
              x-data="{
                  images: [],
                  variants: [],
                  addVariant() {
                      this.variants.push({ size: '', color: '', color_code: '#000000', price_adjustment: '0', stock_quantity: '0' });
                  },
                  removeVariant(index) {
                      this.variants.splice(index, 1);
                  },
                  previewImages(event) {
                      this.images = [];
                      const files = event.target.files;
                      for (let i = 0; i < files.length; i++) {
                          const reader = new FileReader();
                          reader.onload = (e) => {
                              this.images.push(e.target.result);
                          };
                          reader.readAsDataURL(files[i]);
                      }
                  }
              }">
            @csrf

            {{-- Basic Info --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">SKU <span class="text-red-500">*</span></label>
                        <input type="text" name="sku" value="{{ old('sku') }}" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('sku') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                        <select name="category_id" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
                        <input type="text" name="short_description" value="{{ old('short_description') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('short_description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="5"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">{{ old('description') }}</textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Pricing & Stock --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Pricing & Stock</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (Rs) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sale Price (Rs)</label>
                        <input type="number" name="sale_price" value="{{ old('sale_price') }}" step="0.01" min="0"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('sale_price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity <span class="text-red-500">*</span></label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" min="0" required
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('stock_quantity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Flags --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Flags</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-secondary focus:ring-secondary">
                        <span class="text-sm text-gray-700">Featured</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-secondary focus:ring-secondary">
                        <span class="text-sm text-gray-700">Bestseller</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-secondary focus:ring-secondary">
                        <span class="text-sm text-gray-700">New Arrival</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-secondary focus:ring-secondary">
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                </div>
            </div>

            {{-- Images --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">Product Images</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Images</label>
                    <input type="file" name="images[]" multiple accept="image/*" @change="previewImages($event)"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-sm file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20">
                    @error('images') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    @error('images.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div x-show="images.length > 0" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
                    <template x-for="(img, index) in images" :key="index">
                        <div class="relative group">
                            <img :src="img" class="w-full h-24 object-cover rounded-lg border border-gray-200">
                        </div>
                    </template>
                </div>
            </div>

            {{-- Variants --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-md font-semibold text-gray-700">Product Variants</h3>
                    <button type="button" @click="addVariant()" class="inline-flex items-center px-3 py-1.5 bg-secondary/10 text-secondary text-sm font-medium rounded-lg hover:bg-secondary/20 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Variant
                    </button>
                </div>
                <div x-show="variants.length === 0" class="text-sm text-gray-400 text-center py-4">No variants added. Click "Add Variant" to create product variants.</div>
                <template x-for="(variant, index) in variants" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-3 items-end mb-3 pb-3 border-b border-gray-100 last:border-0">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Size</label>
                            <input type="text" :name="'variants[' + index + '][size]'" x-model="variant.size" placeholder="e.g. M, L, XL"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Color</label>
                            <input type="text" :name="'variants[' + index + '][color]'" x-model="variant.color" placeholder="e.g. Red"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Color Code</label>
                            <div class="flex items-center space-x-2">
                                <input type="color" :name="'variants[' + index + '][color_code]'" x-model="variant.color_code"
                                       class="w-10 h-9 rounded border border-gray-300 cursor-pointer">
                                <span class="text-xs text-gray-400" x-text="variant.color_code"></span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Price Adj.</label>
                            <input type="number" :name="'variants[' + index + '][price_adjustment]'" x-model="variant.price_adjustment" step="0.01"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Stock</label>
                            <input type="number" :name="'variants[' + index + '][stock_quantity]'" x-model="variant.stock_quantity" min="0"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        </div>
                        <div>
                            <button type="button" @click="removeVariant(index)" class="w-full px-3 py-2 bg-red-50 text-red-500 text-sm rounded-lg hover:bg-red-100 transition-colors">Remove</button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- SEO --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-md font-semibold text-gray-700 mb-4">SEO</h3>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                        @error('meta_title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                        <textarea name="meta_description" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">{{ old('meta_description') }}</textarea>
                        @error('meta_description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                    Create Product
                </button>
            </div>
        </form>
    </div>
@endsection
