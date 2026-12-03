<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set Up Your Account - Profit Mass Trade Pro</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#f1edeb] antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="flex items-center justify-center px-4 py-10 sm:px-6 lg:px-12">
            <div class="w-full max-w-xl">
                <a href="/" class="mb-10 flex items-center gap-1">
                    <img src="{{ asset('images/logoipsum-custom-logo.svg') }}" alt="Profit Mass Trade Pro" class="h-10 w-auto">
                    <span class="text-xl font-semibold text-gray-900">Profit Mass Trade Pro</span>
                </a>

                <div class="mb-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-semibold {{ $step === 1 ? 'bg-[#256A46] text-white' : 'bg-[#256A46] text-white' }}">
                            @if ($step > 1)
                                <i data-lucide="check" class="h-4 w-4"></i>
                            @else
                                1
                            @endif
                        </div>
                        <div class="h-px flex-1 {{ $step === 2 ? 'bg-[#256A46]' : 'bg-gray-300' }}"></div>
                        <div class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-semibold {{ $step === 2 ? 'bg-[#256A46] text-white' : 'border border-gray-300 bg-white text-gray-400' }}">
                            2
                        </div>
                    </div>
                    <div class="mt-3 flex justify-between text-xs font-medium text-gray-500">
                        <span>Choose your market</span>
                        <span>Investment amount</span>
                    </div>
                </div>

                @if ($step === 1)
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">What would you like to trade?</h1>
                    <p class="mt-2 text-gray-600">Choose the market you want to focus on. You can explore other markets anytime.</p>

                    @if ($errors->any())
                        <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('onboarding.trade') }}" method="POST" class="mt-7">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            @foreach ($tradeTypes as $type => $icon)
                                <label class="group cursor-pointer">
                                    <input type="radio" name="trade_type" value="{{ $type }}" class="peer sr-only" @checked(old('trade_type') === $type)>
                                    <span class="flex items-center gap-3 rounded-xl border border-gray-300 bg-white p-4 transition hover:border-gray-400 peer-checked:border-[#256A46] peer-checked:bg-[#256A46]/5 peer-checked:ring-2 peer-checked:ring-[#256A46]/20">
                                        <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]">
                                            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                                        </span>
                                        <span class="text-sm font-semibold text-gray-900">{{ $type }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <button type="submit" class="mt-7 w-full rounded-lg px-4 py-3 text-base font-medium text-white transition-colors hover:bg-[#1d5538]" style="background-color: #256A46;">
                            Continue
                        </button>
                    </form>
                @else
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">How much do you intend to invest?</h1>
                    <p class="mt-2 text-gray-600">Your dashboard will be tailored to your selected market and investment amount.</p>

                    <div class="mt-6 flex items-center gap-3 rounded-xl border border-gray-300 bg-white px-4 py-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]">
                            <i data-lucide="{{ $tradeTypes[$tradeType] ?? 'chart-line' }}" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500">Selected market</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $tradeType }}</p>
                        </div>
                    </div>

                    @if ($errors->has('amount'))
                        <div class="mt-5 flex items-start gap-3 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                            <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 flex-shrink-0"></i>
                            <span>{{ $errors->first('amount') }}</span>
                        </div>
                    @endif

                    <div id="minWarning" class="mt-5 hidden flex items-start gap-3 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                        <i data-lucide="alert-triangle" class="mt-0.5 h-4 w-4 flex-shrink-0"></i>
                        <span>The minimum deposit for trading with Profit Mass Trade Pro is $3,000.</span>
                    </div>

                    <form action="{{ route('onboarding.amount') }}" method="POST" class="mt-6">
                        @csrf
                        <label for="amount" class="mb-2 block text-sm font-medium text-gray-900">Investment amount (USD)</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg font-medium text-gray-400">$</span>
                            <input id="amount" name="amount" type="number" min="0" step="100" inputmode="decimal" value="{{ old('amount') }}" placeholder="3,000" required
                                class="w-full rounded-lg border border-gray-300 bg-white py-3 pl-9 pr-4 text-lg font-semibold text-gray-900 focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        </div>

                        <div class="mt-3 grid grid-cols-4 gap-2">
                            @foreach ([3000, 5000, 10000, 25000] as $quickAmount)
                                <button type="button" data-amount="{{ $quickAmount }}" class="amount-chip rounded-lg border border-gray-300 bg-white px-2 py-2 text-xs font-semibold text-gray-700 transition hover:border-[#256A46] hover:text-[#256A46]">
                                    ${{ number_format($quickAmount) }}
                                </button>
                            @endforeach
                        </div>

                        <p class="mt-3 text-xs text-gray-500">The minimum deposit for trading with Profit Mass Trade Pro is $3,000.</p>

                        <div class="mt-7 flex items-center gap-3">
                            <button type="submit" form="onboarding-back-form" class="rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                Back
                            </button>
                            <button type="submit" class="flex-1 rounded-lg px-4 py-3 text-base font-medium text-white transition-colors hover:bg-[#1d5538]" style="background-color: #256A46;">
                                Continue to Dashboard
                            </button>
                        </div>
                    </form>

                    <form id="onboarding-back-form" action="{{ route('onboarding.back') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                @endif
            </div>
        </div>

        <div class="relative hidden overflow-hidden lg:block">
            <img src="{{ asset('images/crowdstreet-cta-bg.jpg') }}" alt="Profit Mass Trade Pro" class="h-full w-full object-cover">
            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.8) 100%);"></div>
            <div class="absolute top-8 right-8 flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#80EAD4] opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-[#80EAD4]"></span>
                </span>
                <span class="text-xs font-medium tracking-wide text-white">Markets live</span>
            </div>
            <div class="absolute inset-x-0 bottom-0 p-12 text-white xl:p-16">
                <div class="max-w-xl">
                    <p class="mb-4 text-xs font-medium uppercase tracking-[0.25em] text-white/60">Profit Mass Trade Pro Onboarding</p>
                    <h2 class="text-4xl font-semibold leading-[1.1] xl:text-5xl">Set your course.<br>Trade with intent.</h2>
                    <p class="mt-5 max-w-md text-base leading-relaxed text-white/75">Tell us what you want to trade and how much you plan to invest. We'll tailor your dashboard around it.</p>
                    <div class="mt-8 flex items-center gap-3 rounded-xl border border-white/15 bg-white/10 p-4 backdrop-blur-md">
                        <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-white/10 text-[#80EAD4]">
                            <i data-lucide="shield-check" class="h-5 w-5"></i>
                        </span>
                        <p class="text-sm leading-relaxed text-white/80">Minimum deposit to start trading is <span class="font-semibold text-white">$3,000</span>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof lucide !== 'undefined') lucide.createIcons();

            const amountInput = document.getElementById('amount');
            const warning = document.getElementById('minWarning');

            function checkAmount() {
                if (!amountInput || !warning) return;
                const value = parseFloat(amountInput.value || '0');
                const showWarning = amountInput.value !== '' && value > 0 && value < 3000;
                warning.classList.toggle('hidden', !showWarning);
            }

            amountInput?.addEventListener('input', checkAmount);
            checkAmount();

            document.querySelectorAll('.amount-chip').forEach(function (chip) {
                chip.addEventListener('click', function () {
                    if (!amountInput) return;
                    amountInput.value = chip.dataset.amount;
                    checkAmount();
                    amountInput.focus();
                });
            });
        });
    </script>
</body>
</html>
