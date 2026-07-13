@php
    try { $__cfg = app(\App\Services\CompanySettings::class)->get(); } catch (\Throwable $e) { $__cfg = null; }
    $brandName = $__cfg->name ?? 'NEW CRYPTO';
    $brandLogo = $__cfg->logo ?? null;
    $loggedIn = session()->has('s_user');
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $brandName }} — Premium digital asset platform</title>
    <meta name="description" content="Manage and transfer crypto with bank-grade security, real-time insight and instant global access.">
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
<body class="min-h-screen antialiased">

    {{-- Nav --}}
    <header class="sticky top-0 z-40 border-b border-line bg-bg-elev/70 backdrop-blur-xl">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="/" class="flex items-center gap-2.5">
                @if($brandLogo)
                    <img src="{{ asset($brandLogo) }}" alt="{{ $brandName }}" class="h-8 w-auto max-w-[150px] object-contain">
                @else
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-gradient shadow-glow"><span class="font-display font-extrabold text-white">{{ strtoupper(substr($brandName,0,1)) }}</span></span>
                    <span class="font-display text-lg font-extrabold">{{ $brandName }}</span>
                @endif
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-muted md:flex">
                <a href="#features" class="hover:text-content transition-colors">Features</a>
                <a href="#how" class="hover:text-content transition-colors">How it works</a>
            </nav>
            <div class="flex items-center gap-2">
                <button type="button" data-theme-toggle aria-pressed="true" class="grid h-9 w-9 place-items-center rounded-xl border border-line bg-surface text-muted hover:text-content transition-colors" aria-label="Toggle theme">
                    <x-icon name="sun" class="h-[18px] w-[18px] hidden dark:block" />
                    <x-icon name="moon" class="h-[18px] w-[18px] block dark:hidden" />
                </button>
                @if($loggedIn)
                    <a href="/dashboard" class="btn-gradient px-5">Dashboard</a>
                @else
                    <a href="/login" class="btn-ghost hidden sm:inline-flex">Log in</a>
                    <a href="/signup" class="btn-gradient px-5">Get started</a>
                @endif
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-32 -left-24 h-[28rem] w-[28rem] rounded-full bg-primary/25 blur-[120px]"></div>
            <div class="absolute -top-20 right-0 h-96 w-96 rounded-full bg-accent/20 blur-[120px]"></div>
        </div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:py-24">
            <div class="animate-fade-up">
                <span class="eyebrow mb-4">Premium crypto platform · 2026</span>
                <h1 class="text-4xl font-extrabold leading-[1.05] sm:text-5xl lg:text-6xl">
                    Manage crypto with <span class="text-gradient">total confidence</span>.
                </h1>
                <p class="mt-5 max-w-lg text-lg text-muted">Buy, store, send and grow your digital assets — with bank-grade security, real-time insight and instant global transfers, all in one elegant dashboard.</p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="/signup" class="btn-gradient px-7 py-3 text-[15px]">Open your account</a>
                    <a href="/login" class="btn-outline px-7 py-3 text-[15px]">Log in</a>
                </div>
                <div class="mt-10 grid max-w-md grid-cols-3 gap-6">
                    @foreach ([['110+','Countries'],['24/7','Support'],['0%','Transfer fees']] as $s)
                        <div>
                            <p class="tnum text-2xl font-display font-extrabold">{{ $s[0] }}</p>
                            <p class="text-xs text-muted mt-1">{{ $s[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Visual: floating dashboard/asset cards --}}
            <div class="relative animate-fade-up" style="animation-delay:.1s">
                <div class="glass rounded-3xl p-6 shadow-glow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-muted">Total balance</p>
                            <p class="tnum text-3xl font-display font-extrabold mt-1">$128,450.20</p>
                        </div>
                        <span class="badge-positive">▲ 4.6%</span>
                    </div>
                    <div class="mt-5 h-24 rounded-2xl bg-brand-gradient/10 relative overflow-hidden">
                        <svg viewBox="0 0 300 90" preserveAspectRatio="none" class="h-full w-full">
                            <defs><linearGradient id="area" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="var(--c-primary)" stop-opacity="0.35"/><stop offset="1" stop-color="var(--c-primary)" stop-opacity="0"/></linearGradient></defs>
                            <path d="M0,70 C40,60 60,30 100,40 C140,50 160,20 200,25 C240,30 270,15 300,20 L300,90 L0,90 Z" fill="url(#area)"/>
                            <path d="M0,70 C40,60 60,30 100,40 C140,50 160,20 200,25 C240,30 270,15 300,20" fill="none" stroke="var(--c-primary)" stroke-width="2.5"/>
                        </svg>
                    </div>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        @foreach ([['₿','Bitcoin','+2.4%'],['Ξ','Ethereum','+1.9%']] as $a)
                            <div class="rounded-xl border border-line bg-surface-solid p-3 flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-lg bg-primary-soft text-primary font-bold">{{ $a[0] }}</span>
                                <div class="min-w-0"><p class="text-sm font-semibold truncate">{{ $a[1] }}</p><p class="text-xs text-positive">{{ $a[2] }}</p></div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="absolute -bottom-5 -left-5 hidden rounded-2xl border border-line bg-bg-elev p-4 shadow-card sm:block">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-positive/15 text-positive"><x-icon name="shield" class="h-5 w-5"/></span>
                        <div><p class="text-xs font-semibold">Verified & secure</p><p class="text-[11px] text-muted">Cold-storage custody</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-24">
        <div class="max-w-2xl">
            <span class="eyebrow mb-3">Why {{ $brandName }}</span>
            <h2 class="text-3xl font-extrabold sm:text-4xl">Everything you need to take control of your financial future.</h2>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['shield','Bank-grade security','Cold-storage custody, encryption and 2FA on every sensitive action.'],
                ['chart','Real-time insight','Track balances, allocation and performance the moment markets move.'],
                ['transfer','Instant transfers','Move funds to anyone, anywhere, in seconds — with zero fees.'],
                ['wallet','Unified wallet','Manage supported digital assets and account activity from one secure place.'],
            ] as $f)
                <div class="card p-6 hover:-translate-y-1 transition-transform duration-300">
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-primary-soft text-primary"><x-icon name="{{ $f[0] }}" class="h-6 w-6"/></span>
                    <h3 class="mt-4 font-bold">{{ $f[1] }}</h3>
                    <p class="mt-2 text-sm text-muted leading-relaxed">{{ $f[2] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- How it works --}}
    <section id="how" class="border-y border-line bg-bg-elev/50">
        <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-24">
            <div class="max-w-2xl">
                <span class="eyebrow mb-3">Get started in minutes</span>
                <h2 class="text-3xl font-extrabold sm:text-4xl">Three simple steps to get started.</h2>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['01','Create your account','Sign up in under a minute with just your email.'],
                    ['02','Verify your identity','Complete a quick, secure KYC to activate your account.'],
                    ['03','Fund & transfer','Deposit crypto or fiat and transfer funds securely.'],
                ] as $step)
                    <div class="card p-6 relative overflow-hidden">
                        <span class="font-display text-5xl font-extrabold text-primary/15">{{ $step[0] }}</span>
                        <h3 class="mt-2 font-bold">{{ $step[1] }}</h3>
                        <p class="mt-2 text-sm text-muted leading-relaxed">{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section id="get-started" class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:py-24">
        <div class="relative overflow-hidden rounded-3xl bg-brand-gradient p-10 text-center shadow-glow-lg sm:p-16">
            <div class="absolute -top-16 -right-16 h-56 w-56 rounded-full bg-white/15 blur-3xl"></div>
            <div class="absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-white/10 blur-3xl"></div>
            <h2 class="relative text-3xl font-extrabold text-white sm:text-4xl">Ready to manage your digital assets?</h2>
            <p class="relative mx-auto mt-3 max-w-xl text-white/85">Join a premium platform built for secure balances, deposits and global transfers.</p>
            <div class="relative mt-8 flex flex-wrap justify-center gap-3">
                <a href="/signup" class="btn bg-white text-primary hover:bg-white/90 px-7 py-3 text-[15px]">Open your account</a>
                <a href="/login" class="btn bg-white/15 text-white hover:bg-white/25 px-7 py-3 text-[15px]">Log in</a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-line">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-5 py-8 sm:flex-row sm:px-8">
            <div class="flex items-center gap-2.5">
                @if($brandLogo)
                    <img src="{{ asset($brandLogo) }}" alt="{{ $brandName }}" class="h-7 w-auto max-w-[130px] object-contain">
                @else
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-gradient"><span class="font-display text-sm font-extrabold text-white">{{ strtoupper(substr($brandName,0,1)) }}</span></span>
                    <span class="font-display font-extrabold">{{ $brandName }}</span>
                @endif
            </div>
            <div class="flex items-center gap-6 text-sm text-muted">
                <a href="/login" class="hover:text-content transition-colors">Log in</a>
                <a href="/signup" class="hover:text-content transition-colors">Sign up</a>
                <a href="/contact_us" class="hover:text-content transition-colors">Support</a>
            </div>
            <p class="text-xs text-faint">© {{ date('Y') }} {{ $brandName }}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
