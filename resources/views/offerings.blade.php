@extends('layouts.app')

@section('title', 'Offerings — Profit Mass Trade Pro')
@section('meta_description', 'Explore crypto funds, DeFi yield, blockchain infrastructure and Web3 venture opportunities available through Profit Mass Trade Pro.')
@section('og_title', 'Offerings — Profit Mass Trade Pro')
@section('og_description', 'Curated access to crypto funds, DeFi yield, blockchain infrastructure and Web3 venture opportunities.')

@section('content')
@php
    $categories = [
        [
            'title' => 'Crypto funds',
            'tag' => 'Managed exposure',
            'copy' => 'Professionally managed funds spanning major digital assets, market-neutral strategies and thematic baskets.',
            'bullets' => ['BTC & ETH core funds', 'Market-neutral strategies', 'Thematic crypto baskets'],
            'surface' => 'bg-[#e4efe7]',
            'icon' => 'M4 19V9m6 10V5m6 14v-7m4 7V3',
        ],
        [
            'title' => 'DeFi & yield',
            'tag' => 'Income',
            'copy' => 'On-chain lending, staking and stablecoin strategies designed to put idle digital assets to work.',
            'bullets' => ['Stablecoin yield vaults', 'Staking & validator rewards', 'Tokenized credit'],
            'surface' => 'bg-[#f6efe0]',
            'icon' => 'M12 3v18m5-14H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H7',
        ],
        [
            'title' => 'Blockchain infrastructure',
            'tag' => 'Real assets',
            'copy' => 'Exposure to the networks, services and infrastructure powering the digital economy.',
            'bullets' => ['Validator infrastructure', 'Data & indexing', 'Payments rails'],
            'surface' => 'bg-[#e7edf3]',
            'icon' => 'M4 7h16M4 12h16M4 17h16M7 4v16m10-16v16',
        ],
        [
            'title' => 'Web3 ventures',
            'tag' => 'Early stage',
            'copy' => 'Curated access to venture-stage teams building the next generation of on-chain applications.',
            'bullets' => ['Early-stage funds', 'Private market access', 'Thematic venture baskets'],
            'surface' => 'bg-[#f1e9e4]',
            'icon' => 'M12 3l2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4L12 3z',
        ],
    ];

    $offerings = [
        [
            'name' => 'Digital Asset Growth Fund',
            'category' => 'Crypto fund',
            'description' => 'A diversified core allocation across established digital assets, rebalanced by an experienced manager.',
            'target' => 'Growth',
            'minimum' => '$3,000',
            'term' => 'Open-ended',
            'risk' => 'Moderate',
            'badge' => 'Most popular',
        ],
        [
            'name' => 'Stablecoin Income Vault',
            'category' => 'DeFi yield',
            'description' => 'A yield-focused strategy using stablecoin lending and short-duration on-chain credit.',
            'target' => 'Income',
            'minimum' => '$3,000',
            'term' => '30 days',
            'risk' => 'Conservative',
            'badge' => 'Income',
        ],
        [
            'name' => 'Core BTC & ETH Strategy',
            'category' => 'Digital assets',
            'description' => 'Direct exposure to the two largest digital assets with transparent custody and reporting.',
            'target' => 'Core exposure',
            'minimum' => '$3,000',
            'term' => 'Open-ended',
            'risk' => 'Moderate',
            'badge' => 'Core holding',
        ],
        [
            'name' => 'Web3 Venture Access',
            'category' => 'Venture',
            'description' => 'A curated allocation to early-stage teams building infrastructure and applications on-chain.',
            'target' => 'Long-term growth',
            'minimum' => '$10,000',
            'term' => '5+ years',
            'risk' => 'Higher',
            'badge' => 'Limited access',
        ],
    ];

    $steps = [
        [
            'title' => 'Browse by category',
            'body' => 'Compare funds, yield strategies and venture opportunities in one place.',
        ],
        [
            'title' => 'Review the details',
            'body' => 'Open the offering memo to see strategy, risks, fees and liquidity terms.',
        ],
        [
            'title' => 'Allocate and track',
            'body' => 'Fund your account, choose an allocation and follow performance from your dashboard.',
        ],
    ];

    $allocation = [
        ['label' => 'Crypto funds', 'value' => 38, 'color' => '#256A46'],
        ['label' => 'DeFi & yield', 'value' => 24, 'color' => '#a9842a'],
        ['label' => 'Infrastructure', 'value' => 22, 'color' => '#4f7f93'],
        ['label' => 'Web3 ventures', 'value' => 16, 'color' => '#8a6d5c'],
    ];
@endphp

<section class="relative overflow-hidden pb-12 pt-10 md:pb-16 md:pt-14">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="overflow-hidden rounded-[32px] border border-[#256A46]/10 bg-[#eef3ec] px-7 py-12 shadow-[0_30px_80px_rgba(15,23,42,0.08)] md:px-12 md:py-16 lg:px-16">
            <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Offerings</p>
                    <h1 class="mt-4 text-4xl font-semibold leading-[1.02] tracking-tight text-[#0a2416] md:text-6xl">Curated access to digital asset opportunities.</h1>
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-700">
                        Explore funds, yield strategies and venture opportunities selected for investors who want a clearer way into crypto.
                    </p>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600 md:text-base">
                        Every offering includes plain-language research, transparent terms and a single dashboard for tracking your allocations.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="/sign-up" class="inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f583b] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#256A46]/40">
                            Create an account
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                        <a href="/invest#how-it-works" class="inline-flex items-center gap-2 rounded-lg border border-[#0a2416]/15 bg-white px-6 py-3 text-sm font-semibold text-[#0a2416] transition hover:border-[#0a2416]/30">
                            How it works
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3">
                        @foreach (['Diversified strategies', 'Institutional-grade custody', 'Clear reporting'] as $item)
                            <span class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="relative">
                    <div class="rounded-[26px] border border-white/70 bg-white p-6 shadow-[0_24px_60px_rgba(6,20,14,0.16)] md:p-7">
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Sample allocation</p>
                            <span class="rounded-full border border-[#a9842a]/25 bg-[#a9842a]/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-[#8a6a1f]">Illustrative</span>
                        </div>
                        <h2 class="mt-3 text-2xl font-semibold text-[#0a2416]">A balanced digital asset mix</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">An example of how the categories can fit together. Actual allocations depend on your goals.</p>

                        <div class="mt-6 space-y-5">
                            @foreach ($allocation as $item)
                                <div>
                                    <div class="flex items-center justify-between gap-4 text-sm">
                                        <span class="flex items-center gap-2 font-semibold text-[#0a2416]">
                                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                                            {{ $item['label'] }}
                                        </span>
                                        <span class="tabular-nums text-slate-500">{{ $item['value'] }}%</span>
                                    </div>
                                    <div class="mt-2 h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full" style="width: {{ $item['value'] }}%; background-color: {{ $item['color'] }}"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 flex items-center justify-between rounded-2xl bg-[#f1edeb] px-4 py-3">
                            <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Target profile</span>
                            <span class="text-sm font-semibold text-[#0a2416]">Balanced growth</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">What you can access</p>
            <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Four ways to build digital asset exposure</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600">Start with one category or combine several. Each offering is designed to serve a different role in a portfolio.</p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <article class="group flex h-full flex-col overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_60px_rgba(15,23,42,0.12)]">
                    <div class="relative h-32 {{ $category['surface'] }}">
                        <span class="absolute left-6 top-6 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/70 bg-white text-[#0a2416] shadow-sm">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $category['icon'] }}"></path></svg>
                        </span>
                        <span class="absolute right-6 top-7 text-[10px] font-bold uppercase tracking-[0.16em] text-[#0a2416]/55">{{ $category['tag'] }}</span>
                    </div>

                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-xl font-semibold text-[#0a2416]">{{ $category['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $category['copy'] }}</p>
                        <ul class="mt-5 space-y-2.5">
                            @foreach ($category['bullets'] as $bullet)
                                <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#256A46]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ $bullet }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="#featured" class="mt-6 inline-flex w-fit items-center gap-2 text-sm font-semibold text-[#256A46] underline decoration-[#256A46]/25 underline-offset-4 transition hover:decoration-[#256A46]">
                            See offerings
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="featured" class="scroll-mt-24 py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Featured offerings</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">A closer look at selected opportunities</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">Representative examples of the strategies available through Profit Mass Trade Pro.</p>
            </div>
            <a href="/sign-up" class="inline-flex w-fit items-center gap-2 rounded-lg border border-[#0a2416]/15 bg-white px-5 py-2.5 text-sm font-semibold text-[#0a2416] transition hover:border-[#0a2416]/30">
                Request access
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
            </a>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            @foreach ($offerings as $offering)
                <article class="flex h-full flex-col rounded-[26px] border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_24px_60px_rgba(15,23,42,0.10)]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#a9842a]">{{ $offering['category'] }}</p>
                            <h3 class="mt-2 text-2xl font-semibold text-[#0a2416]">{{ $offering['name'] }}</h3>
                        </div>
                        <span class="shrink-0 rounded-full border border-[#256A46]/20 bg-[#256A46]/10 px-3 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-[#256A46]">{{ $offering['badge'] }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $offering['description'] }}</p>

                    <div class="mt-6 grid grid-cols-3 gap-3 border-t border-slate-200 pt-5">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Focus</p>
                            <p class="mt-1 text-sm font-semibold text-[#0a2416]">{{ $offering['target'] }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Minimum</p>
                            <p class="mt-1 text-sm font-semibold text-[#0a2416]">{{ $offering['minimum'] }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Term</p>
                            <p class="mt-1 text-sm font-semibold text-[#0a2416]">{{ $offering['term'] }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-4">
                        <span class="flex items-center gap-2 text-xs font-medium text-slate-500">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#a9842a]"></span>
                            {{ $offering['risk'] }} risk profile
                        </span>
                        <a href="/sign-up" class="inline-flex items-center gap-2 text-sm font-semibold text-[#256A46] underline decoration-[#256A46]/25 underline-offset-4 transition hover:decoration-[#256A46]">
                            View details
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="mt-8 max-w-4xl text-[11px] leading-relaxed text-slate-500">
            Offerings shown are illustrative examples for this demo experience and are not an offer to sell or a solicitation to buy any security. Availability, terms and eligibility vary by jurisdiction. Review all offering documents before investing.
        </p>
    </div>
</section>

<section class="bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-start lg:gap-16">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">How to get started</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">From browsing to allocating in three steps</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">A guided process keeps the details clear and your next step obvious.</p>
                <a href="/sign-up" class="mt-8 inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f583b]">
                    Get started
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
            </div>

            <div class="grid gap-4">
                @foreach ($steps as $step)
                    <article class="flex gap-5 rounded-[24px] border border-slate-200 bg-[#faf9f7] p-6">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#256A46] text-xs font-bold text-white">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div>
                            <h3 class="text-lg font-semibold text-[#0a2416]">{{ $step['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $step['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 pb-2 lg:px-12">
    <div class="relative overflow-hidden rounded-[32px] bg-[#04130c] px-8 py-20 text-center md:px-16 md:py-24">
        <div class="relative mx-auto max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#d4af37]">Start exploring</p>
            <h2 class="mt-4 text-4xl font-semibold leading-tight tracking-tight text-white md:text-5xl">Find the opportunity that fits your goals.</h2>
            <p class="mt-4 text-lg leading-relaxed text-white/75">Create an account to compare offerings, review the details and build a digital asset allocation with confidence.</p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="/sign-up" class="inline-flex items-center gap-2 rounded-lg bg-white px-7 py-3.5 text-sm font-semibold text-[#0a2416] shadow-sm transition hover:bg-[#f1edeb]">
                    Get Started
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
                <a href="/invest" class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/20">
                    Explore Discover
                </a>
            </div>
            <p class="mt-6 text-[11px] leading-relaxed text-white/45">Crypto investing involves risk, including possible loss of principal.</p>
        </div>
    </div>
</section>
@endsection
