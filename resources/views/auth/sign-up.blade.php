<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up - OrbitX</title>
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
            <div class="flex items-center justify-center py-10 px-4 sm:px-6 lg:px-12">
                <div class="max-w-md w-full">
                    <div class="mb-6">
                        <a href="/" class="flex items-center gap-1 mb-6">
                            <img src="/images/logoipsum-custom-logo.svg" alt="OrbitX" class="h-10 w-auto">
                            <span class="text-xl font-semibold text-gray-900">RBITX</span>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Create your account</h1>
                        <p class="text-gray-600">Get started with OrbitX today</p>
                    </div>
                    <form class="space-y-3" action="#" method="POST">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-900 mb-1.5">First Name</label>
                                <input id="first_name" name="first_name" type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-900 mb-1.5">Last Name</label>
                                <input id="last_name" name="last_name" type="text" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-900 mb-1.5">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-900 mb-1.5">Phone Number</label>
                            <input id="phone" name="phone" type="tel" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-900 mb-1.5">Password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-900 mb-1.5">Confirm Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <button type="submit" class="w-full py-2 px-4 text-white font-medium rounded-lg transition-colors mt-4" style="background-color: #256A46;">
                            Create Account
                        </button>
                    </form>
                    <p class="mt-4 text-center text-sm text-gray-600">
                        Already have an account? <a href="/sign-in" class="font-medium hover:underline" style="color: #256A46;">Sign in</a>
                    </p>
                </div>
            </div>
            <div class="hidden lg:block relative">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80&auto=format&fit=crop" alt="OrbitX" class="h-full min-h-screen w-full object-cover">
                <div class="absolute inset-0" style="background-color: rgba(37, 106, 70, 0.15);"></div>
            </div>
        </div>
    </div>
</body>
</html>