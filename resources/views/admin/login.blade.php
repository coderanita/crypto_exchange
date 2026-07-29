@php
    try { $__cfg = app(\App\Services\CompanySettings::class)->get(); } catch (\Throwable $e) { $__cfg = null; }
    $brandName = $__cfg->name ?? 'NEW CRYPTO';
    $brandLogo = $__cfg->logo ?? null;
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Portal · {{ $brandName }}</title>
    @if($__cfg && $__cfg->favicon)<link rel="shortcut icon" type="image/png" href="{{ asset($__cfg->favicon) }}">@endif
    <script>
        (function () {
            try {
                var t = localStorage.getItem('ncs-theme');
                if (t !== 'light' && t !== 'dark') t = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
                var r = document.documentElement; r.classList.remove('light','dark'); r.classList.add(t); r.style.colorScheme = t;
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="relative min-h-screen grid place-items-center px-5 py-10 overflow-hidden">
        {{-- ambient orbs --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 -left-16 h-96 w-96 rounded-full bg-primary/25 blur-[110px]"></div>
            <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-accent/20 blur-[120px]"></div>
        </div>

        {{-- theme toggle --}}
        <button type="button" data-theme-toggle aria-pressed="true"
                class="absolute right-5 top-5 grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted hover:text-content transition-colors" aria-label="Toggle theme">
            <x-icon name="sun" class="h-[18px] w-[18px] hidden dark:block" />
            <x-icon name="moon" class="h-[18px] w-[18px] block dark:hidden" />
        </button>

        <div class="relative w-full max-w-md animate-fade-up">
            {{-- Brand --}}
            <div class="flex flex-col items-center text-center mb-8">
                @if($brandLogo)
                    <img src="{{ asset($brandLogo) }}" alt="{{ $brandName }}" class="h-10 w-auto max-w-[180px] object-contain mb-4">
                @else
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-gradient shadow-glow mb-4">
                        <span class="font-display text-xl font-extrabold text-white">{{ strtoupper(substr($brandName,0,1)) }}</span>
                    </span>
                @endif
                <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-primary-soft px-3 py-1 text-xs font-semibold text-primary">
                    <x-icon name="shield" class="h-3.5 w-3.5" /> Admin Portal
                </span>
            </div>

            <div class="card p-6 sm:p-8">
                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-extrabold">Sign in to admin</h1>
                    <p class="text-muted mt-1.5 text-sm">Authorized personnel only</p>
                </div>

                @if (session('error'))
                    <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
                        <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
                        <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ url('/admin_login') }}" method="post" class="space-y-5" novalidate>
                    @csrf
                    <div>
                        <label for="email" class="field-label">Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/></svg>
                            </span>
                            <input type="text" name="email" id="email" value="{{ old('email') }}" required autocomplete="username"
                                   placeholder="admin@example.com" class="input pl-11">
                        </div>
                    </div>
                    <div>
                        <label for="password" class="field-label">Password</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint"><x-icon name="lock" class="h-[18px] w-[18px]"/></span>
                            <input type="password" name="password" id="password" required autocomplete="current-password"
                                   placeholder="Enter your password" class="input pl-11 pr-11">
                            <button type="button" id="toggle-pw" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-faint hover:text-content" aria-label="Show password">
                                <svg id="eye-open" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg id="eye-closed" class="hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Sign in</button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-faint">© {{ date('Y') }} {{ $brandName }} · Admin access is monitored and logged.</p>
        </div>
    </div>

    <script>
        (function () {
            var pw = document.getElementById('password'), t = document.getElementById('toggle-pw');
            t && t.addEventListener('click', function () {
                var show = pw.type === 'password'; pw.type = show ? 'text' : 'password';
                document.getElementById('eye-open').classList.toggle('hidden', show);
                document.getElementById('eye-closed').classList.toggle('hidden', !show);
            });
        })();
    </script>
</body>
</html>
