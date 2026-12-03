@php
    $navUser = session('profitmasstradepro_user');
    $navName = trim($navUser['name'] ?? 'Investor');
    $navFirstName = explode(' ', $navName)[0] ?: 'Investor';
    $navInitials = collect(explode(' ', $navName))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
    $shareImage = asset('images/profitmasstradepro-share.png').'?v='.(filemtime(public_path('images/profitmasstradepro-share.png')) ?: 1);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Profit Mass Trade Pro - Direct Access To Crypto Market Investing')</title>
    <meta name="description" content="@yield('meta_description', 'From crypto to digital assets, Profit Mass Trade Pro gives accredited investors direct access to exclusive crypto market investment opportunities.')">
    <meta name="theme-color" content="#256A46">

    @include('partials.favicon')

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Profit Mass Trade Pro">
    <meta property="og:title" content="@yield('og_title', 'Profit Mass Trade Pro - Direct Access To Crypto Market Investing')">
    <meta property="og:description" content="@yield('og_description', 'From crypto to digital assets, Profit Mass Trade Pro gives accredited investors direct access to exclusive crypto market investment opportunities.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:secure_url" content="{{ $shareImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Profit Mass Trade Pro logo - Direct access to crypto market investing">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Profit Mass Trade Pro - Direct Access To Crypto Market Investing')">
    <meta name="twitter:description" content="@yield('og_description', 'From crypto to digital assets, Profit Mass Trade Pro gives accredited investors direct access to exclusive crypto market investment opportunities.')">
    <meta name="twitter:image" content="{{ $shareImage }}">

    <link rel="stylesheet" href="{{ asset('css/clash-display.css') }}">
    <link rel="stylesheet" href="{{ asset('css/switzer.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        * { font-family: 'Switzer', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Clash Display', 'Switzer', sans-serif; }
        body { background: #f1edeb; }
        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #f1edeb;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        #loader.hide {
            opacity: 0;
            visibility: hidden;
        }
        .loader-dots {
            display: flex;
            gap: 4px;
        }
        .loader-dot {
            width: 26px;
            height: 26px;
            background: #256A46;
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out;
        }
        .loader-dot:nth-child(1) {
            animation-delay: -0.32s;
        }
        .loader-dot:nth-child(2) {
            animation-delay: -0.16s;
        }
        @keyframes bounce {
            0%, 80%, 100% {
                transform: scale(0);
                opacity: 0.5;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
        }
        .user-menu-panel {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(0.97);
            transform-origin: top right;
            pointer-events: none;
            transition:
                opacity 180ms ease,
                transform 240ms cubic-bezier(0.16, 1, 0.3, 1),
                visibility 180ms ease;
            will-change: opacity, transform;
        }
        .user-menu-panel.is-open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .user-menu-chevron {
            transition: transform 240ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        .user-menu-chevron.is-open {
            transform: rotate(180deg);
        }
        @media (prefers-reduced-motion: reduce) {
            .user-menu-panel,
            .user-menu-chevron {
                transition-duration: 1ms;
            }
        }
    </style>
</head>
<body class="bg-[#f1edeb] text-[#1a1a1a] antialiased">
    <div id="loader">
        <div class="loader-dots">
            <div class="loader-dot"></div>
            <div class="loader-dot"></div>
            <div class="loader-dot"></div>
        </div>
    </div>
    <!-- Navigation -->
    <nav class="bg-transparent backdrop-blur-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <a href="/" class="flex items-center gap-1">
                        <img src="/images/logoipsum-custom-logo.svg" alt="Profit Mass Trade Pro" class="h-10 w-auto">
                        <span class="text-xl font-semibold text-gray-900">Profit Mass Trade Pro</span>
                    </a>
                    <div class="hidden lg:ml-12 lg:flex lg:items-center lg:space-x-8">
                        <a href="/offerings" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Offerings</a>
                        <a href="/invest" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Discover</a>
                        <a href="/resources" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Learn</a>
                        <a href="/about" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">About</a>
                    </div>
                </div>
                <div class="hidden lg:flex items-center space-x-6">
                    @if ($navUser)
                        <div class="relative" id="userMenu">
                            <button type="button" id="userMenuButton" aria-haspopup="true" aria-expanded="false" class="group flex items-center gap-3 rounded-full border border-gray-900/10 bg-white/55 py-1.5 pl-1.5 pr-3 shadow-sm backdrop-blur transition-all duration-200 hover:border-[#256A46]/25 hover:bg-white/80 hover:shadow-md">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#256A46] text-xs font-bold tracking-wide text-white shadow-inner">
                                    {{ $navInitials ?: 'OX' }}
                                </span>
                                <span class="flex flex-col items-start text-left leading-tight">
                                    <span class="flex items-center gap-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#256A46]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                        Signed in
                                    </span>
                                    <span class="max-w-[110px] truncate text-sm font-semibold text-gray-900">{{ $navFirstName }}</span>
                                </span>
                                <svg id="userMenuChevron" class="user-menu-chevron h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div id="userMenuPanel" class="user-menu-panel absolute right-0 top-full mt-3 w-72 origin-top-right rounded-2xl border border-gray-900/10 bg-[#fbfaf8] p-2 shadow-[0_24px_60px_rgba(20,45,32,0.18)]">
                                <div class="flex items-center gap-3 rounded-xl bg-white px-3 py-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#256A46] text-xs font-bold text-white">{{ $navInitials ?: 'OX' }}</span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold text-gray-900">{{ $navName }}</span>
                                        <span class="block truncate text-xs text-gray-500">{{ $navUser['email'] ?? '' }}</span>
                                    </span>
                                    <span class="ml-auto flex items-center gap-1 rounded-full bg-[#256A46]/10 px-2 py-1 text-[9px] font-bold uppercase tracking-wider text-[#256A46]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                        Online
                                    </span>
                                </div>

                                <div class="mt-2 space-y-1">
                                    <a href="/dashboard" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-[#256A46]/10 hover:text-[#1f583b]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10.5L12 3l9 7.5M5 9.5V21h14V9.5M9 21v-6h6v6"/></svg>
                                        Dashboard
                                    </a>
                                    <a href="/trade" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-[#256A46]/10 hover:text-[#1f583b]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V9m6 10V5m6 14v-7m4 7V3"/></svg>
                                        Trading terminal
                                    </a>
                                    <a href="/deposits-history" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-[#256A46]/10 hover:text-[#1f583b]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h10"/></svg>
                                        Transactions
                                    </a>
                                    <a href="/profile" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-[#256A46]/10 hover:text-[#1f583b]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 1116 0"/></svg>
                                        Profile settings
                                    </a>
                                </div>

                                <div class="my-1.5 h-px bg-gray-900/10"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-600 transition-all duration-150 hover:bg-red-50">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17l5-5-5-5M20 12H9M12 4H5v16h7"/></svg>
                                        Log out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/sign-in" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Log In</a>
                        <a href="/sign-up" class="px-6 py-2.5 rounded-lg text-sm font-medium transition-colors text-white" style="background-color: #256A46;">Get Started</a>
                    @endif
                </div>
                <button id="mobileMenuBtn" class="lg:hidden p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Sidebar -->
    <div id="mobileSidebar" class="fixed inset-0 z-[100] hidden">
        <div id="mobileSidebarOverlay" class="absolute inset-0 bg-black/50"></div>
        <div id="mobileSidebarContent" class="absolute right-0 top-0 h-full w-80 bg-[#f1edeb] shadow-xl transform translate-x-full transition-transform duration-300 ease-in-out">
            <div class="flex items-center justify-between p-6 border-b border-gray-300/50">
                <div class="flex items-center gap-1">
                    <img src="/images/logoipsum-custom-logo.svg" alt="Profit Mass Trade Pro" class="h-8 w-auto">
                    <span class="text-lg font-semibold text-gray-900">Profit Mass Trade Pro</span>
                </div>
                <button id="mobileSidebarClose" class="p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <nav class="p-6 space-y-4">
                <a href="/offerings" class="block text-gray-900 text-base font-medium py-2">Offerings</a>
                <a href="/invest" class="block text-gray-900 text-base font-medium py-2">Discover</a>
                <a href="/resources" class="block text-gray-900 text-base font-medium py-2">Learn</a>
                <a href="/about" class="block text-gray-900 text-base font-medium py-2">About</a>
                <hr class="border-gray-300/50 my-6">
                @if ($navUser)
                    <div class="rounded-2xl border border-gray-900/10 bg-white/60 p-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#256A46] text-sm font-bold text-white">{{ $navInitials ?: 'OX' }}</span>
                            <span class="min-w-0">
                                <span class="flex items-center gap-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-[#256A46]">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                    Signed in
                                </span>
                                <span class="block truncate text-sm font-semibold text-gray-900">{{ $navName }}</span>
                                <span class="block truncate text-[11px] text-gray-500">{{ $navUser['email'] ?? '' }}</span>
                            </span>
                        </div>
                        <div class="mt-4 space-y-1">
                            <a href="/dashboard" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-[#256A46]/10 hover:text-[#1f583b]">Dashboard</a>
                            <a href="/trade" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-[#256A46]/10 hover:text-[#1f583b]">Trading terminal</a>
                            <a href="/deposits-history" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-[#256A46]/10 hover:text-[#1f583b]">Transactions</a>
                            <a href="/profile" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-[#256A46]/10 hover:text-[#1f583b]">Profile settings</a>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg bg-red-50 px-3 py-2.5 text-left text-sm font-semibold text-red-600 transition hover:bg-red-100">Log out</button>
                        </form>
                    </div>
                @else
                    <a href="/sign-in" class="block text-gray-900 text-base font-medium py-2">Log In</a>
                    <a href="/sign-up" class="block w-full text-center bg-gray-900 text-white px-6 py-3 rounded-lg text-base font-medium hover:bg-gray-800">Get Started</a>
                @endif
            </nav>
        </div>
    </div>

    @yield('content')

    <!-- Footer -->
    <footer class="mt-32 pb-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-2 md:grid-cols-6 gap-8 mb-12">
                <div class="col-span-2 md:col-span-2">
                    <div class="flex items-center gap-1">
                        <img src="/images/logoipsum-custom-logo.svg" alt="Profit Mass Trade Pro" class="h-8 w-auto">
                        <span class="text-lg font-semibold text-gray-900">Profit Mass Trade Pro</span>
                    </div>
                    <p class="mt-4 text-sm text-gray-600 leading-relaxed">Direct access to crypto and digital asset markets.</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Platform</h3>
                    <ul class="space-y-3">
                        <li><a href="/offerings" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Offerings</a></li>
                        <li><a href="/invest" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Discover</a></li>
                        <li><a href="/resources" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Learn</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Company</h3>
                    <ul class="space-y-3">
                        <li><a href="/about" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">About</a></li>
                        <li><a href="/contact" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Contact us</a></li>
                        <li><a href="/about/member-testimonials" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Testimonials</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Resources</h3>
                    <ul class="space-y-3">
                        <li><a href="/faqs" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">FAQs</a></li>
                        <li><a href="/glossary" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Glossary</a></li>
                        <li><a href="/resources" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Resources</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Legal</h3>
                    <ul class="space-y-3">
                        <li><a href="/legal/terms" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Terms of use</a></li>
                        <li><a href="/legal/privacy-policy" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Privacy policy</a></li>
                        <li><a href="/legal/disclosures" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">Disclosures & disclaimers</a></li>
                    </ul>
                </div>
            </div>
            <div class="flex flex-col gap-2 border-t border-gray-300/50 pt-8 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-gray-500">&copy; 2026 Profit Mass Trade Pro. All rights reserved.</p>
                <a href="{{ route('admin.login') }}" class="text-xs font-medium text-gray-500 transition-colors hover:text-[#256A46]">Admin login</a>
            </div>
        </div>
    </footer>

    <script>
        function hideLoader() {
            const loader = document.getElementById('loader');
            if (!loader || loader.classList.contains('hide')) return;
            loader.classList.add('hide');
            window.setTimeout(function() {
                loader.style.display = 'none';
            }, 600);
        }

        if (document.readyState === 'complete') {
            window.setTimeout(hideLoader, 600);
        } else {
            window.addEventListener('load', function() {
                window.setTimeout(hideLoader, 600);
            });
            document.addEventListener('DOMContentLoaded', function() {
                window.setTimeout(hideLoader, 1200);
            });
        }

        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');
        const mobileSidebarContent = document.getElementById('mobileSidebarContent');
        const mobileSidebarClose = document.getElementById('mobileSidebarClose');

        mobileMenuBtn?.addEventListener('click', () => {
            mobileSidebar.classList.remove('hidden');
            setTimeout(() => mobileSidebarContent.classList.remove('translate-x-full'), 10);
        });

        const closeSidebar = () => {
            mobileSidebarContent.classList.add('translate-x-full');
            setTimeout(() => mobileSidebar.classList.add('hidden'), 300);
        };

        mobileSidebarOverlay?.addEventListener('click', closeSidebar);
        mobileSidebarClose?.addEventListener('click', closeSidebar);

        const userMenu = document.getElementById('userMenu');
        const userMenuButton = document.getElementById('userMenuButton');
        const userMenuPanel = document.getElementById('userMenuPanel');
        const userMenuChevron = document.getElementById('userMenuChevron');

        const setUserMenu = (open) => {
            if (!userMenuButton || !userMenuPanel) return;
            userMenuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
            userMenuPanel.classList.toggle('is-open', open);
            userMenuChevron?.classList.toggle('is-open', open);
        };

        userMenuButton?.addEventListener('click', (event) => {
            event.stopPropagation();
            setUserMenu(!userMenuPanel.classList.contains('is-open'));
        });

        document.addEventListener('click', (event) => {
            if (userMenu && !userMenu.contains(event.target)) {
                setUserMenu(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setUserMenu(false);
            }
        });
    </script>
</body>
</html>