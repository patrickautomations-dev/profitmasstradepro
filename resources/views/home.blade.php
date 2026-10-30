@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative w-full h-[480px] md:h-[720px] overflow-hidden flex items-center">
    <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline preload="metadata" poster="{{ asset('images/hero-poster.jpg') }}">
        <source src="{{ asset('videos/hero-desktop-2mb.mp4') }}" type="video/mp4">
    </video>
    <div class="relative z-10 w-full">
        <div class="max-w-[1504px] mx-auto px-5 md:px-12">
            <div class="max-w-[1000px] flex flex-col items-start gap-6 md:gap-8">
                <h1 class="text-[48px] leading-[54px] md:text-[72px] md:leading-[76px] font-normal text-white tracking-normal">
                    OrbitX Ultimate Trading Machine*
                </h1>
                <p class="text-base leading-[21px] md:text-xl md:leading-7 text-white/90 max-w-3xl">
                    Trade CFDs on a wide range of instruments, including popular FX pairs, Futures, Indices, Metals, Energies and Shares. Experience the global markets at your fingertips.
                </p>
                <a href="/sign-up" class="inline-block px-8 py-3.5 rounded-lg text-base font-medium transition-colors text-#256A46 bg-white">
                    Get Started
                </a>
            </div>
        </div>
    </div>
</section>

@php
    $marketTickers = [
        ['coin' => 'bitcoin', 'symbol' => 'BTC', 'icon' => 'images/crypto/btc.png', 'price' => '$77,337.00', 'change' => '-4.54%'],
        ['coin' => 'ethereum', 'symbol' => 'ETH', 'icon' => 'images/crypto/eth.png', 'price' => '$2,240.31', 'change' => '-4.67%'],
        ['coin' => 'solana', 'symbol' => 'SOL', 'icon' => 'images/crypto/solana.jfif', 'price' => '$94.98', 'change' => '-6.55%'],
        ['coin' => 'binancecoin', 'symbol' => 'BNB', 'icon' => 'images/crypto/bnb.svg', 'price' => '$700.88', 'change' => '-6.25%'],
        ['coin' => 'ripple', 'symbol' => 'XRP', 'icon' => 'images/crypto/xrp.svg', 'price' => '$1.2500', 'change' => '-3.70%'],
        ['coin' => 'dogecoin', 'symbol' => 'DOGE', 'icon' => 'images/crypto/doge.svg', 'price' => '$0.075756', 'change' => '-5.23%'],
        ['coin' => 'cardano', 'symbol' => 'ADA', 'icon' => 'images/crypto/ada.svg', 'price' => '$0.193162', 'change' => '-5.55%'],
        ['coin' => 'avalanche-2', 'symbol' => 'AVAX', 'icon' => 'images/crypto/avax.svg', 'price' => '$8.36', 'change' => '-6.32%'],
    ];
    $tickerLoop = array_merge($marketTickers, $marketTickers);
@endphp

<section class="overflow-hidden border-y border-gray-200 bg-white py-3" aria-label="Live crypto prices">
    <div class="market-ticker-mask">
        <div class="market-ticker flex w-max">
            @foreach ([0, 1] as $repeat)
                <div class="flex shrink-0 items-center" @if ($repeat === 1) aria-hidden="true" @endif>
                    @foreach ($tickerLoop as $ticker)
                        <div class="flex items-center gap-2 whitespace-nowrap px-5 text-[12px]" data-ticker="{{ $ticker['coin'] }}">
                            <img src="{{ asset($ticker['icon']) }}" alt="" width="16" height="16" class="h-4 w-4 shrink-0 rounded-full object-contain">
                            <span class="font-semibold text-gray-900">{{ $ticker['symbol'] }}</span>
                            <span class="ticker-price text-gray-500">{{ $ticker['price'] }}</span>
                            <span class="ticker-change text-[11px] font-medium {{ str_starts_with($ticker['change'], '-') ? 'text-red-500' : 'text-[#256A46]' }}">{{ $ticker['change'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tickerItems = document.querySelectorAll('[data-ticker]');

        if (!tickerItems.length) {
            return;
        }

        const ids = [...new Set([...tickerItems].map(function (item) {
            return item.dataset.ticker;
        }))].join(',');

        function formatPrice(value) {
            if (value >= 1000) {
                return '$' + value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }

            if (value >= 1) {
                return '$' + value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 4 });
            }

            return '$' + value.toLocaleString('en-US', { minimumFractionDigits: 4, maximumFractionDigits: 6 });
        }

        fetch('https://api.coingecko.com/api/v3/simple/price?ids=' + encodeURIComponent(ids) + '&vs_currencies=usd&include_24hr_change=true')
            .then(function (response) {
                return response.ok ? response.json() : Promise.reject();
            })
            .then(function (data) {
                tickerItems.forEach(function (item) {
                    const coin = data[item.dataset.ticker];

                    if (!coin) {
                        return;
                    }

                    const price = item.querySelector('.ticker-price');
                    const change = item.querySelector('.ticker-change');

                    if (price) {
                        price.textContent = formatPrice(coin.usd);
                    }

                    if (change && typeof coin.usd_24h_change === 'number') {
                        change.textContent = (coin.usd_24h_change >= 0 ? '+' : '') + coin.usd_24h_change.toFixed(2) + '%';
                        change.style.color = coin.usd_24h_change >= 0 ? '#256A46' : '#dc2626';
                    }
                });
            })
            .catch(function () {});
    });
</script>

<!-- Value Proposition -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-24">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-6 leading-tight tracking-tight">
                The destination for digital asset investing.
            </h2>
            <p class="text-lg md:text-xl text-gray-700 leading-relaxed mb-6">
                A technology-powered platform with curated crypto funds and opportunities. We strive to make every step of digital asset investing easier, helping you build a more diversified portfolio with greater clarity, confidence, and control.
            </p>
            <a href="/about" class="text-gray-900 font-medium underline hover:no-underline">How it works</a>
        </div>
        <div class="rounded-lg overflow-hidden border border-gray-200 h-[500px]">
            <div class="tradingview-widget-container h-full w-full">
                <div id="tradingview_chart" class="h-full w-full"></div>
                <script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>
                <script type="text/javascript">
                new TradingView.widget({
                    "width": "100%",
                    "height": "100%",
                    "symbol": "BINANCE:BTCUSDT",
                    "interval": "1",
                    "timezone": "Etc/UTC",
                    "theme": "light",
                    "style": "1",
                    "locale": "en",
                    "toolbar_bg": "#f1f3f6",
                    "enable_publishing": false,
                    "allow_symbol_change": true,
                    "container_id": "tradingview_chart"
                });
                </script>
            </div>
        </div>
    </div>
</section>



<!-- Goals Section -->
<section class="relative overflow-hidden py-28 md:py-32" style="background-image: url('{{ asset('images/goals-bg.jpg') }}'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-gradient-to-r from-[#04130c]/85 via-[#04130c]/55 to-transparent"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#04130c]/35 via-transparent to-transparent"></div>
    <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-12">
        <div class="max-w-3xl">
            <h2 class="mb-6 text-4xl font-semibold leading-tight tracking-tight text-white md:text-5xl">
                Investing that fits your goals.
            </h2>
            <p class="mb-8 max-w-2xl text-lg leading-relaxed text-white/90 md:text-xl">
                Build a portfolio tailored to your financial goals, with options for generating yield, growing wealth, diversifying, and investing for the future of finance.
            </p>
            <a href="/invest" class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition duration-200 hover:border-white/40 hover:bg-white/20">
                Is OrbitX for you?
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Asset Classes -->
<section class="bg-white py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="mb-16">
            <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 leading-tight tracking-tight">
                Access a diverse range of investments.
            </h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-0 divide-y md:divide-y-0 md:divide-x divide-gray-200">
            <div class="px-6 lg:px-8 py-8 first:pl-0 last:pr-0">
                <div class="flex flex-col items-center text-center h-full">
                    <svg class="w-12 h-12 mb-4 text-[#256A46]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Crypto Funds</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Funds managed by leading digital asset managers focused on long-term growth.</p>
                    <a href="/offerings" class="text-[#256A46] font-medium underline hover:no-underline text-sm mt-auto">Explore Investments</a>
                </div>
            </div>
            <div class="px-6 lg:px-8 py-8 first:pl-0 last:pr-0">
                <div class="flex flex-col items-center text-center h-full">
                    <svg class="w-12 h-12 mb-4 text-[#256A46]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">DeFi & Yield</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Opportunities in decentralized finance protocols designed for sustainable yield generation.</p>
                    <a href="/offerings" class="text-[#256A46] font-medium underline hover:no-underline text-sm mt-auto">Explore Investments</a>
                </div>
            </div>
            <div class="px-6 lg:px-8 py-8 first:pl-0 last:pr-0">
                <div class="flex flex-col items-center text-center h-full">
                    <svg class="w-12 h-12 mb-4 text-[#256A46]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Blockchain Infra</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Invest in the infrastructure powering Web3, scaling solutions, and digital asset ecosystems.</p>
                    <a href="/offerings" class="text-[#256A46] font-medium underline hover:no-underline text-sm mt-auto">Explore Investments</a>
                </div>
            </div>
            <div class="px-6 lg:px-8 py-8 first:pl-0 last:pr-0">
                <div class="flex flex-col items-center text-center h-full">
                    <svg class="w-12 h-12 mb-4 text-[#256A46]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Web3 Ventures</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Early-stage investments in transformative blockchain and decentralized technology companies.</p>
                    <a href="/offerings" class="text-[#256A46] font-medium underline hover:no-underline text-sm mt-auto">Explore Investments</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits -->
<section class="py-24" style="background: rgba(229, 222, 217, 0.4);">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="max-w-4xl mb-16">
            <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-6 leading-tight tracking-tight">
                See what digital assets can offer.
            </h2>
            <a href="/resources" class="text-gray-900 font-medium underline hover:no-underline">More about digital assets</a>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 mb-20">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Access</h3>
                <p class="text-gray-700 leading-relaxed">Invest in opportunities that aren’t available through traditional exchanges.</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Diversification</h3>
                <p class="text-gray-700 leading-relaxed">Add more variety to your portfolio beyond stocks and bonds.</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Growth Potential</h3>
                <p class="text-gray-700 leading-relaxed">Invest in technologies and assets with significant long-term potential.</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Innovation Focus</h3>
                <p class="text-gray-700 leading-relaxed">Gain exposure to the next generation of financial infrastructure.</p>
            </div>
        </div>
    </div>
</section>

<!-- Forex Cross Rates -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 pb-24">
    <div class="mb-8">
        <h2 class="text-3xl md:text-4xl font-semibold text-gray-900 tracking-tight">Forex cross rates.</h2>
        <p class="text-gray-700 mt-3">Track live exchange rates across the major global currencies.</p>
    </div>
    <div class="rounded-lg overflow-hidden border border-gray-200 bg-white h-[400px] md:h-[500px]">
        <div class="tradingview-widget-container h-full w-full">
            <div class="tradingview-widget-container__widget h-full w-full"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
            {
                "width": "100%",
                "height": "100%",
                "currencies": ["EUR", "USD", "JPY", "GBP", "CHF", "AUD", "CAD", "NZD", "CNY"],
                "isTransparent": true,
                "colorTheme": "light",
                "locale": "en"
            }
            </script>
        </div>
    </div>
</section>

<!-- Stats CTA -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-24">
    <div class="rounded-2xl p-12 md:p-16 text-center" style="background-image: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), url('{{ asset('images/crowdstreet-cta-bg.jpg') }}'); background-size: cover; background-position: center; background-color: #256A46;">
        <h2 class="text-4xl md:text-5xl font-semibold text-white mb-6 leading-tight tracking-tight">
            More than 300,000 and counting.
        </h2>
        <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto leading-relaxed">
            Join the thousands of investors on OrbitX to discover and invest in digital asset opportunities across a range of categories.
        </p>
        <a href="/sign-up" class="inline-block px-8 py-3.5 rounded-lg text-base font-medium transition-colors bg-white text-gray-900 hover:bg-gray-100">
            Join Now
        </a>
    </div>
</section>

<!-- FAQ Section -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-24">
    <div class="grid lg:grid-cols-2 gap-12">
        <div>
            <h2 class="text-3xl md:text-4xl font-semibold text-gray-900 mb-3 tracking-tight">Questions? 5 things to know.</h2>
            <p class="text-gray-700">To learn more about OrbitX and digital asset investing, visit our <a href="/resources" class="underline hover:no-underline">resources</a>.</p>
        </div>
        <div class="space-y-4">
            <details class="group border-b border-gray-300/50 pb-4 faq-item">
                <summary class="flex justify-between items-center cursor-pointer list-none">
                    <h3 class="text-lg font-semibold text-gray-900">What is OrbitX?</h3>
                    <svg class="w-5 h-5 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </summary>
                <div class="overflow-hidden faq-content">
                    <p class="text-gray-700 leading-relaxed mt-3">OrbitX is a platform that provides accredited investors direct access to digital asset investment opportunities, including crypto funds, DeFi, blockchain infrastructure, Web3 ventures and more.</p>
                </div>
            </details>
            <details class="group border-b border-gray-300/50 pb-4 faq-item">
                <summary class="flex justify-between items-center cursor-pointer list-none">
                    <h3 class="text-lg font-semibold text-gray-900">What is digital asset investing?</h3>
                    <svg class="w-5 h-5 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </summary>
                <div class="overflow-hidden faq-content">
                    <p class="text-gray-700 leading-relaxed mt-3">Digital asset investing involves opportunities not available in traditional markets—such as crypto funds, tokenized assets, and blockchain-based ventures.</p>
                </div>
            </details>
            <details class="group border-b border-gray-300/50 pb-4 faq-item">
                <summary class="flex justify-between items-center cursor-pointer list-none">
                    <h3 class="text-lg font-semibold text-gray-900">What is the process for investing?</h3>
                    <svg class="w-5 h-5 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </summary>
                <div class="overflow-hidden faq-content">
                    <div class="text-gray-700 leading-relaxed mt-3">
                        <ol class="list-decimal list-inside space-y-1.5">
                            <li>Register and create a free account</li>
                            <li>Browse available offerings</li>
                            <li>Complete the investment process</li>
                            <li>Manage investments in one platform</li>
                        </ol>
                    </div>
                </div>
            </details>
            <details class="group border-b border-gray-300/50 pb-4 faq-item">
                <summary class="flex justify-between items-center cursor-pointer list-none">
                    <h3 class="text-lg font-semibold text-gray-900">Are investors charged fees?</h3>
                    <svg class="w-5 h-5 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </summary>
                <div class="overflow-hidden faq-content">
                    <p class="text-gray-700 leading-relaxed mt-3">OrbitX does not charge investors account fees. Review offering documents for specifics.</p>
                </div>
            </details>
            <details class="group border-b border-gray-300/50 pb-4 faq-item">
                <summary class="flex justify-between items-center cursor-pointer list-none">
                    <h3 class="text-lg font-semibold text-gray-900">What is the minimum investment amount?</h3>
                    <svg class="w-5 h-5 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </summary>
                <div class="overflow-hidden faq-content">
                    <p class="text-gray-700 leading-relaxed mt-3">OrbitX’s minimum investment is typically $3,000 but may be higher for certain offerings.</p>
                </div>
            </details>
        </div>
    </div>
</section>

<!-- Bottom CTA -->
<section class="max-w-7xl mx-auto px-6 lg:px-12 py-16">
    <div class="text-center">
        <h2 class="text-3xl md:text-4xl font-semibold text-gray-900 mb-6">
            Take a different route with your portfolio.
        </h2>
        <a href="/sign-up" class="inline-block px-8 py-3.5 rounded-lg text-base font-medium transition-colors text-white" style="background-color: #256A46;">
            Get Started
        </a>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const duration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300;

        document.querySelectorAll('.faq-item').forEach(function (item) {
            const summary = item.querySelector('summary');
            const content = item.querySelector('summary + div');
            const icon = summary ? summary.querySelector('svg') : null;
            if (!summary || !content) return;

            content.style.transition = 'max-height ' + duration + 'ms ease-in-out, opacity ' + duration + 'ms ease-in-out';
            content.style.maxHeight = item.open ? 'none' : '0px';
            content.style.opacity = item.open ? '1' : '0';

            summary.addEventListener('click', function (event) {
                event.preventDefault();

                if (item.dataset.animating === 'true') return;

                if (item.open) {
                    item.dataset.animating = 'true';
                    if (icon) icon.style.transform = 'rotate(0deg)';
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
                    if (icon) icon.style.transform = 'rotate(180deg)';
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
    });
</script>
@endsection