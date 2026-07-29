@php
    try { $__cfg = app(\App\Services\CompanySettings::class)->get(); } catch (\Throwable $e) { $__cfg = null; }
    $brandName = $__cfg->name ?? 'VaultisPay';
    $brandLogo = $__cfg->logo ?? null;
    $loggedIn = session()->has('s_user');
@endphp
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VaultisPay — Institutional-Grade Digital Asset Exchange</title>
    <meta name="description" content="Experience sub-millisecond crypto execution, institutional cold-storage custody, and zero-fee instant transfers on VaultisPay — the world's most reliable exchange platform.">
    @if($__cfg && $__cfg->favicon)<link rel="shortcut icon" type="image/png" href="{{ asset($__cfg->favicon) }}">@endif
    <script>
        (function () {
            try {
                var t = localStorage.getItem('ncs-theme');
                if (t !== 'light' && t !== 'dark') t = 'light';
                var r = document.documentElement; r.classList.remove('light','dark'); r.classList.add(t); r.style.colorScheme = t;
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased relative font-sans text-content selection:bg-primary selection:text-white overflow-x-hidden">

    {{-- Ambient Grid Background & Particles --}}
    <div class="fixed inset-0 grid-bg z-0 pointer-events-none opacity-40"></div>
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" id="particles">
        <div class="particle w-1.5 h-1.5 top-[15%] left-[12%]" style="animation: drift 14s infinite 0s;"></div>
        <div class="particle w-2 h-2 top-[65%] left-[82%]" style="animation: drift 18s infinite 2s;"></div>
        <div class="particle w-1 h-1 top-[80%] left-[25%]" style="animation: drift 12s infinite 5s;"></div>
        <div class="particle w-1.5 h-1.5 top-[35%] left-[65%]" style="animation: drift 20s infinite 1s;"></div>
        <div class="particle w-2 h-2 top-[10%] left-[88%]" style="animation: drift 22s infinite 7s; opacity: 0.3;"></div>
    </div>

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-50 border-b border-line bg-bg-elev/85 backdrop-blur-xl transition-colors duration-200">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="/" class="flex items-center gap-2.5 min-w-0">
                @if($brandLogo)
                    <div class="brand-logo-card flex items-center justify-center transition-all">
                        <img src="{{ asset($brandLogo) }}?v={{ filemtime(public_path($brandLogo)) }}" alt="VaultisPay" class="h-12 max-h-12 w-auto max-w-[240px] object-contain">
                    </div>
                @else
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-gradient shadow-glow"><span class="font-display font-extrabold text-white">V</span></span>
                    <span class="font-display text-lg font-extrabold text-content">VaultisPay</span>
                @endif
            </a>

            <div class="flex items-center gap-3">
                {{-- Theme Switcher --}}
                <button type="button" data-theme-toggle aria-pressed="true" class="grid h-9 w-9 place-items-center rounded-xl border border-line bg-surface text-muted hover:text-content transition-colors" aria-label="Toggle theme">
                    <x-icon name="sun" class="h-[18px] w-[18px] hidden dark:block text-warning" />
                    <x-icon name="moon" class="h-[18px] w-[18px] block dark:hidden text-primary" />
                </button>

                @if($loggedIn)
                    <a href="/dashboard" class="btn-gradient px-5 py-2 text-xs uppercase tracking-wider font-bold">Dashboard</a>
                @else
                    <a href="/login" class="btn-ghost hidden sm:inline-flex text-xs uppercase tracking-wider font-semibold">Log in</a>
                    <a href="/signup" class="btn-gradient px-6 py-2.5 text-xs uppercase tracking-widest font-bold shadow-glow hover:shadow-glow-lg">Get Started</a>
                @endif
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="relative z-10 space-y-24 sm:space-y-32 pb-24">

        {{-- Hero Section --}}
        <section class="relative pt-16 sm:pt-24 pb-20 px-5 sm:px-8 max-w-7xl mx-auto overflow-hidden">
            {{-- Ambient Glowing Radial Light Orbs --}}
            <div class="glow-ambient -top-40 -left-40 opacity-90 scale-125"></div>
            <div class="glow-ambient top-1/2 -right-60 opacity-60 scale-110"></div>
            <div class="absolute top-1/4 left-1/3 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[140px] pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center min-h-[600px]">
                {{-- Hero Left: Headlines & CTA --}}
                <div class="lg:col-span-7 flex flex-col gap-6 z-10">
                    <div class="inline-flex items-center gap-2.5 text-primary font-mono text-xs uppercase tracking-widest bg-primary-soft/80 border border-primary/30 w-fit px-4 py-2 rounded-full backdrop-blur-xl shadow-glow">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                        </span>
                        VAULTISPAY INSTITUTIONAL CRYPTO EXCHANGE
                    </div>

                    <h1 class="font-display text-4xl sm:text-6xl lg:text-7xl font-extrabold leading-[1.05] tracking-tight drop-shadow-md">
                        Trade & Manage Crypto <br/>
                        <span class="text-gradient">with VaultisPay.</span>
                    </h1>

                    <p class="text-muted text-base sm:text-lg max-w-xl leading-relaxed opacity-90">
                        Experience sub-millisecond trade execution, cold-storage multi-sig custody, and zero-fee instant transfers on <strong class="text-content">VaultisPay</strong> — the world’s most reliable digital asset exchange platform.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 mt-2">
                        <a href="/signup" class="btn-gradient px-8 py-4 text-sm uppercase tracking-widest font-extrabold rounded-2xl shadow-glow hover:shadow-glow-lg">
                            <span>Get Started on VaultisPay</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="/login" class="inline-flex items-center gap-2 text-content border border-line bg-surface/80 hover:bg-surface hover:border-primary/50 backdrop-blur-xl px-7 py-4 text-sm uppercase tracking-wider font-bold rounded-2xl transition-all">
                            Log In to VaultisPay
                        </a>
                    </div>

                    {{-- Social Proof & Stats Banner --}}
                    <div class="flex flex-wrap items-center gap-6 mt-6 pt-8 border-t border-line/80">
                        <div class="flex items-center glass-panel px-5 py-3.5 rounded-2xl border border-primary/20 shadow-card">
                            <div class="flex -space-x-3">
                                <span class="grid h-10 w-10 place-items-center rounded-full border-2 border-surface-solid bg-primary text-white text-xs font-bold shadow-md">US</span>
                                <span class="grid h-10 w-10 place-items-center rounded-full border-2 border-surface-solid bg-positive text-white text-xs font-bold shadow-md">EU</span>
                                <span class="grid h-10 w-10 place-items-center rounded-full border-2 border-surface-solid bg-accent text-white text-xs font-bold shadow-md">ASIA</span>
                            </div>
                            <div class="ml-4">
                                <p class="tnum font-display text-xl font-extrabold leading-none text-content">168K +</p>
                                <p class="text-[10px] text-muted uppercase tracking-widest font-semibold mt-1">Active VaultisPay Traders</p>
                            </div>
                        </div>

                        <div class="hidden sm:flex items-center gap-6 text-xs text-muted">
                            <div>
                                <p class="tnum text-xl font-extrabold text-content font-display">$4.2B+</p>
                                <p class="text-[11px] text-faint">24h Trade Volume</p>
                            </div>
                            <div class="h-9 w-px bg-line"></div>
                            <div>
                                <p class="tnum text-xl font-extrabold text-positive font-display">0.00ms</p>
                                <p class="text-[11px] text-faint">Avg Order Latency</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hero Right: 3D Floating Mockup Composition --}}
                <div class="lg:col-span-5 relative h-full min-h-[540px] flex items-center justify-center z-10 mt-8 lg:mt-0">
                    {{-- Orbital Background Trails & Glowing Nodes --}}
                    <div class="absolute inset-0 pointer-events-none z-0">
                        <svg class="w-full h-full drop-shadow-[0_0_12px_var(--c-primary-glow)]" viewBox="0 0 500 500" preserveAspectRatio="xMidYMid slice">
                            <path class="opacity-30" d="M 50 300 Q 250 450 450 200" fill="none" stroke="var(--c-primary)" stroke-width="2" stroke-dasharray="4 6"></path>
                            <path class="opacity-20" d="M 100 150 Q 300 50 400 350" fill="none" stroke="var(--c-accent)" stroke-width="1.5"></path>
                            <circle class="animate-pulse" cx="150" cy="230" r="5" fill="var(--c-primary)"></circle>
                            <circle cx="350" cy="380" r="4" fill="var(--c-accent)"></circle>
                        </svg>
                    </div>

                    {{-- Device Mockup 1: Primary Wallet Card --}}
                    <div class="relative z-20 animate-float w-[300px] sm:w-[330px] bg-surface-solid/95 backdrop-blur-2xl rounded-[36px] border border-line shadow-card overflow-hidden rotate-[-4deg] ring-1 ring-white/15">
                        <div class="p-6 space-y-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-positive/15 text-positive font-bold text-lg shadow-sm">₮</span>
                                    <div>
                                        <p class="text-xs font-extrabold text-content">VaultisPay Portfolio</p>
                                        <p class="text-[10px] text-positive font-semibold flex items-center gap-1">
                                            <span class="h-1.5 w-1.5 rounded-full bg-positive animate-pulse"></span> Live Engine
                                        </p>
                                    </div>
                                </div>
                                <span class="badge-positive text-[11px] font-bold">▲ +4.8%</span>
                            </div>

                            <div>
                                <p class="text-[11px] text-muted uppercase tracking-wider font-semibold">Total Portfolio Balance</p>
                                <p class="tnum text-3xl font-display font-extrabold text-content mt-1">$128,450.20 <span class="text-sm font-semibold opacity-75">USDT</span></p>
                            </div>

                            {{-- Realtime Chart Sparkline --}}
                            <div class="h-24 relative w-full rounded-2xl bg-primary-soft p-2 overflow-hidden border border-line">
                                <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 40">
                                    <defs>
                                        <linearGradient id="heroGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="var(--c-primary)" stop-opacity="0.5"/>
                                            <stop offset="100%" stop-color="var(--c-primary)" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M0,32 Q15,20 30,26 T60,10 T80,16 T100,4" fill="none" stroke="var(--c-primary)" stroke-width="2.5"></path>
                                    <path d="M0,32 Q15,20 30,26 T60,10 T80,16 T100,4 L100,40 L0,40 Z" fill="url(#heroGrad)"></path>
                                </svg>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5 pt-1">
                                <a href="/signup" class="btn-gradient py-2.5 text-xs font-bold text-center justify-center rounded-xl shadow-glow">
                                    Deposit
                                </a>
                                <a href="/login" class="btn-outline py-2.5 text-xs font-bold text-center justify-center rounded-xl">
                                    Transfer
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Device Mockup 2: Secondary Floating Stack --}}
                    <div class="absolute bottom-2 -right-4 sm:right-0 z-30 animate-float-delayed w-[240px] bg-brand-gradient text-white rounded-[28px] p-5 shadow-glow-lg rotate-[8deg] border border-white/30">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[10px] font-mono uppercase tracking-widest text-white/90">VAULTISPAY SECURITY</span>
                            <x-icon name="shield" class="h-4 w-4 text-white" />
                        </div>
                        <p class="font-display text-lg font-extrabold leading-tight">100% Insured Cold Storage</p>
                        <p class="text-[11px] text-white/85 mt-1.5 leading-relaxed">Multi-signature vault architecture backed by VaultisPay Shield technology.</p>
                        <div class="mt-4 pt-3 border-t border-white/25 flex items-center justify-between text-xs font-semibold">
                            <span>Status: Operational</span>
                            <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399]"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Live Market Pulse Section --}}
        <section class="px-5 sm:px-8 max-w-7xl mx-auto relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="eyebrow mb-2">VaultisPay Markets</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold">Live Market <span class="text-gradient">Pulse</span></h2>
                </div>
                <p class="text-muted text-sm max-w-md">Sub-second orderbook updates across major crypto pairs on VaultisPay with zero spread latency.</p>
            </div>

            <div class="card overflow-hidden shadow-card">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-line bg-bg-elev/60 text-xs font-semibold uppercase tracking-wider text-muted">
                                <th class="py-4 px-6">Asset</th>
                                <th class="py-4 px-6">Price (USD)</th>
                                <th class="py-4 px-6">24h Change</th>
                                <th class="py-4 px-6 hidden sm:table-cell">24h Volume</th>
                                <th class="py-4 px-6 text-right">Trend</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line tnum font-medium text-sm">
                            {{-- Bitcoin --}}
                            <tr class="hover:bg-primary-soft/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-500/15 text-amber-500 font-bold text-base">₿</span>
                                        <div>
                                            <p class="font-bold text-content">Bitcoin</p>
                                            <p class="text-xs text-muted">BTC</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-bold text-content">$64,230.50</td>
                                <td class="py-4 px-6 text-positive font-bold"><span class="badge-positive">▲ +2.45%</span></td>
                                <td class="py-4 px-6 text-muted hidden sm:table-cell">$1.2B</td>
                                <td class="py-4 px-6 w-32 text-right">
                                    <svg class="h-7 w-28 inline-block" viewBox="0 0 100 25" preserveAspectRatio="none">
                                        <path d="M0,20 Q20,10 40,18 T70,5 T100,10" fill="none" stroke="#22c55e" stroke-width="2"/>
                                    </svg>
                                </td>
                            </tr>

                            {{-- Ethereum --}}
                            <tr class="hover:bg-primary-soft/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-500/15 text-indigo-500 font-bold text-base">Ξ</span>
                                        <div>
                                            <p class="font-bold text-content">Ethereum</p>
                                            <p class="text-xs text-muted">ETH</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-bold text-content">$3,450.80</td>
                                <td class="py-4 px-6 text-positive font-bold"><span class="badge-positive">▲ +1.92%</span></td>
                                <td class="py-4 px-6 text-muted hidden sm:table-cell">$680M</td>
                                <td class="py-4 px-6 w-32 text-right">
                                    <svg class="h-7 w-28 inline-block" viewBox="0 0 100 25" preserveAspectRatio="none">
                                        <path d="M0,18 Q20,22 40,10 T70,8 T100,4" fill="none" stroke="#22c55e" stroke-width="2"/>
                                    </svg>
                                </td>
                            </tr>

                            {{-- Tether --}}
                            <tr class="hover:bg-primary-soft/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-500/15 text-emerald-500 font-bold text-base">₮</span>
                                        <div>
                                            <p class="font-bold text-content">Tether USD</p>
                                            <p class="text-xs text-muted">USDT</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-bold text-content">$1.00</td>
                                <td class="py-4 px-6 text-muted font-bold"><span class="badge-muted">0.00%</span></td>
                                <td class="py-4 px-6 text-muted hidden sm:table-cell">$2.4B</td>
                                <td class="py-4 px-6 w-32 text-right">
                                    <svg class="h-7 w-28 inline-block" viewBox="0 0 100 25" preserveAspectRatio="none">
                                        <path d="M0,12 L100,12" fill="none" stroke="#9aa0b4" stroke-width="2"/>
                                    </svg>
                                </td>
                            </tr>

                            {{-- Solana --}}
                            <tr class="hover:bg-primary-soft/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-cyan-500/15 text-cyan-500 font-bold text-xs">SOL</span>
                                        <div>
                                            <p class="font-bold text-content">Solana</p>
                                            <p class="text-xs text-muted">SOL</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 font-bold text-content">$145.20</td>
                                <td class="py-4 px-6 text-negative font-bold"><span class="badge-negative">▼ -0.85%</span></td>
                                <td class="py-4 px-6 text-muted hidden sm:table-cell">$420M</td>
                                <td class="py-4 px-6 w-32 text-right">
                                    <svg class="h-7 w-28 inline-block" viewBox="0 0 100 25" preserveAspectRatio="none">
                                        <path d="M0,8 Q20,15 40,10 T70,20 T100,18" fill="none" stroke="#f43f5e" stroke-width="2"/>
                                    </svg>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- How It Works Section --}}
        <section id="about" class="px-5 sm:px-8 max-w-7xl mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <span class="eyebrow">Why VaultisPay</span>
                    <h2 class="font-display text-3xl sm:text-5xl font-extrabold leading-tight">
                        Start trading on VaultisPay <br/>
                        <span class="text-gradient">in three simple steps.</span>
                    </h2>
                    <p class="text-muted text-base leading-relaxed max-w-md">
                        Our instant verification framework gets you onboarded to VaultisPay and ready to trade in under two minutes with complete regulatory compliance.
                    </p>

                    <div class="space-y-8 pt-4">
                        {{-- Step 1 --}}
                        <div class="flex gap-4 items-start group">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-primary text-primary-contrast font-bold text-sm shadow-glow">
                                01
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-content">Create & Verify VaultisPay Account</h3>
                                <p class="text-sm text-muted mt-1 leading-relaxed">Sign up with your email and complete instant automated identity verification.</p>
                            </div>
                        </div>

                        {{-- Step 2 --}}
                        <div class="flex gap-4 items-start group">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl border border-line bg-surface text-content font-bold text-sm">
                                02
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-content">Deposit Funds Securely</h3>
                                <p class="text-sm text-muted mt-1 leading-relaxed">Deposit USDT, Bitcoin, or Fiat into your VaultisPay wallet with zero network markup fees.</p>
                            </div>
                        </div>

                        {{-- Step 3 --}}
                        <div class="flex gap-4 items-start group">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl border border-line bg-surface text-content font-bold text-sm">
                                03
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-content">Trade & Transfer Globally</h3>
                                <p class="text-sm text-muted mt-1 leading-relaxed">Execute trades at real market rates and transfer balances to any VaultisPay user instantly.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Visual Card --}}
                <div class="lg:col-span-6">
                    <div class="card p-8 relative overflow-hidden bg-bg-elev/90 border border-line shadow-card">
                        <div class="flex items-center justify-between pb-6 border-b border-line">
                            <div class="flex items-center gap-3">
                                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-positive/15 text-positive"><x-icon name="shield" class="h-6 w-6"/></span>
                                <div>
                                    <p class="font-bold text-sm text-content">Verified VaultisPay Session</p>
                                    <p class="text-xs text-muted font-mono">0x7F...3B9A · End-to-End Encrypted</p>
                                </div>
                            </div>
                            <span class="badge-positive">● Active</span>
                        </div>

                        <div class="py-6 space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-muted">VaultisPay Settlement Speed</span>
                                <span class="font-bold text-content tnum">&lt; 0.5 ms</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-muted">Internal Transfer Fee</span>
                                <span class="font-bold text-positive tnum">0.00%</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-muted">Custody Protection</span>
                                <span class="font-bold text-content">VaultisPay Cold Storage</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-line">
                            <a href="/signup" class="btn-gradient w-full py-3 text-center justify-center font-bold">
                                Create Your Free VaultisPay Account
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- The Pro Experience Bento Grid --}}
        <section class="px-5 sm:px-8 max-w-7xl mx-auto relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="eyebrow mb-2">Institutional Performance</span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold">The <span class="text-gradient">VaultisPay Pro Experience</span></h2>
                <p class="text-muted text-sm mt-3">Built for individual traders and enterprise institutions demanding uncompromised execution on VaultisPay.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Bento 1: AI Signals --}}
                <div class="card p-8 flex flex-col justify-between hover:border-primary/40 transition-all duration-300">
                    <div>
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-primary-soft text-primary font-bold text-xl mb-6">
                            ⚡
                        </div>
                        <h3 class="font-display text-xl font-bold text-content mb-2">Predictive Signal Engine</h3>
                        <p class="text-muted text-sm leading-relaxed">Algorithmic indicators trained on high-frequency market depth data to surface optimal trade entries on VaultisPay.</p>
                    </div>
                    <div class="mt-8 pt-4 border-t border-line flex items-center justify-between text-xs">
                        <span class="text-muted font-mono">CONFIDENCE SCORE</span>
                        <span class="text-positive font-bold font-mono">98.4% MATCH</span>
                    </div>
                </div>

                {{-- Bento 2: High-Performance Highlight --}}
                <div class="rounded-2xl p-8 bg-brand-gradient text-white shadow-glow-lg flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/15 blur-2xl"></div>
                    <div>
                        <span class="badge bg-white/20 text-white mb-6">0.5ms Ultra-Latency</span>
                        <h3 class="font-display text-2xl font-bold mb-3">VaultisPay Matching Engine</h3>
                        <p class="text-white/85 text-sm leading-relaxed">Execute up to 1,000,000 transactions per second with 99.99% operational uptime guaranteed by VaultisPay SLA.</p>
                    </div>
                    <div class="mt-8 pt-4 border-t border-white/20 flex items-center justify-between text-xs font-semibold">
                        <span>VaultisPay SLA</span>
                        <span>99.99% Uptime</span>
                    </div>
                </div>

                {{-- Bento 3: Security --}}
                <div class="card p-8 flex flex-col justify-between hover:border-primary/40 transition-all duration-300">
                    <div>
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-positive/15 text-positive font-bold text-xl mb-6">
                            🔒
                        </div>
                        <h3 class="font-display text-xl font-bold text-content mb-2">VaultisPay Cold Storage</h3>
                        <p class="text-muted text-sm leading-relaxed">Offline multi-signature vaults protected by multi-party computation (MPC) keys and full insurance.</p>
                    </div>
                    <div class="mt-8 pt-4 border-t border-line flex items-center justify-between text-xs">
                        <span class="text-muted font-mono">INSURANCE COVERAGE</span>
                        <span class="text-primary font-bold font-mono">FULLY BACKED</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Testimonials Section --}}
        <section id="testimonials" class="px-5 sm:px-8 max-w-7xl mx-auto relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="eyebrow mb-2">Verified Reviews</span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold">What Traders Say About <span class="text-gradient">VaultisPay</span></h2>
                <p class="text-muted text-sm mt-3">Trusted by over 168,000 active traders and institutional asset managers globally.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Review 1 --}}
                <div class="card p-7 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-1 text-warning mb-3">
                            ★★★★★ <span class="text-xs text-muted font-mono ml-2 font-bold">5.0</span>
                        </div>
                        <p class="text-sm text-content leading-relaxed italic">
                            "VaultisPay has completely transformed how our fund executes large-block USDT transfers. Zero slippage, sub-second execution, and 100% cold-storage custody give us total peace of mind."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-line">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-primary-soft text-primary font-bold text-sm">ER</span>
                        <div>
                            <p class="text-sm font-bold text-content">Elena Rostova</p>
                            <p class="text-xs text-muted">Lead Crypto Fund Manager</p>
                        </div>
                    </div>
                </div>

                {{-- Review 2 --}}
                <div class="card p-7 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-1 text-warning mb-3">
                            ★★★★★ <span class="text-xs text-muted font-mono ml-2 font-bold">5.0</span>
                        </div>
                        <p class="text-sm text-content leading-relaxed italic">
                            "The order matching speed on VaultisPay is unbeatable. Our automated trading algorithms run 24/7 without a single glitch or delay. Best institutional exchange platform."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-line">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-positive/15 text-positive font-bold text-sm">MV</span>
                        <div>
                            <p class="text-sm font-bold text-content">Marcus Vance</p>
                            <p class="text-xs text-muted">Quantitative Algo Trader</p>
                        </div>
                    </div>
                </div>

                {{-- Review 3 --}}
                <div class="card p-7 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-1 text-warning mb-3">
                            ★★★★★ <span class="text-xs text-muted font-mono ml-2 font-bold">5.0</span>
                        </div>
                        <p class="text-sm text-content leading-relaxed italic">
                            "Instant zero-fee internal transfers on VaultisPay saved our team thousands in gas fees. The user interface is ultra-sleek, modern, and super intuitive."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-line">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-accent/20 text-accent font-bold text-sm">SL</span>
                        <div>
                            <p class="text-sm font-bold text-content">Sarah Lin</p>
                            <p class="text-xs text-muted">DeFi Asset Investor</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ Section --}}
        <section id="faq" class="px-5 sm:px-8 max-w-7xl mx-auto relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="eyebrow mb-2">Got Questions?</span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold">Frequently Asked Questions About <span class="text-gradient">VaultisPay</span></h2>
                <p class="text-muted text-sm mt-3">Everything you need to know about trading, security, and managing digital assets on VaultisPay.</p>
            </div>

            <div class="max-w-4xl mx-auto grid gap-4">
                {{-- FAQ 1 --}}
                <div class="card p-6">
                    <h3 class="font-bold text-base text-content mb-2 flex items-center gap-2">
                        <span class="text-primary font-mono text-sm">01.</span> What is VaultisPay and how does it work?
                    </h3>
                    <p class="text-sm text-muted leading-relaxed pl-6">
                        VaultisPay is an institutional-grade cryptocurrency exchange and digital asset management platform. It allows users to deposit, trade, store, and transfer digital assets (such as USDT, Bitcoin, Ethereum, and Solana) instantly with sub-second settlement and zero internal transfer fees.
                    </p>
                </div>

                {{-- FAQ 2 --}}
                <div class="card p-6">
                    <h3 class="font-bold text-base text-content mb-2 flex items-center gap-2">
                        <span class="text-primary font-mono text-sm">02.</span> How fast are deposits and withdrawals processed on VaultisPay?
                    </h3>
                    <p class="text-sm text-muted leading-relaxed pl-6">
                        Internal user-to-user transfers on VaultisPay are executed instantly in real-time. Blockchain crypto deposits and withdrawals are processed within seconds upon standard network confirmations.
                    </p>
                </div>

                {{-- FAQ 3 --}}
                <div class="card p-6">
                    <h3 class="font-bold text-base text-content mb-2 flex items-center gap-2">
                        <span class="text-primary font-mono text-sm">03.</span> Are my digital assets safe and insured on VaultisPay?
                    </h3>
                    <p class="text-sm text-muted leading-relaxed pl-6">
                        Yes. VaultisPay stores over 98% of user funds in offline cold-storage vaults protected by multi-signature authorization and multi-party computation (MPC) keys, backed by comprehensive institutional insurance coverage.
                    </p>
                </div>

                {{-- FAQ 4 --}}
                <div class="card p-6">
                    <h3 class="font-bold text-base text-content mb-2 flex items-center gap-2">
                        <span class="text-primary font-mono text-sm">04.</span> Are there any fees for peer-to-peer transfers on VaultisPay?
                    </h3>
                    <p class="text-sm text-muted leading-relaxed pl-6">
                        VaultisPay charges 0% transfer fees on internal user-to-user funds transfers. You can send funds to any registered VaultisPay user via email or account ID instantly without paying any gas or transfer fees.
                    </p>
                </div>

                {{-- FAQ 5 --}}
                <div class="card p-6">
                    <h3 class="font-bold text-base text-content mb-2 flex items-center gap-2">
                        <span class="text-primary font-mono text-sm">05.</span> How do I get started with VaultisPay?
                    </h3>
                    <p class="text-sm text-muted leading-relaxed pl-6">
                        Getting started takes less than 2 minutes. Click on <a href="/signup" class="text-primary font-semibold hover:underline">Get Started</a>, register your account with your email, complete automated verification, and deposit funds to start trading.
                    </p>
                </div>
            </div>
        </section>

        {{-- CTA Banner --}}
        <section class="px-5 sm:px-8 max-w-7xl mx-auto relative z-10">
            <div class="relative overflow-hidden rounded-3xl bg-brand-gradient p-10 sm:p-16 text-center shadow-glow-lg">
                <div class="absolute -top-20 -right-20 h-64 w-64 rounded-full bg-white/15 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>

                <h2 class="relative font-display text-3xl sm:text-5xl font-extrabold text-white leading-tight">
                    Ready to trade with VaultisPay?
                </h2>
                <p class="relative mx-auto mt-4 max-w-xl text-white/85 text-base sm:text-lg">
                    Join thousands of traders worldwide using VaultisPay for instant, secure digital asset transactions.
                </p>

                <div class="relative mt-8 flex flex-wrap justify-center gap-4">
                    <a href="/signup" class="btn bg-white text-primary hover:bg-white/95 px-8 py-3.5 text-sm uppercase tracking-widest font-bold shadow-lg">
                        Open VaultisPay Account
                    </a>
                    <a href="/login" class="btn bg-white/15 text-white hover:bg-white/25 border border-white/20 px-8 py-3.5 text-sm uppercase tracking-wider font-semibold">
                        Log In to VaultisPay
                    </a>
                </div>
            </div>
        </section>

    </main>

    {{-- Footer --}}
    <footer class="border-t border-line bg-bg-elev/80 relative z-10">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 pb-10 border-b border-line">
                <div class="col-span-2 md:col-span-1 space-y-3">
                    @if($brandLogo)
                        <div class="brand-logo-card inline-flex items-center justify-center transition-all">
                            <img src="{{ asset($brandLogo) }}?v={{ filemtime(public_path($brandLogo)) }}" alt="VaultisPay" class="h-7 max-h-7 w-auto max-w-[150px] object-contain">
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-gradient"><span class="font-display text-sm font-extrabold text-white">V</span></span>
                            <span class="font-display font-extrabold text-content">VaultisPay</span>
                        </div>
                    @endif
                    <p class="text-xs text-muted leading-relaxed">
                        VaultisPay is an institutional-grade digital asset exchange built for sub-second execution, global transfers, and cold custody.
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-content mb-3">Platform</h4>
                    <ul class="space-y-2 text-xs text-muted">
                        <li><a href="/" class="hover:text-content transition-colors">Home</a></li>
                        <li><a href="#about" class="hover:text-content transition-colors">About VaultisPay</a></li>
                        <li><a href="#testimonials" class="hover:text-content transition-colors">Testimonials</a></li>
                        <li><a href="#faq" class="hover:text-content transition-colors">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-content mb-3">Account & Support</h4>
                    <ul class="space-y-2 text-xs text-muted">
                        <li><a href="/signup" class="hover:text-content transition-colors">Register</a></li>
                        <li><a href="/login" class="hover:text-content transition-colors">Login</a></li>
                        <li><a href="/dashboard" class="hover:text-content transition-colors">Dashboard</a></li>
                        <li><a href="/contact_us" class="font-bold text-primary hover:underline transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-content mb-3">System Status</h4>
                    <div class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3 py-1.5 text-xs text-positive font-semibold">
                        <span class="h-2 w-2 rounded-full bg-positive animate-pulse"></span> VaultisPay Systems Operational
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-faint">
                <p>© {{ date('Y') }} VaultisPay. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <a href="/login" class="hover:text-muted transition-colors">Security</a>
                    <a href="/contact_us" class="hover:text-muted transition-colors">Privacy</a>
                    <a href="/contact_us" class="hover:text-muted transition-colors">Terms</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
