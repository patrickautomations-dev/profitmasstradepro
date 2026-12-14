@php
    $user = $user ?? session('profitmasstradepro_user', [
        'name' => 'Member',
        'email' => '',
        'phone' => '',
        'country' => '',
    ]);
    $activeNav = 'bg-white/10 text-white';
    $idleNav = 'text-white/60 hover:bg-white/10 hover:text-white';
    $kycStatus = session('profitmasstradepro_kyc.status', 'not_submitted');
    $headerWallet = app(\App\Services\TradingWallet::class);
    $headerAvailable = $headerWallet->balance();
    $headerRealized = $headerWallet->realizedPnl();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard - Profit Mass Trade Pro')</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }

        .dash-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #fff;
            background-image: linear-gradient(160deg, rgba(6, 20, 14, 0.55) 0%, rgba(6, 20, 14, 0.86) 100%), url('{{ asset('images/crowdstreet-cta-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            box-shadow: 0 10px 30px rgba(18, 55, 84, 0.10);
        }

        .stat-card:nth-child(1) { background-position: 15% center; }
        .stat-card:nth-child(2) { background-position: 40% center; }
        .stat-card:nth-child(3) { background-position: 65% center; }
        .stat-card:nth-child(4) { background-position: 90% center; }

        .sidebar-link {
            position: relative;
        }

        .sidebar-tooltip {
            position: absolute;
            left: calc(100% + 14px);
            top: 50%;
            z-index: 60;
            transform: translateY(-50%) translateX(-4px);
            white-space: nowrap;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background-color: #256A46;
            padding: 7px 11px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.01em;
            color: #fff;
            opacity: 0;
            pointer-events: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.22);
            transition: opacity 150ms ease, transform 150ms ease;
        }

        .sidebar-tooltip::before {
            content: '';
            position: absolute;
            right: 100%;
            top: 50%;
            transform: translateY(-50%);
            border-width: 5px;
            border-style: solid;
            border-color: transparent #256A46 transparent transparent;
        }

        .sidebar-link:hover .sidebar-tooltip,
        .sidebar-link:focus-visible .sidebar-tooltip {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }

        @media (max-width: 767px) {
            #sidebar.flex {
                width: 17rem;
                align-items: stretch;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            #sidebar.flex .sidebar-nav {
                align-items: stretch;
            }

            #sidebar.flex .sidebar-link,
            #sidebar.flex form button {
                width: 100%;
                justify-content: flex-start;
                gap: 0.75rem;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            #sidebar.flex form {
                width: 100%;
            }

            #sidebar.flex .sidebar-tooltip {
                position: static;
                left: auto;
                top: auto;
                display: inline;
                transform: none;
                border: 0;
                border-radius: 0;
                background: transparent;
                padding: 0;
                font-size: 14px;
                font-weight: 500;
                opacity: 1;
                box-shadow: none;
            }

            #sidebar.flex .sidebar-tooltip::before {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f2f3f8] text-[#282a3c] antialiased">
    <div class="min-h-screen">
        <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 md:hidden"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 hidden w-[76px] flex-col items-center overflow-y-auto bg-[#256A46] py-5 md:flex">
            <a href="/" class="mb-7 flex h-11 w-11 items-center justify-center rounded-xl bg-white">
                <img src="{{ asset('images/logoipsum-custom-logo.svg') }}" alt="Profit Mass Trade Pro" class="h-7 w-7">
            </a>

            <nav class="sidebar-nav flex flex-1 flex-col items-center gap-2">
                <a href="{{ route('dashboard') }}" aria-label="Dashboard" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('dashboard') ? $activeNav : $idleNav }}">
                    <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Dashboard</span>
                </a>
                <a href="{{ route('investment.plan') }}" aria-label="Investment Plans" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('investment.*') ? $activeNav : $idleNav }}">
                    <i data-lucide="pie-chart" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Investment Plans</span>
                </a>
                <a href="{{ route('deposit.show') }}" aria-label="Deposit" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('deposit.*') || request()->routeIs('withdraw.*') ? $activeNav : $idleNav }}">
                    <i data-lucide="arrow-down-to-line" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Deposit</span>
                </a>
                <a href="{{ route('trade') }}" aria-label="Trade" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('trade.*') ? $activeNav : $idleNav }}">
                    <i data-lucide="candlestick-chart" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Trade</span>
                </a>
                <a href="{{ route('options') }}" aria-label="Options" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('options.*') ? $activeNav : $idleNav }}">
                    <i data-lucide="badge-percent" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Options</span>
                </a>
                <a href="{{ route('buy-crypto') }}" aria-label="Buy Crypto" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('buy-crypto') ? $activeNav : $idleNav }}">
                    <i data-lucide="bitcoin" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Buy Crypto</span>
                </a>
                <a href="{{ route('stock-trading') }}" aria-label="Stock Trading" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('stock-trading') ? $activeNav : $idleNav }}">
                    <i data-lucide="line-chart" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Stock Trading</span>
                </a>
                <a href="{{ route('transactions.deposits') }}" aria-label="Transactions" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('transactions.*') ? $activeNav : $idleNav }}">
                    <i data-lucide="database" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Transactions</span>
                </a>
                <a href="{{ route('kyc.status') }}" aria-label="KYC Verification" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('kyc.*') ? $activeNav : $idleNav }}">
                    <i data-lucide="badge-check" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">KYC Verification</span>
                </a>
                <a href="{{ route('profile') }}" aria-label="Profile" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg transition {{ request()->routeIs('profile*') ? $activeNav : $idleNav }}">
                    <i data-lucide="user" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Profile</span>
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" aria-label="Logout" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="power" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Logout</span>
                </button>
            </form>
        </aside>

        <div class="min-h-screen md:pl-[76px]">
            <header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
                <div class="flex h-16 items-center justify-between px-4 md:px-8">
                    <div class="flex items-center gap-3">
                        <button id="sidebarToggle" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 md:hidden" aria-label="Open menu">
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>
                        <a href="/" class="flex items-center gap-2">
                            <img src="{{ asset('images/logoipsum-custom-logo.svg') }}" alt="Profit Mass Trade Pro" class="h-9 w-auto">
                            <span class="text-lg font-semibold text-gray-900">Profit Mass Trade Pro</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <button type="button" class="relative rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700" aria-label="Notifications">
                            <i data-lucide="bell" class="h-5 w-5"></i>
                            <span class="absolute right-1.5 top-1.5 flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#256A46] opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-[#256A46]"></span>
                            </span>
                        </button>

                        <div class="relative">
                            <button id="userMenuBtn" type="button" class="flex items-center gap-2 rounded-lg px-2 py-1.5 transition hover:bg-gray-100 sm:gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold text-white" style="background-color: #256A46;">
                                    {{ mb_strtoupper(mb_substr($user['name'], 0, 1)) }}
                                </span>
                                <span class="hidden text-left sm:block">
                                    <span class="block text-sm font-semibold leading-tight text-gray-900">{{ $user['name'] }}</span>
                                    <span class="block text-xs leading-tight text-gray-500">{{ $user['email'] }}</span>
                                </span>
                                <i data-lucide="chevron-down" class="h-4 w-4 text-gray-400"></i>
                            </button>

                            <div id="userMenuDropdown" class="absolute right-0 mt-2 hidden w-64 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
                                <div class="border-b border-gray-100 px-4 py-3">
                                    <p class="text-sm font-semibold text-gray-900">{{ $user['name'] }}</p>
                                    <p class="truncate text-xs text-gray-500">{{ $user['email'] }}</p>
                                    <div class="mt-3 grid grid-cols-2 gap-3 text-xs">
                                        <div>
                                            <p class="text-gray-500">Available</p>
                                            <p class="mt-0.5 font-semibold text-gray-900">${{ number_format($headerAvailable, 2) }} USD</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-500">Total Profits</p>
                                            <p class="mt-0.5 font-semibold {{ $headerRealized >= 0 ? 'text-gray-900' : 'text-red-600' }}">{{ $headerRealized >= 0 ? '' : '-' }}${{ number_format(abs($headerRealized), 2) }} USD</p>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                                    <i data-lucide="user" class="h-4 w-4 text-gray-400"></i> Profile
                                </a>
                                <a href="{{ route('transactions.deposits') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                                    <i data-lucide="history" class="h-4 w-4 text-gray-400"></i> History
                                </a>
                                <a href="{{ route('kyc.status') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                                    <i data-lucide="badge-check" class="h-4 w-4 text-gray-400"></i> KYC Verification
                                </a>
                                <form action="{{ route('logout') }}" method="POST" class="border-t border-gray-100">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50">
                                        <i data-lucide="log-out" class="h-4 w-4"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            @if ($kycStatus !== 'verified' && ! request()->routeIs('kyc.*'))
                <div class="border-b border-amber-200 bg-amber-50">
                    <div class="mx-auto flex max-w-[1400px] flex-col gap-2 px-4 py-3 sm:flex-row sm:items-center sm:justify-between md:px-8">
                        <div class="flex items-start gap-2.5">
                            <i data-lucide="shield-alert" class="mt-0.5 h-4 w-4 flex-shrink-0 text-amber-600"></i>
                            <p class="text-sm text-amber-800">
                                @if ($kycStatus === 'pending')
                                    Your KYC is under review. You can browse every market, but trading and withdrawals unlock once verification completes.
                                @else
                                    You can browse every market now. Complete KYC to unlock trading and withdrawals.
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('kyc.status') }}" class="w-fit rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-800 transition hover:bg-amber-100">
                            {{ $kycStatus === 'pending' ? 'View status' : 'Verify now' }}
                        </a>
                    </div>
                </div>
            @endif

            <div class="border-b border-gray-200 bg-white">
                <div class="flex flex-col gap-1 px-4 py-5 sm:flex-row sm:items-center sm:justify-between md:px-8">
                    <p class="text-sm text-gray-500">Welcome Back, <span class="font-semibold text-gray-900">{{ $user['name'] }}</span></p>
                    <nav class="flex items-center gap-2 text-xs text-gray-400">
                        <span>Home</span>
                        <span>/</span>
                        <span class="font-medium text-gray-600">@yield('breadcrumb', 'Dashboard')</span>
                    </nav>
                </div>
            </div>

            <main class="p-4 md:p-8">
                <div class="mx-auto max-w-[1400px] space-y-6">
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-gray-200 px-4 py-6 md:px-8">
                <div class="mx-auto flex max-w-[1400px] flex-col gap-2 text-sm text-gray-500 sm:flex-row sm:items-center sm:justify-between">
                    <p>&copy; 2026 Profit Mass Trade Pro. All rights reserved.</p>
                    <p>Need help? <a href="/contact" class="font-medium text-[#256A46] hover:underline">Contact support</a></p>
                </div>
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();

            const userMenuBtn = document.getElementById('userMenuBtn');
            const userMenuDropdown = document.getElementById('userMenuDropdown');

            userMenuBtn?.addEventListener('click', function (event) {
                event.stopPropagation();
                userMenuDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function () {
                userMenuDropdown?.classList.add('hidden');
            });

            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const sidebarToggle = document.getElementById('sidebarToggle');

            sidebarToggle?.addEventListener('click', function () {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex');
                sidebarOverlay.classList.remove('hidden');
            });

            function closeSidebar() {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex');
                sidebarOverlay.classList.add('hidden');
            }

            sidebarOverlay?.addEventListener('click', closeSidebar);

        });
    </script>
    @include('partials.profitmasstradepro-toasts')
    @include('partials.kyc-confetti')
    @stack('scripts')
</body>
</html>
