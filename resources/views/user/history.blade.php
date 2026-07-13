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
    <div class="grid gap-5 sm:grid-cols-3 mb-6">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-positive/15 text-positive"><x-icon name="arrow-up-right" class="h-5 w-5 rotate-180"/></span>
                <p class="text-sm text-muted">Total credited</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3 text-positive">+${{ number_format($credited, 2) }}</p>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-negative/15 text-negative"><x-icon name="arrow-up-right" class="h-5 w-5"/></span>
                <p class="text-sm text-muted">Total debited</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3">-${{ number_format($debited, 2) }}</p>
        </div>
        <div class="card p-5 flex items-center justify-between">
            <div>
                <p class="text-sm text-muted">{{ $data->count() }} transactions</p>
                <p class="text-xs text-faint mt-1">Download a full statement</p>
            </div>
            <a href="/export_history" class="btn-outline">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                Export PDF
            </a>
        </div>
    </div>

    @if($cardOrders->isNotEmpty())
        <div class="card mb-6 overflow-hidden">
            <div class="flex flex-col gap-3 border-b border-line px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="eyebrow mb-1">Card purchases</p>
                    <h2 class="font-semibold">Transak Bitcoin orders</h2>
                    <p class="mt-1 text-xs text-muted">Fiat purchases delivered to your linked BTC wallet.</p>
                </div>
                <a href="/deposite_funds" class="btn-outline text-xs">Buy Bitcoin</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-surface text-left text-xs uppercase tracking-wider text-muted">
                            <th class="px-5 py-3 font-semibold">Purchase</th>
                            <th class="px-5 py-3 font-semibold">Order reference</th>
                            <th class="px-5 py-3 font-semibold">BTC received</th>
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 text-right font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($cardOrders as $cardOrder)
                            @php
                                $cardComplete = $cardOrder->status === 'COMPLETED';
                                $cardFailed = in_array($cardOrder->status, ['FAILED', 'CANCELLED', 'EXPIRED', 'REFUNDED', 'SESSION_FAILED'], true);
                            @endphp
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                                        </span>
                                        <div>
                                            <p class="font-medium">{{ $cardOrder->fiat_currency }} {{ number_format((float) $cardOrder->fiat_amount, 2) }}</p>
                                            <p class="mt-0.5 text-xs text-muted">Debit / credit card</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-muted">{{ $cardOrder->transak_order_id ?: $cardOrder->partner_order_id }}</td>
                                <td class="px-5 py-4 font-semibold tnum">{{ $cardOrder->crypto_amount ? number_format((float) $cardOrder->crypto_amount, 8).' BTC' : 'Pending' }}</td>
                                <td class="px-5 py-4 whitespace-nowrap text-muted tnum">{{ $cardOrder->created_at->format('M d, Y · H:i') }}</td>
                                <td class="px-5 py-4 text-right"><span class="{{ $cardComplete ? 'badge-positive' : ($cardFailed ? 'badge-negative' : 'badge-warning') }}">{{ str_replace('_', ' ', $cardOrder->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Filter bar --}}
    <div class="card overflow-hidden">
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
                            @php $st = $statusStyles[$t->status] ?? ['badge-muted', 'text-content', '']; @endphp
                            <tr class="tx-row hover:bg-surface transition-colors"
                                data-status="{{ $t->status }}"
                                data-search="{{ strtolower(($t->subject ?? '') . ' ' . ($t->tr_id ?? '') . ' ' . ($t->currency ?? '')) }}">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary"><x-icon name="transfer" class="h-4 w-4"/></span>
                                        <div class="min-w-0">
                                            <p class="font-medium truncate">{{ $t->subject ?: 'Transaction' }}</p>
                                            @if($t->currency)<p class="text-xs text-muted uppercase">{{ $t->currency }}</p>@endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-muted whitespace-nowrap">{{ $t->tr_id ?: '—' }}</td>
                                <td class="px-5 py-4 font-semibold tnum {{ $st[1] }}">{{ $st[2] }}${{ number_format((float) $t->amount, 2) }}</td>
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
