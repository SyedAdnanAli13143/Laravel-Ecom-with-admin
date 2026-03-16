<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - Anabiya Collections</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md">
        {{-- Brand --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-wide" style="color: #c9a96e;">Anabiya Collections</h1>
            <p class="text-gray-500 mt-1 text-sm">Admin Panel</p>
        </div>

        {{-- Login Card --}}
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Sign In</h2>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-4">
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-4 text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:border-transparent transition"
                        style="--tw-ring-color: #c9a96e;"
                        onfocus="this.style.boxShadow='0 0 0 2px #c9a96e40'; this.style.borderColor='#c9a96e';"
                        onblur="this.style.boxShadow='none'; this.style.borderColor='#d1d5db';"
                        placeholder="admin@example.com"
                    >
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:border-transparent transition"
                        onfocus="this.style.boxShadow='0 0 0 2px #c9a96e40'; this.style.borderColor='#c9a96e';"
                        onblur="this.style.boxShadow='none'; this.style.borderColor='#d1d5db';"
                        placeholder="Enter your password"
                    >
                </div>

                {{-- Remember Me --}}
                <div class="mb-6 flex items-center">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="h-4 w-4 rounded border-gray-300"
                        style="accent-color: #c9a96e;"
                    >
                    <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full py-2.5 px-4 rounded-md text-white font-medium transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2"
                    style="background-color: #c9a96e; --tw-ring-color: #c9a96e;"
                >
                    Login
                </button>
            </form>
        </div>

        <p class="text-center text-gray-400 text-xs mt-6">&copy; {{ date('Y') }} Anabiya Collections. All rights reserved.</p>
    </div>

</body>
</html>
