<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Design System · NEW CRYPTO 2026</title>

    {{-- No-FOUC theme init: runs before paint --}}
    <script>
        (function () {
            try {
                var t = localStorage.getItem('ncs-theme');
                if (t !== 'light' && t !== 'dark') {
                    t = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
                }
                var r = document.documentElement;
                r.classList.remove('light', 'dark');
                r.classList.add(t);
                r.style.colorScheme = t;
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8">

        {{-- Top bar --}}
        <header class="flex items-center justify-between gap-4 mb-10">
            <div class="flex items-center gap-3">
                <div class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-gradient shadow-glow">
                    <span class="font-display text-lg font-extrabold text-white">N</span>
                </div>
                <div>
                    <p class="font-display text-lg font-extrabold leading-none">NEW&nbsp;CRYPTO&nbsp;2026</p>
                    <p class="text-xs text-muted mt-1">Design System · Phase 0 foundation</p>
                </div>
            </div>

            <button type="button" data-theme-toggle
                    class="btn-outline group" aria-label="Toggle theme" aria-pressed="true">
                <svg class="h-4 w-4 hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5 19 19M19 5l-1.5 1.5M6.5 17.5 5 19"/></svg>
                <svg class="h-4 w-4 block dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                <span class="text-xs font-semibold">Theme</span>
            </button>
        </header>

        {{-- Hero / gradient headline --}}
        <section class="mb-12">
            <span class="eyebrow mb-3">Premium financial UI</span>
            <h1 class="text-4xl md:text-5xl leading-[1.05] max-w-2xl">
                A <span class="text-gradient">world-class</span> crypto platform interface, built fresh for 2026.
            </h1>
            <p class="text-muted mt-4 max-w-xl">Dark-first, glassmorphism, tabular numerals and a single token system that flexes across both themes. This page is the source of truth for the visual language.</p>
        </section>

        {{-- Color tokens --}}
        <h2 class="text-xl mb-4">Color tokens</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-12">
            @foreach ([
                ['Background', 'bg-bg'], ['Elevated', 'bg-bg-elev'], ['Surface', 'bg-surface-solid'],
                ['Primary', 'bg-primary'], ['Accent', 'bg-accent'], ['Gradient', 'bg-brand-gradient'],
                ['Positive', 'bg-positive'], ['Negative', 'bg-negative'], ['Warning', 'bg-warning'],
                ['Info', 'bg-info'], ['Primary soft', 'bg-primary-soft'], ['Border', 'bg-line'],
            ] as $sw)
                <div class="card overflow-hidden">
                    <div class="{{ $sw[1] }} h-16 border-b border-line"></div>
                    <div class="p-3">
                        <p class="text-xs font-semibold">{{ $sw[0] }}</p>
                        <p class="text-[11px] text-faint">{{ $sw[1] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Buttons --}}
        <h2 class="text-xl mb-4">Buttons</h2>
        <div class="card p-6 mb-12 flex flex-wrap items-center gap-3">
            <button class="btn-gradient">Deposit funds</button>
            <button class="btn-primary">Confirm</button>
            <button class="btn-outline">Withdraw</button>
            <button class="btn-ghost">Cancel</button>
            <button class="btn-primary" disabled>Disabled</button>
        </div>

        {{-- Cards / balance + form + badges --}}
        <h2 class="text-xl mb-4">Surfaces &amp; components</h2>
        <div class="grid gap-5 lg:grid-cols-3 mb-12">

            {{-- Balance card --}}
            <div class="relative overflow-hidden rounded-3xl p-6 bg-brand-gradient shadow-glow-lg">
                <div class="absolute -top-8 -right-8 h-32 w-32 rounded-full bg-white/15 blur-2xl"></div>
                <p class="text-white/80 text-sm font-medium">Total balance</p>
                <p class="tnum text-white text-4xl font-display font-extrabold mt-2">$47,411.00</p>
                <div class="mt-4 flex items-center gap-2">
                    <span class="badge bg-white/20 text-white">▲ 3.22%</span>
                    <span class="text-white/70 text-xs">today</span>
                </div>
                <p class="tnum text-white/85 text-sm mt-5">0.60645 BTC</p>
            </div>

            {{-- Glass asset card --}}
            <div class="glass p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary font-bold">Ξ</div>
                        <div>
                            <p class="font-semibold text-sm">Ethereum</p>
                            <p class="text-xs text-muted">ETH</p>
                        </div>
                    </div>
                    <span class="badge-positive">+1.9%</span>
                </div>
                <p class="tnum text-2xl font-display font-bold">21.77225</p>
                <p class="tnum text-sm text-muted mt-1">≈ $47,411.00</p>
                <div class="mt-4 h-px bg-line"></div>
                <div class="mt-4 flex gap-2">
                    <button class="btn-outline flex-1 py-2 text-xs">Send</button>
                    <button class="btn-primary flex-1 py-2 text-xs">Buy</button>
                </div>
            </div>

            {{-- Form card --}}
            <div class="card p-6">
                <p class="font-semibold mb-4">Withdraw</p>
                <div class="space-y-4">
                    <div>
                        <label class="field-label">Method</label>
                        <select class="select">
                            <option>Crypto</option><option>Visa / MasterCard</option><option>Bank</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label">Wallet address</label>
                        <input class="input" placeholder="0x…">
                    </div>
                    <div>
                        <label class="field-label">Amount (USD)</label>
                        <input class="input tnum" placeholder="0.00">
                    </div>
                    <button class="btn-gradient w-full">Submit withdrawal</button>
                </div>
            </div>
        </div>

        {{-- Badges --}}
        <h2 class="text-xl mb-4">Badges &amp; status</h2>
        <div class="card p-6 mb-12 flex flex-wrap gap-3">
            <span class="badge-positive">Approved</span>
            <span class="badge-negative">Rejected</span>
            <span class="badge-warning">Pending</span>
            <span class="badge-muted">Processing</span>
        </div>

        {{-- Table --}}
        <h2 class="text-xl mb-4">Data table</h2>
        <div class="card overflow-hidden mb-12">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-muted bg-primary-soft">
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 font-semibold">Amount</th>
                            <th class="px-5 py-3 font-semibold">Wallet</th>
                            <th class="px-5 py-3 font-semibold">Method</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ([['Approved','badge-positive'],['Pending','badge-warning'],['Rejected','badge-negative']] as $row)
                        <tr class="hover:bg-surface transition-colors">
                            <td class="px-5 py-4 text-muted tnum">06.01.2026 14:13</td>
                            <td class="px-5 py-4 font-semibold tnum text-positive">+47,411.00</td>
                            <td class="px-5 py-4">Main USD</td>
                            <td class="px-5 py-4 text-muted">Crypto-Payer</td>
                            <td class="px-5 py-4"><span class="{{ $row[1] }}">{{ $row[0] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Skeleton --}}
        <h2 class="text-xl mb-4">Loading state</h2>
        <div class="card p-6 mb-12 space-y-3">
            <div class="skeleton h-4 w-1/3"></div>
            <div class="skeleton h-4 w-2/3"></div>
            <div class="skeleton h-24 w-full"></div>
        </div>

        <footer class="text-center text-xs text-faint py-8 border-t border-line">
            NEW CRYPTO SCRIPT 2026 — Phase 0 design foundation · toggle the theme to verify both palettes
        </footer>
    </div>
</body>
</html>
