<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up - Profit Mass Trade Pro</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased">
    @php
        $countries = collect([
            'United States|+1|us',
            'United Kingdom|+44|gb',
            'Canada|+1|ca',
            'Australia|+61|au',
            'Nigeria|+234|ng',
            'South Africa|+27|za',
            'Kenya|+254|ke',
            'Ghana|+233|gh',
            'India|+91|in',
            'China|+86|cn',
            'Japan|+81|jp',
            'South Korea|+82|kr',
            'Singapore|+65|sg',
            'Hong Kong|+852|hk',
            'United Arab Emirates|+971|ae',
            'Saudi Arabia|+966|sa',
            'Qatar|+974|qa',
            'Germany|+49|de',
            'France|+33|fr',
            'Spain|+34|es',
            'Italy|+39|it',
            'Netherlands|+31|nl',
            'Belgium|+32|be',
            'Switzerland|+41|ch',
            'Sweden|+46|se',
            'Norway|+47|no',
            'Denmark|+45|dk',
            'Finland|+358|fi',
            'Ireland|+353|ie',
            'Portugal|+351|pt',
            'Poland|+48|pl',
            'Austria|+43|at',
            'Greece|+30|gr',
            'Turkey|+90|tr',
            'Russia|+7|ru',
            'Ukraine|+380|ua',
            'Brazil|+55|br',
            'Mexico|+52|mx',
            'Argentina|+54|ar',
            'Chile|+56|cl',
            'Colombia|+57|co',
            'Peru|+51|pe',
            'New Zealand|+64|nz',
            'Indonesia|+62|id',
            'Malaysia|+60|my',
            'Philippines|+63|ph',
            'Thailand|+66|th',
            'Vietnam|+84|vn',
            'Pakistan|+92|pk',
            'Bangladesh|+880|bd',
            'Sri Lanka|+94|lk',
            'Egypt|+20|eg',
            'Morocco|+212|ma',
            'Israel|+972|il',
            'Lebanon|+961|lb',
            'Jordan|+962|jo',
            'Iraq|+964|iq',
            'Kazakhstan|+7|kz',
            'Czech Republic|+420|cz',
            'Hungary|+36|hu',
            'Romania|+40|ro',
            'Bulgaria|+359|bg',
            'Croatia|+385|hr',
            'Serbia|+381|rs',
            'Slovakia|+421|sk',
            'Slovenia|+386|si',
            'Estonia|+372|ee',
            'Latvia|+371|lv',
            'Lithuania|+370|lt',
            'Luxembourg|+352|lu',
            'Iceland|+354|is',
            'Malta|+356|mt',
            'Cyprus|+357|cy',
        ])->map(function ($country) {
            [$name, $code, $iso] = explode('|', $country);

            return compact('name', 'code', 'iso');
        })->sortBy('name')->values();

        $selectedCountry = old('country', 'United States');
        $selectedCountryData = $countries->firstWhere('name', $selectedCountry) ?? $countries->firstWhere('iso', 'us');
        $selectedFlagIso = $selectedCountryData['iso'];
        $selectedDialCode = old('phone_code', $selectedCountryData['code']);
    @endphp
    <div class="min-h-screen bg-white">
        <div class="grid lg:grid-cols-2 min-h-screen">
            <div class="flex items-center justify-center py-10 px-4 sm:px-6 lg:px-12">
                <div class="max-w-md w-full">
                    <div class="mb-6">
                        <a href="/" class="flex items-center gap-1 mb-6">
                            <img src="/images/logoipsum-custom-logo.svg" alt="Profit Mass Trade Pro" class="h-10 w-auto">
                            <span class="text-xl font-semibold text-gray-900">Profit Mass Trade Pro</span>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Create your account</h1>
                        <p class="text-gray-600">Get started with Profit Mass Trade Pro today</p>
                    </div>
                    @if ($errors->any())
                        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form class="space-y-3" action="{{ route('signup.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-900 mb-1.5">First Name</label>
                                <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-900 mb-1.5">Last Name</label>
                                <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-900 mb-1.5">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                        </div>
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-900 mb-1.5">Country</label>
                            <div class="relative" data-country-dropdown>
                                <input type="hidden" name="country" value="{{ $selectedCountry }}">
                                <button type="button" data-country-toggle class="flex w-full items-center gap-3 rounded-lg border border-gray-300 bg-white px-4 py-2 text-left focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors" aria-haspopup="listbox" aria-expanded="false">
                                    <img data-country-flag src="https://flagcdn.com/w20/{{ $selectedFlagIso }}.png" alt="" class="h-3.5 w-5 flex-shrink-0 rounded-sm object-cover">
                                    <span data-country-label class="flex-1 truncate text-sm text-gray-900">{{ $selectedCountry }}</span>
                                    <svg class="h-4 w-4 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                                <div data-country-menu class="absolute left-0 top-full z-30 mt-1 hidden max-h-72 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white py-1 shadow-xl">
                                    @foreach ($countries as $country)
                                        <button type="button" data-country-option data-name="{{ $country['name'] }}" data-iso="{{ $country['iso'] }}" data-flag="https://flagcdn.com/w20/{{ $country['iso'] }}.png" class="flex w-full items-center gap-3 px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50">
                                            <img src="https://flagcdn.com/w20/{{ $country['iso'] }}.png" alt="" class="h-3.5 w-5 flex-shrink-0 rounded-sm object-cover" loading="lazy">
                                            <span class="flex-1 truncate">{{ $country['name'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-900 mb-1.5">Phone Number</label>
                            <div class="flex">
                                <div class="relative flex-shrink-0" data-code-dropdown>
                                    <input type="hidden" name="phone_code" value="{{ $selectedDialCode }}">
                                    <button type="button" data-code-toggle class="flex w-[112px] items-center gap-2 rounded-l-lg border border-r-0 border-gray-300 bg-white px-3 py-2 text-left focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors" aria-haspopup="listbox" aria-expanded="false">
                                        <img data-code-flag src="https://flagcdn.com/w20/{{ $selectedFlagIso }}.png" alt="" class="h-3.5 w-5 flex-shrink-0 rounded-sm object-cover">
                                        <span data-code-label class="text-sm text-gray-900">{{ $selectedDialCode }}</span>
                                        <svg class="ml-auto h-4 w-4 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                    <div data-code-menu class="absolute left-0 top-full z-30 mt-1 hidden max-h-72 w-72 overflow-y-auto rounded-lg border border-gray-200 bg-white py-1 shadow-xl">
                                        <div class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Country code</div>
                                        @foreach ($countries as $country)
                                            <button type="button" data-code-option data-value="{{ $country['code'] }}" data-iso="{{ $country['iso'] }}" data-flag="https://flagcdn.com/w20/{{ $country['iso'] }}.png" data-label="{{ $country['code'] }}" class="flex w-full items-center gap-3 px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-50">
                                                <img src="https://flagcdn.com/w20/{{ $country['iso'] }}.png" alt="" class="h-3.5 w-5 flex-shrink-0 rounded-sm object-cover" loading="lazy">
                                                <span class="flex-1 truncate">{{ $country['name'] }}</span>
                                                <span class="text-gray-400">{{ $country['code'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-r-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                            </div>
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-900 mb-1.5">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" autocomplete="new-password" required class="w-full px-4 py-2 pr-14 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                                <button type="button" data-toggle-password="password" class="absolute inset-y-1 right-1 flex w-10 items-center justify-center rounded-md text-white transition hover:opacity-90" style="background-color: #256A46;" aria-label="Show password">
                                    <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg data-eye-off xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-900 mb-1.5">Confirm Password</label>
                            <div class="relative">
                                <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full px-4 py-2 pr-14 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#256A46]/20 focus:border-[#256A46] transition-colors">
                                <button type="button" data-toggle-password="password_confirmation" class="absolute inset-y-1 right-1 flex w-10 items-center justify-center rounded-md text-white transition hover:opacity-90" style="background-color: #256A46;" aria-label="Show password">
                                    <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg data-eye-off xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2 px-4 text-white font-medium rounded-lg transition-colors mt-4" style="background-color: #256A46;">
                            Create Account
                        </button>
                    </form>
                    <p class="mt-4 text-center text-sm text-gray-600">
                        Already have an account? <a href="/sign-in" class="font-medium hover:underline" style="color: #256A46;">Sign in</a>
                    </p>
                </div>
            </div>
            <div class="hidden lg:block relative overflow-hidden">
                <img src="{{ asset('images/crowdstreet-cta-bg.jpg') }}" alt="Profit Mass Trade Pro" class="h-full min-h-screen w-full object-cover">
                <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0, 0, 0, 0.1) 0%, rgba(0, 0, 0, 0.78) 100%);"></div>
                <div class="absolute top-8 right-8 flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 backdrop-blur-md">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#80EAD4] opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-[#80EAD4]"></span>
                    </span>
                    <span class="text-xs font-medium tracking-wide text-white">Markets live</span>
                </div>
                <div class="absolute inset-x-0 bottom-0 p-12 xl:p-16">
                    <div class="max-w-xl">
                        <p class="mb-4 text-xs font-medium uppercase tracking-[0.25em] text-white/60">Profit Mass Trade Pro Trading</p>
                        <h2 class="text-4xl xl:text-5xl font-semibold leading-[1.1] text-white">Markets move fast.<br>Stay ahead of them.</h2>
                        <p class="mt-5 max-w-md text-base leading-relaxed text-white/75">Trade shares, forex, indices, metals, and energies from a single platform built for decisive investors.</p>
                        <div class="mt-10 grid grid-cols-3 gap-6 border-t border-white/20 pt-8">
                            <div>
                                <p class="text-2xl font-semibold text-white">24/5</p>
                                <p class="mt-1 text-xs uppercase tracking-wider text-white/55">Global markets</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold text-white">500+</p>
                                <p class="mt-1 text-xs uppercase tracking-wider text-white/55">Instruments</p>
                            </div>
                            <div>
                                <p class="text-2xl font-semibold text-white">Live</p>
                                <p class="mt-1 text-xs uppercase tracking-wider text-white/55">Market data</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                const input = document.getElementById(button.dataset.togglePassword);
                const eyeOpen = button.querySelector('[data-eye-open]');
                const eyeOff = button.querySelector('[data-eye-off]');
                if (!input) return;

                button.addEventListener('click', function () {
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    eyeOpen.classList.toggle('hidden', show);
                    eyeOff.classList.toggle('hidden', !show);
                    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                });
            });

            const countryDropdown = document.querySelector('[data-country-dropdown]');
            const codeDropdown = document.querySelector('[data-code-dropdown]');

            const syncPhoneCode = function (iso) {
                if (!codeDropdown) return;

                const option = codeDropdown.querySelector('[data-code-option][data-iso="' + iso + '"]');

                if (option) option.click();
            };

            if (countryDropdown) {
                const toggle = countryDropdown.querySelector('[data-country-toggle]');
                const menu = countryDropdown.querySelector('[data-country-menu]');
                const input = countryDropdown.querySelector('input[name="country"]');
                const flag = countryDropdown.querySelector('[data-country-flag]');
                const label = countryDropdown.querySelector('[data-country-label]');
                const options = Array.from(countryDropdown.querySelectorAll('[data-country-option]'));

                const close = function () {
                    menu.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                };

                const open = function () {
                    menu.classList.remove('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                };

                toggle.addEventListener('click', function (event) {
                    event.stopPropagation();

                    if (menu.classList.contains('hidden')) {
                        open();
                    } else {
                        close();
                    }
                });

                options.forEach(function (option) {
                    option.addEventListener('click', function () {
                        input.value = option.dataset.name;
                        flag.src = option.dataset.flag;
                        label.textContent = option.dataset.name;
                        close();
                        syncPhoneCode(option.dataset.iso);
                    });
                });

                document.addEventListener('click', function (event) {
                    if (!countryDropdown.contains(event.target)) close();
                });

                countryDropdown.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        close();
                        toggle.focus();
                    }
                });
            }

            if (codeDropdown) {
                const toggle = codeDropdown.querySelector('[data-code-toggle]');
                const menu = codeDropdown.querySelector('[data-code-menu]');
                const input = codeDropdown.querySelector('input[name="phone_code"]');
                const flag = codeDropdown.querySelector('[data-code-flag]');
                const label = codeDropdown.querySelector('[data-code-label]');
                const options = Array.from(codeDropdown.querySelectorAll('[data-code-option]'));

                const close = function () {
                    menu.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                };

                const open = function () {
                    menu.classList.remove('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                };

                toggle.addEventListener('click', function (event) {
                    event.stopPropagation();

                    if (menu.classList.contains('hidden')) {
                        open();
                    } else {
                        close();
                    }
                });

                options.forEach(function (option) {
                    option.addEventListener('click', function () {
                        input.value = option.dataset.value;
                        flag.src = option.dataset.flag;
                        label.textContent = option.dataset.label;
                        close();
                    });
                });

                document.addEventListener('click', function (event) {
                    if (!codeDropdown.contains(event.target)) close();
                });

                codeDropdown.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        close();
                        toggle.focus();
                    }
                });
            }
        });
    </script>
</body>
</html>