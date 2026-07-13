@extends('layouts.app')

@section('title', 'All Transfers')
@section('page-title', 'All Transfers')
@section('page-subtitle', 'Your fund transfer history')

@section('content')
    @php
        $statusMap = [
            0 => ['Pending',   'badge-warning'],
            1 => ['Completed', 'badge-positive'],
            2 => ['Failed',    'badge-negative'],
        ];
        $sentTotal = $data->where('status', 1)->sum(fn ($t) => (float) $t->amount);
    @endphp

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Summary --}}
    <div class="grid gap-5 sm:grid-cols-3 mb-6">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="transfer" class="h-5 w-5"/></span>
                <p class="text-sm text-muted">Total sent</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3">${{ number_format($sentTotal, 2) }}</p>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="book" class="h-5 w-5"/></span>
                <p class="text-sm text-muted">Total transfers</p>
            </div>
            <p class="tnum text-2xl font-display font-bold mt-3">{{ $data->count() }}</p>
        </div>
        <div class="card p-5 flex items-center justify-between">
            <div>
                <p class="text-sm text-muted">New transfer</p>
                <p class="text-xs text-faint mt-1">Send funds to a user</p>
            </div>
            <a href="/transfer" class="btn-primary"><x-icon name="transfer" class="h-4 w-4"/> Transfer</a>
        </div>
    </div>

    {{-- Table --}}
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-line">
            <h2 class="text-base font-semibold">Transfer history</h2>
        </div>
        @if ($data->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                            <th class="px-5 py-3 font-semibold">Recipient</th>
                            <th class="px-5 py-3 font-semibold">Transaction ID</th>
                            <th class="px-5 py-3 font-semibold">Amount</th>
                            <th class="px-5 py-3 font-semibold">Date</th>
                            <th class="px-5 py-3 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($data as $t)
                            @php $st = $statusMap[(int) $t->status] ?? ['Unknown', 'badge-muted']; @endphp
                            <tr class="hover:bg-surface transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary"><x-icon name="user" class="h-4 w-4"/></span>
                                        <div class="min-w-0">
                                            <p class="font-medium truncate">{{ $t->receiver_name ?: 'User' }}</p>
                                            <p class="text-xs text-muted truncate">{{ $t->receiver_email ?: ('#' . $t->receiver_user_id) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-mono text-xs text-muted whitespace-nowrap">{{ $t->transaction_id ?: '—' }}</td>
                                <td class="px-5 py-4 font-semibold tnum text-negative">-${{ number_format((float) $t->amount, 2) }}</td>
                                <td class="px-5 py-4 text-muted whitespace-nowrap tnum">{{ \Carbon\Carbon::parse($t->created_at)->format('M d, Y · H:i') }}</td>
                                <td class="px-5 py-4 text-right"><span class="{{ $st[1] }}">{{ $st[0] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <span class="grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-3"><x-icon name="transfer" class="h-7 w-7"/></span>
                <p class="text-sm font-medium">No transfers yet</p>
                <p class="text-xs text-muted mt-1 mb-5">Your transfer history will appear here.</p>
                <a href="/transfer" class="btn-primary">Make a transfer</a>
            </div>
        @endif
    </div>
@endsection
