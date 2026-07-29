@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back to your dashboard')

@section('content')
    @php
        $statusStyles = [
            'Credit'  => ['badge-positive', 'text-positive', '+'],
            'Debit'   => ['badge-muted',    'text-content',  '-'],
            'Pending' => ['badge-warning',  'text-content',  ''],
            'Reject'  => ['badge-negative', 'text-negative', ''],
        ];

        $notifications = \Illuminate\Support\Facades\Schema::hasTable('notifications')
            ? \App\Models\Notification::where('user_id', $u_info->user_id)
                ->latest()
                ->limit(4)
                ->get()
            : collect();
    @endphp

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive animate-fade-in">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
        </div>
    @endif

    @unless($u_info->isKycVerified())
        <div class="mb-5 flex flex-col gap-3 rounded-2xl border border-warning/30 bg-warning/10 px-5 py-4 sm:flex-row sm:items-center sm:justify-between animate-pulse-subtle">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-warning/15 text-warning"><x-icon name="lock" class="h-5 w-5"/></span>
                <div>
                    <p class="font-semibold text-sm">Verification required</p>
                    <p class="text-xs text-muted">Complete verification to unlock all transfer and withdrawal features.</p>
                </div>
            </div>
            <a href="/authentication" class="btn-primary shrink-0">Complete verification</a>
        </div>
    @endunless

    {{-- Main Grid Layout --}}
    <div class="grid gap-6 lg:grid-cols-3">
        
        {{-- Left Area (Main content) --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Balance Hero Card --}}
            <div class="relative overflow-hidden rounded-3xl p-6 sm:p-7 bg-brand-gradient shadow-glow-lg transition-all duration-300 hover:shadow-glow-xl">
                <div class="absolute -top-16 -right-10 h-48 w-48 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-1/3 h-32 w-32 rounded-full bg-white/5 blur-xl pointer-events-none"></div>
                <div class="relative z-10">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-white/80 text-xs font-semibold uppercase tracking-wider">Total Account Balance</p>
                            <p class="tnum text-white text-3xl sm:text-4xl lg:text-5xl font-display font-extrabold mt-2 drop-shadow-md leading-tight">
                                {{ number_format($totalAccountBalance ?? ((float) $u_info->balance + (float) $u_info->usdt_fund + ($totalFundsInUsd ?? 0)), 2) }}
                                <span class="text-2xl font-semibold opacity-80">USDT</span>
                            </p>
                            <p class="text-white/80 text-xs sm:text-sm mt-2">All deposits & digital assets converted into USDT · Welcome back{{ $u_info->name ? ', ' . \Illuminate\Support\Str::before($u_info->name, ' ') : '' }} 👋</p>
                        </div>
                        @if($u_info->status === 'Active')
                            <span class="badge bg-white/20 text-white backdrop-blur-md shrink-0">● Active</span>
                        @endif
                    </div>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="/deposite_funds" class="btn bg-white text-primary hover:bg-white/90 px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center shadow-md">
                            <x-icon name="plus" class="h-4 w-4 mr-1.5"/> Deposit
                        </a>
                        @if($u_info->isKycVerified())
                            <a href="/withraw_funds" class="btn bg-white/20 text-white hover:bg-white/30 backdrop-blur-md px-5 py-2.5 rounded-xl text-sm font-semibold">Withdraw</a>
                            <a href="/transfer" class="btn bg-white/20 text-white hover:bg-white/30 backdrop-blur-md px-5 py-2.5 rounded-xl text-sm font-semibold">Transfer</a>
                        @else
                            <a href="/authentication" class="btn bg-black/20 text-white/80 hover:bg-black/30 backdrop-blur-md px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center">
                                <x-icon name="lock" class="h-4 w-4 mr-1.5"/> Withdraw
                            </a>
                            <a href="/authentication" class="btn bg-black/20 text-white/80 hover:bg-black/30 backdrop-blur-md px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center">
                                <x-icon name="lock" class="h-4 w-4 mr-1.5"/> Transfer
                            </a>
                        @endif
                    </div>
                </div>
            </div>


            {{-- 2 Asset Holdings Blocks (USDT & BTC) --}}
            <div class="grid gap-4 grid-cols-1 xl:grid-cols-2">
                
                {{-- USDT Asset Card --}}
                <div class="card p-4 sm:p-5 relative overflow-hidden transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group">
                    <div class="flex items-start gap-3.5">
                        <div class="h-11 w-11 shrink-0 rounded-2xl bg-positive/10 border border-positive/20 p-2 flex items-center justify-center shadow-sm transition-transform group-hover:scale-105">
                            <img src="/assets/images/coins/usdt.png" alt="USDT" class="h-full w-full object-contain rounded-xl">
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-content truncate">USDT Asset</h3>
                                <a href="https://www.coingecko.com/en/coins/tether" target="_blank" rel="noopener noreferrer" title="View live USDT market on CoinGecko" class="inline-flex items-center gap-1 rounded-md border border-line px-2 py-0.5 text-[9.5px] font-bold text-positive hover:bg-positive/10 transition-colors uppercase shrink-0">
                                    TRC20 <svg class="h-2.5 w-2.5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                            <p class="tnum text-xl sm:text-2xl font-display font-extrabold text-content mt-1 leading-tight">{{ number_format((float) $u_info->usdt_fund, 2) }} <span class="text-xs font-bold text-positive">USDT</span></p>
                            <div class="flex flex-wrap items-center justify-between mt-2 gap-x-2 gap-y-1 text-[11px] border-t border-line/60 pt-2">
                                <span class="text-muted truncate">1 USDT = <strong id="live-usdt-rate" class="text-content font-bold">$1.00</strong></span>
                                <a href="https://www.coingecko.com/en/coins/tether" target="_blank" rel="noopener" class="text-primary hover:underline text-[10.5px] font-medium flex items-center gap-0.5 shrink-0">Live Market ↗</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BTC Asset Card --}}
                <div class="card p-4 sm:p-5 relative overflow-hidden transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group">
                    <div class="flex items-start gap-3.5">
                        <div class="h-11 w-11 shrink-0 rounded-2xl bg-warning/10 border border-warning/20 p-2 flex items-center justify-center shadow-sm transition-transform group-hover:scale-105">
                            <img src="/assets/images/coins/btc.png" alt="BTC" class="h-full w-full object-contain rounded-xl">
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-content truncate">BTC Asset</h3>
                                <a href="https://www.coingecko.com/en/coins/bitcoin" target="_blank" rel="noopener noreferrer" title="View live BTC market on CoinGecko" class="inline-flex items-center gap-1 rounded-md border border-line px-2 py-0.5 text-[9.5px] font-bold text-warning hover:bg-warning/10 transition-colors uppercase shrink-0">
                                    BITCOIN <svg class="h-2.5 w-2.5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                            <p class="tnum text-xl sm:text-2xl font-display font-extrabold text-content mt-1 leading-tight">{{ number_format((float) $u_info->btc_fund, 6) }} <span class="text-xs font-bold text-warning">BTC</span></p>
                            <div class="flex flex-wrap items-center justify-between mt-2 gap-x-2 gap-y-1 text-[11px] border-t border-line/60 pt-2">
                                <span class="text-muted truncate">≈ <strong id="live-btc-value" class="text-content font-bold">{{ number_format((float) $u_info->btc_fund * ($btcPrice ?? 0), 2) }} USDT</strong></span>
                                <a href="https://www.coingecko.com/en/coins/bitcoin" target="_blank" rel="noopener" class="text-primary hover:underline text-[10.5px] font-medium flex items-center gap-0.5 shrink-0">Live Market ↗</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Metrics stats --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="card p-4 sm:p-5 flex items-center gap-3 transition-transform duration-300 hover:-translate-y-0.5 min-w-0">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="wallet" class="h-5 w-5"/></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-muted">Available Balance</p>
                        <p class="tnum text-sm sm:text-base font-display font-bold mt-0.5 whitespace-nowrap">{{ number_format($totalAccountBalance ?? ((float) $u_info->balance + (float) $u_info->usdt_fund + ($totalFundsInUsd ?? 0)), 2) }} <span class="text-[11px] font-semibold text-muted">USDT</span></p>
                    </div>
                </div>
                <div class="card p-4 sm:p-5 flex items-center gap-3 transition-transform duration-300 hover:-translate-y-0.5 min-w-0">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-positive/10 text-positive"><x-icon name="plus" class="h-5 w-5"/></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-muted">Total Deposits</p>
                        <p class="tnum text-sm sm:text-base font-display font-bold mt-0.5 text-positive whitespace-nowrap">+{{ number_format($totalApprovedDeposits ?? (float) $u_info->deposite, 2) }} <span class="text-[11px] font-semibold">USDT</span></p>
                    </div>
                </div>
                <div class="card p-4 sm:p-5 flex items-center gap-3 transition-transform duration-300 hover:-translate-y-0.5 min-w-0">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-negative/10 text-negative"><x-icon name="arrow-up-right" class="h-5 w-5"/></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-muted">Total Withdrawals</p>
                        <p class="tnum text-sm sm:text-base font-display font-bold mt-0.5 text-negative whitespace-nowrap">−{{ number_format((float) $u_info->withraw, 2) }} <span class="text-[11px] font-semibold">USDT</span></p>
                    </div>
                </div>
            </div>

            {{-- TradingView Chart --}}
            <div class="card p-5 flex flex-col justify-between min-h-[460px]">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-sm">Market Trend</h3>
                        <p class="text-[11px] text-muted">Interactive live BTC/USDT analysis</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-positive/10 px-2 py-0.5 text-[10px] font-medium text-positive animate-pulse">● Live Rates</span>
                </div>
                <div class="flex-1 w-full relative">
                    <div id="tradingview_chart" class="absolute inset-0 w-full h-full rounded-2xl overflow-hidden border border-line bg-surface/10"></div>
                </div>
            </div>

            {{-- Recent Transactions --}}
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-line">
                    <h2 class="text-sm font-semibold">Recent transactions</h2>
                    <a href="/history" class="text-xs font-semibold text-primary hover:underline">View all</a>
                </div>
                @if ($trans_data->count())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                                    <th class="px-5 py-3 font-semibold">Transaction</th>
                                    <th class="px-5 py-3 font-semibold">Date</th>
                                    <th class="px-5 py-3 font-semibold">Amount</th>
                                    <th class="px-5 py-3 font-semibold text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($trans_data as $transaction)
                                    @php
                                        $st = $statusStyles[$transaction->status] ?? ['badge-muted', 'text-content', ''];
                                        $rawCurr = strtoupper($transaction->currency ?: 'USDT');
                                        if (in_array($rawCurr, ['USDTTRC20', 'USDT-TRC20', 'USDT'])) {
                                            $currDisp = 'USDT';
                                        } elseif (in_array($rawCurr, ['BTC', 'BITCOIN'])) {
                                            $currDisp = 'BTC';
                                        } elseif (in_array($rawCurr, ['ETH', 'ETHEREUM'])) {
                                            $currDisp = 'ETH';
                                        } elseif (in_array($rawCurr, ['BANK WIRE', 'BANK_WIRE', 'USD'])) {
                                            $currDisp = 'USD';
                                        } else {
                                            $currDisp = $rawCurr;
                                        }
                                        $rawAmt = (float) $transaction->amount;
                                        if ($currDisp === 'BTC') {
                                            $dispAmt = ($rawAmt > 2) ? number_format($rawAmt / ($btcPrice ?? 64350), 6) . ' BTC' : number_format($rawAmt, 6) . ' BTC';
                                        } elseif ($currDisp === 'ETH') {
                                            $dispAmt = ($rawAmt > 10) ? number_format($rawAmt / 3400, 4) . ' ETH' : number_format($rawAmt, 4) . ' ETH';
                                        } else {
                                            $dispAmt = number_format($rawAmt, 2) . ' USDT';
                                        }
                                    @endphp
                                    <tr class="hover:bg-surface transition-colors">
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <span class="grid h-8.5 w-8.5 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary"><x-icon name="transfer" class="h-4 w-4"/></span>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-medium truncate text-content">{{ $transaction->subject ?: 'Transaction' }}</p>
                                                    <p class="text-[9px] text-muted uppercase font-bold tracking-wider mt-0.5">{{ $currDisp }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-xs text-muted whitespace-nowrap tnum">{{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y · H:i') }}</td>
                                        <td class="px-5 py-4 text-xs font-semibold tnum {{ $st[1] }}">{{ $st[2] }}{{ $dispAmt }}</td>
                                        <td class="px-5 py-4 text-xs text-right"><span class="{{ $st[0] }}">{{ $transaction->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="book" class="h-6 w-6"/></span>
                        <p class="text-xs font-medium">No transactions yet</p>
                        <p class="text-[11px] text-muted mt-1">Your activity will appear here once you make a deposit.</p>
                    </div>
                @endif
            </div>

        </div>

        {{-- Right Area (Sidebar details) --}}
        <div class="space-y-6">
            
            {{-- TradingView Watchlist / Live Rates --}}
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-sm">Market Watchlist</h3>
                        <p class="text-[11px] text-muted">Real-time cryptocurrency rates</p>
                    </div>
                </div>
                <div class="w-full overflow-hidden rounded-2xl border border-line bg-surface/5">
                    <div id="tv-market-widget" class="tradingview-widget-container">
                        <div class="tradingview-widget-container__widget"></div>
                    </div>
                </div>
            </div>

            {{-- Recent Notifications Card --}}
            <div class="card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-sm">Recent Alerts</h3>
                        <p class="text-[11px] text-muted">Latest updates and events</p>
                    </div>
                    <a href="/notifications" class="text-xs font-semibold text-primary hover:underline">View all</a>
                </div>
                
                @if($notifications->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($notifications as $n)
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-surface/30 border border-line/10 hover:bg-surface/50 transition-colors">
                                <span class="grid h-7.5 w-7.5 place-items-center rounded-lg bg-primary-soft text-primary mt-0.5"><x-icon name="bell" class="h-3.5 w-3.5"/></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs text-content leading-relaxed font-medium break-all">{{ $n->message }}</p>
                                    <p class="text-[9px] text-muted mt-1.5">{{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <span class="grid h-11 w-11 place-items-center rounded-xl bg-surface/50 text-faint mb-3"><x-icon name="bell" class="h-5 w-5"/></span>
                        <p class="text-xs font-medium text-muted">No new alerts</p>
                        <p class="text-[10px] text-faint mt-1">We'll notify you here for account activity.</p>
                    </div>
                @endif
            </div>

            {{-- Security Tips & Platform Info Card --}}
            <div class="card p-5 relative overflow-hidden bg-surface-solid">
                <div class="absolute -bottom-10 -right-10 h-28 w-28 rounded-full bg-primary/10 blur-xl"></div>
                <div class="flex items-center gap-3">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-positive/10 text-positive"><x-icon name="shield" class="h-4.5 w-4.5"/></span>
                    <h3 class="font-bold text-sm">Security Guard</h3>
                </div>
                <p class="text-xs text-muted leading-relaxed mt-3">
                    Your wallet transfers and address data are encrypted. Always check the browser address bar to guarantee you are visiting our secure, verified domain.
                </p>
                <div class="border-t border-line mt-4 pt-4 flex items-center justify-between text-xs">
                    <span class="text-muted">KYC Status</span>
                    @if($u_info->isKycVerified())
                        <span class="text-positive font-semibold flex items-center gap-1">● Verified</span>
                    @else
                        <span class="text-warning font-semibold flex items-center gap-1">● Action Required</span>
                    @endif
                </div>
            </div>

        </div>

    </div>
@endsection

@push('scripts')
<script>
    (function () {
        // TradingView price chart widget
        function initTradingView() {
            var container = document.getElementById('tradingview_chart');
            if (!container) return;

            var theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';

            if (typeof TradingView === 'undefined') {
                var script = document.createElement('script');
                script.src = 'https://s3.tradingview.com/tv.js';
                script.onload = function() {
                    renderWidget(theme);
                };
                document.head.appendChild(script);
            } else {
                renderWidget(theme);
            }
        }

        function renderWidget(theme) {
            if (document.getElementById('tradingview_chart')) {
                new TradingView.widget({
                    "autosize": true,
                    "symbol": "BINANCE:BTCUSDT",
                    "interval": "D",
                    "timezone": "Etc/UTC",
                    "theme": theme,
                    "style": "3",
                    "locale": "en",
                    "enable_publishing": false,
                    "hide_legend": true,
                    "save_image": false,
                    "hide_side_toolbar": true,
                    "allow_symbol_change": true,
                    "container_id": "tradingview_chart"
                });
            }
        }

        // TradingView Market Watchlist widget
        function renderMarketOverview(theme) {
            var container = document.getElementById('tv-market-widget');
            if (!container) return;

            container.innerHTML = '';

            var widgetDiv = document.createElement('div');
            widgetDiv.className = 'tradingview-widget-container__widget';
            container.appendChild(widgetDiv);

            var script = document.createElement('script');
            script.type = 'text/javascript';
            script.src = 'https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js';
            script.async = true;

            var config = {
                "colorTheme": theme,
                "dateRange": "12M",
                "showChart": false,
                "locale": "en",
                "largeChartUrl": "",
                "isSizeGrow": true,
                "width": "100%",
                "height": "340",
                "tabs": [
                    {
                        "title": "Crypto Rates",
                        "symbols": [
                            { "s": "BINANCE:BTCUSDT", "d": "Bitcoin" },
                            { "s": "BINANCE:ETHUSDT", "d": "Ethereum" },
                            { "s": "BINANCE:SOLUSDT", "d": "Solana" },
                            { "s": "BINANCE:XRPUSDT", "d": "Ripple" },
                            { "s": "BINANCE:ADAUSDT", "d": "Cardano" }
                        ]
                    }
                ]
            };
            script.innerHTML = JSON.stringify(config);
            container.appendChild(script);
        }

        function loadWidgets() {
            var theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            initTradingView();
            renderMarketOverview(theme);
        }

        loadWidgets();

        // Live Real-Time Crypto Price & Conversion Ticker
        var userBtcFund = {{ (float) $u_info->btc_fund }};
        function fetchLiveCryptoPrices() {
            fetch('https://api.binance.com/api/v3/ticker/price?symbol=BTCUSDT')
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data && data.price) {
                        var btcPrice = parseFloat(data.price);
                        var btcUsdVal = userBtcFund * btcPrice;
                        
                        var btcRateEl = document.getElementById('live-btc-rate');
                        var btcValEl = document.getElementById('live-btc-value');
                        
                        if (btcRateEl) btcRateEl.textContent = btcPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' USDT';
                        if (btcValEl) btcValEl.textContent = btcUsdVal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' USDT';
                    }
                })
                .catch(function(err) {
                    console.log('Live price fetch fallback:', err);
                });
        }

        fetchLiveCryptoPrices();
        setInterval(fetchLiveCryptoPrices, 15000);

        // Handle reactive theme transitions
        window.addEventListener('themechange', function (e) {
            if (typeof TradingView !== 'undefined') {
                renderWidget(e.detail.theme);
            }
            renderMarketOverview(e.detail.theme);
        });

        // Re-init on navigate
        document.addEventListener('ncs:navigated', loadWidgets);
    })();
</script>
@endpush
