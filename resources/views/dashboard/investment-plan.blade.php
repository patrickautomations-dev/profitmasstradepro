@extends('layouts.dashboard')

@section('title', 'Investment Plans - Profit Mass Trade Pro')
@section('breadcrumb', 'Investment Plans')

@section('content')
    <div class="space-y-6">
        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Investment Plans</h1>
                    <p class="mt-1 text-sm text-gray-500">Review every term before you submit an investment request. Minimum investment is $1,000.</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-[#256A46]/5 px-5 py-3 text-right">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500">Available balance</p>
                    <p class="mt-1 text-xl font-bold text-gray-900">${{ number_format($availableBalance, 2) }}</p>
                </div>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($plans as $plan)
                    <article class="flex flex-col rounded-2xl border bg-white p-5 shadow-sm {{ $plan['featured'] ? 'border-[#256A46] ring-1 ring-[#256A46]/20' : 'border-gray-200' }}">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-base font-bold tracking-wide text-gray-900">{{ $plan['name'] }}</h2>
                            @if ($plan['badge'])
                                <span class="shrink-0 rounded-full bg-amber-500 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white">{{ $plan['badge'] }}</span>
                            @endif
                        </div>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 border-b border-gray-100 pb-3">
                                <dt class="text-gray-500">Minimum</dt>
                                <dd class="font-semibold text-gray-900">${{ number_format($plan['minimum'], 2) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-gray-100 pb-3">
                                <dt class="text-gray-500">Maximum</dt>
                                <dd class="font-semibold text-gray-900">${{ number_format($plan['maximum'], 2) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-gray-100 pb-3">
                                <dt class="text-gray-500">Contract Lasts For</dt>
                                <dd class="font-semibold text-gray-900">{{ $plan['duration'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-gray-100 pb-3">
                                <dt class="text-gray-500">ROI</dt>
                                <dd class="font-semibold text-[#256A46]">{{ $plan['roi'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-gray-500">Capital Back</dt>
                                <dd class="font-semibold {{ $plan['capital_back'] ? 'text-[#256A46]' : 'text-amber-600' }}">{{ $plan['capital_back'] ? 'YES' : 'NO' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-auto space-y-3 pt-6">
                            <a href="{{ route('deposit.show', ['plan' => $plan['slug']]) }}" class="block rounded-lg bg-[#256A46] py-3 text-center text-sm font-bold text-white transition hover:bg-[#1d5738]">Invest with new deposit</a>
                            <form method="POST" action="{{ route('investment.invest') }}">
                                @csrf
                                <input type="hidden" name="plan" value="{{ $plan['slug'] }}">
                                <button type="submit" class="w-full rounded-lg border border-gray-300 py-3 text-sm font-bold text-gray-700 transition hover:border-[#256A46] hover:text-[#256A46]">Invest using balance</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="grid gap-6 sm:grid-cols-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Plan clarity</h3>
                    <p class="mt-2 text-sm leading-7 text-gray-500">Every term is shown before you submit a request.</p>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">One wallet</h3>
                    <p class="mt-2 text-sm leading-7 text-gray-500">Your available balance funds plans and copy trading.</p>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Visible outcomes</h3>
                    <p class="mt-2 text-sm leading-7 text-gray-500">Accepted results appear in performance and history.</p>
                </div>
            </div>
        </section>
    </div>
@endsection
