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
    <title>@yield('title', 'Sign in') · {{ $brandName }}</title>
    @if($__cfg && $__cfg->favicon)
        <link rel="shortcut icon" type="image/png" href="{{ asset($__cfg->favicon) }}">
    @endif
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
    @stack('head')
</head>
<body class="min-h-screen">
    <div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_1fr]">

        {{-- Brand / marketing panel --}}
        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden p-12 bg-bg-elev">
            {{-- ambient gradient orbs --}}
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-24 -left-16 h-96 w-96 rounded-full bg-primary/30 blur-[100px]"></div>
                <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-accent/20 blur-[110px]"></div>
                <div class="absolute inset-0 bg-brand-radial opacity-60"></div>
            </div>

            <div class="relative flex items-center gap-3">
                @if($brandLogo)
                    <img src="{{ asset($brandLogo) }}" alt="{{ $brandName }}" class="h-9 w-auto max-w-[170px] object-contain">
                @else
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-gradient shadow-glow">
                        <span class="font-display text-lg font-extrabold text-white">{{ strtoupper(substr($brandName,0,1)) }}</span>
                    </span>
                    <span class="font-display text-xl font-extrabold">{{ $brandName }}</span>
                @endif
            </div>

            <div class="relative max-w-md">
                <span class="eyebrow mb-4">Trusted crypto platform</span>
                <h2 class="text-4xl leading-[1.1] font-extrabold">
                    Manage your wealth with <span class="text-gradient">confidence</span>.
                </h2>
                <p class="text-muted mt-4">Bank-grade security, real-time portfolio insight, and instant global transfers — all in one premium dashboard.</p>

                <ul class="mt-8 space-y-4">
                    @foreach ([
                        ['shield','Bank-grade security','Cold-storage custody & 2FA on every action.'],
                        ['chart','Real-time insight','Track balances and performance as it moves.'],
                        ['transfer','Instant transfers','Move funds worldwide in seconds, not days.'],
                    ] as $f)
                    <li class="flex items-start gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary">
                            <x-icon name="{{ $f[0] }}" class="h-5 w-5" />
                        </span>
                        <span>
                            <span class="block text-sm font-semibold">{{ $f[1] }}</span>
                            <span class="block text-xs text-muted mt-0.5">{{ $f[2] }}</span>
                        </span>
                    </li>
                    @endforeach
                </ul>
            </div>

            <p class="relative text-xs text-faint">© {{ date('Y') }} {{ $brandName }}. All rights reserved.</p>
        </aside>

        {{-- Form panel --}}
        <main class="relative flex min-h-screen flex-col items-center justify-center px-5 py-10 sm:px-8">
            {{-- theme toggle --}}
            <button type="button" data-theme-toggle aria-pressed="true"
                    class="absolute right-5 top-5 grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted hover:text-content transition-colors"
                    aria-label="Toggle theme">
                <x-icon name="sun" class="h-[18px] w-[18px] hidden dark:block" />
                <x-icon name="moon" class="h-[18px] w-[18px] block dark:hidden" />
            </button>

            {{-- mobile brand --}}
            <div class="mb-8 flex items-center gap-2.5 lg:hidden">
                @if($brandLogo)
                    <img src="{{ asset($brandLogo) }}" alt="{{ $brandName }}" class="h-8 w-auto max-w-[150px] object-contain">
                @else
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-gradient shadow-glow">
                        <span class="font-display text-base font-extrabold text-white">{{ strtoupper(substr($brandName,0,1)) }}</span>
                    </span>
                    <span class="font-display text-lg font-extrabold">{{ $brandName }}</span>
                @endif
            </div>

            <div class="w-full @yield('form-width', 'max-w-md') animate-fade-up">
                @yield('content')
            </div>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
