@extends('layouts.app')

@section('title', 'Contact Us - ' . $settings->get('site_name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-serif font-bold text-primary text-center mb-2">Contact Us</h1>
    <p class="text-muted text-center mb-10">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Contact Info --}}
        <div class="space-y-6">
            @if($settings->get('contact_phone'))
                <div class="flex items-start space-x-4">
                    <div class="bg-light p-3 rounded-lg"><svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div>
                    <div>
                        <h3 class="font-medium text-sm">Phone</h3>
                        <p class="text-muted text-sm">{{ $settings->get('contact_phone') }}</p>
                    </div>
                </div>
            @endif
            @if($settings->get('contact_email'))
                <div class="flex items-start space-x-4">
                    <div class="bg-light p-3 rounded-lg"><svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
                    <div>
                        <h3 class="font-medium text-sm">Email</h3>
                        <p class="text-muted text-sm">{{ $settings->get('contact_email') }}</p>
                    </div>
                </div>
            @endif
            @if($settings->get('contact_address'))
                <div class="flex items-start space-x-4">
                    <div class="bg-light p-3 rounded-lg"><svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                    <div>
                        <h3 class="font-medium text-sm">Address</h3>
                        <p class="text-muted text-sm">{{ $settings->get('contact_address') }}</p>
                    </div>
                </div>
            @endif

            <div class="flex space-x-3 pt-4">
                @if($settings->get('facebook_url'))<a href="{{ $settings->get('facebook_url') }}" target="_blank" class="bg-light p-3 rounded-lg text-muted hover:text-secondary transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg></a>@endif
                @if($settings->get('instagram_url'))<a href="{{ $settings->get('instagram_url') }}" target="_blank" class="bg-light p-3 rounded-lg text-muted hover:text-secondary transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58.01,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s-.01,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.17,8.8,2.16,12,2.16ZM12,0C8.74,0,8.33.01,7.05.07,2.7.27.27,2.7.07,7.05.01,8.33,0,8.74,0,12s.01,3.67.07,4.95c.2,4.36,2.62,6.78,6.98,6.98C8.33,23.99,8.74,24,12,24s3.67-.01,4.95-.07c4.35-.2,6.78-2.62,6.98-6.98C23.99,15.67,24,15.26,24,12s-.01-3.67-.07-4.95c-.2-4.35-2.62-6.78-6.98-6.98C15.67.01,15.26,0,12,0Zm0,5.84A6.16,6.16,0,1,0,18.16,12,6.16,6.16,0,0,0,12,5.84ZM12,16a4,4,0,1,1,4-4A4,4,0,0,1,12,16ZM18.41,4.15a1.44,1.44,0,1,0,1.44,1.44A1.44,1.44,0,0,0,18.41,4.15Z"/></svg></a>@endif
                @if($settings->get('youtube_url'))<a href="{{ $settings->get('youtube_url') }}" target="_blank" class="bg-light p-3 rounded-lg text-muted hover:text-secondary transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5,6.19a3.02,3.02,0,0,0-2.12-2.14C19.5,3.5,12,3.5,12,3.5s-7.5,0-9.38.55A3.02,3.02,0,0,0,.5,6.19,31.57,31.57,0,0,0,0,12a31.57,31.57,0,0,0,.5,5.81,3.02,3.02,0,0,0,2.12,2.14c1.88.55,9.38.55,9.38.55s7.5,0,9.38-.55a3.02,3.02,0,0,0,2.12-2.14A31.57,31.57,0,0,0,24,12,31.57,31.57,0,0,0,23.5,6.19ZM9.6,15.6V8.4L15.84,12Z"/></svg></a>@endif
            </div>
        </div>

        {{-- Contact Form --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-6">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
                @endif
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                            @error('name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                            @error('email')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phone</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Subject <span class="text-red-500">*</span></label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">
                        @error('subject')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Message <span class="text-red-500">*</span></label>
                        <textarea name="message" rows="5" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary">{{ old('message') }}</textarea>
                        @error('message')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="bg-primary text-white px-8 py-3 rounded-lg font-medium hover:bg-gray-800 transition text-sm">SEND MESSAGE</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
