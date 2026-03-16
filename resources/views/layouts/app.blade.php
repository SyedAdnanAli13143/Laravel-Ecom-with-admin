<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings->get('site_name', 'Anabiya Collections'))</title>
    <meta name="description" content="@yield('meta_description', 'Anabiya Collections - Premium Pakistani Fashion')">
    <link rel="icon" href="{{ $settings->get('favicon') ? asset('uploads/' . $settings->get('favicon')) : '' }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="font-sans text-primary bg-white" x-data="{ mobileMenu: false, searchOpen: false }">

    {{-- Top Bar --}}
    <div class="bg-primary text-white text-xs py-2">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
            <span>Free shipping on orders over {{ $settings->get('currency_symbol', 'Rs.') }} {{ number_format((float)$settings->get('free_shipping_threshold', 5000)) }}</span>
            <div class="flex items-center space-x-4">
                @if($settings->get('contact_phone'))
                    <a href="tel:{{ $settings->get('contact_phone') }}" class="hover:text-secondary transition">{{ $settings->get('contact_phone') }}</a>
                @endif
                <div class="flex items-center space-x-2">
                    @if($settings->get('facebook_url'))
                        <a href="{{ $settings->get('facebook_url') }}" target="_blank" class="hover:text-secondary transition"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg></a>
                    @endif
                    @if($settings->get('instagram_url'))
                        <a href="{{ $settings->get('instagram_url') }}" target="_blank" class="hover:text-secondary transition"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58.01,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s-.01,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.17,8.8,2.16,12,2.16ZM12,0C8.74,0,8.33.01,7.05.07,2.7.27.27,2.7.07,7.05.01,8.33,0,8.74,0,12s.01,3.67.07,4.95c.2,4.36,2.62,6.78,6.98,6.98C8.33,23.99,8.74,24,12,24s3.67-.01,4.95-.07c4.35-.2,6.78-2.62,6.98-6.98C23.99,15.67,24,15.26,24,12s-.01-3.67-.07-4.95c-.2-4.35-2.62-6.78-6.98-6.98C15.67.01,15.26,0,12,0Zm0,5.84A6.16,6.16,0,1,0,18.16,12,6.16,6.16,0,0,0,12,5.84ZM12,16a4,4,0,1,1,4-4A4,4,0,0,1,12,16ZM18.41,4.15a1.44,1.44,0,1,0,1.44,1.44A1.44,1.44,0,0,0,18.41,4.15Z"/></svg></a>
                    @endif
                    @if($settings->get('youtube_url'))
                        <a href="{{ $settings->get('youtube_url') }}" target="_blank" class="hover:text-secondary transition"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5,6.19a3.02,3.02,0,0,0-2.12-2.14C19.5,3.5,12,3.5,12,3.5s-7.5,0-9.38.55A3.02,3.02,0,0,0,.5,6.19,31.57,31.57,0,0,0,0,12a31.57,31.57,0,0,0,.5,5.81,3.02,3.02,0,0,0,2.12,2.14c1.88.55,9.38.55,9.38.55s7.5,0,9.38-.55a3.02,3.02,0,0,0,2.12-2.14A31.57,31.57,0,0,0,24,12,31.57,31.57,0,0,0,23.5,6.19ZM9.6,15.6V8.4L15.84,12Z"/></svg></a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16 lg:h-20">
                {{-- Mobile menu button --}}
                <button @click="mobileMenu = !mobileMenu" class="lg:hidden text-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center">
                    @if($settings->get('site_logo'))
                        <img src="{{ asset('uploads/' . $settings->get('site_logo')) }}" alt="{{ $settings->get('site_name') }}" class="h-10 lg:h-14">
                    @else
                        <span class="text-xl lg:text-2xl font-serif font-bold text-primary">{{ $settings->get('site_name', 'Anabiya Collections') }}</span>
                    @endif
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-primary hover:text-secondary transition {{ request()->routeIs('home') ? 'text-secondary' : '' }}">HOME</a>
                    <a href="{{ route('shop') }}" class="text-sm font-medium text-primary hover:text-secondary transition {{ request()->routeIs('shop') ? 'text-secondary' : '' }}">SHOP</a>
                    @php $navCategories = \App\Models\Category::where('is_active', true)->whereNull('parent_id')->orderBy('sort_order')->take(6)->get(); @endphp
                    @foreach($navCategories as $navCat)
                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <a href="{{ route('category.show', $navCat->slug) }}" class="text-sm font-medium text-primary hover:text-secondary transition">{{ strtoupper($navCat->name) }}</a>
                            @if($navCat->children->count())
                                <div x-show="open" x-transition class="absolute left-0 top-full mt-0 pt-2 w-48 z-50">
                                    <div class="bg-white shadow-lg border border-gray-100 rounded-md py-2">
                                        @foreach($navCat->children as $child)
                                            <a href="{{ route('category.show', $child->slug) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-light hover:text-secondary transition">{{ $child->name }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                    <a href="{{ route('contact') }}" class="text-sm font-medium text-primary hover:text-secondary transition {{ request()->routeIs('contact') ? 'text-secondary' : '' }}">CONTACT</a>
                </div>

                {{-- Right Icons --}}
                <div class="flex items-center space-x-4">
                    {{-- Search --}}
                    <button @click="searchOpen = !searchOpen" class="text-primary hover:text-secondary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="cart-link relative text-primary hover:text-secondary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span class="cart-badge absolute -top-2 -right-2 bg-secondary text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-medium {{ $cart->count() > 0 ? '' : 'hidden' }}">{{ $cart->count() }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Search Bar --}}
        <div x-show="searchOpen" x-cloak x-transition class="border-t border-gray-100 py-4">
            <div class="max-w-2xl mx-auto px-4">
                <form action="{{ route('search') }}" method="GET" class="flex">
                    <input type="text" name="q" placeholder="Search products..." value="{{ request('q') }}" class="flex-1 border border-gray-300 rounded-l-lg px-4 py-2.5 text-sm focus:outline-none focus:border-secondary" autofocus>
                    <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-r-lg hover:bg-gray-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-cloak x-transition class="lg:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('home') }}" class="block text-sm font-medium text-primary py-1">HOME</a>
                <a href="{{ route('shop') }}" class="block text-sm font-medium text-primary py-1">SHOP</a>
                @foreach($navCategories as $navCat)
                    <a href="{{ route('category.show', $navCat->slug) }}" class="block text-sm font-medium text-primary py-1">{{ strtoupper($navCat->name) }}</a>
                @endforeach
                <a href="{{ route('contact') }}" class="block text-sm font-medium text-primary py-1">CONTACT</a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Brand --}}
                <div>
                    <h3 class="font-serif text-xl font-bold text-secondary mb-4">{{ $settings->get('site_name', 'Anabiya Collections') }}</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Premium Pakistani fashion for every occasion. Explore our exclusive collection of designer wear.</p>
                    <div class="flex items-center space-x-3 mt-4">
                        @if($settings->get('facebook_url'))
                            <a href="{{ $settings->get('facebook_url') }}" target="_blank" class="text-gray-400 hover:text-secondary transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.77,7.46H14.5v-1.9c0-.9.6-1.1,1-1.1h3V.5h-4.33C10.24.5,9.5,3.44,9.5,5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4Z"/></svg></a>
                        @endif
                        @if($settings->get('instagram_url'))
                            <a href="{{ $settings->get('instagram_url') }}" target="_blank" class="text-gray-400 hover:text-secondary transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12,2.16c3.2,0,3.58.01,4.85.07,3.25.15,4.77,1.69,4.92,4.92.06,1.27.07,1.65.07,4.85s-.01,3.58-.07,4.85c-.15,3.23-1.66,4.77-4.92,4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85C2.38,3.92,3.9,2.38,7.15,2.23,8.42,2.17,8.8,2.16,12,2.16ZM12,0C8.74,0,8.33.01,7.05.07,2.7.27.27,2.7.07,7.05.01,8.33,0,8.74,0,12s.01,3.67.07,4.95c.2,4.36,2.62,6.78,6.98,6.98C8.33,23.99,8.74,24,12,24s3.67-.01,4.95-.07c4.35-.2,6.78-2.62,6.98-6.98C23.99,15.67,24,15.26,24,12s-.01-3.67-.07-4.95c-.2-4.35-2.62-6.78-6.98-6.98C15.67.01,15.26,0,12,0Zm0,5.84A6.16,6.16,0,1,0,18.16,12,6.16,6.16,0,0,0,12,5.84ZM12,16a4,4,0,1,1,4-4A4,4,0,0,1,12,16ZM18.41,4.15a1.44,1.44,0,1,0,1.44,1.44A1.44,1.44,0,0,0,18.41,4.15Z"/></svg></a>
                        @endif
                        @if($settings->get('youtube_url'))
                            <a href="{{ $settings->get('youtube_url') }}" target="_blank" class="text-gray-400 hover:text-secondary transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5,6.19a3.02,3.02,0,0,0-2.12-2.14C19.5,3.5,12,3.5,12,3.5s-7.5,0-9.38.55A3.02,3.02,0,0,0,.5,6.19,31.57,31.57,0,0,0,0,12a31.57,31.57,0,0,0,.5,5.81,3.02,3.02,0,0,0,2.12,2.14c1.88.55,9.38.55,9.38.55s7.5,0,9.38-.55a3.02,3.02,0,0,0,2.12-2.14A31.57,31.57,0,0,0,24,12,31.57,31.57,0,0,0,23.5,6.19ZM9.6,15.6V8.4L15.84,12Z"/></svg></a>
                        @endif
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="font-semibold text-sm uppercase tracking-wider mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('shop') }}" class="hover:text-secondary transition">Shop All</a></li>
                        <li><a href="{{ route('page.show', 'about-us') }}" class="hover:text-secondary transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-secondary transition">Contact Us</a></li>
                        <li><a href="{{ route('track.order') }}" class="hover:text-secondary transition">Track Order</a></li>
                    </ul>
                </div>

                {{-- Policies --}}
                <div>
                    <h4 class="font-semibold text-sm uppercase tracking-wider mb-4">Information</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-secondary transition">Privacy Policy</a></li>
                        <li><a href="{{ route('page.show', 'terms-conditions') }}" class="hover:text-secondary transition">Terms & Conditions</a></li>
                        <li><a href="{{ route('page.show', 'shipping-policy') }}" class="hover:text-secondary transition">Shipping Policy</a></li>
                        <li><a href="{{ route('page.show', 'return-policy') }}" class="hover:text-secondary transition">Return Policy</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="font-semibold text-sm uppercase tracking-wider mb-4">Contact Us</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        @if($settings->get('contact_email'))
                            <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>{{ $settings->get('contact_email') }}</li>
                        @endif
                        @if($settings->get('contact_phone'))
                            <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>{{ $settings->get('contact_phone') }}</li>
                        @endif
                        @if($settings->get('contact_address'))
                            <li class="flex items-start"><svg class="w-4 h-4 mr-2 mt-0.5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>{{ $settings->get('contact_address') }}</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ $settings->get('site_name', 'Anabiya Collections') }}. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- WhatsApp Float Button --}}
    @if($settings->get('whatsapp_number'))
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->get('whatsapp_number')) }}" target="_blank" class="fixed bottom-6 right-6 bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition z-50">
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
    @endif

    {{-- Toast Notification --}}
    <div id="toast" x-data="{ show: false, message: '', type: 'success' }"
         x-on:show-toast.window="message = $event.detail.message; type = $event.detail.type || 'success'; show = true; setTimeout(() => show = false, 3000)"
         x-show="show" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed top-20 right-4 z-[60] max-w-sm">
        <div :class="type === 'success' ? 'bg-green-600' : 'bg-red-600'" class="text-white px-5 py-3 rounded-lg shadow-lg flex items-center space-x-3">
            <template x-if="type === 'success'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </template>
            <span class="text-sm font-medium" x-text="message"></span>
        </div>
    </div>

    <script>
        function addToCart(productId, quantity = 1, variantId = null) {
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    variant_id: variantId
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    // Update cart badge
                    const badge = document.querySelector('.cart-badge');
                    if (badge) {
                        badge.textContent = data.count;
                        badge.classList.remove('hidden');
                    } else {
                        const cartLink = document.querySelector('.cart-link');
                        if (cartLink) {
                            const span = document.createElement('span');
                            span.className = 'cart-badge absolute -top-2 -right-2 bg-secondary text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-medium';
                            span.textContent = data.count;
                            cartLink.appendChild(span);
                        }
                    }
                    window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: data.message, type: 'success' } }));
                } else {
                    window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: data.message || 'Failed to add to cart', type: 'error' } }));
                }
            })
            .catch(() => {
                window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: 'Something went wrong. Please try again.', type: 'error' } }));
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
