@php
    $kycStatus = session('profitmasstradepro_kyc.status', 'not_submitted');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Profit Mass Trade Pro</title>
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
    </style>
</head>
<body class="bg-[#f2f3f8] text-[#282a3c] antialiased">
    <div class="min-h-screen">
        <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 md:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 hidden w-[76px] flex-col items-center bg-[#256A46] py-5 md:flex">
            <a href="/" class="mb-7 flex h-11 w-11 items-center justify-center rounded-xl bg-white">
                <img src="{{ asset('images/logoipsum-custom-logo.svg') }}" alt="Profit Mass Trade Pro" class="h-7 w-7">
            </a>

            <nav class="flex flex-1 flex-col items-center gap-2">
                <a href="{{ route('dashboard') }}" aria-label="Dashboard" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-white/20">
                    <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Dashboard</span>
                </a>
                <a href="{{ route('investment.plan') }}" aria-label="Investment Plans" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="pie-chart" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Investment Plans</span>
                </a>
                <a href="{{ route('deposit.show') }}" aria-label="Deposit" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="arrow-down-to-line" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Deposit</span>
                </a>
                <a href="{{ route('trade') }}" aria-label="Trade" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="candlestick-chart" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Trade</span>
                </a>
                <a href="{{ route('options') }}" aria-label="Options" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="badge-percent" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Options</span>
                </a>
                <a href="{{ route('buy-crypto') }}" aria-label="Buy Crypto" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="bitcoin" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Buy Crypto</span>
                </a>
                <a href="{{ route('stock-trading') }}" aria-label="Stock Trading" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="line-chart" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Stock Trading</span>
                </a>
                <a href="{{ route('transactions.deposits') }}" aria-label="Transactions" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="database" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">Transactions</span>
                </a>
                <a href="{{ route('kyc.status') }}" aria-label="KYC Verification" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
                    <i data-lucide="badge-check" class="h-5 w-5"></i>
                    <span class="sidebar-tooltip" aria-hidden="true">KYC Verification</span>
                </a>
                <a href="{{ route('profile') }}" aria-label="Profile" class="sidebar-link flex h-11 w-11 items-center justify-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-white">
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
            <!-- Header -->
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
                                            <p class="mt-0.5 font-semibold text-gray-900">${{ number_format((float) $available, 2) }} USD</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-500">Realized Profits</p>
                                            <p class="mt-0.5 font-semibold {{ $realizedPnl < 0 ? 'text-red-600' : 'text-gray-900' }}">${{ number_format((float) $realizedPnl, 2) }} USD</p>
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

            <!-- Page title -->
            <div class="border-b border-gray-200 bg-white">
                <div class="flex flex-col gap-1 px-4 py-5 sm:flex-row sm:items-center sm:justify-between md:px-8">
                    <p class="text-sm text-gray-500">Welcome Back, <span class="font-semibold text-gray-900">{{ $user['name'] }}</span></p>
                    <nav class="flex items-center gap-2 text-xs text-gray-400">
                        <span>Home</span>
                        <span>/</span>
                        <span class="font-medium text-gray-600">Dashboard</span>
                    </nav>
                </div>
            </div>

            <!-- Content -->
            <main class="p-4 md:p-8">
                <div class="mx-auto max-w-[1400px] space-y-6">
                    <!-- Quick actions -->
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-3">
                            <a href="{{ route('deposit.show') }}" class="flex items-center justify-center gap-2 border-b border-gray-100 px-4 py-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 sm:border-b-0 sm:border-r">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="arrow-down-to-line" class="h-4 w-4"></i></span>
                                Deposit
                            </a>
                            <a href="{{ route('investment.plan') }}" class="flex items-center justify-center gap-2 border-b border-gray-100 px-4 py-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 sm:border-b-0 sm:border-r">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="pie-chart" class="h-4 w-4"></i></span>
                                Invest
                            </a>
                            <a href="{{ route('kyc.status') }}" class="flex items-center justify-center gap-2 px-4 py-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="badge-check" class="h-4 w-4"></i></span>
                                KYC
                            </a>
                        </div>
                    </div>

                    <!-- Trading signal -->
                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]">
                                    <i data-lucide="radio" class="h-5 w-5"></i>
                                </span>
                                <div>
                                    <h3 class="text-base font-semibold text-gray-900">Trading Signal</h3>
                                    <p class="text-sm text-gray-500">Signal strength grows with every confirmed deposit.</p>
                                </div>
                            </div>
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl font-semibold tracking-tight text-[#256A46]" data-signal-strength>{{ rtrim(rtrim(number_format($signalStrength, 1, '.', ''), '0'), '.') }}%</span>
                            </div>
                        </div>

                        <div class="mt-5 h-3 w-full overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full bg-[#256A46] transition-all duration-500" style="width: {{ $signalStrength }}%"></div>
                        </div>
                    </div>

                    <!-- Profile + wallet -->
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div id="profile" class="dash-card p-6">
                            <div class="flex items-center gap-4">
                                <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-2xl font-semibold">
                                    {{ mb_strtoupper(mb_substr($user['name'], 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm text-white/70">Welcome, <span class="inline-block">&#128075;</span></p>
                                    <h2 class="truncate text-xl font-semibold">{{ $user['name'] }}</h2>
                                    <p class="truncate text-sm text-white/70">{{ $user['email'] }}</p>
                                    <p class="text-sm text-white/70">{{ $user['phone'] ?? '+1 224 783 992' }}</p>
                                </div>
                            </div>

                            <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-white/15 pt-5">
                                <div>
                                    <dt class="text-xs uppercase tracking-wide text-white/55">Country</dt>
                                    <dd class="mt-1 text-sm font-medium">{{ $user['country'] ?? 'United States' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs uppercase tracking-wide text-white/55">Status</dt>
                                    <dd class="mt-1 inline-flex items-center gap-1.5 text-sm font-medium text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> Active
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs uppercase tracking-wide text-white/55">Trade interest</dt>
                                    <dd class="mt-1 text-sm font-medium">{{ $tradeType }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs uppercase tracking-wide text-white/55">Planned investment</dt>
                                    <dd class="mt-1 text-sm font-medium">${{ number_format($amount, 2) }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div id="wallet" class="dash-card p-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold">Wallet</h3>
                                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/80">USD</span>
                            </div>

                            <p class="mt-5 text-sm text-white/60">Available USD</p>
                            <p class="text-3xl font-semibold tracking-tight">${{ number_format((float) $available, 2) }}</p>
                            <p class="mt-1 text-xs text-white/45">{{ $openPositions }} open {{ \Illuminate\Support\Str::plural('position', $openPositions) }}</p>

                            <div class="mt-6 grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-white/60">Minimum Deposit</p>
                                    <p class="mt-1 text-lg font-semibold">$500</p>
                                </div>
                                <div>
                                    <p class="text-sm text-white/60">Available Balance</p>
                                    <p class="mt-1 text-lg font-semibold">${{ number_format((float) $available, 2) }}</p>
                                </div>
                            </div>

                            <div class="mt-6 flex gap-3">
                                <a href="{{ route('deposit.show') }}" class="flex-1 rounded-lg bg-white px-4 py-2.5 text-center text-sm font-semibold text-[#123754] transition hover:bg-white/90">Deposit</a>
                                <a href="{{ route('investment.plan') }}" class="flex-1 rounded-lg border border-white/30 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-white/10">Invest</a>
                            </div>
                        </div>
                    </div>

                    <!-- KYC -->
                    <div id="kyc" class="dash-card flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-white/15">
                                <i data-lucide="{{ $kycStatus === 'verified' ? 'shield-check' : 'badge-check' }}" class="h-6 w-6"></i>
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-semibold">
                                        {{ $kycStatus === 'verified' ? 'Identity Verified' : ($kycStatus === 'pending' ? 'Verification Pending' : 'Identity Not Verified') }}
                                    </h3>
                                    <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide {{ $kycStatus === 'verified' ? 'bg-emerald-400/20 text-emerald-200' : 'bg-amber-400/20 text-amber-200' }}">
                                        {{ $kycStatus === 'verified' ? 'Verified' : ($kycStatus === 'pending' ? 'Pending review' : 'Not submitted') }}
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-white/70">
                                    @if ($kycStatus === 'verified')
                                        Your account is fully verified. Trading, investing, and withdrawals are unlocked.
                                    @elseif ($kycStatus === 'pending')
                                        Your documents are under review. Trading, investing, and withdrawals are locked until approval.
                                    @else
                                        Complete your KYC to unlock trading, investing, and withdrawals.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('kyc.status') }}" class="rounded-lg bg-white px-5 py-2.5 text-center text-sm font-semibold text-[#123754] transition hover:bg-white/90">
                            {{ $kycStatus === 'pending' ? 'View Status' : ($kycStatus === 'verified' ? 'View Status' : 'Verify Now') }}
                        </a>
                    </div>

                    <!-- Market ticker -->
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <div class="tradingview-widget-container">
                            <div class="tradingview-widget-container__widget"></div>
                            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
                            {
                                "symbols": [
                                    { "proName": "FOREXCOM:SPXUSD", "title": "S&P 500" },
                                    { "proName": "FOREXCOM:NSXUSD", "title": "Nasdaq 100" },
                                    { "proName": "FX_IDC:EURUSD", "title": "EUR/USD" },
                                    { "proName": "BITSTAMP:BTCUSD", "title": "BTC/USD" },
                                    { "proName": "BITSTAMP:ETHUSD", "title": "ETH/USD" }
                                ],
                                "showSymbolLogo": true,
                                "colorTheme": "light",
                                "isTransparent": false,
                                "displayMode": "regular",
                                "locale": "en"
                            }
                            </script>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                        <div class="stat-card dash-card p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold uppercase tracking-wider text-white/55">Balance</p>
                                <i data-lucide="wallet" class="h-4 w-4 text-white/45"></i>
                            </div>
                            <p class="mt-3 text-2xl font-semibold tracking-tight">${{ number_format((float) $available, 2) }}</p>
                            <p class="mt-1 text-xs text-white/55">Available capital</p>
                        </div>
                        <div class="stat-card dash-card p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold uppercase tracking-wider text-white/55">Realized Profits</p>
                                <i data-lucide="trending-up" class="h-4 w-4 text-white/45"></i>
                            </div>
                            <p class="mt-3 text-2xl font-semibold tracking-tight {{ $realizedPnl < 0 ? 'text-red-300' : '' }}">{{ $realizedPnl < 0 ? '-$' : '$' }}{{ number_format(abs((float) $realizedPnl), 2) }}</p>
                            <p class="mt-1 text-xs text-white/55">Credited from closed positions</p>
                        </div>
                        <div class="stat-card dash-card p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold uppercase tracking-wider text-white/55">Last Deposit</p>
                                <i data-lucide="arrow-down-to-line" class="h-4 w-4 text-white/45"></i>
                            </div>
                            <p class="mt-3 text-2xl font-semibold tracking-tight">${{ number_format((float) ($lastDeposit['amount'] ?? 0), 2) }}</p>
                            <p class="mt-1 text-xs text-white/55">{{ $lastDeposit ? ($lastDeposit['status'] ?? 'Credited').' · '.\Illuminate\Support\Carbon::parse($lastDeposit['date'])->format('M j, H:i') : 'No deposits yet' }}</p>
                        </div>
                        <div class="stat-card dash-card p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold uppercase tracking-wider text-white/55">Last Withdrawal</p>
                                <i data-lucide="arrow-up-from-line" class="h-4 w-4 text-white/45"></i>
                            </div>
                            <p class="mt-3 text-2xl font-semibold tracking-tight">${{ number_format((float) ($lastWithdrawal['amount'] ?? 0), 2) }}</p>
                            <p class="mt-1 text-xs text-white/55">{{ $lastWithdrawal ? ($lastWithdrawal['status'] ?? 'Pending').' · '.\Illuminate\Support\Carbon::parse($lastWithdrawal['date'])->format('M j, H:i') : 'No withdrawals yet' }}</p>
                        </div>
                    </div>

                    <!-- Market overview -->
                    <div id="market" class="overflow-hidden rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Market overview</h2>
                                <p class="text-sm text-gray-500">Live prices across global markets</p>
                            </div>
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#256A46]/10 px-3 py-1 text-xs font-semibold text-[#256A46]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span> Live
                            </span>
                        </div>
                        <div class="tradingview-widget-container">
                            <div class="tradingview-widget-container__widget"></div>
                            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
                            {
                                "colorTheme": "light",
                                "dateRange": "12M",
                                "showChart": true,
                                "locale": "en",
                                "largeChartUrl": "",
                                "isTransparent": false,
                                "showSymbolLogo": true,
                                "showFloatingTooltip": false,
                                "width": "100%",
                                "height": "660",
                                "plotLineColorGrowing": "rgba(37, 106, 70, 1)",
                                "plotLineColorFalling": "rgba(37, 106, 70, 1)",
                                "gridLineColor": "rgba(240, 243, 250, 0)",
                                "scaleFontColor": "rgba(106, 109, 120, 1)",
                                "belowLineFillColorGrowing": "rgba(37, 106, 70, 0.12)",
                                "belowLineFillColorFalling": "rgba(37, 106, 70, 0.12)",
                                "belowLineFillColorGrowingBottom": "rgba(37, 106, 70, 0)",
                                "belowLineFillColorFallingBottom": "rgba(37, 106, 70, 0)",
                                "symbolActiveColor": "rgba(37, 106, 70, 0.12)",
                                "tabs": [
                                    {
                                        "title": "Indices",
                                        "symbols": [
                                            { "s": "FOREXCOM:SPXUSD", "d": "S&P 500" },
                                            { "s": "FOREXCOM:NSXUSD", "d": "US 100" },
                                            { "s": "FOREXCOM:DJI", "d": "Dow 30" },
                                            { "s": "INDEX:NKY", "d": "Nikkei 225" },
                                            { "s": "INDEX:DEU40", "d": "DAX Index" },
                                            { "s": "FOREXCOM:UKXGBP", "d": "UK 100" }
                                        ],
                                        "originalTitle": "Indices"
                                    },
                                    {
                                        "title": "Futures",
                                        "symbols": [
                                            { "s": "CME_MINI:ES1!", "d": "S&P 500" },
                                            { "s": "CME:6E1!", "d": "Euro" },
                                            { "s": "COMEX:GC1!", "d": "Gold" },
                                            { "s": "NYMEX:CL1!", "d": "WTI Crude Oil" },
                                            { "s": "NYMEX:NG1!", "d": "Gas" },
                                            { "s": "CBOT:ZC1!", "d": "Corn" }
                                        ],
                                        "originalTitle": "Futures"
                                    },
                                    {
                                        "title": "Forex",
                                        "symbols": [
                                            { "s": "FX:EURUSD", "d": "EUR to USD" },
                                            { "s": "FX:GBPUSD", "d": "GBP to USD" },
                                            { "s": "FX:USDJPY", "d": "USD to JPY" },
                                            { "s": "FX:USDCHF", "d": "USD to CHF" },
                                            { "s": "FX:AUDUSD", "d": "AUD to USD" },
                                            { "s": "FX:USDCAD", "d": "USD to CAD" }
                                        ],
                                        "originalTitle": "Forex"
                                    }
                                ]
                            }
                            </script>
                        </div>
                    </div>

                    <!-- Affiliate -->
                    <div class="dash-card p-6">
                        <div class="grid gap-6 lg:grid-cols-2 lg:items-center">
                            <div>
                                <h3 class="text-lg font-semibold">Affiliate Program</h3>
                                <p class="mt-2 text-sm leading-relaxed text-white/70">Copy and paste this link to send to friends or use in your articles. When users sign up using this link, your account will be credited with a 3% referral bonus.</p>
                            </div>
                            <div>
                                <label for="pvReferral" class="text-sm font-medium text-white/80">Share your link</label>
                                <div class="mt-2 flex">
                                    <input id="pvReferral" type="text" readonly value="{{ url('/sign-up') }}?referral={{ $referralCode }}" class="w-full rounded-l-lg border border-r-0 border-white/20 bg-white/10 px-4 py-2.5 text-sm text-white focus:outline-none">
                                    <button id="copyReferral" type="button" class="rounded-r-lg bg-white px-4 py-2.5 text-sm font-semibold text-[#123754] transition hover:bg-white/90">Copy</button>
                                </div>
                            </div>
                        </div>
                    </div>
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

            const referralInput = document.getElementById('pvReferral');
            const copyButton = document.getElementById('copyReferral');

            copyButton?.addEventListener('click', function () {
                if (!referralInput) return;

                const done = function () {
                    copyButton.textContent = 'Copied';
                    setTimeout(function () {
                        copyButton.textContent = 'Copy';
                    }, 1500);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(referralInput.value).then(done).catch(function () {
                        referralInput.select();
                        document.execCommand('copy');
                        done();
                    });
                } else {
                    referralInput.select();
                    document.execCommand('copy');
                    done();
                }
            });
        });
    </script>
    @include('partials.profitmasstradepro-toasts')
</body>
</html>
