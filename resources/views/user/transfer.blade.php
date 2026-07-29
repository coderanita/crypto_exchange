@php
    use App\Models\User;
    $u_info = User::find(session('s_user')['id']);
@endphp

@extends('layouts.app')
@section('title', 'Fund Transfer')
@section('page-title', 'Fund Transfer')
@section('page-subtitle', 'Send funds instantly to another user')

@section('content')
    @php
        $authUser = $authenticatedUser ?? $u_info ?? null;
        if (!$authUser && session()->has('s_user')) {
            $authUser = \App\Models\User::find(session('s_user')['id']);
        }
        $btcPrice = app(\App\Services\CryptoPriceService::class)->cached();
        $cryptoUsd = ((float) ($authUser->btc_fund ?? 0) * $btcPrice) + (float) ($authUser->usdt_fund ?? 0);
        $balance = (float) ($authUser->balance ?? 0) + $cryptoUsd;
    @endphp

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Form --}}
        <div class="lg:col-span-2 card p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="transfer" class="h-6 w-6"/></span>
                <div>
                    <h3 class="font-bold text-lg">Send funds</h3>
                    <p class="text-xs text-muted">Transfer by email or account ID</p>
                </div>
            </div>

            <form action="/transfer" method="POST" class="space-y-5" id="transfer-form">
                @csrf
                <input type="hidden" name="avl_balance" value="{{ $u_info->balance }}">

                <div>
                    <label for="receiver" class="field-label">Recipient</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint"><x-icon name="user" class="h-[18px] w-[18px]"/></span>
                        <input type="text" name="receiver" id="receiver" value="{{ old('receiver') }}"
                               placeholder="Email address or account ID" class="input pl-11" required>
                    </div>
                    <p class="mt-1.5 text-xs text-faint">Enter the recipient’s registered email or their account ID.</p>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="amountInput" class="field-label mb-0">Amount (USD)</label>
                        <button type="button" id="max-btn" class="text-xs font-semibold text-primary hover:underline">Max</button>
                    </div>
                    <input type="number" step="0.01" min="1" name="amount" id="amountInput" value="{{ old('amount') }}"
                           placeholder="0.00" class="input tnum text-lg" required>
                    <p id="amount-error" class="mt-1.5 hidden text-xs text-negative">Amount exceeds your available balance.</p>
                </div>

                <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Continue</button>
                <p class="text-center text-xs text-faint">You’ll review the recipient before the transfer is sent.</p>
            </form>
        </div>

        {{-- Balance card --}}
        <div class="relative overflow-hidden rounded-3xl p-6 bg-brand-gradient shadow-glow-lg h-fit">
            <div class="absolute -top-12 -right-10 h-40 w-40 rounded-full bg-white/15 blur-2xl"></div>
            <p class="text-white/80 text-sm font-medium">Available balance</p>
            <p class="tnum text-white text-3xl sm:text-4xl font-display font-extrabold mt-2">${{ number_format($balance, 2) }}</p>
            <div class="mt-6 space-y-3 text-sm text-white/85">
                <div class="flex items-center gap-2"><x-icon name="transfer" class="h-4 w-4"/> Instant internal transfers</div>
                <div class="flex items-center gap-2"><x-icon name="shield" class="h-4 w-4"/> Zero transfer fees</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var balance = {{ $balance ?: 0 }};
        var amount = document.getElementById('amountInput');
        var amountErr = document.getElementById('amount-error');
        var form = document.getElementById('transfer-form');
        function over() { return parseFloat(amount.value || '0') > balance; }
        amount.addEventListener('input', function () { amountErr.classList.toggle('hidden', !over()); });
        document.getElementById('max-btn').addEventListener('click', function () { amount.value = balance.toFixed(2); amountErr.classList.add('hidden'); });
        form.addEventListener('submit', function (e) { if (over()) { e.preventDefault(); amountErr.classList.remove('hidden'); amount.focus(); } });
    })();
</script>
@endpush
