@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Your portfolio at a glance')

@section('content')
    @php
        $total   = (float) $totalFundsInUsd;
        $usdtUsd = (float) $u_info->usdt_fund;              // USDT is 1:1 USD
        $btcUsd  = max(0, $total - $usdtUsd);               // remainder of total = BTC in USD
        $btcPct  = $total > 0 ? round($btcUsd / $total * 100) : 0;
        $usdtPct = $total > 0 ? 100 - $btcPct : 0;
        $dash    = $total > 0 ? $btcPct : 0;                // donut segment (circumference = 100)

        $assets = [
            ['BTC', 'Bitcoin',  '₿', $u_info->btc_fund],
            ['ETH', 'Ethereum', 'Ξ', $u_info->eth_fund],
            ['USDT','Tether',   '₮', $u_info->usdt_fund],
        ];

        $stats = [
            ['Available balance', $u_info->balance,  'wallet'],
            ['Total deposits',    $u_info->deposite, 'transfer'],
            ['Invested',          $u_info->funded,   'chart'],
            ['Earnings',          $u_info->Earning,  'pie'],
        ];

        $statusStyles = [
            'Credit'  => ['badge-positive', 'text-positive', '+'],
            'Debit'   => ['badge-muted',    'text-content',  '-'],
            'Pending' => ['badge-warning',  'text-content',  ''],
            'Reject'  => ['badge-negative', 'text-negative', ''],
        ];
    @endphp

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
        </div>
    @endif

    @unless($u_info->isKycVerified())
        <div class="mb-5 flex flex-col gap-3 rounded-2xl border border-warning/30 bg-warning/10 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-warning/15 text-warning"><x-icon name="lock" class="h-5 w-5"/></span>
                <div><p class="font-semibold">Verification required</p><p class="text-xs text-muted">Deposits remain available. Verify identity and address to unlock transfers and withdrawals.</p></div>
            </div>
            <a href="/authentication" class="btn-primary shrink-0">Complete verification</a>
        </div>
    @endunless

    {{-- Row 1: balance hero + allocation --}}
    <div class="grid gap-5 lg:grid-cols-3" data-portfolio data-btc-balance="{{ (float) $u_info->btc_fund }}" data-usdt-balance="{{ $usdtUsd }}">
        {{-- Hero --}}
        <div class="lg:col-span-2 relative overflow-hidden rounded-3xl p-6 sm:p-8 bg-brand-gradient shadow-glow-lg">
            <div class="absolute -top-16 -right-10 h-56 w-56 rounded-full bg-white/15 blur-3xl"></div>
            <div class="relative flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-white/80 text-sm font-medium">Total balance</p>
                    <p data-total-balance class="tnum text-white text-4xl sm:text-5xl font-display font-extrabold mt-2">${{ number_format($total, 2) }}</p>
                    <p class="text-white/75 text-sm mt-3">Welcome back{{ $u_info->name ? ', ' . \Illuminate\Support\Str::before($u_info->name, ' ') : '' }} 👋</p>
                </div>
                @if($u_info->status === 'Active')
                    <span class="badge bg-white/20 text-white">● Active</span>
                @endif
            </div>
            <div class="relative mt-7 grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap">
                <a href="/deposite_funds" class="btn bg-white text-primary hover:bg-white/90 flex-1 sm:flex-none sm:px-6"><x-icon name="plus" class="h-4 w-4"/> Deposit</a>
                @if($u_info->isKycVerified())
                    <a href="/withraw_funds" class="btn bg-white/15 text-white hover:bg-white/25 flex-1 sm:flex-none sm:px-6">Withdraw</a>
                    <a href="/transfer" class="btn bg-white/15 text-white hover:bg-white/25 flex-1 sm:flex-none sm:px-6">Transfer</a>
                @else
                    <a href="/authentication" title="Complete verification to withdraw" class="btn bg-black/15 text-white/80 hover:bg-black/25 flex-1 sm:flex-none sm:px-6"><x-icon name="lock" class="h-4 w-4"/> Withdraw</a>
                    <a href="/authentication" title="Complete verification to transfer" class="btn bg-black/15 text-white/80 hover:bg-black/25 flex-1 sm:flex-none sm:px-6"><x-icon name="lock" class="h-4 w-4"/> Transfer</a>
                @endif
            </div>
        </div>

        {{-- Allocation --}}
        <div class="card p-6">
            <h3 class="text-base font-semibold">Portfolio allocation</h3>
            @if((float) $u_info->btc_fund > 0 || $usdtUsd > 0)
                <div class="mt-4 flex items-center gap-6">
                    <div class="relative grid place-items-center">
                        <svg class="h-28 w-28 -rotate-90" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="var(--c-accent)" stroke-width="4"/>
                            <circle data-btc-allocation cx="18" cy="18" r="15.915" fill="none" stroke="var(--c-primary)" stroke-width="4"
                                    stroke-dasharray="{{ $dash }} {{ 100 - $dash }}" stroke-dashoffset="0"/>
                        </svg>
                        <div class="absolute text-center">
                            <p class="tnum text-lg font-display font-bold">100%</p>
                        </div>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-primary"></span>
                            <span class="text-muted">BTC</span>
                            <span data-btc-percent class="ml-auto font-semibold tnum">{{ $btcPct }}%</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-accent"></span>
                            <span class="text-muted">USDT</span>
                            <span data-usdt-percent class="ml-auto font-semibold tnum">{{ $usdtPct }}%</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="mt-6 flex flex-col items-center justify-center py-8 text-center">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="pie" class="h-7 w-7"/></span>
                    <p class="text-sm text-muted">No funds yet.</p>
                    <a href="/deposite_funds" class="btn-outline mt-4 text-xs">Make your first deposit</a>
                </div>
            @endif
        </div>
    </div>

    {{-- Row 2: stats --}}
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 mt-5">
        @foreach ($stats as $s)
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="{{ $s[2] }}" class="h-5 w-5"/></span>
                <p class="text-sm text-muted">{{ $s[0] }}</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3">${{ number_format((float) $s[1], 2) }}</p>
        </div>
        @endforeach
    </div>

    {{-- Row 3: assets --}}
    <div class="grid gap-5 sm:grid-cols-3 mt-5">
        @foreach ($assets as $a)
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-primary-soft text-primary text-lg font-bold">{{ $a[2] }}</span>
                    <div>
                        <p class="text-sm font-semibold">{{ $a[1] }}</p>
                        <p class="text-xs text-muted">{{ $a[0] }}</p>
                    </div>
                </div>
                <a href="/deposite_funds" class="grid h-8 w-8 place-items-center rounded-lg text-muted hover:text-primary hover:bg-primary-soft" aria-label="Deposit {{ $a[0] }}"><x-icon name="plus" class="h-4 w-4"/></a>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-4">{{ rtrim(rtrim(number_format((float) $a[3], 8, '.', ','), '0'), '.') ?: '0' }}</p>
        </div>
        @endforeach
    </div>

    {{-- Row 4: recent transactions --}}
    <div class="card mt-5 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-line">
            <h2 class="text-base font-semibold">Recent transactions</h2>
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
                            @php $st = $statusStyles[$transaction->status] ?? ['badge-muted', 'text-content', '']; @endphp
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary"><x-icon name="transfer" class="h-4 w-4"/></span>
                                        <div class="min-w-0">
                                            <p class="font-medium truncate">{{ $transaction->subject ?: 'Transaction' }}</p>
                                            @if($transaction->currency)<p class="text-xs text-muted uppercase">{{ $transaction->currency }}</p>@endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-muted whitespace-nowrap tnum">{{ \Carbon\Carbon::parse($transaction->created_at)->format('M d, Y · H:i') }}</td>
                                <td class="px-5 py-4 font-semibold tnum {{ $st[1] }}">{{ $st[2] }}${{ number_format((float) $transaction->amount, 2) }}</td>
                                <td class="px-5 py-4 text-right"><span class="{{ $st[0] }}">{{ $transaction->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="book" class="h-7 w-7"/></span>
                <p class="text-sm font-medium">No transactions yet</p>
                <p class="text-xs text-muted mt-1">Your activity will appear here once you make a deposit.</p>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var portfolio = document.querySelector('[data-portfolio]');
        if (!portfolio) return;

        var btcBalance = Number(portfolio.dataset.btcBalance || 0);
        var usdtBalance = Number(portfolio.dataset.usdtBalance || 0);
        if (btcBalance <= 0) return;

        fetch('/api/btc-price', {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                var price = Number(data.price || 0);
                if (price <= 0) return;

                var btcUsd = btcBalance * price;
                var total = btcUsd + usdtBalance;
                var btcPercent = total > 0 ? Math.round(btcUsd / total * 100) : 0;
                var usdtPercent = 100 - btcPercent;
                var totalElement = portfolio.querySelector('[data-total-balance]');
                var circle = portfolio.querySelector('[data-btc-allocation]');

                if (totalElement) {
                    totalElement.textContent = '$' + total.toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
                if (circle) circle.setAttribute('stroke-dasharray', btcPercent + ' ' + usdtPercent);
                if (portfolio.querySelector('[data-btc-percent]')) portfolio.querySelector('[data-btc-percent]').textContent = btcPercent + '%';
                if (portfolio.querySelector('[data-usdt-percent]')) portfolio.querySelector('[data-usdt-percent]').textContent = usdtPercent + '%';
            })
            .catch(function () {});
    })();
</script>
@endpush
