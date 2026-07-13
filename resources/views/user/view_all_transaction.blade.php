@extends('layouts.app')

@section('title', 'All Transactions')
@section('page-title', 'All Transactions')
@section('page-subtitle', 'Complete record of your account activity')

@section('content')
    @php
        $statusStyles = [
            'Credit'  => ['badge-positive', 'text-positive', '+'],
            'Debit'   => ['badge-muted',    'text-content',  '-'],
            'Pending' => ['badge-warning',  'text-content',  ''],
            'Reject'  => ['badge-negative', 'text-negative', ''],
        ];
    @endphp

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-line">
            <h2 class="text-base font-semibold">{{ $trans_data->count() }} transactions</h2>
            <a href="/export_history" class="btn-outline text-xs">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                Export PDF
            </a>
        </div>
        @if ($trans_data->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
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
                        @foreach ($trans_data as $t)
                            @php $st = $statusStyles[$t->status] ?? ['badge-muted', 'text-content', '']; @endphp
                            <tr class="hover:bg-surface transition-colors">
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
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="book" class="h-7 w-7"/></span>
                <p class="text-sm font-medium">No transactions yet</p>
            </div>
        @endif
    </div>
@endsection
