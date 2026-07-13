@extends('layouts.app')

@section('title', 'All Withdrawals')
@section('page-title', 'All Withdrawals')
@section('page-subtitle', 'Your withdrawal history')

@section('content')
    @php
        $statusMap = [
            0 => ['Pending',   'badge-warning'],
            1 => ['Completed', 'badge-positive'],
            2 => ['Pending',   'badge-warning'],
            3 => ['Rejected',  'badge-negative'],
        ];
        $completedTotal = $data->where('status', 1)->sum(fn ($d) => (float) $d->amount);
    @endphp

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Summary --}}
    <div class="grid gap-5 sm:grid-cols-3 mb-6">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="transfer" class="h-5 w-5"/></span>
                <p class="text-sm text-muted">Total withdrawn</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3">${{ number_format($completedTotal, 2) }}</p>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="book" class="h-5 w-5"/></span>
                <p class="text-sm text-muted">Total records</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3">{{ $data->count() }}</p>
        </div>
        <div class="card p-5 flex items-center justify-between">
            <div>
                <p class="text-sm text-muted">New withdrawal</p>
                <p class="text-xs text-faint mt-1">Request a payout</p>
            </div>
            <a href="/withraw_funds" class="btn-primary">Withdraw</a>
        </div>
    </div>

    {{-- Table --}}
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-line">
            <h2 class="text-base font-semibold">Withdrawal history</h2>
        </div>
        @if ($data->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                            <th class="px-5 py-3 font-semibold">Transaction ID</th>
                            <th class="px-5 py-3 font-semibold">Amount</th>
                            <th class="px-5 py-3 font-semibold">Destination</th>
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($data as $w)
                            @php $st = $statusMap[(int) $w->status] ?? ['Unknown', 'badge-muted']; @endphp
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-4 font-mono text-xs text-muted whitespace-nowrap">{{ $w->transaction_id ?: '—' }}</td>
                                <td class="px-5 py-4 font-semibold tnum">${{ number_format((float) $w->amount, 2) }}</td>
                                <td class="px-5 py-4 max-w-[220px] truncate">{{ $w->name ?: '—' }}</td>
                                <td class="px-5 py-4 text-muted whitespace-nowrap tnum">{{ \Carbon\Carbon::parse($w->created_at)->format('M d, Y · H:i') }}</td>
                                <td class="px-5 py-4 text-right"><span class="{{ $st[1] }}">{{ $st[0] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="transfer" class="h-7 w-7"/></span>
                <p class="text-sm font-medium">No withdrawals yet</p>
                <p class="text-xs text-muted mt-1 mb-5">Your withdrawal history will appear here.</p>
                <a href="/withraw_funds" class="btn-primary">Request a withdrawal</a>
            </div>
        @endif
    </div>
@endsection
