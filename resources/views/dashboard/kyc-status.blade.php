@extends('layouts.dashboard')

@section('title', 'KYC Status - OrbitX')
@section('breadcrumb', 'KYC Verification')

@php
    $status = $kyc['status'] ?? 'not_submitted';
    $labels = [
        'not_submitted' => 'Not submitted',
        'pending' => 'Pending review',
        'verified' => 'Verified',
        'rejected' => 'Rejected',
    ];
    $badge = [
        'not_submitted' => 'bg-gray-100 text-gray-700',
        'pending' => 'bg-amber-50 text-amber-700',
        'verified' => 'bg-emerald-50 text-emerald-700',
        'rejected' => 'bg-red-50 text-red-700',
    ][$status] ?? 'bg-gray-100 text-gray-700';

    $address = collect([
        $kyc['address_line1'] ?? null,
        $kyc['address_line2'] ?? null,
        $kyc['city'] ?? null,
        $kyc['state'] ?? null,
        $kyc['postal_code'] ?? null,
        $kyc['kyc_country'] ?? null,
    ])->filter()->implode(', ');

    $documentType = ucwords(str_replace('_', ' ', $kyc['document_type'] ?? 'Government ID'));
@endphp

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-900">KYC Verification</h1>
            <p class="mt-1 text-sm text-gray-500">Verify your identity to unlock withdrawals, higher limits, and full account access</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-4">
                    <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-[#256A46]/10 text-[#256A46]">
                        <i data-lucide="shield-check" class="h-6 w-6"></i>
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-semibold text-gray-900">Identity verification</h2>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $labels[$status] ?? ucfirst($status) }}</span>
                        </div>
                        <p class="mt-1 max-w-xl text-sm leading-relaxed text-gray-600">
                            @if ($status === 'pending')
                                Your details and documents were submitted on {{ $kyc['submitted_at'] ?? 'record' }}. Our compliance team usually reviews them within 24-48 hours. Trading, investing, and withdrawals remain locked until approval.
                            @elseif ($status === 'verified')
                                Your identity and residential address have been verified. Trading, investing, and withdrawals are now unlocked.
                            @elseif ($status === 'rejected')
                                Your verification was not approved. Please review your personal details, address, and documents, then submit again.
                            @else
                                Submit your personal details, residential address, and a government-issued ID to verify your identity. You can deposit funds now, but trading, investing, and withdrawals stay locked until approval.
                            @endif
                        </p>
                    </div>
                </div>

                @if ($status !== 'verified')
                    <a href="{{ route('kyc.form') }}" class="inline-flex w-fit flex-shrink-0 items-center gap-2 rounded-lg bg-[#256A46] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                        <i data-lucide="{{ $status === 'pending' ? 'refresh-cw' : 'arrow-right' }}" class="h-4 w-4"></i>
                        {{ $status === 'pending' ? 'Update documents' : ($status === 'rejected' ? 'Try again' : 'Start verification') }}
                    </a>
                @else
                    <span class="inline-flex w-fit flex-shrink-0 items-center gap-2 rounded-lg bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700">
                        <i data-lucide="check" class="h-4 w-4"></i> Verified
                    </span>
                @endif
            </div>

            @if ($status !== 'not_submitted')
                <div class="mt-5 border-t border-gray-100 pt-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-gray-900">Submitted details</h3>
                        @if ($status === 'pending')
                            <span class="text-xs font-medium text-gray-500">Estimated review: 24-48 hours</span>
                        @endif
                    </div>

                    <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Legal name</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['legal_name'] ?: ($user['name'] ?? '-') }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of birth</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['date_of_birth'] ?: '-' }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Nationality</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['nationality'] ?: '-' }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Occupation</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['occupation'] ?: '-' }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Source of funds</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['source_of_funds'] ?: '-' }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Document type</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $documentType }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3 sm:col-span-2 lg:col-span-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Residential address</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $address ?: '-' }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Document number</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['document_number'] ?: '-' }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Document expiry</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['document_expiry'] ?: '-' }}</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Submitted</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['submitted_at'] ?? '-' }}</p>
                        </div>
                        @if ($status === 'verified')
                            <div class="rounded-lg bg-gray-50 p-3">
                                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Approved</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">{{ $kyc['approved_at'] ?? '-' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @if ($status === 'pending' && app()->environment('local'))
            <div class="rounded-xl border border-dashed border-[#256A46]/40 bg-[#256A46]/5 p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-white text-[#256A46]"><i data-lucide="wrench" class="h-5 w-5"></i></span>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Local demo approval</p>
                            <p class="mt-1 text-xs leading-relaxed text-gray-600">Approve this submission to test the trading, investing, and withdrawal restrictions.</p>
                        </div>
                    </div>
                    <form action="{{ route('kyc.approve') }}" method="POST" class="flex-shrink-0">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-[#256A46] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738] sm:w-auto">
                            Approve KYC
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="file-text" class="h-5 w-5"></i></span>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">1. Government ID</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">Passport, driver's license, or national ID card. Make sure all corners are visible.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="camera" class="h-5 w-5"></i></span>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">2. Clear photos</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">Use good lighting, avoid glare, and upload JPG, PNG, or PDF files under 5 MB.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="lock" class="h-5 w-5"></i></span>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">3. Secure review</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">Documents are encrypted and reviewed only by our compliance team.</p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
            <p class="text-sm font-semibold text-gray-900">Why verification is required</p>
            <p class="mt-1 text-sm leading-relaxed text-gray-600">KYC protects your account and helps OrbitX comply with anti-money-laundering regulations. Verified accounts can withdraw funds and access higher limits.</p>
        </div>
    </div>
@endsection
