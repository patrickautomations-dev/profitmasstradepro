@extends('layouts.app')

@section('title', 'About — Profit Mass Trade Pro')
@section('meta_description', 'Learn how Profit Mass Trade Pro makes digital asset investing clearer for individual investors through curated access, transparent reporting and security-first infrastructure.')
@section('og_title', 'About — Profit Mass Trade Pro')
@section('og_description', 'A clearer path into digital asset investing, built around access, transparency and security.')

@section('content')
@php
    $values = [
        [
            'title' => 'Access',
            'copy' => 'Quality digital asset strategies should not be reserved for a small group of institutions. We work to make them approachable for individual investors.',
            'icon' => 'M3 12h18M12 3a15 15 0 010 18M12 3a15 15 0 000 18M12 7a26 26 0 010 10M12 7a26 26 0 000 10',
            'surface' => 'bg-[#e4efe7]',
        ],
        [
            'title' => 'Transparency',
            'copy' => 'Clear terms, plain-language research and reporting you can actually read. You should always know what you own and why.',
            'icon' => 'M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6zm10 2.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z',
            'surface' => 'bg-[#f6efe0]',
        ],
        [
            'title' => 'Security',
            'copy' => 'Security is a design requirement, not a feature. We build around vetted custody, strong account controls and careful operational practice.',
            'icon' => 'M12 3l7 3v6c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V6l7-3zm-3 8l2 2 4-4',
            'surface' => 'bg-[#e7edf3]',
        ],
        [
            'title' => 'Long-term thinking',
            'copy' => 'Crypto moves quickly. Our approach favors durable decisions, patient allocation and a clear process over chasing the next headline.',
            'icon' => 'M12 21a9 9 0 100-18 9 9 0 000 18zm0-4v-5l3-2',
            'surface' => 'bg-[#f1e9e4]',
        ],
    ];

    $pillars = [
        [
            'title' => 'Research first',
            'copy' => 'We start with the underlying asset, strategy and risk — then explain it in language that respects your time.',
            'icon' => 'M4 19V9m6 10V5m6 14v-7m4 7V3',
        ],
        [
            'title' => 'Custody always',
            'copy' => 'Assets are held through vetted custody infrastructure, with clear controls and a security-first operating model.',
            'icon' => 'M12 3l7 3v6c0 5-3.5 7.5-7 9-3.5-1.5-7-4-7-9V6l7-3z',
        ],
        [
            'title' => 'Support that answers',
            'copy' => 'Real people, around the clock, ready to help with the practical questions that come up along the way.',
            'icon' => 'M8 10h8M8 14h5M21 12a9 9 0 11-4.2-7.6L21 3l-1.2 4.2A9 9 0 0121 12z',
        ],
    ];
@endphp

<section class="relative overflow-hidden pb-12 pt-10 md:pb-16 md:pt-14">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="overflow-hidden rounded-[32px] border border-[#256A46]/10 bg-[#eef3ec] px-7 py-12 shadow-[0_30px_80px_rgba(15,23,42,0.08)] md:px-12 md:py-16 lg:px-16">
            <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">About us</p>
                    <h1 class="mt-4 text-4xl font-semibold leading-[1.02] tracking-tight text-[#0a2416] md:text-6xl">A clearer way into digital asset investing.</h1>
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-700">
                        Profit Mass Trade Pro brings curated crypto strategies, transparent reporting and security-first infrastructure into one approachable platform.
                    </p>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600 md:text-base">
                        We built the platform for investors who want meaningful digital asset exposure without piecing together exchanges, wallets and research tools.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="/offerings" class="inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f583b] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#256A46]/40">
                            Explore offerings
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                        </a>
                        <a href="/contact" class="inline-flex items-center gap-2 rounded-lg border border-[#0a2416]/15 bg-white px-6 py-3 text-sm font-semibold text-[#0a2416] transition hover:border-[#0a2416]/30">
                            Contact us
                        </a>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3">
                        @foreach (['Built for individual investors', 'Security-first infrastructure', 'Human support'] as $item)
                            <span class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="relative">
                    <div class="overflow-hidden rounded-[26px] border border-white/60 bg-slate-900 shadow-[0_30px_80px_rgba(6,20,14,0.20)]">
                        <img src="{{ asset('images/goals-bg.jpg') }}" alt="" width="2400" height="1500" loading="eager" class="h-[420px] w-full object-cover md:h-[500px]">
                        <div class="absolute inset-0 bg-[#04130c]/60"></div>
                        <div class="absolute inset-x-6 bottom-6 rounded-2xl border border-white/15 bg-[#04130c]/50 px-5 py-4 backdrop-blur-md">
                            <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-white/50">Our focus</p>
                            <p class="mt-1 text-base font-semibold text-white">Access with clarity. Growth with discipline.</p>
                        </div>
                    </div>

                    <div class="absolute -left-4 -top-4 hidden rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-lg sm:block">
                        <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">Community</p>
                        <p class="mt-1 text-sm font-semibold text-[#0a2416]">300,000+ investors</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-start lg:gap-16">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">Our mission</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Open access, without lowering the bar.</h2>
                <div class="mt-6 space-y-4 text-base leading-relaxed text-slate-600">
                    <p>Digital assets can be complex, fast-moving and noisy. Our job is to make the important parts clear: what the strategy does, how it is held and what risks come with it.</p>
                    <p>We bring curated opportunities together in one account so investors can compare, allocate and track with less friction. No unnecessary jargon. No hidden steps. Just a more deliberate way to participate.</p>
                </div>
                <a href="/about/member-testimonials" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#256A46] underline decoration-[#256A46]/25 underline-offset-4 transition hover:decoration-[#256A46]">
                    Read member stories
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['value' => '300,000+', 'label' => 'investors learning and investing with us'],
                    ['value' => '$3,000', 'label' => 'typical minimum for selected offerings'],
                    ['value' => '24/7', 'label' => 'market access from one dashboard'],
                    ['value' => '1', 'label' => 'account for research, allocation and tracking'],
                ] as $stat)
                    <div class="rounded-[24px] border border-slate-200 bg-[#faf9f7] p-6">
                        <p class="text-3xl font-semibold tracking-tight text-[#0a2416]">{{ $stat['value'] }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">What guides us</p>
            <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Principles behind the platform</h2>
            <p class="mt-4 text-lg leading-relaxed text-slate-600">Four ideas shape how we choose opportunities, build the product and support investors.</p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($values as $value)
                <article class="flex h-full flex-col overflow-hidden rounded-[26px] border border-slate-200 bg-white shadow-sm">
                    <div class="relative h-28 {{ $value['surface'] }}">
                        <span class="absolute left-6 top-6 flex h-11 w-11 items-center justify-center rounded-2xl border border-white/70 bg-white text-[#0a2416] shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $value['icon'] }}"></path></svg>
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-xl font-semibold text-[#0a2416]">{{ $value['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $value['copy'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-white py-24 md:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-12">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-16">
            <div class="relative overflow-hidden rounded-[26px] border border-slate-200 bg-slate-900 shadow-[0_30px_80px_rgba(15,23,42,0.16)]">
                <img src="{{ asset('images/invest-support.jpg') }}" alt="" width="1600" height="640" loading="lazy" class="h-[420px] w-full object-cover md:h-[520px]">
                <div class="absolute inset-0 bg-[#04130c]/55"></div>
                <div class="absolute left-5 top-5 flex flex-wrap gap-2">
                    @foreach (['Research', 'Custody', 'Support'] as $badge)
                        <span class="rounded-full border border-white/25 bg-white/10 px-3 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-white backdrop-blur">{{ $badge }}</span>
                    @endforeach
                </div>
                <div class="absolute inset-x-5 bottom-5 flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3.5 backdrop-blur-md">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h8M8 14h5M21 12a9 9 0 11-4.2-7.6L21 3l-1.2 4.2A9 9 0 0121 12z"></path></svg>
                    </span>
                    <span>
                        <span class="block text-[9px] font-bold uppercase tracking-[0.16em] text-white/50">Support</span>
                        <span class="block text-sm font-semibold text-white">Real people, around the clock.</span>
                    </span>
                </div>
            </div>

            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#a9842a]">How we work</p>
                <h2 class="mt-3 text-4xl font-semibold leading-tight tracking-tight text-[#0a2416] md:text-5xl">Built around the investor, not the product.</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">Every part of the experience is designed to reduce friction and make the next step easier to understand.</p>

                <div class="mt-8 space-y-5">
                    @foreach ($pillars as $pillar)
                        <div class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#256A46]/10 text-[#256A46]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="{{ $pillar['icon'] }}"></path></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-[#0a2416]">{{ $pillar['title'] }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $pillar['copy'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="/offerings" class="mt-8 inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f583b]">
                    See what you can access
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 pb-2 lg:px-12">
    <div class="relative overflow-hidden rounded-[32px] bg-[#04130c] px-8 py-20 text-center md:px-16 md:py-24">
        <div class="relative mx-auto max-w-3xl">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#d4af37]">Join us</p>
            <h2 class="mt-4 text-4xl font-semibold leading-tight tracking-tight text-white md:text-5xl">A more deliberate way to invest in digital assets.</h2>
            <p class="mt-4 text-lg leading-relaxed text-white/75">Create an account to explore curated opportunities, follow your allocations and keep everything in one clear view.</p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="/sign-up" class="inline-flex items-center gap-2 rounded-lg bg-white px-7 py-3.5 text-sm font-semibold text-[#0a2416] shadow-sm transition hover:bg-[#f1edeb]">
                    Get Started
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path></svg>
                </a>
                <a href="/contact" class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/20">
                    Contact us
                </a>
            </div>
            <p class="mt-6 text-[11px] leading-relaxed text-white/45">Crypto investing involves risk, including possible loss of principal.</p>
        </div>
    </div>
</section>
@endsection
