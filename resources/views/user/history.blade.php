@extends('layouts.app')

@section('title', 'Transaction History')
@section('page-title', 'Transaction History')
@section('page-subtitle', 'A complete record of your account activity')

@section('content')
    @php
        $statusStyles = [
            'Credit'  => ['badge-positive', 'text-positive', '+'],
            'Debit'   => ['badge-muted',    'text-content',  '-'],
            'Pending' => ['badge-warning',  'text-content',  ''],
            'Reject'  => ['badge-negative', 'text-negative', ''],
        ];
        $credited = $data->where('status', 'Credit')->sum(fn ($t) => (float) $t->amount);
        $debited  = $data->where('status', 'Debit')->sum(fn ($t) => (float) $t->amount);
        $cardOrders = $cardOrders ?? collect();
    @endphp

    {{-- Summary --}}
    <div class="grid gap-5 sm:grid-cols-2 mb-6">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-positive/15 text-positive"><x-icon name="arrow-up-right" class="h-5 w-5 rotate-180"/></span>
                <p class="text-sm text-muted">Total credited</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3 text-positive">+{{ number_format($credited, 2) }} USDT</p>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-negative/15 text-negative"><x-icon name="arrow-up-right" class="h-5 w-5"/></span>
                <p class="text-sm text-muted">Total debited</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3">-{{ number_format($debited, 2) }} USDT</p>
        </div>
    </div>

    {{-- Filter bar & Table --}}
    <div class="card overflow-hidden w-full">
        <div class="flex flex-col gap-3 border-b border-line px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative sm:w-64">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-faint"><x-icon name="search" class="h-4 w-4"/></span>
                <input type="text" id="tx-search" placeholder="Search transactions…" class="input pl-10 py-2 text-sm">
            </div>
            <div class="seg overflow-x-auto no-scrollbar" id="tx-filter">
                <button type="button" class="seg-tab tab-active whitespace-nowrap" data-filter="all">All</button>
                <button type="button" class="seg-tab whitespace-nowrap" data-filter="Credit">Credit</button>
                <button type="button" class="seg-tab whitespace-nowrap" data-filter="Debit">Debit</button>
                <button type="button" class="seg-tab whitespace-nowrap" data-filter="Pending">Pending</button>
                <button type="button" class="seg-tab whitespace-nowrap" data-filter="Reject">Rejected</button>
            </div>
        </div>

        @if ($data->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="tx-table">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                            <th class="px-5 py-3 font-semibold">Transaction</th>
                            <th class="px-5 py-3 font-semibold">Reference</th>
                            <th class="px-5 py-3 font-semibold">Amount</th>
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($data as $t)
                            @php
                                $st = $statusStyles[$t->status] ?? ['badge-muted', 'text-content', ''];
                                $rawCurr = strtoupper($t->currency ?: 'USDT');
                                if (in_array($rawCurr, ['USDTTRC20', 'USDT-TRC20', 'USDT', 'BANK WIRE', 'BANK_WIRE', 'USD'])) {
                                    $currDisp = 'USDT';
                                } elseif (in_array($rawCurr, ['BTC', 'BITCOIN'])) {
                                    $currDisp = 'BTC';
                                } elseif (in_array($rawCurr, ['ETH', 'ETHEREUM'])) {
                                    $currDisp = 'ETH';
                                } else {
                                    $currDisp = $rawCurr;
                                }
                                $rawAmt = (float) $t->amount;
                                if ($currDisp === 'BTC') {
                                    $dispAmt = ($rawAmt > 2) ? number_format($rawAmt / ($btcPrice ?? 64350), 6) . ' BTC' : number_format($rawAmt, 6) . ' BTC';
                                } elseif ($currDisp === 'ETH') {
                                    $dispAmt = ($rawAmt > 10) ? number_format($rawAmt / 3400, 4) . ' ETH' : number_format($rawAmt, 4) . ' ETH';
                                } else {
                                    $dispAmt = number_format($rawAmt, 2) . ' USDT';
                                }
                            @endphp
                            <tr class="tx-row hover:bg-surface transition-colors"
                                data-status="{{ $t->status }}"
                                data-search="{{ strtolower(($t->subject ?? '') . ' ' . ($t->tr_id ?? '') . ' ' . $currDisp) }}">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary"><x-icon name="transfer" class="h-4 w-4"/></span>
                                        <div class="min-w-0">
                                            <p class="font-medium truncate">{{ $t->subject ?: 'Transaction' }}</p>
                                            <p class="text-xs text-muted uppercase font-bold tracking-wider mt-0.5">{{ $currDisp }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-muted whitespace-nowrap">{{ $t->tr_id ?: '—' }}</td>
                                <td class="px-5 py-4 font-semibold tnum {{ $st[1] }}">{{ $st[2] }}{{ $dispAmt }}</td>
                                <td class="px-5 py-4 text-muted whitespace-nowrap tnum">{{ \Carbon\Carbon::parse($t->created_at)->format('M d, Y · H:i') }}</td>
                                <td class="px-5 py-4 text-right"><span class="{{ $st[0] }}">{{ $t->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="tx-empty" class="hidden py-14 text-center text-sm text-muted">No transactions match your filters.</div>
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="book" class="h-7 w-7"/></span>
                <p class="text-sm font-medium">No transactions yet</p>
                <p class="text-xs text-muted mt-1">Your activity will appear here once you start using your account.</p>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var search = document.getElementById('tx-search');
        var filterBar = document.getElementById('tx-filter');
        var rows = Array.prototype.slice.call(document.querySelectorAll('.tx-row'));
        var empty = document.getElementById('tx-empty');
        if (!rows.length) return;
        var activeStatus = 'all';

        function apply() {
            var term = (search.value || '').trim().toLowerCase();
            var visible = 0;
            rows.forEach(function (row) {
                var okStatus = activeStatus === 'all' || row.getAttribute('data-status') === activeStatus;
                var okSearch = !term || row.getAttribute('data-search').indexOf(term) !== -1;
                var show = okStatus && okSearch;
                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            empty.classList.toggle('hidden', visible !== 0);
        }

        search.addEventListener('input', apply);
        filterBar.querySelectorAll('[data-filter]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                filterBar.querySelectorAll('[data-filter]').forEach(function (b) { b.classList.remove('tab-active'); });
                btn.classList.add('tab-active');
                activeStatus = btn.getAttribute('data-filter');
                apply();
            });
        });
    })();
</script>
@endpush
