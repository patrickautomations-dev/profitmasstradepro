<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OrbitX - Direct Access To Crypto Market Investing</title>
    <meta name="description" content="From crypto to digital assets, OrbitX gives accredited investors direct access to exclusive crypto market investment opportunities.">
    <link rel="icon" href="{{ asset('images/logoipsum-custom-logo.svg') }}" type="image/svg+xml">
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
            gap: 12px;
        }
        .loader-dot {
            width: 16px;
            height: 16px;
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
                        <img src="/images/logoipsum-custom-logo.svg" alt="OrbitX" class="h-10 w-auto">
                        <span class="text-xl font-semibold text-gray-900">RBITX</span>
                    </a>
                    <div class="hidden lg:ml-12 lg:flex lg:items-center lg:space-x-8">
                        <a href="/offerings" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Offerings</a>
                        <a href="/invest" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Discover</a>
                        <a href="/resources" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Learn</a>
                        <a href="/about" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">About</a>
                    </div>
                </div>
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="/sign-in" class="text-gray-900 hover:opacity-70 text-sm font-medium transition-opacity">Log In</a>
                    <a href="/sign-up" class="px-6 py-2.5 rounded-lg text-sm font-medium transition-colors text-white" style="background-color: #256A46;">Get Started</a>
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
                    <img src="/images/logoipsum-custom-logo.svg" alt="OrbitX" class="h-8 w-auto">
                    <span class="text-lg font-semibold text-gray-900">RBITX</span>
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
                <a href="/sign-in" class="block text-gray-900 text-base font-medium py-2">Log In</a>
                <a href="/sign-up" class="block w-full text-center bg-gray-900 text-white px-6 py-3 rounded-lg text-base font-medium hover:bg-gray-800">Get Started</a>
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
                        <img src="/images/logoipsum-custom-logo.svg" alt="OrbitX" class="h-8 w-auto">
                        <span class="text-lg font-semibold text-gray-900">RBITX</span>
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
            <div class="pt-8 border-t border-gray-300/50">
                <p class="text-xs text-gray-500">&copy; 2026 OrbitX. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader');
            if (loader) {
                setTimeout(function() {
                    loader.classList.add('hide');
                }, 600);
            }
        });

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
    </script>
</body>
</html>