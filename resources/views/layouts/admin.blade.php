@php
    $admin = request()->attributes->get('profitmasstradepro_admin_user') ?? session('profitmasstradepro_admin', ['name' => 'Administrator', 'email' => '']);
    $navItems = [
        ['label' => 'Overview', 'route' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Users', 'route' => 'admin.users', 'icon' => 'users', 'active' => request()->routeIs('admin.users', 'admin.user')],
        ['label' => 'Investments', 'route' => 'admin.investments', 'icon' => 'pie-chart', 'active' => request()->routeIs('admin.investments')],
        ['label' => 'Trades', 'route' => 'admin.trades', 'icon' => 'candlestick-chart', 'active' => request()->routeIs('admin.trades')],
        ['label' => 'Stocks', 'route' => 'admin.stocks', 'icon' => 'trending-up', 'active' => request()->routeIs('admin.stocks')],
        ['label' => 'Options', 'route' => 'admin.options', 'icon' => 'layers-3', 'active' => request()->routeIs('admin.options')],
        ['label' => 'Deposits', 'route' => 'admin.deposits', 'icon' => 'arrow-down-to-line', 'active' => request()->routeIs('admin.deposits')],
        ['label' => 'Withdrawals', 'route' => 'admin.withdrawals', 'icon' => 'arrow-up-from-line', 'active' => request()->routeIs('admin.withdrawals')],
    ];
    $initials = collect(explode(' ', $admin['name'] ?? 'Administrator'))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
    $pendingDepositCount = \App\Models\Deposit::query()->where('status', 'Pending')->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Profit Mass Trade Pro Control</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f3f5f2; }

        .admin-card {
            border: 1px solid #e4e8e1;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 12px 34px rgba(20, 45, 32, 0.06);
        }

        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th {
            padding: 12px 18px;
            border-bottom: 1px solid #edf0eb;
            background: #fafbf9;
            color: #7b847c;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .admin-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f0f2ee;
            color: #3a423c;
            font-size: 13px;
            vertical-align: middle;
        }
        .admin-table tr:last-child td { border-bottom: 0; }
        .admin-table tbody tr { transition: background 140ms ease; }
        .admin-table tbody tr:hover { background: #fafcf9; }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 999px;
            padding: 4px 9px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .admin-nav-link { transition: background 160ms ease, color 160ms ease, transform 160ms ease; }
        .admin-nav-link:hover { transform: translateX(2px); }

        .admin-sidebar-gradient {
            background:
                radial-gradient(circle at 0% 0%, rgba(212, 175, 55, 0.16), transparent 34%),
                linear-gradient(180deg, #0a1a11 0%, #0d2417 55%, #07130c 100%);
        }

        @keyframes admin-bell-ring {
            0%, 100% { transform: rotate(0deg); }
            10%, 30%, 50%, 70% { transform: rotate(-13deg); }
            20%, 40%, 60%, 80% { transform: rotate(13deg); }
        }

        .admin-bell-ring { animation: admin-bell-ring 900ms ease-in-out; transform-origin: top center; }

        .admin-deposit-bell-ring { animation: admin-bell-ring 700ms ease-in-out 3; transform-origin: top center; }
    </style>
    @stack('styles')
</head>
<body class="text-[#25312a] antialiased">
    <div id="adminSidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/45 md:hidden"></div>

    <aside id="adminSidebar" class="admin-sidebar-gradient fixed inset-y-0 left-0 z-50 flex w-[264px] -translate-x-full flex-col text-white transition-transform duration-300 md:translate-x-0">
        <div class="flex items-center justify-between px-6 pb-5 pt-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-[#d4af37]/30 bg-[#d4af37]/10 text-[11px] font-extrabold tracking-[0.18em] text-[#e7ce79]">OX</span>
                <span>
                    <span class="block text-[15px] font-semibold tracking-wide">Profit Mass Trade Pro</span>
                    <span class="block text-[9px] font-semibold uppercase tracking-[0.2em] text-white/35">Control Center</span>
                </span>
            </a>
            <button type="button" id="adminSidebarClose" class="rounded-lg p-1.5 text-white/50 hover:bg-white/10 hover:text-white md:hidden" aria-label="Close menu">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <div class="px-3 pb-1">
            <button type="button" id="adminNotificationBell" class="group flex w-full items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2.5 text-[13px] font-medium text-white/60 transition hover:bg-white/[0.07] hover:text-white" aria-label="Member activity notifications">
                <span id="adminNotificationBellIcon" class="relative flex h-[18px] w-[18px] items-center justify-center">
                    <i data-lucide="bell" class="h-[18px] w-[18px] text-white/45 transition group-hover:text-white"></i>
                    <span id="adminNotificationDot" class="absolute -right-1 -top-1 hidden h-2 w-2 rounded-full bg-red-500 ring-2 ring-[#0a1a11]"></span>
                </span>
                <span>Notifications</span>
                <span id="adminNotificationCount" class="ml-auto hidden min-w-[18px] rounded-full bg-red-500 px-1.5 py-0.5 text-center text-[9px] font-bold leading-none text-white">0</span>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" class="admin-nav-link flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium {{ $item['active'] ? 'bg-white/10 text-white shadow-inner' : 'text-white/55 hover:bg-white/[0.07] hover:text-white' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="h-[17px] w-[17px] {{ $item['active'] ? 'text-[#e7ce79]' : 'text-white/45' }}"></i>
                    <span>{{ $item['label'] }}</span>
                    @if ($item['route'] === 'admin.deposits')
                        <span id="adminDepositBell" class="relative ml-auto {{ $pendingDepositCount > 0 ? 'flex' : 'hidden' }} h-5 w-5 items-center justify-center text-[#e7ce79]" title="New deposit request">
                            <span id="adminDepositBellIcon" class="flex h-4 w-4 items-center justify-center {{ $pendingDepositCount > 0 ? 'admin-deposit-bell-ring' : '' }}">
                                <i data-lucide="bell" class="h-4 w-4"></i>
                            </span>
                            <span id="adminDepositBellCount" class="absolute -right-2 -top-1.5 flex h-3.5 min-w-[14px] items-center justify-center rounded-full bg-red-500 px-1 text-[8px] font-bold leading-none text-white">{{ $pendingDepositCount > 99 ? '99+' : max($pendingDepositCount, 1) }}</span>
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-3.5">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#d4af37]/35 bg-[#d4af37]/15 text-xs font-bold text-[#f0dfa0]">{{ $initials ?: 'A' }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold text-white">{{ $admin['name'] ?? 'Administrator' }}</p>
                        <p class="truncate text-[10px] text-white/40">{{ $admin['email'] ?? '' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-3 py-2 text-[11px] font-semibold text-white/55 transition hover:border-red-400/30 hover:bg-red-400/10 hover:text-red-200">
                        <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
                        End admin session
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="min-h-screen md:pl-[264px]">
        <header class="sticky top-0 z-30 border-b border-[#e4e8e1] bg-[#f7f9f5]/90 backdrop-blur">
            <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" id="adminSidebarOpen" class="rounded-xl border border-[#dfe5dc] bg-white p-2 text-[#415247] shadow-sm md:hidden" aria-label="Open menu">
                        <i data-lucide="menu" class="h-4 w-4"></i>
                    </button>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8a948b]">Administration</p>
                        <p class="text-sm font-semibold text-[#25312a]">@yield('title', 'Overview')</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" class="hidden items-center gap-2 rounded-xl border border-[#dfe5dc] bg-white px-3 py-2 text-[11px] font-semibold text-[#607065] shadow-sm transition hover:border-[#256A46]/30 hover:text-[#256A46] sm:flex">
                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        View site
                    </a>
                    <span class="flex items-center gap-2 rounded-xl border border-[#256A46]/15 bg-[#256A46]/[0.06] px-3 py-2 text-[11px] font-semibold text-[#256A46]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                        Admin
                    </span>
                </div>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @yield('content')
        </main>
    </div>

    @include('partials.profitmasstradepro-toasts')

    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminSidebarOverlay');
            const openButton = document.getElementById('adminSidebarOpen');
            const closeButton = document.getElementById('adminSidebarClose');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            openButton.addEventListener('click', openSidebar);
            closeButton.addEventListener('click', closeSidebar);
            overlay.addEventListener('click', closeSidebar);

            if (window.lucide) {
                window.lucide.createIcons();
            }
        })();
    </script>
    <script>
        (function () {
            const bell = document.getElementById('adminNotificationBell');
            const bellIcon = document.getElementById('adminNotificationBellIcon');
            const dot = document.getElementById('adminNotificationDot');
            const countEl = document.getElementById('adminNotificationCount');
            const depositBell = document.getElementById('adminDepositBell');
            const depositBellIcon = document.getElementById('adminDepositBellIcon');
            const depositCountEl = document.getElementById('adminDepositBellCount');

            if (!bell || !bellIcon || !dot || !countEl) {
                return;
            }

            const endpoint = @json(route('admin.notifications'));
            let since = @json(now()->toIso8601String());
            let total = 0;
            let depositTotal = @json($pendingDepositCount);

            function showBadge() {
                dot.classList.remove('hidden');
                countEl.textContent = total > 99 ? '99+' : String(total);
                countEl.classList.remove('hidden');
            }

            function ring() {
                bellIcon.classList.remove('admin-bell-ring');
                void bellIcon.offsetWidth;
                bellIcon.classList.add('admin-bell-ring');
                window.setTimeout(function () {
                    bellIcon.classList.remove('admin-bell-ring');
                }, 1000);
            }

            function ringDepositBell() {
                if (!depositBell || !depositBellIcon) {
                    return;
                }

                depositBell.classList.remove('hidden');
                depositBell.classList.add('flex');
                depositBellIcon.classList.remove('admin-deposit-bell-ring');
                void depositBellIcon.offsetWidth;
                depositBellIcon.classList.add('admin-deposit-bell-ring');
                window.setTimeout(function () {
                    depositBellIcon.classList.remove('admin-deposit-bell-ring');
                }, 2300);
            }

            function showDepositBadge() {
                if (depositCountEl) {
                    depositCountEl.textContent = depositTotal > 99 ? '99+' : String(depositTotal);
                }
            }

            async function poll() {
                try {
                    const response = await fetch(endpoint + '?since=' + encodeURIComponent(since), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin',
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();

                    if (data.latest_at && data.latest_at !== since) {
                        since = data.latest_at;
                    }

                    if (data.deposit_count > 0) {
                        depositTotal += data.deposit_count;
                        showDepositBadge();
                        ringDepositBell();
                    }

                    if (data.count > 0) {
                        total += data.count;
                        showBadge();
                        ring();

                        const latest = data.items && data.items[0];

                        if (latest && window.profitmasstradeproToast) {
                            window.profitmasstradeproToast({ tone: 'info', message: latest.name + ': ' + latest.description });
                        }
                    }
                } catch (error) {
                    // Ignore transient polling failures and try again on the next tick.
                }
            }

            bell.addEventListener('click', function () {
                total = 0;
                countEl.textContent = '0';
                countEl.classList.add('hidden');
                dot.classList.add('hidden');
            });

            window.setTimeout(poll, 1000);
            window.setInterval(poll, 5000);
        })();
    </script>
    @stack('scripts')
</body>
</html>
