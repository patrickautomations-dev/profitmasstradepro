<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In - OrbitX</title>
    @include('partials.favicon')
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
                    @if ($errors->any())
                        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form class="space-y-5" action="{{ route('signin.attempt') }}" method="POST">
                        @csrf
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-900 mb-2">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-900 mb-2">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full px-4 py-2.5 pr-14 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                                <button type="button" data-toggle-password="password" class="absolute inset-y-1 right-1 flex w-10 items-center justify-center rounded-md text-white transition hover:opacity-90" style="background-color: #256A46;" aria-label="Show password">
                                    <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg data-eye-off xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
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
                      <p class="mt-3 text-center text-xs text-gray-400">
                          Platform operator? <a href="{{ route('admin.login') }}" class="font-medium hover:underline" style="color: #256A46;">Administrator access</a>
                      </p>
                </div>
            </div>
            <div class="hidden lg:block h-screen relative overflow-hidden">
                <img src="{{ asset('images/crowdstreet-cta-bg.jpg') }}" alt="OrbitX" class="h-full w-full object-cover">
                <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0, 0, 0, 0.1) 0%, rgba(0, 0, 0, 0.78) 100%);"></div>
                <div class="absolute top-8 right-8 flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 backdrop-blur-md">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#80EAD4] opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#80EAD4]"></span>
                    </span>
                    <span class="text-xs font-medium tracking-wide text-white">Markets live</span>
                </div>
                <div class="absolute inset-x-0 bottom-0 p-12 xl:p-16">
                    <div class="max-w-xl">
                        <p class="mb-4 text-xs font-medium uppercase tracking-[0.25em] text-white/60">OrbitX Trading</p>
                        <h2 class="text-4xl xl:text-5xl font-semibold leading-[1.1] text-white">Markets move fast.<br>Stay ahead of them.</h2>
                        <p class="mt-5 max-w-md text-base leading-relaxed text-white/75">Trade shares, forex, indices, metals, and energies from a single platform built for decisive investors.</p>
                        <div class="mt-10 grid grid-cols-3 gap-6 border-t border-white/20 pt-8">
                            <div>
                                <p class="text-2xl font-semibold text-white">24/5</p>
                                <p class="mt-1 text-xs uppercase tracking-wider text-white/55">Global markets</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold text-white">500+</p>
                                <p class="mt-1 text-xs uppercase tracking-wider text-white/55">Instruments</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold text-white">Live</p>
                                <p class="mt-1 text-xs uppercase tracking-wider text-white/55">Market data</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                const input = document.getElementById(button.dataset.togglePassword);
                const eyeOpen = button.querySelector('[data-eye-open]');
                const eyeOff = button.querySelector('[data-eye-off]');

                if (!input) return;

                button.addEventListener('click', function () {
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    eyeOpen.classList.toggle('hidden', show);
                    eyeOff.classList.toggle('hidden', !show);
                    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                });
            });
        });
    </script>
</body>
</html>