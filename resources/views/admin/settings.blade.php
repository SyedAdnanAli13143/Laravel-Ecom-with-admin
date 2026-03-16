@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <div x-data="{ tab: 'general' }">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-800">Site Settings</h2>
        </div>

        {{-- Tab Buttons --}}
        <div class="flex flex-wrap gap-2 mb-6">
            <button type="button" @click="tab = 'general'" :class="tab === 'general' ? 'bg-primary text-white' : 'bg-white text-gray-700 hover:bg-gray-100'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">General</button>
            <button type="button" @click="tab = 'contact'" :class="tab === 'contact' ? 'bg-primary text-white' : 'bg-white text-gray-700 hover:bg-gray-100'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Contact</button>
            <button type="button" @click="tab = 'email'" :class="tab === 'email' ? 'bg-primary text-white' : 'bg-white text-gray-700 hover:bg-gray-100'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Email</button>
            <button type="button" @click="tab = 'shipping'" :class="tab === 'shipping' ? 'bg-primary text-white' : 'bg-white text-gray-700 hover:bg-gray-100'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Shipping</button>
            <button type="button" @click="tab = 'payment'" :class="tab === 'payment' ? 'bg-primary text-white' : 'bg-white text-gray-700 hover:bg-gray-100'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Payment</button>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- General Tab --}}
            <div x-show="tab === 'general'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-800 mb-4">General Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Site Name</label>
                        <input type="text" name="general[site_name]" value="{{ old('general.site_name', $allSettings['site_name'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Currency Symbol</label>
                        <input type="text" name="general[currency_symbol]" value="{{ old('general.currency_symbol', $allSettings['currency_symbol'] ?? 'Rs.') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div></div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Site Logo</label>
                        @if(!empty($allSettings['site_logo']))
                            <div class="mb-2">
                                <img src="{{ asset('uploads/' . $allSettings['site_logo']) }}" alt="Current Logo" class="h-12 object-contain rounded border border-gray-200 p-1">
                            </div>
                        @endif
                        <input type="file" name="logo" accept="image/*"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Favicon</label>
                        @if(!empty($allSettings['site_favicon']))
                            <div class="mb-2">
                                <img src="{{ asset('uploads/' . $allSettings['site_favicon']) }}" alt="Current Favicon" class="h-8 object-contain rounded border border-gray-200 p-1">
                            </div>
                        @endif
                        <input type="file" name="favicon" accept="image/*"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                </div>
            </div>

            {{-- Contact Tab --}}
            <div x-show="tab === 'contact'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-800 mb-4">Contact Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                        <input type="email" name="contact[contact_email]" value="{{ old('contact.contact_email', $allSettings['contact_email'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                        <input type="text" name="contact[contact_phone]" value="{{ old('contact.contact_phone', $allSettings['contact_phone'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Address</label>
                        <textarea name="contact[contact_address]" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">{{ old('contact.contact_address', $allSettings['contact_address'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                        <input type="url" name="contact[facebook_url]" value="{{ old('contact.facebook_url', $allSettings['facebook_url'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                        <input type="url" name="contact[instagram_url]" value="{{ old('contact.instagram_url', $allSettings['instagram_url'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                        <input type="url" name="contact[youtube_url]" value="{{ old('contact.youtube_url', $allSettings['youtube_url'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number</label>
                        <input type="text" name="contact[whatsapp_number]" value="{{ old('contact.whatsapp_number', $allSettings['whatsapp_number'] ?? '') }}"
                               placeholder="+923001234567"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                </div>
            </div>

            {{-- Email Tab --}}
            <div x-show="tab === 'email'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-800 mb-4">Email Settings (Gmail)</h3>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-blue-800 font-medium mb-2">How to set up Gmail for sending emails:</p>
                    <ol class="text-sm text-blue-700 list-decimal list-inside space-y-1">
                        <li>Go to your Google Account &rarr; Security</li>
                        <li>Enable 2-Step Verification (if not already)</li>
                        <li>Search for "App Passwords" in your Google Account settings</li>
                        <li>Create a new App Password (select "Mail" and "Other")</li>
                        <li>Copy the 16-character password and paste it below</li>
                    </ol>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gmail Email Address</label>
                        <input type="email" name="email[gmail_email]" value="{{ old('email.gmail_email', $allSettings['gmail_email'] ?? '') }}"
                               placeholder="yourname@gmail.com"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gmail App Password</label>
                        <input type="password" name="email[gmail_app_password]" value="{{ old('email.gmail_app_password', $allSettings['gmail_app_password'] ?? '') }}"
                               placeholder="xxxx xxxx xxxx xxxx"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                </div>
                @if(!empty($allSettings['gmail_email']))
                    <div class="mt-4 flex items-center text-sm text-green-600">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Gmail configured: {{ $allSettings['gmail_email'] }}
                    </div>
                @endif
            </div>

            {{-- Shipping Tab --}}
            <div x-show="tab === 'shipping'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-800 mb-4">Shipping Settings</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Shipping Cost (Rs)</label>
                        <input type="number" name="shipping[shipping_cost]" value="{{ old('shipping.shipping_cost', $allSettings['shipping_cost'] ?? '200') }}" step="0.01"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Free Shipping Threshold (Rs)</label>
                        <input type="number" name="shipping[free_shipping_threshold]" value="{{ old('shipping.free_shipping_threshold', $allSettings['free_shipping_threshold'] ?? '5000') }}" step="0.01"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-secondary focus:border-secondary">
                    </div>
                </div>
            </div>

            {{-- Payment Tab --}}
            <div x-show="tab === 'payment'" class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-md font-semibold text-gray-800 mb-4">Payment Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="hidden" name="payment[cod_enabled]" value="0">
                            <input type="checkbox" name="payment[cod_enabled]" value="1" {{ old('payment.cod_enabled', $allSettings['cod_enabled'] ?? '1') == '1' ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-secondary focus:ring-secondary">
                            <span class="text-sm text-gray-700">Enable Cash on Delivery (COD)</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Save Button --}}
            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-primary text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
@endsection
