@extends('layouts.app')

@section('title', 'Invest in Crypto — OrbitX')
@section('meta_description', 'Discover crypto investing with OrbitX. Access major digital assets, curated yield strategies and Web3 opportunities from one clear, secure dashboard.')
@section('og_title', 'Invest in Crypto — OrbitX')
@section('og_description', 'Crypto investing beyond the basics: major assets, yield strategies and Web3 opportunities in one dashboard.')

@section('content')
@php
    $steps = [
        [
            'title' => 'Create your account',
            'body' => 'Sign up with your email and a few basic details. It takes minutes, not days.',
        ],
        [
            'title' => 'Verify your identity',
            'body' => 'Complete a short identity check so we can keep your account and the platform secure.',
        ],
        [
            'title' => 'Fund your wallet',
            'body' => 'Deposit crypto or fiat and see your available balance update in real time.',
        ],
        [
            'title' => 'Choose your strategy',
            'body' => 'Buy major assets, stake for yield or access curated funds and venture opportunities.',
        ],
        [
            'title' => 'Track and rebalance',
            'body' => 'Follow performance, adjust allocations and export a clear record of every move.',
        ],
    ];

    $cornerstones = [
        [
            'title' => 'Income',
            'tag' => 'Regular income',
            'copy' => 'Strategies designed to generate regular income through lending, staking and stablecoin markets.',
            'bullets' => ['Stablecoin yield vaults', 'Staking & validator rewards', 'Tokenized credit strategies'],
            'gradient' => 'from-[#dcefe3] via-[#c9e6d4] to-[#b3dcc3]',
            'icon' => 'M3 7h18v10H3zM12 9a3 3 0 100 6 3 3 0 000-6z',
            'link' => 'Explore income strategies',
        ],
        [
            'title' => 'Growth',
            'tag' => 'Long-term upside',
            'copy' => 'Exposure to the assets and protocols shaping the next generation of finance.',
            'bullets' => ['Major crypto assets', 'DeFi growth funds', 'Web3 venture funds'],
            'gradient' => 'from-[#f5ecd7] via-[#ecdcb7] to-[#e2cc9b]',
            'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
            'link' => 'Explore growth strategies',
        ],
        [
            'title' => 'Preservation',
            'tag' => 'Capital stability',
            'copy' => 'A stability-first approach for capital you want to protect through market cycles.',
            'bullets' => ['Stablecoin treasuries', 'BTC & ETH core holdings', 'Structured protection'],
            'gradient' => 'from-[#e7ebf1] via-[#d9e0e9] to-[#c8d2df]',
            'icon' => 'M12 3l7 3v6c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V6l7-3zm-3 8l2 2 4-4',
            'link' => 'Explore preservation strategies',
        ],
    ];

    $voices = [
        [
            'quote' => 'OrbitX finally puts staking, majors and venture exposure in one place. I stopped juggling five different apps.',
            'name' => 'Jordan Ellis',
            'role' => 'Growth member',
            'initials' => 'JE',
            'theme' => 'bg-gradient-to-br from-[#0b2a1b] via-[#12402a] to-[#256A46]',
            'dark' => true,
        ],
        [
            'quote' => 'I can see where my yield comes from and how each strategy is performing. That clarity is why I stay.',
            'name' => 'Priya Shah',
            'role' => 'Income member',
            'initials' => 'PS',
            'theme' => 'bg-gradient-to-br from-[#f7efdf] via-[#efe3c9] to-[#e3d0a6]',
            'dark' => false,
        ],
        [
            'quote' => 'The onboarding was straightforward, and the dashboard makes it easy to keep an eye on everything without living in the charts.',
            'name' => 'Marcus Turner',
            'role' => 'Core member',
            'initials' => 'MT',
            'theme' => 'bg-gradient-to-br from-[#e8eef2] via-[#dbe4ec] to-[#c8d4e2]',
            'dark' => false,
        ],
        [
            'quote' => 'I wanted crypto exposure without becoming a full-time trader. OrbitX gives me a clear, structured way in.',
            'name' => 'Elena Rossi',
            'role' => 'New member',
            'initials' => 'ER',
            'theme' => 'bg-gradient-to-br from-[#e4efe7] via-[#d5e8db] to-[#bfe0cc]',
            'dark' => false,
        ],
        [
            'quote' => 'Custody, research and support under one login. That is what convinced me to consolidate my digital assets.',
            'name' => 'David Lin',
            'role' => 'Preservation member',
            'initials' => 'DL',
            'theme' => 'bg-gradient-to-br from-[#101f18] via-[#1c2b22] to-[#25402f]',
            'dark' => true,
        ],
    ];
@endphp

<!-- Invest Hero -->
<section class="relative overflow-hidden pb-16 pt-10 md:pb-24 md:pt-14">
    <div class="pointer-events-none absolute -left-40 top-24 h-96 w-96 rounded-full bg-[#256A46]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-32 bottom-10 h-96 w-96 rounded-full bg-[#d4af37]/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-12">
        <div class="relative overflow-hidden rounded-[32px] border border-[#256A46]/10 bg-gradient-to-br from-[#e4efe7] via-[#eef3ec] to-[#f6efe2] px-7 py-12 shadow-[0_30px_80px_rgba(15,23,42,0.08)] md:px-12 md:py-16 lg:px-16">
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-white/50 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-72 w-72 rounded-full bg-[#256A46]/10 blur-3xl"></div>

            <div class="relative grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Discover</p>
                    <h1 class="mt-4 text-6xl font-semibold leading-[0.95] tracking-tight text-[#0a2416] md:text-8xl">Invest</h1>
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-700 md:text-xl">
                        No longer just for institutions. Now available to investors who want more from their crypto portfolio.
                    </p>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Access major digital assets, curated yield strategies and emerging Web3 opportunities — all from one clear, secure dashboard.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="/offerings" class="inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f583b] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#256A46]/40">
                            Explore opportunities
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                        <a href="#how-it-works" class="inline-flex items-center gap-2 rounded-lg border border-[#0a2416]/15 bg-white/60 px-6 py-3 text-sm font-semibold text-[#0a2416] backdrop-blur transition hover:border-[#0a2416]/30 hover:bg-white">
                            How it works
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3">
                        @foreach (['24/7 market access', 'Multi-asset strategies', 'One dashboard'] as $item)
                            <span class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="relative">
                    <div class="rounded-[24px] border border-white/70 bg-white p-2 shadow-[0_24px_60px_rgba(6,20,14,0.18)]">
                        <div class="flex items-center gap-3 px-2 pb-3 pt-1.5">
                            <div class="flex items-center gap-1.5 pl-1">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#ff5f57]"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#febc2e]"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#28c840]"></span>
                            </div>
                            <div class="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5">
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#256A46]/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM5 21v-2a7 7 0 0114 0v2"></path></svg>
                                <span class="truncate text-[11px] font-medium text-slate-500">orbitx.app/dashboard</span>
                            </div>
                            <span class="hidden items-center gap-1.5 rounded-full border border-[#256A46]/20 bg-[#256A46]/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-[#256A46] sm:flex">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                Member view
                            </span>
                        </div>
                        <div class="overflow-hidden rounded-[16px] border border-slate-200 bg-slate-100">
                            <img src="{{ asset('images/screenshots/member-dashboard.jpg') }}" alt="OrbitX member dashboard showing portfolio balance and recent activity" width="2400" height="1500" loading="eager" class="block h-auto w-full select-none">
                        </div>
                    </div>

                    <div class="absolute bottom-4 left-4 hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white/95 px-4 py-3 shadow-[0_18px_40px_rgba(6,20,14,0.16)] backdrop-blur sm:flex">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#256A46]/10 text-[#256A46]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        <span>
                            <span class="block text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">Markets</span>
                            <span class="flex items-center gap-1.5 text-sm font-semibold text-[#0a2416]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                Open 24/7
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <article class="group relative h-[420px] overflow-hidden rounded-[26px] border border-black/5 shadow-[0_24px_60px_rgba(15,23,42,0.14)]">
                <img src="{{ asset('images/goals-bg.jpg') }}" alt="" width="2400" height="1500" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-[#04130c]/95 via-[#04130c]/45 to-transparent"></div>
                <div class="relative flex h-full flex-col justify-end p-8 md:p-10">
                    <h2 class="text-3xl font-semibold leading-tight tracking-tight text-white md:text-4xl">Is OrbitX for me?</h2>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-white/80">
                        OrbitX is built for investors who want crypto exposure without piecing together exchanges, wallets and research tools. If you want a clearer way to build and manage a digital asset portfolio, you are in the right place.
                    </p>
                    <a href="/about" class="mt-6 inline-flex w-fit items-center gap-2 text-sm font-semibold text-white underline decoration-white/30 underline-offset-4 transition hover:decoration-white">
                        Learn more
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                    </a>
                </div>
            </article>

            <article class="group relative h-[420px] overflow-hidden rounded-[26px] border border-black/5 shadow-[0_24px_60px_rgba(15,23,42,0.14)]">
                <img src="{{ asset('images/invest-bg.jpg') }}" alt="" width="2000" height="1333" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-[#04130c]/95 via-[#04130c]/45 to-transparent"></div>
                <div class="relative flex h-full flex-col justify-end p-8 md:p-10">
                    <h2 class="text-3xl font-semibold leading-tight tracking-tight text-white md:text-4xl">Why crypto markets?</h2>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-white/80">
                        Digital assets trade around the clock and open the door to new sectors, yield models and ownership structures. Here is why they deserve a place in a modern portfolio.
                    </p>
                    <a href="/resources" class="mt-6 inline-flex w-fit items-center gap-2 text-sm font-semibold text-white underline decoration-white/30 underline-offset-4 transition hover:decoration-white">
                        Learn more
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- How it works -->
<section id="how-it-works" class="scroll-mt-24 bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">How it works</p>
            <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">How investing with OrbitX works</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600">A guided path from your first deposit to a diversified crypto portfolio.</p>
        </div>

        <div class="mt-14 grid gap-12 lg:grid-cols-2 lg:items-center">
            <div class="relative">
                <div class="rounded-[26px] border border-slate-200 bg-white p-2 shadow-[0_30px_80px_rgba(15,23,42,0.12)]">
                    <div class="flex items-center gap-3 px-2 pb-3 pt-1.5">
                        <div class="flex items-center gap-1.5 pl-1">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#ff5f57]"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#febc2e]"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#28c840]"></span>
                        </div>
                        <div class="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5">
                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <span class="truncate text-[11px] font-medium text-slate-500">orbitx.app/stock-trading</span>
                        </div>
                        <span class="hidden items-center gap-1.5 rounded-full border border-[#256A46]/20 bg-[#256A46]/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-[#256A46] sm:flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                            Platform
                        </span>
                    </div>
                    <div class="overflow-hidden rounded-[18px] border border-slate-200 bg-slate-100">
                        <img src="{{ asset('images/screenshots/member-stocks.jpg') }}" alt="OrbitX stock trading desk with live quotes and an order ticket" width="2400" height="1500" loading="lazy" class="block h-auto w-full select-none">
                    </div>
                </div>

                <div class="absolute -right-3 -top-3 hidden items-center gap-2 rounded-full border border-[#256A46]/20 bg-white px-4 py-2 text-[10px] font-bold uppercase tracking-[0.14em] text-[#256A46] shadow-lg md:flex">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                    5 simple steps
                </div>
            </div>

            <div>
                <div class="mb-4 flex items-center justify-between gap-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#a9842a]">Access details</p>
                    <a href="/sign-up" class="text-xs font-semibold text-[#256A46] underline decoration-[#256A46]/30 underline-offset-4 transition hover:decoration-[#256A46]">Open an account</a>
                </div>

                <div class="border-t border-slate-200">
                    @foreach ($steps as $i => $step)
                        <details class="invest-step group border-b border-slate-200" @if ($i === 0) open @endif>
                            <summary class="flex cursor-pointer list-none items-center gap-4 py-5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-[11px] font-bold text-[#256A46] transition group-open:border-[#256A46]/30 group-open:bg-[#256A46]/10">
                                    {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="flex-1 text-base font-semibold text-[#0a2416]">{{ $step['title'] }}</span>
                                <svg class="invest-step-chevron h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </summary>
                            <div class="invest-step-content overflow-hidden">
                                <p class="pb-5 pl-[52px] pr-4 text-sm leading-relaxed text-slate-600">{{ $step['body'] }}</p>
                            </div>
                        </details>
                    @endforeach
                </div>

                <a href="/sign-up" class="mt-8 inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f583b]">
                    Get started
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Cornerstones -->
<section class="py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Investment styles</p>
            <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">We offer three cornerstones of crypto investing</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600">Different goals need different approaches. Bring income, growth and preservation strategies together in one account.</p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @foreach ($cornerstones as $cornerstone)
                <article class="group flex h-full flex-col overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_60px_rgba(15,23,42,0.12)]">
                    <div class="relative h-52 overflow-hidden bg-gradient-to-br {{ $cornerstone['gradient'] }}">
                        <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.14]" aria-hidden="true">
                            <defs>
                                <pattern id="dots-{{ $loop->index }}" width="22" height="22" patternUnits="userSpaceOnUse">
                                    <circle cx="2" cy="2" r="1.4" fill="#0a2416"></circle>
                                </pattern>
                            </defs>
                            <rect width="100%" height="100%" fill="url(#dots-{{ $loop->index }})"></rect>
                        </svg>
                        <span class="absolute left-6 top-6 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/60 bg-white/55 text-[#0a2416] shadow-sm backdrop-blur">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $cornerstone['icon'] }}"></path></svg>
                        </span>
                        <span class="absolute right-6 top-7 text-[10px] font-bold uppercase tracking-[0.16em] text-[#0a2416]/60">{{ $cornerstone['tag'] }}</span>
                        <span class="absolute bottom-5 left-6 text-[11px] font-bold uppercase tracking-[0.18em] text-[#0a2416]/40">0{{ $loop->iteration }}</span>
                    </div>

                    <div class="flex flex-1 flex-col p-7">
                        <h3 class="text-2xl font-semibold text-[#0a2416]">{{ $cornerstone['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $cornerstone['copy'] }}</p>
                        <ul class="mt-5 space-y-2.5">
                            @foreach ($cornerstone['bullets'] as $bullet)
                                <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#256A46]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ $bullet }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="/offerings" class="mt-6 inline-flex w-fit items-center gap-2 text-sm font-semibold text-[#256A46] underline decoration-[#256A46]/25 underline-offset-4 transition hover:decoration-[#256A46]">
                            {{ $cornerstone['link'] }}
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Support -->
<section class="bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-16">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">A whole ecosystem of support</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">A whole neighborhood of support.</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">
                    At OrbitX, we carefully select the infrastructure and research behind every strategy so you can access crypto markets with confidence.
                </p>

                <div class="mt-8 grid gap-x-6 gap-y-6 sm:grid-cols-2">
                    @foreach ([
                        ['title' => 'Curated opportunities', 'copy' => 'Plain-language research on the assets, protocols and strategies that matter.', 'icon' => 'M12 3l2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4L12 3z'],
                        ['title' => 'Security-first custody', 'copy' => 'Built around vetted custody and wallet infrastructure from day one.', 'icon' => 'M12 3l7 3v6c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V6l7-3zm-3 8l2 2 4-4'],
                        ['title' => 'Transparent reporting', 'copy' => 'See balances, allocations and activity in one auditable record.', 'icon' => 'M7 3h7l5 5v13H7zM14 3v5h5M9 13h6M9 17h4'],
                        ['title' => 'Human support', 'copy' => 'Real people, ready around the clock to help you move with confidence.', 'icon' => 'M4 4h16v12H8l-4 4V4zM8 9h8M8 13h5'],
                    ] as $pillar)
                        <div class="flex gap-3.5">
                            <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#256A46]/10 text-[#256A46]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $pillar['icon'] }}"></path></svg>
                            </span>
                            <span>
                                <span class="block text-sm font-semibold text-[#0a2416]">{{ $pillar['title'] }}</span>
                                <span class="mt-1 block text-[13px] leading-relaxed text-slate-600">{{ $pillar['copy'] }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>

                <a href="/about" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#256A46] underline decoration-[#256A46]/25 underline-offset-4 transition hover:decoration-[#256A46]">
                    Meet OrbitX
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-[26px] border border-slate-200 bg-slate-900 shadow-[0_30px_80px_rgba(15,23,42,0.16)]">
                    <img src="{{ asset('images/invest-support.jpg') }}" alt="" width="1600" height="640" loading="lazy" class="h-[460px] w-full object-cover md:h-[520px]">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#04130c]/75 via-[#04130c]/10 to-transparent"></div>
                </div>

                <div class="absolute left-5 top-5 flex flex-wrap gap-2">
                    @foreach (['Custody', 'Research', 'Execution'] as $badge)
                        <span class="rounded-full border border-white/25 bg-white/10 px-3 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-white backdrop-blur">{{ $badge }}</span>
                    @endforeach
                </div>

                <div class="absolute bottom-5 left-5 right-5 flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3.5 backdrop-blur-md">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h8M8 14h5M21 12a9 9 0 11-4.2-7.6L21 3l-1.2 4.2A9 9 0 0121 12z"></path></svg>
                    </span>
                    <span>
                        <span class="block text-[9px] font-bold uppercase tracking-[0.16em] text-white/50">Support</span>
                        <span class="block text-sm font-semibold text-white">Real people, around the clock.</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Member voices</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Trusted by investors building beyond the index.</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">Real perspectives from members using OrbitX to access crypto with more clarity.</p>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" data-voices-prev aria-label="Previous testimonial" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-[#256A46]/40 hover:bg-[#256A46]/5 hover:text-[#256A46] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#256A46]/30">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" data-voices-next aria-label="Next testimonial" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-[#256A46]/40 hover:bg-[#256A46]/5 hover:text-[#256A46] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#256A46]/30">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>

        <div id="voices" class="relative mt-10" tabindex="0" aria-roledescription="carousel" aria-label="OrbitX member testimonials">
            <div class="overflow-hidden rounded-[26px]">
                <div class="flex transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]" data-voices-track>
                    @foreach ($voices as $i => $voice)
                        <figure class="w-full shrink-0">
                            <div class="relative flex min-h-[340px] flex-col justify-between overflow-hidden rounded-[26px] p-8 md:min-h-[380px] md:p-12 {{ $voice['theme'] }}">
                                <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full {{ $voice['dark'] ? 'bg-white/10' : 'bg-white/40' }} blur-3xl"></div>
                                <svg class="pointer-events-none absolute right-8 top-8 h-16 w-16 {{ $voice['dark'] ? 'text-white/15' : 'text-[#0a2416]/10' }}" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M9.6 6C6.5 7.5 5 10 5 13.2c0 2.9 1.7 4.8 4.1 4.8 2.1 0 3.6-1.5 3.6-3.5 0-1.9-1.3-3.3-3.1-3.3-.4 0-.8.1-1 .2.3-1.7 1.5-3.1 3.2-4L9.6 6zm9 0c-3.1 1.5-4.6 4-4.6 7.2 0 2.9 1.7 4.8 4.1 4.8 2.1 0 3.6-1.5 3.6-3.5 0-1.9-1.3-3.3-3.1-3.3-.4 0-.8.1-1 .2.3-1.7 1.5-3.1 3.2-4L18.6 6z"></path></svg>

                                <blockquote class="relative max-w-4xl text-xl font-medium leading-relaxed tracking-tight md:text-2xl {{ $voice['dark'] ? 'text-white' : 'text-[#143322]' }}">
                                    {{ $voice['quote'] }}
                                </blockquote>

                                <figcaption class="relative mt-8 flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full text-xs font-bold tracking-wide {{ $voice['dark'] ? 'bg-white/15 text-white' : 'bg-[#0a2416]/10 text-[#0a2416]' }}">
                                        {{ $voice['initials'] }}
                                    </span>
                                    <span>
                                        <span class="block text-sm font-semibold {{ $voice['dark'] ? 'text-white' : 'text-[#0a2416]' }}">{{ $voice['name'] }}</span>
                                        <span class="mt-0.5 block text-xs font-medium {{ $voice['dark'] ? 'text-white/60' : 'text-[#143322]/60' }}">{{ $voice['role'] }}</span>
                                    </span>
                                </figcaption>
                            </div>
                        </figure>
                    @endforeach
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-4 px-1 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs font-semibold tabular-nums tracking-[0.14em] text-slate-400" data-voices-counter>01 / {{ str_pad(count($voices), 2, '0', STR_PAD_LEFT) }}</p>
                <div class="flex items-center gap-2" role="tablist" aria-label="Choose a testimonial">
                    @foreach ($voices as $i => $voice)
                        <button type="button" role="tab" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ $voice['name'] }}" data-voices-dot="{{ $i }}" class="voice-dot h-2 rounded-full transition-all duration-300 {{ $i === 0 ? 'is-active w-7' : 'w-2' }}"></button>
                    @endforeach
                </div>
            </div>
        </div>

        <p class="mt-8 max-w-3xl text-[11px] leading-relaxed text-slate-500">
            Testimonials reflect individual experiences and are not representative of all investors. Crypto investing involves risk, including possible loss of principal. Past performance does not guarantee future results.
        </p>
    </div>
</section>

<!-- Final CTA -->
<section class="mx-auto max-w-7xl px-6 pb-2 lg:px-12">
    <div class="relative overflow-hidden rounded-[32px] px-8 py-20 text-center md:px-16 md:py-24" style="background-image: linear-gradient(160deg, rgba(4, 19, 12, 0.88) 0%, rgba(4, 19, 12, 0.72) 55%, rgba(37, 106, 70, 0.6) 100%), url('{{ asset('images/hero-poster.jpg') }}'); background-size: cover; background-position: center; background-color: #04130c;">
        <div class="pointer-events-none absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-[#d4af37]/10 blur-3xl"></div>
        <div class="relative mx-auto max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#d4af37]">Start investing</p>
            <h2 class="mt-4 text-4xl font-semibold leading-tight tracking-tight text-white md:text-5xl">Take your portfolio beyond the index.</h2>
            <p class="mt-4 text-lg leading-relaxed text-white/80">Access crypto strategies, major digital assets and emerging opportunities from one clear, secure dashboard.</p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="/sign-up" class="inline-flex items-center gap-2 rounded-lg bg-white px-7 py-3.5 text-sm font-semibold text-[#0a2416] shadow-sm transition hover:bg-[#f1edeb]">
                    Get Started
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
                <a href="/offerings" class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:border-white/40 hover:bg-white/20">
                    Explore offerings
                </a>
            </div>
            <p class="mt-6 text-[11px] leading-relaxed text-white/45">Crypto investing involves risk, including possible loss of principal.</p>
        </div>
    </div>
</section>
@endsection

<style>
    .voice-dot { background: rgba(15, 23, 42, 0.18); }
    .voice-dot.is-active { background: #256A46; }
    #voices:focus-visible { outline: none; }
    .invest-step-chevron { transition: transform 300ms ease; }
    .invest-step[open] .invest-step-chevron { transform: rotate(180deg); }
    @media (prefers-reduced-motion: reduce) {
        .invest-step-chevron { transition-duration: 1ms; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const duration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300;

        document.querySelectorAll('.invest-step').forEach(function (item) {
            const summary = item.querySelector('summary');
            const content = item.querySelector('summary + div');
            const chevron = summary ? summary.querySelector('.invest-step-chevron') : null;

            if (!summary || !content) return;

            content.style.transition = 'max-height ' + duration + 'ms ease-in-out, opacity ' + duration + 'ms ease-in-out';
            content.style.maxHeight = item.open ? 'none' : '0px';
            content.style.opacity = item.open ? '1' : '0';

            summary.addEventListener('click', function (event) {
                event.preventDefault();

                if (item.dataset.animating === 'true') return;

                if (item.open) {
                    item.dataset.animating = 'true';
                    if (chevron) chevron.style.transform = 'rotate(0deg)';
                    content.style.maxHeight = content.scrollHeight + 'px';
                    content.style.opacity = '1';

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            content.style.maxHeight = '0px';
                            content.style.opacity = '0';
                        });
                    });

                    window.setTimeout(function () {
                        item.open = false;
                        content.style.maxHeight = '0px';
                        item.dataset.animating = 'false';
                    }, duration);
                } else {
                    item.dataset.animating = 'true';
                    if (chevron) chevron.style.transform = 'rotate(180deg)';
                    item.open = true;
                    content.style.maxHeight = '0px';
                    content.style.opacity = '0';

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            content.style.maxHeight = content.scrollHeight + 'px';
                            content.style.opacity = '1';
                        });
                    });

                    window.setTimeout(function () {
                        if (item.open) {
                            content.style.maxHeight = 'none';
                        }
                        item.dataset.animating = 'false';
                    }, duration);
                }
            });
        });

        const root = document.getElementById('voices');

        if (!root) return;

        const track = root.querySelector('[data-voices-track]');
        const slides = Array.from(track.children);
        const dots = Array.from(root.querySelectorAll('[data-voices-dot]'));
        const counter = root.querySelector('[data-voices-counter]');
        const prevButton = document.querySelector('[data-voices-prev]');
        const nextButton = document.querySelector('[data-voices-next]');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const total = slides.length;
        let index = 0;
        let timer = null;

        function render() {
            track.style.transform = 'translateX(' + (-index * 100) + '%)';

            if (counter) {
                counter.textContent = String(index + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0');
            }

            dots.forEach(function (dot, i) {
                const active = i === index;

                dot.classList.toggle('is-active', active);
                dot.classList.toggle('w-7', active);
                dot.classList.toggle('w-2', !active);
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            slides.forEach(function (slide, i) {
                slide.setAttribute('aria-hidden', i === index ? 'false' : 'true');
            });
        }

        function goTo(i) {
            index = (i + total) % total;
            render();
        }

        function start() {
            if (reduceMotion) return;
            stop();
            timer = window.setInterval(function () {
                goTo(index + 1);
            }, 7500);
        }

        function stop() {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        }

        prevButton?.addEventListener('click', function () {
            goTo(index - 1);
            start();
        });

        nextButton?.addEventListener('click', function () {
            goTo(index + 1);
            start();
        });

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                goTo(Number(dot.dataset.voicesDot));
                start();
            });
        });

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', function (event) {
            if (!root.contains(event.relatedTarget)) {
                start();
            }
        });

        root.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                goTo(index - 1);
            }

            if (event.key === 'ArrowRight') {
                event.preventDefault();
                goTo(index + 1);
            }
        });

        let touchStartX = null;

        root.addEventListener('touchstart', function (event) {
            touchStartX = event.touches[0].clientX;
        }, { passive: true });

        root.addEventListener('touchend', function (event) {
            if (touchStartX === null) return;

            const delta = event.changedTouches[0].clientX - touchStartX;

            if (Math.abs(delta) > 45) {
                goTo(index + (delta < 0 ? 1 : -1));
            }

            touchStartX = null;
        }, { passive: true });

        render();
        start();
    });
</script>
