<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrator Sign In - Profit Mass Trade Pro</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .admin-login-shell {
            background:
                radial-gradient(circle at 15% 10%, rgba(212, 175, 55, 0.18), transparent 32%),
                radial-gradient(circle at 85% 90%, rgba(37, 106, 70, 0.55), transparent 40%),
                linear-gradient(145deg, #07130c 0%, #0b2114 48%, #06110a 100%);
        }
        .admin-login-card {
            border: 1px solid rgba(255, 255, 255, 0.12);
            background:
                radial-gradient(circle at 100% 0%, rgba(212, 175, 55, 0.11), transparent 38%),
                linear-gradient(160deg, rgba(12, 31, 20, 0.96), rgba(5, 16, 10, 0.98));
            box-shadow: 0 40px 110px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }
        .admin-login-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background-image: url('{{ asset('images/crowdstreet-cta-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            opacity: 0.06;
        }
    </style>
</head>
<body class="admin-login-shell min-h-screen text-white antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-10">
        <div class="pointer-events-none absolute -left-24 top-16 h-72 w-72 rounded-full border border-[#d4af37]/10"></div>
        <div class="pointer-events-none absolute -right-20 bottom-0 h-96 w-96 rounded-full border border-white/5"></div>

        <div class="relative w-full max-w-[430px]">
            <div class="mb-8 flex flex-col items-center text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-[#d4af37]/35 bg-[#d4af37]/10 text-sm font-extrabold tracking-[0.18em] text-[#e7ce79]">OX</span>
                <h1 class="mt-4 text-[26px] font-semibold tracking-tight text-[#f7f3e7]">Profit Mass Trade Pro Control</h1>
                <p class="mt-1.5 text-xs text-white/40">Administrator access to users, trades and treasury activity.</p>
            </div>

            <div class="admin-login-card relative overflow-hidden rounded-3xl p-7 sm:p-8">
                <div class="relative">
                    <div class="mb-6 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#e7ce79]/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#d4af37]"></span>
                        Secure sign in
                    </div>

                    @if ($firstAdmin ?? false)
                        <div class="mb-5 rounded-xl border border-[#d4af37]/25 bg-[#d4af37]/10 px-4 py-3 text-[11.5px] leading-relaxed text-[#f3e4ad]">
                            No admin account exists yet. The first email and password you sign in with here will become the administrator account for this website.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-[10px] font-bold uppercase tracking-[0.14em] text-white/45">Administrator email</label>
                            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-black/20 px-4 py-3 transition focus-within:border-[#d4af37]/45 focus-within:bg-black/30">
                                <i data-lucide="mail" class="h-4 w-4 shrink-0 text-white/35"></i>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@profitmasstradepro.test" class="w-full border-0 bg-transparent p-0 text-sm text-white placeholder-white/25 outline-none focus:ring-0">
                            </div>
                            @error('email')
                                <p class="mt-2 text-[11px] text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-[10px] font-bold uppercase tracking-[0.14em] text-white/45">Password</label>
                            <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-black/20 px-4 py-3 transition focus-within:border-[#d4af37]/45 focus-within:bg-black/30">
                                <i data-lucide="lock-keyhole" class="h-4 w-4 shrink-0 text-white/35"></i>
                                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password" class="w-full border-0 bg-transparent p-0 text-sm text-white placeholder-white/25 outline-none focus:ring-0">
                            </div>
                            @error('password')
                                <p class="mt-2 text-[11px] text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#d4af37]/35 bg-[#d4af37] px-4 py-3.5 text-sm font-bold text-[#102116] shadow-[0_14px_30px_rgba(212,175,55,0.18)] transition hover:bg-[#e0c25a]">
                            <i data-lucide="shield-check" class="h-4 w-4"></i>
                            Enter control center
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between text-[11px] text-white/35">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 transition hover:text-white/70">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Back to Profit Mass Trade Pro
                </a>
                <a href="{{ route('login') }}" class="transition hover:text-white/70">Member sign in</a>
            </div>
        </div>
    </div>

    @include('partials.profitmasstradepro-toasts')

    <script>
        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>
</body>
</html>
