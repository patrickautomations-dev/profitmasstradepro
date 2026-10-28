<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In - OrbitX</title>
    <link rel="icon" href="{{ asset('images/logoipsum-custom-logo.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen bg-white">
        <div class="grid lg:grid-cols-2 min-h-screen">
            <div class="flex items-center justify-center py-12 px-4 sm:px-6 lg:px-12">
                <div class="max-w-md w-full">
                    <div class="mb-10">
                        <a href="/" class="flex items-center gap-1 mb-8">
                            <img src="/images/logoipsum-custom-logo.svg" alt="OrbitX" class="h-10 w-auto">
                            <span class="text-xl font-semibold text-gray-900">RBITX</span>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome back</h1>
                        <p class="text-gray-600">Sign in to your account to continue</p>
                    </div>
                    <form class="space-y-5" action="#" method="POST">
                        @csrf
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-900 mb-2">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-900 mb-2">Password</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300" style="accent-color: #256A46;">
                                <label for="remember" class="ml-2 text-sm text-gray-700">Remember me</label>
                            </div>
                            <a href="#" class="text-sm font-medium hover:underline" style="color: #256A46;">Forgot password?</a>
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 text-white font-medium rounded-lg transition-colors" style="background-color: #256A46;">
                            Sign In
                        </button>
                    </form>
                    <p class="mt-6 text-center text-sm text-gray-600">
                        Don't have an account? <a href="/sign-up" class="font-medium hover:underline" style="color: #256A46;">Sign up</a>
                    </p>
                </div>
            </div>
            <div class="hidden lg:block h-screen relative">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80&auto=format&fit=crop" alt="OrbitX" class="h-full w-full object-cover">
                <div class="absolute inset-0" style="background-color: rgba(37, 106, 70, 0.15);"></div>
            </div>
        </div>
    </div>
</body>
</html>