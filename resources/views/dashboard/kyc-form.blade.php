@extends('layouts.dashboard')

@section('title', 'KYC Verification - Profit Mass Trade Pro')
@section('breadcrumb', 'Submit KYC')

@php
    $countryOptions = [
        'United States', 'United Kingdom', 'Canada', 'Australia', 'Germany', 'France', 'Italy', 'Spain',
        'Netherlands', 'Belgium', 'Switzerland', 'Sweden', 'Norway', 'Denmark', 'Finland', 'Ireland',
        'Portugal', 'Austria', 'Poland', 'Czech Republic', 'Greece', 'Turkey', 'United Arab Emirates',
        'Saudi Arabia', 'Qatar', 'Kuwait', 'South Africa', 'Nigeria', 'Kenya', 'Ghana', 'Egypt',
        'Morocco', 'India', 'Pakistan', 'Bangladesh', 'China', 'Japan', 'South Korea', 'Singapore',
        'Malaysia', 'Indonesia', 'Philippines', 'Thailand', 'Vietnam', 'Brazil', 'Argentina', 'Chile',
        'Colombia', 'Mexico', 'New Zealand',
    ];

    $legalName = old('legal_name', $kyc['legal_name'] ?? ($user['name'] ?? ''));
    $dateOfBirth = old('date_of_birth', $kyc['date_of_birth'] ?? '');
    $nationality = old('nationality', $kyc['nationality'] ?? '');
    $occupation = old('occupation', $kyc['occupation'] ?? '');
    $sourceOfFunds = old('source_of_funds', $kyc['source_of_funds'] ?? '');
    $addressLine1 = old('address_line1', $kyc['address_line1'] ?? '');
    $addressLine2 = old('address_line2', $kyc['address_line2'] ?? '');
    $city = old('city', $kyc['city'] ?? '');
    $state = old('state', $kyc['state'] ?? '');
    $postalCode = old('postal_code', $kyc['postal_code'] ?? '');
    $kycCountry = old('kyc_country', $kyc['kyc_country'] ?? ($user['country'] ?? ''));
    $documentType = old('document_type', $kyc['document_type'] ?? 'passport');
    $documentNumber = old('document_number', $kyc['document_number'] ?? '');
    $documentExpiry = old('document_expiry', $kyc['document_expiry'] ?? '');
@endphp

@section('content')
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-xl font-semibold text-gray-900">Verify Your Identity</h1>
                <p class="mt-1 text-sm text-gray-500">Provide your personal, address, and identity document details.</p>
            </div>

            <form action="{{ route('kyc.submit') }}" method="POST" enctype="multipart/form-data" id="kycForm">
                @csrf

                <div class="space-y-5">
                    <div class="border-b border-gray-100 pb-5">
                        <h2 class="text-sm font-semibold text-gray-900">Personal information</h2>
                        <p class="mt-1 text-xs text-gray-500">Use your details exactly as they appear on your government-issued ID.</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="legal_name" class="mb-1.5 block text-sm font-medium text-gray-900">Full legal name</label>
                                <input id="legal_name" name="legal_name" type="text" value="{{ $legalName }}" required autocomplete="name"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('legal_name')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_of_birth" class="mb-1.5 block text-sm font-medium text-gray-900">Date of birth</label>
                                <input id="date_of_birth" name="date_of_birth" type="date" value="{{ $dateOfBirth }}" required
                                    min="1900-01-01" max="{{ now()->format('Y-m-d') }}" autocomplete="bday"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('date_of_birth')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nationality" class="mb-1.5 block text-sm font-medium text-gray-900">Nationality</label>
                                <input id="nationality" name="nationality" type="text" value="{{ $nationality }}" list="countryOptions" required
                                    placeholder="Select or type your nationality"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('nationality')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="occupation" class="mb-1.5 block text-sm font-medium text-gray-900">Occupation</label>
                                <input id="occupation" name="occupation" type="text" value="{{ $occupation }}" required
                                    placeholder="e.g. Software engineer" autocomplete="organization-title"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('occupation')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="source_of_funds" class="mb-1.5 block text-sm font-medium text-gray-900">Source of funds</label>
                                <select id="source_of_funds" name="source_of_funds" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                    <option value="" disabled @selected($sourceOfFunds === '')>Select source of funds</option>
                                    @foreach (['Salary', 'Business income', 'Investments', 'Savings', 'Family support', 'Other'] as $option)
                                        <option value="{{ $option }}" @selected($sourceOfFunds === $option)>{{ $option }}</option>
                                    @endforeach
                                </select>
                                @error('source_of_funds')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-b border-gray-100 pb-5">
                        <h2 class="text-sm font-semibold text-gray-900">Residential address</h2>
                        <p class="mt-1 text-xs text-gray-500">Enter the address where you currently live. PO boxes are not accepted.</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="address_line1" class="mb-1.5 block text-sm font-medium text-gray-900">Address line 1</label>
                                <input id="address_line1" name="address_line1" type="text" value="{{ $addressLine1 }}" required
                                    placeholder="Street address, house number" autocomplete="address-line1"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('address_line1')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address_line2" class="mb-1.5 block text-sm font-medium text-gray-900">
                                    Address line 2 <span class="font-normal text-gray-500">(optional)</span>
                                </label>
                                <input id="address_line2" name="address_line2" type="text" value="{{ $addressLine2 }}"
                                    placeholder="Apartment, suite, unit" autocomplete="address-line2"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('address_line2')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="city" class="mb-1.5 block text-sm font-medium text-gray-900">City</label>
                                <input id="city" name="city" type="text" value="{{ $city }}" required autocomplete="address-level2"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('city')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="state" class="mb-1.5 block text-sm font-medium text-gray-900">State / Province / Region</label>
                                <input id="state" name="state" type="text" value="{{ $state }}" required autocomplete="address-level1"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('state')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="postal_code" class="mb-1.5 block text-sm font-medium text-gray-900">Postal code</label>
                                <input id="postal_code" name="postal_code" type="text" value="{{ $postalCode }}" required
                                    placeholder="ZIP or postal code" autocomplete="postal-code"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('postal_code')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="kyc_country" class="mb-1.5 block text-sm font-medium text-gray-900">Country of residence</label>
                                <input id="kyc_country" name="kyc_country" type="text" value="{{ $kycCountry }}" list="countryOptions" required
                                    placeholder="Select or type your country" autocomplete="country-name"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('kyc_country')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Identity document</h2>
                        <p class="mt-1 text-xs text-gray-500">Upload a clear photo or scan of your government-issued document.</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="document_type" class="mb-1.5 block text-sm font-medium text-gray-900">Document type</label>
                                <select id="document_type" name="document_type" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                    <option value="passport" @selected($documentType === 'passport')>Passport</option>
                                    <option value="drivers_license" @selected($documentType === 'drivers_license')>Driver's license</option>
                                    <option value="national_id" @selected($documentType === 'national_id')>National ID card</option>
                                </select>
                                @error('document_type')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="document_number" class="mb-1.5 block text-sm font-medium text-gray-900">Document number</label>
                                <input id="document_number" name="document_number" type="text" value="{{ $documentNumber }}" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('document_number')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="document_expiry" class="mb-1.5 block text-sm font-medium text-gray-900">Document expiry date</label>
                                <input id="document_expiry" name="document_expiry" type="date" value="{{ $documentExpiry }}" required
                                    min="{{ now()->addDay()->format('Y-m-d') }}"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                @error('document_expiry')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="document_front" class="mb-1.5 block text-sm font-medium text-gray-900">Front side of document</label>
                                <input id="document_front" name="document_front" type="file" accept="image/*,.pdf" required
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-[#256A46]/10 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-[#256A46] focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                <p id="frontName" class="mt-1.5 text-xs text-gray-500">JPG, PNG, or PDF up to 5 MB</p>
                                @error('document_front')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="document_back" id="backLabel" class="mb-1.5 block text-sm font-medium text-gray-900">Back side of document</label>
                                <input id="document_back" name="document_back" type="file" accept="image/*,.pdf"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-[#256A46]/10 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-[#256A46] focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                <p id="backName" class="mt-1.5 text-xs text-gray-500">Upload the reverse side for ID cards and driver's licenses</p>
                                @error('document_back')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <datalist id="countryOptions">
                    @foreach ($countryOptions as $option)
                        <option value="{{ $option }}"></option>
                    @endforeach
                </datalist>

                <div class="mt-6 rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <label class="flex items-start gap-3 text-sm text-gray-700">
                        <input type="checkbox" required class="mt-0.5 h-4 w-4 rounded border-gray-300 text-[#256A46] focus:ring-[#256A46]">
                        <span>I confirm that the information and documents provided are valid, belong to me, and are accurate.</span>
                    </label>
                </div>

                <button type="submit" class="mt-6 w-full rounded-lg bg-[#256A46] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                    Submit for Verification
                </button>
                <p class="mt-3 flex items-center justify-center gap-1.5 text-center text-xs text-gray-500">
                    <i data-lucide="lock" class="h-3.5 w-3.5"></i> Your information is encrypted and handled securely.
                </p>
            </form>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">What you'll need</h2>
                <ul class="mt-4 space-y-3 text-sm text-gray-600">
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Your full legal name, date of birth, and nationality.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Your current residential address and postal code.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>A valid government-issued photo ID.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Your occupation and source of funds.</span></li>
                </ul>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Document requirements</h2>
                <ul class="mt-4 space-y-3 text-sm text-gray-600">
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Full colour, unedited photo of the original document.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>All four corners and text must be clearly visible.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>No glare, blur, or cropped edges.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Document must be currently valid and not expired.</span></li>
                </ul>
            </div>

            <div class="rounded-xl border border-[#256A46]/15 bg-[#256A46]/5 p-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-white text-[#256A46]"><i data-lucide="shield" class="h-5 w-5"></i></span>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Your privacy matters</p>
                        <p class="mt-1 text-xs leading-relaxed text-gray-600">Your details are used only for identity verification and are never shared with third parties for marketing.</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('kyc.status') }}" class="flex items-center justify-between rounded-xl border border-gray-200 bg-white p-5 text-sm font-semibold text-gray-900 shadow-sm transition hover:bg-gray-50">
                <span class="flex items-center gap-3"><i data-lucide="history" class="h-4 w-4 text-[#256A46]"></i> View verification status</span>
                <i data-lucide="chevron-right" class="h-4 w-4 text-gray-400"></i>
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const type = document.getElementById('document_type');
            const back = document.getElementById('document_back');
            const backLabel = document.getElementById('backLabel');
            const backName = document.getElementById('backName');
            const front = document.getElementById('document_front');
            const frontName = document.getElementById('frontName');

            const syncBack = function () {
                const isPassport = type.value === 'passport';
                back.required = !isPassport;
                backLabel.textContent = isPassport ? 'Back side of document (optional)' : 'Back side of document';
                backName.textContent = isPassport
                    ? 'Not required for passports'
                    : 'Upload the reverse side of your ID';
            };

            const bindFileLabel = function (input, target, fallback) {
                input.addEventListener('change', function () {
                    target.textContent = input.files && input.files[0] ? input.files[0].name : fallback;
                });
            };

            type.addEventListener('change', syncBack);
            bindFileLabel(front, frontName, 'JPG, PNG, or PDF up to 5 MB');
            bindFileLabel(back, backName, type.value === 'passport' ? 'Not required for passports' : 'Upload the reverse side of your ID');

            syncBack();
        });
    </script>
@endpush
