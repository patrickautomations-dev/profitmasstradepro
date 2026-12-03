@extends('layouts.app')

@section('title', 'Learn — Profit Mass Trade Pro')
@section('meta_description', 'Plain-language guides, explainers and market context to help you understand digital asset investing before you allocate.')
@section('og_title', 'Learn — Profit Mass Trade Pro')
@section('og_description', 'Plain-language guides, explainers and market context for digital asset investors.')

@section('content')
@php
    $featured = [
        [
            'tag' => 'Start here',
            'title' => 'Introduction to digital assets',
            'copy' => 'What crypto is, how blockchain works and where digital assets fit in a modern portfolio.',
            'meta' => '8 min read',
            'surface' => 'bg-[#e4efe7]',
            'icon' => 'M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z M12 12l8-4.5 M12 12v9 M12 12L4 7.5',
            'href' => '#foundations',
        ],
        [
            'tag' => 'Strategy',
            'title' => 'Building a balanced allocation',
            'copy' => 'How to think about position sizing, diversification and risk across different digital asset categories.',
            'meta' => '10 min read',
            'surface' => 'bg-[#f6efe0]',
            'icon' => 'M4 19V9m6 10V5m6 14v-7m4 7V3',
            'href' => '#strategy',
        ],
        [
            'tag' => 'Security',
            'title' => 'Custody, wallets and keys',
            'copy' => 'The difference between platform custody and self-custody, and the habits that keep assets safe.',
            'meta' => '7 min read',
            'surface' => 'bg-[#e7edf3]',
            'icon' => 'M12 3l7 3v6c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V6l7-3zm-3 8l2 2 4-4',
            'href' => '#security',
        ],
    ];

    $paths = [
        [
            'title' => 'Crypto foundations',
            'copy' => 'The concepts behind the assets, networks and vocabulary you will encounter.',
            'items' => ['What is a digital asset?', 'How blockchain networks work', 'Stablecoins and tokenized cash', 'Reading a market chart'],
            'surface' => 'bg-[#256A46]',
            'text' => 'text-white',
        ],
        [
            'title' => 'Investment strategy',
            'copy' => 'How to move from learning the basics to making deliberate portfolio decisions.',
            'items' => ['Setting an allocation target', 'Diversifying across categories', 'Understanding drawdowns', 'Rebalancing with discipline'],
            'surface' => 'bg-[#a9842a]',
            'text' => 'text-white',
        ],
        [
            'title' => 'Security & custody',
            'copy' => 'Practical steps for protecting your account, your keys and your long-term holdings.',
            'items' => ['Platform vs self-custody', 'Securing your login', 'Recognizing common scams', 'Planning for account recovery'],
            'surface' => 'bg-[#0a2416]',
            'text' => 'text-white',
        ],
    ];

    $glossary = [
        ['term' => 'Blockchain', 'definition' => 'A shared, tamper-resistant ledger that records transactions across a network.'],
        ['term' => 'Custody', 'definition' => 'The arrangement for holding and safeguarding digital assets on your behalf.'],
        ['term' => 'Stablecoin', 'definition' => 'A digital asset designed to maintain a steady value, often pegged to a fiat currency.'],
        ['term' => 'Staking', 'definition' => 'Locking assets to help secure a network in exchange for rewards.'],
        ['term' => 'DeFi', 'definition' => 'Financial services built on blockchain networks without a traditional intermediary.'],
        ['term' => 'Rebalancing', 'definition' => 'Adjusting holdings back toward your target allocation as prices move.'],
    ];

    $faqs = [
        ['q' => 'Do I need to understand every coin before I invest?', 'a' => 'No. Start with the role you want an asset to play in your portfolio, then review the offering details and risks before allocating.'],
        ['q' => 'What is the difference between a fund and direct exposure?', 'a' => 'A fund is professionally managed and pools investor capital. Direct exposure means holding the asset itself through the platform.'],
        ['q' => 'How much should I allocate to digital assets?', 'a' => 'That depends on your goals, time horizon and tolerance for volatility. Many investors start with a small, deliberate allocation and adjust over time.'],
        ['q' => 'Where can I find definitions for unfamiliar terms?', 'a' => 'Our glossary covers the core vocabulary. If you still have a question, the support team can help in plain language.'],
    ];
@endphp

<section class="relative overflow-hidden pb-12 pt-10 md:pb-16 md:pt-14">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="overflow-hidden rounded-[32px] border border-[#256A46]/10 bg-[#eef3ec] px-7 py-12 shadow-[0_30px_80px_rgba(15,23,42,0.08)] md:px-12 md:py-16 lg:px-16">
            <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Learn</p>
                    <h1 class="mt-4 text-4xl font-semibold leading-[1.02] tracking-tight text-[#0a2416] md:text-6xl">Build confidence before you build a portfolio.</h1>
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-700">
                        Clear, plain-language guides on crypto, blockchain and the decisions that shape a digital asset portfolio.
                    </p>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600 md:text-base">
                        No hype and no jargon. Just the context you need to ask better questions and make deliberate choices.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#start-here" class="inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f583b] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#256A46]/40">
                            Start with the basics
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                        <a href="/glossary" class="inline-flex items-center gap-2 rounded-lg border border-[#0a2416]/15 bg-white px-6 py-3 text-sm font-semibold text-[#0a2416] transition hover:border-[#0a2416]/30">
                            Browse glossary
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3">
                        @foreach (['Plain-language guides', 'No jargon required', 'Updated regularly'] as $item)
                            <span class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-[26px] border border-white/70 bg-white p-6 shadow-[0_24px_60px_rgba(6,20,14,0.16)] md:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Your learning path</p>
                        <span class="rounded-full border border-[#256A46]/20 bg-[#256A46]/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-[#256A46]">Beginner</span>
                    </div>
                    <h2 class="mt-3 text-2xl font-semibold text-[#0a2416]">Three short steps to get oriented</h2>

                    <div class="mt-6 divide-y divide-slate-200">
                        @foreach ([
                            ['title' => 'Crypto foundations', 'meta' => '10 min'],
                            ['title' => 'Wallets and custody', 'meta' => '8 min'],
                            ['title' => 'Building a portfolio', 'meta' => '12 min'],
                        ] as $i => $lesson)
                            <div class="flex items-center gap-4 py-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $i === 0 ? 'bg-[#256A46] text-white' : 'border border-slate-200 bg-[#faf9f7] text-slate-500' }} text-[11px] font-bold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-[#0a2416]">{{ $lesson['title'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $lesson['meta'] }} read</p>
                                </div>
                                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        @endforeach
                    </div>

                    <a href="#start-here" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#0a2416] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#143322]">
                        Begin the path
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="start-here" class="scroll-mt-24 bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Start here</p>
            <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">The three guides we recommend first</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600">Short reads that give you the vocabulary and context to explore the rest of the platform with confidence.</p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @foreach ($featured as $guide)
                <article class="group flex h-full flex-col overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_60px_rgba(15,23,42,0.12)]">
                    <div class="relative flex h-40 items-center justify-center {{ $guide['surface'] }}">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/70 bg-white text-[#0a2416] shadow-sm">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $guide['icon'] }}"></path></svg>
                        </span>
                        <span class="absolute left-6 top-6 text-[10px] font-bold uppercase tracking-[0.16em] text-[#0a2416]/55">{{ $guide['tag'] }}</span>
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <h3 class="text-xl font-semibold text-[#0a2416]">{{ $guide['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $guide['copy'] }}</p>
                        <div class="mt-auto flex items-center justify-between gap-4 pt-6">
                            <span class="text-xs font-medium text-slate-400">{{ $guide['meta'] }}</span>
                            <a href="{{ $guide['href'] }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#256A46] underline decoration-[#256A46]/25 underline-offset-4 transition hover:decoration-[#256A46]">
                                Read guide
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="strategy" class="scroll-mt-24 py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Learning paths</p>
            <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Go deeper when you are ready</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600">Choose a path based on what you want to understand next. Each one builds from the basics toward practical decisions.</p>
        </div>

        <div class="mt-14 grid gap-6 lg:grid-cols-3">
            @foreach ($paths as $path)
                <article class="flex h-full flex-col overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
                    <div class="p-7 {{ $path['surface'] }} {{ $path['text'] }}">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/60">Path {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-3 text-2xl font-semibold">{{ $path['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $path['copy'] }}</p>
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <ul class="space-y-4">
                            @foreach ($path['items'] as $item)
                                <li class="flex items-start gap-3 text-sm text-slate-600">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#256A46]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="#foundations" class="mt-6 inline-flex w-fit items-center gap-2 text-sm font-semibold text-[#256A46] underline decoration-[#256A46]/25 underline-offset-4 transition hover:decoration-[#256A46]">
                            Start this path
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="foundations" class="scroll-mt-24 bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-16">
            <div class="relative overflow-hidden rounded-[26px] border border-slate-200 bg-slate-900 shadow-[0_30px_80px_rgba(15,23,42,0.16)]">
                <img src="{{ asset('images/invest-support.jpg') }}" alt="" width="1600" height="640" loading="lazy" class="h-[420px] w-full object-cover md:h-[520px]">
                <div class="absolute inset-0 bg-[#04130c]/55"></div>
                <div class="absolute inset-x-5 bottom-5 rounded-2xl border border-white/15 bg-white/10 px-5 py-4 backdrop-blur-md">
                    <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-white/50">Crypto basics</p>
                    <p class="mt-1 text-sm font-semibold text-white">Understand the pieces before you combine them.</p>
                </div>
            </div>

            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Foundations</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Start with the pieces that matter</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">
                    Digital assets sit at the intersection of technology, markets and custody. You do not need to be an engineer, but understanding four ideas makes everything else easier to evaluate.
                </p>

                <div class="mt-8 space-y-5">
                    @foreach ([
                        ['title' => 'Networks and assets', 'copy' => 'A blockchain is a shared record. The asset is what the network lets you own, transfer and use.', 'icon' => 'M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z'],
                        ['title' => 'Markets and liquidity', 'copy' => 'Crypto trades around the clock. Liquidity, spreads and volatility change how a position behaves.', 'icon' => 'M4 19V9m6 10V5m6 14v-7m4 7V3'],
                        ['title' => 'Yield and risk', 'copy' => 'Income comes from lending, staking or credit. Every source of yield carries a corresponding risk.', 'icon' => 'M12 3v18m5-14H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H7'],
                        ['title' => 'Custody and access', 'copy' => 'Who holds the keys, how withdrawals work and what happens if access is lost are central questions.', 'icon' => 'M12 3l7 3v6c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V6l7-3z'],
                    ] as $concept)
                        <div class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#256A46]/10 text-[#256A46]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $concept['icon'] }}"></path></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-[#0a2416]">{{ $concept['title'] }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $concept['copy'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section id="security" class="scroll-mt-24 py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Glossary</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Terms worth knowing</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">Short definitions for the words that come up most often.</p>
            </div>
            <a href="/glossary" class="inline-flex w-fit items-center gap-2 rounded-lg border border-[#0a2416]/15 bg-white px-5 py-2.5 text-sm font-semibold text-[#0a2416] transition hover:border-[#0a2416]/30">
                Full glossary
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
            </a>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($glossary as $entry)
                <article class="rounded-[22px] border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-base font-semibold text-[#0a2416]">{{ $entry['term'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $entry['definition'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Common questions</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Questions we hear often</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">A few answers to help you keep moving. The full FAQ covers more ground.</p>
            </div>
            <a href="/faqs" class="inline-flex w-fit items-center gap-2 rounded-lg border border-[#0a2416]/15 bg-white px-5 py-2.5 text-sm font-semibold text-[#0a2416] transition hover:border-[#0a2416]/30">
                Read all FAQs
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
            </a>
        </div>

        <div class="mt-12 border-t border-slate-200">
            @foreach ($faqs as $faq)
                <details class="group border-b border-slate-200">
                    <summary class="flex cursor-pointer list-none items-center gap-4 py-5">
                        <span class="flex-1 text-base font-semibold text-[#0a2416]">{{ $faq['q'] }}</span>
                        <svg class="h-4 w-4 shrink-0 text-slate-400 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </summary>
                    <p class="pb-5 pr-8 text-sm leading-relaxed text-slate-600">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 pb-2 lg:px-12">
    <div class="relative overflow-hidden rounded-[32px] bg-[#04130c] px-8 py-20 text-center md:px-16 md:py-24">
        <div class="relative mx-auto max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#d4af37]">Keep learning</p>
            <h2 class="mt-4 text-4xl font-semibold leading-tight tracking-tight text-white md:text-5xl">Knowledge first. Allocation second.</h2>
            <p class="mt-4 text-lg leading-relaxed text-white/75">Use the guides and glossary to build your understanding, then explore the offerings when you are ready.</p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="/offerings" class="inline-flex items-center gap-2 rounded-lg bg-white px-7 py-3.5 text-sm font-semibold text-[#0a2416] shadow-sm transition hover:bg-[#f1edeb]">
                    Explore offerings
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
                <a href="/contact" class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/20">
                    Talk to the team
                </a>
            </div>
            <p class="mt-6 text-[11px] leading-relaxed text-white/45">Educational content only. Not investment advice.</p>
        </div>
    </div>
</section>
@endsection
