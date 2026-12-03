@extends('layouts.dashboard')

@section('title', 'Profile - Profit Mass Trade Pro')
@section('breadcrumb', 'Profile')

@php
    $initials = collect(explode(' ', trim($user['name'] ?? 'Profit Mass Trade Pro User')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
    $referralLink = url('/sign-up') . '?ref=' . $referralCode;
    $countryOptions = [
        'United States', 'United Kingdom', 'Canada', 'Australia', 'Germany', 'France', 'Netherlands',
        'Switzerland', 'Sweden', 'Norway', 'Denmark', 'Ireland', 'Spain', 'Italy', 'Portugal',
        'Belgium', 'Austria', 'Finland', 'Poland', 'Czech Republic', 'United Arab Emirates',
        'Saudi Arabia', 'South Africa', 'Nigeria', 'Kenya', 'Ghana', 'India', 'Singapore',
        'Malaysia', 'Indonesia', 'Philippines', 'Japan', 'South Korea', 'New Zealand', 'Brazil',
        'Mexico', 'Argentina', 'Chile', 'Colombia', 'Turkey', 'Israel', 'Egypt',
    ];
@endphp

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Profile</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your personal information, password, and referral link</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-full bg-[#256A46] text-xl font-bold text-white">{{ $initials ?: 'OU' }}</span>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">{{ $user['name'] ?? 'Profit Mass Trade Pro User' }}</h2>
                        <p class="text-sm text-gray-500">{{ $user['email'] ?? '-' }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#256A46]/10 px-2.5 py-1 text-xs font-semibold text-[#256A46]">Active account</span>
                            <a href="{{ route('kyc.status') }}" class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600 transition hover:bg-gray-200">KYC status</a>
                        </div>
                    </div>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Member since</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $user['created_at'] ?? now()->format('M Y') }}</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Profile information</h2>
                <p class="mt-1 text-sm text-gray-500">Update your personal details</p>

                <form action="{{ route('profile.update') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-900">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user['name'] ?? '') }}" required maxlength="100"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-900">Email address</label>
                        <input id="email" type="email" value="{{ $user['email'] ?? '' }}" readonly
                            class="w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500">
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-900">Phone number</label>
                        <input id="phone" type="text" value="{{ $user['phone'] ?? '' }}" readonly
                            class="w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500">
                    </div>

                    <div>
                        <label for="country" class="mb-1.5 block text-sm font-medium text-gray-900">Country</label>
                        <input id="country" name="country" type="text" list="countryOptions" value="{{ old('country', $user['country'] ?? '') }}" required maxlength="100"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        <datalist id="countryOptions">
                            @foreach ($countryOptions as $country)
                                <option value="{{ $country }}"></option>
                            @endforeach
                        </datalist>
                        @error('country')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-[#256A46] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">Save changes</button>
                </form>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Change password</h2>
                <p class="mt-1 text-sm text-gray-500">Use at least 6 characters for a strong password</p>

                <form action="{{ route('profile.password') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="mb-1.5 block text-sm font-medium text-gray-900">Current password</label>
                        <div class="relative">
                            <input id="current_password" name="current_password" type="password" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-14 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                            <button type="button" class="absolute inset-y-1 right-1 flex w-10 items-center justify-center rounded-md text-white transition hover:opacity-90" style="background-color: #256A46;" data-toggle-password="current_password" aria-label="Show password">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                                <i data-lucide="eye-off" class="hidden h-4 w-4"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-900">New password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required minlength="6"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-14 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                            <button type="button" class="absolute inset-y-1 right-1 flex w-10 items-center justify-center rounded-md text-white transition hover:opacity-90" style="background-color: #256A46;" data-toggle-password="password" aria-label="Show password">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                                <i data-lucide="eye-off" class="hidden h-4 w-4"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-900">Confirm new password</label>
                        <div class="relative">
                            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-14 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                            <button type="button" class="absolute inset-y-1 right-1 flex w-10 items-center justify-center rounded-md text-white transition hover:opacity-90" style="background-color: #256A46;" data-toggle-password="password_confirmation" aria-label="Show password">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                                <i data-lucide="eye-off" class="hidden h-4 w-4"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-[#256A46] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">Update password</button>
                </form>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Referral program</h2>
                    <p class="mt-1 text-sm text-gray-500">Invite friends and earn rewards when they join Profit Mass Trade Pro</p>
                </div>
                <span class="w-fit rounded-full bg-[#256A46]/10 px-3 py-1.5 text-xs font-semibold text-[#256A46]">Code: {{ $referralCode }}</span>
            </div>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                <input id="referralLink" type="text" value="{{ $referralLink }}" readonly
                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5 text-sm text-gray-600">
                <button type="button" id="copyReferral" class="inline-flex flex-shrink-0 items-center justify-center gap-2 rounded-lg bg-[#256A46] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                    <i data-lucide="copy" class="h-4 w-4"></i> Copy link
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const input = document.getElementById(button.dataset.togglePassword);

                    if (!input) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                    button.querySelectorAll('svg, i').forEach(function (icon) {
                        icon.classList.toggle('hidden');
                    });
                });
            });

            const copyButton = document.getElementById('copyReferral');
            const referralLink = document.getElementById('referralLink');

            if (copyButton && referralLink) {
                copyButton.addEventListener('click', function () {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(referralLink.value);
                    }

                    const original = copyButton.innerHTML;
                    copyButton.textContent = 'Copied!';

                    setTimeout(function () {
                        copyButton.innerHTML = original;
                        if (window.lucide) window.lucide.createIcons();
                    }, 1500);
                });
            }
        });
    </script>
@endpush
