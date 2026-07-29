@php
    try { $__cfg = app(\App\Services\CompanySettings::class)->get(); } catch (\Throwable $e) { $__cfg = null; }
    $brandName = $__cfg->name ?? 'VaultisPay';
    $brandLogo = $__cfg->logo ?? null;
    $loggedIn = session()->has('s_user');
    $su = session('s_user');
@endphp
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us — VaultisPay Support & Customer Care</title>
    <meta name="description" content="Reach out to VaultisPay 24/7 customer support team for instant assistance with your digital asset account, trading, deposits, or security queries.">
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
<body class="min-h-screen antialiased relative font-sans text-content selection:bg-primary selection:text-white overflow-x-hidden flex flex-col justify-between">

    {{-- Ambient Grid Background & Particles --}}
    <div class="fixed inset-0 grid-bg z-0 pointer-events-none opacity-40"></div>
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" id="particles">
        <div class="particle w-1.5 h-1.5 top-[15%] left-[12%]" style="animation: drift 14s infinite 0s;"></div>
        <div class="particle w-2 h-2 top-[65%] left-[82%]" style="animation: drift 18s infinite 2s;"></div>
        <div class="particle w-1 h-1 top-[80%] left-[25%]" style="animation: drift 12s infinite 5s;"></div>
    </div>

    {{-- Standalone Header --}}
    <header class="sticky top-0 z-50 border-b border-line bg-bg-elev/85 backdrop-blur-xl transition-colors duration-200">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">
            <a href="/" class="flex items-center gap-2.5 min-w-0">
                @if($brandLogo)
                    <div class="brand-logo-card flex items-center justify-center transition-all">
                        <img src="{{ asset($brandLogo) }}?v={{ filemtime(public_path($brandLogo)) }}" alt="VaultisPay" class="h-8 max-h-8 w-auto max-w-[170px] object-contain">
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

    {{-- Main Content Container --}}
    <main class="relative z-10 flex-1 mx-auto w-full max-w-7xl px-5 sm:px-8 py-12 sm:py-16 space-y-10">

        {{-- Page Banner --}}
        <div class="max-w-3xl space-y-3">
            <div class="inline-flex items-center gap-2 text-primary text-xs font-mono font-semibold uppercase tracking-widest bg-primary-soft border border-primary/20 px-3.5 py-1.5 rounded-full shadow-sm">
                <span class="h-2 w-2 rounded-full bg-positive animate-pulse shadow-[0_0_8px_#22c55e]"></span>
                VAULTISPAY SUPPORT CENTER
            </div>
            <h1 class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight">
                Contact <span class="text-gradient">VaultisPay Support</span>
            </h1>
            <p class="text-muted text-base sm:text-lg leading-relaxed">
                We are available 24/7/365 to assist you with account verification, deposits, withdrawals, and technical trading queries.
            </p>
        </div>

        {{-- Success Alert --}}
        @if (session('success'))
            <div class="flex items-start gap-3.5 rounded-2xl border border-positive/30 bg-positive/10 px-5 py-4 text-sm text-positive shadow-sm animate-fade-in">
                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-positive text-white font-bold text-xs">✓</span>
                <div class="pt-0.5">
                    <p class="font-bold">Message Sent Successfully</p>
                    <p class="text-xs text-positive/90 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Error Alert --}}
        @if (session('error'))
            <div class="flex items-start gap-3.5 rounded-2xl border border-negative/30 bg-negative/10 px-5 py-4 text-sm text-negative shadow-sm animate-fade-in">
                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-negative text-white font-bold text-xs">!</span>
                <div class="pt-0.5">
                    <p class="font-bold">Unable to Send Message</p>
                    <p class="text-xs text-negative/90 mt-0.5">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        {{-- 2-Column Contact Form Layout --}}
        <div class="grid gap-8 lg:grid-cols-12 items-start">
            {{-- Left Info Box --}}
            <div class="lg:col-span-4 space-y-6">
                <div class="card p-6 sm:p-8 bg-surface-solid border border-line shadow-card relative overflow-hidden">
                    <div class="absolute -top-12 -right-12 h-36 w-36 rounded-full bg-primary-soft/60 blur-2xl"></div>

                    <h3 class="font-display text-xl font-extrabold text-content leading-tight">24/7 Global Customer Care</h3>
                    <p class="text-sm text-muted mt-2 leading-relaxed">
                        Have a question regarding account setup, crypto deposits, transfers, or platform security? Submit a request and an admin email notification will be dispatched instantly.
                    </p>

                    <div class="mt-6 space-y-5 border-t border-line pt-6">
                        <div class="flex items-start gap-4">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-primary-soft text-primary font-bold shadow-sm">
                                <x-icon name="support" class="h-5 w-5"/>
                            </span>
                            <div>
                                <p class="font-bold text-sm text-content">Dedicated Support SLA</p>
                                <p class="text-xs text-muted mt-0.5">Sub-15 minute average response time</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-positive/15 text-positive font-bold shadow-sm">
                                <x-icon name="shield" class="h-5 w-5"/>
                            </span>
                            <div>
                                <p class="font-bold text-sm text-content">Bank-Grade Encryption</p>
                                <p class="text-xs text-muted mt-0.5">End-to-end encrypted inquiry delivery</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-accent/20 text-accent font-bold shadow-sm">
                                <x-icon name="transfer" class="h-5 w-5"/>
                            </span>
                            <div>
                                <p class="font-bold text-sm text-content">Global Transfer Help</p>
                                <p class="text-xs text-muted mt-0.5">Assistance with internal transfers & settlement</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-line text-xs text-muted flex items-center justify-between">
                        <span>VaultisPay System Status</span>
                        <span class="badge-positive">● Operational</span>
                    </div>
                </div>
            </div>

            {{-- Right Contact Form --}}
            <div class="lg:col-span-8">
                <div class="card p-6 sm:p-10 bg-surface-solid border border-line shadow-card">
                    <div class="mb-6">
                        <h3 class="font-display text-xl font-extrabold text-content">Send Us a Direct Message</h3>
                        <p class="text-xs text-muted mt-1">No login required. Anyone can submit a question directly to the VaultisPay administration team.</p>
                    </div>

                    <form action="/contact_us" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="field-label">Full Name <span class="text-negative">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $su['name'] ?? '') }}" class="input" placeholder="e.g. John Doe" required>
                            </div>

                            <div>
                                <label for="email" class="field-label">Email Address <span class="text-negative">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email', $su['email'] ?? '') }}" class="input" placeholder="yourname@domain.com" required>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="phone" class="field-label">Phone Number <span class="text-faint">(Optional)</span></label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $su['phone'] ?? '') }}" class="input" placeholder="+1 (555) 000-0000">
                            </div>

                            <div>
                                <label for="subject" class="field-label">Subject <span class="text-negative">*</span></label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="input" placeholder="e.g. Deposit Inquiry / General Question" required>
                            </div>
                        </div>

                        <div>
                            <label for="message" class="field-label">Message <span class="text-negative">*</span></label>
                            <textarea name="message" id="message" rows="6" class="input resize-y leading-relaxed" placeholder="Write your question or message here…" required>{{ old('message') }}</textarea>
                        </div>

                        <div class="pt-2 flex items-center justify-between flex-wrap gap-4">
                            <button type="submit" class="btn-gradient px-8 py-3.5 text-sm uppercase tracking-wider font-bold shadow-glow hover:shadow-glow-lg transition-all">
                                Send Message to VaultisPay
                            </button>
                            <p class="text-xs text-faint">Admin will receive an instant email alert.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    {{-- Standalone Footer --}}
    <footer class="border-t border-line bg-bg-elev/80 relative z-10">
        <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6 pb-8 border-b border-line">
                <div class="flex items-center gap-3">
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
                    <span class="text-xs text-muted hidden sm:inline">• 24/7 Customer Care</span>
                </div>

                <div class="flex items-center gap-6 text-xs text-muted">
                    <a href="/" class="hover:text-content transition-colors">Home</a>
                    <a href="/login" class="hover:text-content transition-colors">Login</a>
                    <a href="/signup" class="hover:text-content transition-colors">Register</a>
                    <a href="/contact_us" class="font-bold text-primary hover:underline transition-colors">Contact Us</a>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-faint">
                <p>© {{ date('Y') }} VaultisPay. All rights reserved.</p>
                <div class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3 py-1 text-xs text-positive font-semibold">
                    <span class="h-2 w-2 rounded-full bg-positive animate-pulse"></span> VaultisPay Systems Operational
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
