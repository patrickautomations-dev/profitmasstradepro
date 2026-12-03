@extends('layouts.app')

@section('title', 'Page not found - Profit Mass Trade Pro')
@section('meta_description', 'The page you are looking for could not be found. Return to Profit Mass Trade Pro to continue exploring digital asset investing.')
@section('og_title', 'Page not found - Profit Mass Trade Pro')
@section('og_description', 'The page you are looking for could not be found. Return to Profit Mass Trade Pro to continue exploring digital asset investing.')

@section('content')
<section class="relative overflow-hidden py-24 md:py-16">
    <div class="pointer-events-none absolute left-1/2 top-10 h-[460px] w-[460px] -translate-x-1/2 rounded-full bg-[#256A46]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 rounded-full border border-[#256A46]/15"></div>
    <div class="pointer-events-none absolute -left-32 top-1/3 h-64 w-64 rounded-full border border-[#256A46]/10"></div>

    <div class="relative mx-auto max-w-4xl px-6 text-center lg:px-12">
        <div class="relative mx-auto mb-8 flex h-32 w-32 items-center justify-center">
            <div class="absolute inset-0 rounded-full border border-[#256A46]/20"></div>
            <div class="absolute inset-4 rounded-full border border-[#256A46]/30"></div>
            <div class="absolute inset-8 rounded-full border border-dashed border-[#d4af37]/50"></div>
            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-[#256A46] text-xl font-bold text-white shadow-[0_18px_40px_rgba(37,106,70,0.28)]">
                404
            </span>
            <span class="absolute right-1 top-5 h-3 w-3 rounded-full bg-[#d4af37] shadow-[0_0_0_5px_rgba(212,175,55,0.15)]"></span>
        </div>

        <p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.22em] text-[#256A46]">Off the map</p>
        <h1 class="text-4xl font-semibold leading-tight tracking-tight text-gray-900 md:text-6xl">
            This page drifted out of Profit Mass Trade Pro.
        </h1>
        <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-gray-600 md:text-lg">
            The link may be broken, or the page may have moved. Let&rsquo;s get you back to a place where your investments are within reach.
        </p>

        <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="{{ route('home') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#256A46] px-6 py-3.5 text-sm font-semibold text-white shadow-[0_14px_30px_rgba(37,106,70,0.2)] transition duration-200 hover:-translate-y-0.5 hover:bg-[#1f583b] sm:w-auto">
                Back to home
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5"></path>
                </svg>
            </a>
            @if (session('profitmasstradepro_user'))
                <a href="{{ route('dashboard') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-900/10 bg-white/70 px-6 py-3.5 text-sm font-semibold text-gray-900 transition duration-200 hover:-translate-y-0.5 hover:border-[#256A46]/25 hover:bg-white sm:w-auto">
                    Go to dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-900/10 bg-white/70 px-6 py-3.5 text-sm font-semibold text-gray-900 transition duration-200 hover:-translate-y-0.5 hover:border-[#256A46]/25 hover:bg-white sm:w-auto">
                    Sign in
                </a>
            @endif
        </div>

        <div class="mt-12 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-gray-500">
            <span>Popular destinations:</span>
            <a href="/offerings" class="font-medium text-[#256A46] underline decoration-[#256A46]/30 underline-offset-4 transition hover:decoration-[#256A46]">Offerings</a>
            <a href="/invest" class="font-medium text-[#256A46] underline decoration-[#256A46]/30 underline-offset-4 transition hover:decoration-[#256A46]">Discover</a>
            <a href="/resources" class="font-medium text-[#256A46] underline decoration-[#256A46]/30 underline-offset-4 transition hover:decoration-[#256A46]">Learn</a>
            <a href="/contact" class="font-medium text-[#256A46] underline decoration-[#256A46]/30 underline-offset-4 transition hover:decoration-[#256A46]">Contact</a>
        </div>
    </div>
</section>
@endsection
