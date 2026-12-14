@extends('layouts.dashboard')

@section('title', 'Confirm Password - Profit Mass Trade Pro')
@section('breadcrumb', 'Confirm Password')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex justify-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#256A46]/10">
                    <i data-lucide="lock" class="h-7 w-7 text-[#256A46]"></i>
                </span>
            </div>

            <h1 class="mt-4 text-center text-2xl font-bold text-gray-900">Confirm Password</h1>
            <p class="mt-2 text-center text-sm text-gray-500">Enter your login password to continue to withdrawals.</p>

            <form method="POST" action="{{ route('withdraw.confirm.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-gray-900">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autofocus autocomplete="current-password" placeholder="Enter Password"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 pr-12 text-sm text-gray-900 placeholder-gray-400 focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        <button type="button" data-password-toggle aria-label="Show password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 transition hover:text-gray-700">
                            <i data-lucide="eye" class="h-5 w-5"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#256A46] py-3 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                    Confirm Password
                </button>
            </form>

            <a href="{{ route('dashboard') }}" class="mt-4 block text-center text-xs font-semibold text-gray-500 transition hover:text-gray-700">
                Cancel and return to dashboard
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.querySelector('[data-password-toggle]');
            const field = document.getElementById('password');

            toggle?.addEventListener('click', function () {
                field.type = field.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
@endpush
