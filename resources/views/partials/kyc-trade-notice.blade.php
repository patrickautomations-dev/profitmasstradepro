@if (! ($kycVerified ?? false))
    <div class="mb-4 flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-2.5">
            <i data-lucide="shield-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
            <p><span class="font-semibold">KYC verification required.</span> You can browse markets now, but trading and withdrawals unlock after your identity is approved.</p>
        </div>
        <a href="{{ route('kyc.status') }}" class="w-fit shrink-0 rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-800 transition hover:bg-amber-100">Complete KYC</a>
    </div>
@endif
