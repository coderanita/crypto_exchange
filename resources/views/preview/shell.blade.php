@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back — here’s your portfolio at a glance')

@section('content')
    {{-- Balance + quick stats --}}
    <div class="grid gap-5 lg:grid-cols-3">
        <div class="relative overflow-hidden rounded-3xl p-6 bg-brand-gradient shadow-glow-lg">
            <div class="absolute -top-10 -right-10 h-40 w-40 rounded-full bg-white/15 blur-2xl"></div>
            <p class="text-white/80 text-sm font-medium">Total balance</p>
            <p class="tnum text-white text-4xl font-display font-extrabold mt-2">$47,411.00</p>
            <div class="mt-4 flex items-center gap-2">
                <span class="badge bg-white/20 text-white">▲ 3.22%</span>
                <span class="text-white/70 text-xs">last 24h</span>
            </div>
            <div class="mt-5 flex gap-2">
                <a href="/deposite_funds" class="btn bg-white/95 text-primary hover:bg-white flex-1">Deposit</a>
                <a href="/withraw_funds" class="btn bg-white/15 text-white hover:bg-white/25 flex-1">Withdraw</a>
            </div>
        </div>

        @foreach ([['Ethereum','ETH','Ξ','21.77225','+1.9%','badge-positive'],['US Dollar','USD','$','47,411.00','0.0%','badge-muted'],['Bitcoin','BTC','₿','0.60645','+2.4%','badge-positive'],['Euro','EUR','€','40,782.10','-0.4%','badge-negative']] as $a)
        <div class="card p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary text-lg font-bold">{{ $a[2] }}</span>
                    <div>
                        <p class="text-sm font-semibold">{{ $a[0] }}</p>
                        <p class="text-xs text-muted">{{ $a[1] }}</p>
                    </div>
                </div>
                <span class="{{ $a[5] }}">{{ $a[4] }}</span>
            </div>
            <p class="tnum text-2xl font-display font-bold">{{ $a[3] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Recent transactions --}}
    <div class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-line">
            <h2 class="text-base font-semibold">Recent transactions</h2>
            <a href="/history" class="text-xs font-semibold text-primary hover:underline">View all</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-muted bg-surface">
                        <th class="px-5 py-3 font-semibold">Date</th>
                        <th class="px-5 py-3 font-semibold">Amount</th>
                        <th class="px-5 py-3 font-semibold">Wallet</th>
                        <th class="px-5 py-3 font-semibold">Method</th>
                        <th class="px-5 py-3 font-semibold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ([['Approved','badge-positive','+47,411.00','text-positive'],['Pending','badge-warning','+1,200.00','text-content'],['Rejected','badge-negative','-500.00','text-negative']] as $r)
                    <tr class="hover:bg-surface transition-colors">
                        <td class="px-5 py-4 text-muted tnum whitespace-nowrap">06.01.2026 14:13</td>
                        <td class="px-5 py-4 font-semibold tnum {{ $r[3] }}">{{ $r[2] }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">Main USD</td>
                        <td class="px-5 py-4 text-muted whitespace-nowrap">Crypto-Payer</td>
                        <td class="px-5 py-4 text-right"><span class="{{ $r[1] }}">{{ $r[0] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-6 text-center text-xs text-faint">Layout shell preview · Phase 0 · Task 0.2 — sample data only</p>
@endsection
