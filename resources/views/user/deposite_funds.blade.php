@php
    use App\Models\User;
    use App\Models\Accesscontrol;
    use App\Models\Bank;
    use App\Models\Wallet;
    use App\Models\TransakOrder;
    use App\Models\CompanyWallet;

    $p_data = User::where('id', session('s_user')['id'])->first();
    $a_c    = Accesscontrol::where('id', 1)->first();
    $data   = User::where('user_id', session('s_user')['user_id'])->first();
    $bank   = Bank::find(1);
    $usdtCompanyWallet = CompanyWallet::where('currency', 'USDT')->first();
    $btcWallet = Wallet::where('user_id', session('s_user')['user_id'])
        ->where('currency', 'btc')
        ->latest('id')
        ->first();
    $cardOrders = TransakOrder::where('user_id', session('s_user')['user_id'])
        ->latest('created_at')
        ->limit(3)
        ->get();

    // NOTE: the `crypto` / `bank_wire` toggle columns don't exist in the
    // access_control schema (=> null). `extra2` is the real deposit gate.
    // Treat an absent/null toggle as ENABLED so deposits work; only an explicit
    // 0 disables a method (honours the column if it's ever added).
    $isOn     = fn ($v) => !($v === 0 || $v === '0');
    $cryptoOn = $a_c && $isOn($a_c->crypto);
    $bankOn   = $a_c && $isOn($a_c->bank_wire);
@endphp

@extends('layouts.app')
@section('title', 'Deposit Funds')
@section('page-title', 'Deposit Funds')
@section('page-subtitle', 'Add funds to your account')

@section('content')
@if (session('success'))
    <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
        <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
    </div>
@endif

@if (!$a_c || $a_c->extra2 != 1 || (!$cryptoOn && !$bankOn))
    {{-- Deposits disabled via access control --}}
    <div class="card p-10 text-center max-w-lg mx-auto">
        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary mb-4"><x-icon name="wallet" class="h-7 w-7"/></span>
        <h2 class="text-lg font-bold">Deposits are currently unavailable</h2>
        <p class="text-muted text-sm mt-2">Please check back later or contact support if you need assistance.</p>
        <a href="/dashboard" class="btn-outline mt-6 inline-flex">Back to dashboard</a>
    </div>
@else
    <div class="mx-auto max-w-5xl" data-tabs>
        {{-- Method switcher --}}
        <div class="seg mb-6 max-w-full overflow-x-auto no-scrollbar">
            @if($cryptoOn)
                <button type="button" class="seg-tab" data-tab-btn="crypto" data-tab-active>
                    <x-icon name="wallet" class="h-4 w-4"/> BTC
                </button>
                <button type="button" class="seg-tab" data-tab-btn="usdt">
                    <x-icon name="wallet" class="h-4 w-4 text-positive"/> USDT
                </button>
                <button type="button" class="seg-tab" data-tab-btn="card">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h2"/></svg>
                    Credit card
                </button>
            @endif
            @if($bankOn)
                <button type="button" class="seg-tab" data-tab-btn="bank" @if(!$cryptoOn) data-tab-active @endif>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M4 10h16M5 10l7-6 7 6M6 10v11M18 10v11M10 10v11M14 10v11"/></svg>
                    Bank Wire
                </button>
            @endif
        </div>

        {{-- ============ CRYPTO PANEL ============ --}}
        @if($cryptoOn)
        <div data-tab-panel="crypto">
            <div class="card overflow-hidden">
                <div class="h-1 bg-brand-gradient" aria-hidden="true"></div>
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-primary/20 bg-primary-soft text-primary shadow-soft">
                                <x-icon name="wallet" class="h-6 w-6"/>
                            </span>
                            <div>
                                <p class="mb-1 text-[11px] font-bold uppercase tracking-[0.18em] text-primary">Crypto deposit</p>
                                <h3 class="text-xl font-bold">Bitcoin receiving wallet</h3>
                                <p class="mt-1 text-sm text-muted">Your receiving address for secure BTC deposits.</p>
                            </div>
                        </div>
                        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-positive/20 bg-positive/10 px-3 py-1.5 text-xs font-semibold text-positive">
                            <span class="h-1.5 w-1.5 rounded-full bg-positive shadow-[0_0_10px_var(--c-positive)]" aria-hidden="true"></span>
                            Bitcoin network
                        </span>
                    </div>

                <div class="mt-7 rounded-xl border border-line bg-bg-elev p-5 text-sm space-y-2 shadow-soft">
                    <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.16em] text-faint">Deposit flow</p>
                    <p class="flex items-center gap-3 text-muted"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-primary-soft font-mono text-[10px] font-bold text-primary">01</span> Open your personal Bitcoin wallet.</p>
                    <p class="flex items-center gap-3 text-muted"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-primary-soft font-mono text-[10px] font-bold text-primary">02</span> Scan the QR code or copy the address.</p>
                    <p class="flex items-center gap-3 text-muted"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-primary-soft font-mono text-[10px] font-bold text-primary">03</span> Receive balance after network confirmation.</p>
                    <p class="mt-3 flex items-start gap-2 border-t border-line pt-3 text-xs leading-5 text-warning"><span aria-hidden="true">&#9888;</span> Send BTC only. Deposits sent through another network may be permanently lost.</p>
                </div>

                {{-- Blockonomics generates a fresh BTC address server-side. --}}
                <div id="btc-error" class="hidden mb-4 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative" role="alert"></div>

                @if(!$btcWallet)
                    <button type="button" id="generate-btc-address" class="btn-gradient mt-5 w-full py-3.5 text-[15px]">
                        <x-icon name="wallet" class="h-4 w-4"/>
                        <span id="generate-btc-label">Create my BTC deposit address</span>
                    </button>
                @endif

                <div id="btc-address-panel" class="{{ $btcWallet ? '' : 'hidden' }} mt-6 overflow-hidden rounded-xl border border-line bg-bg-elev" aria-live="polite">
                    <div class="flex flex-col gap-3 border-b border-line px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-content">Your Bitcoin deposit address</p>
                            <p class="mt-1 text-xs text-muted">Ready to receive BTC from any compatible wallet.</p>
                        </div>
                        <span class="inline-flex w-fit items-center gap-2 text-xs font-semibold text-positive">
                            <span class="h-1.5 w-1.5 rounded-full bg-positive" aria-hidden="true"></span>
                            Wallet active
                        </span>
                    </div>

                    <div class="grid gap-6 p-5 sm:p-6 lg:grid-cols-[auto_minmax(0,1fr)] lg:items-center">
                        <div class="relative mx-auto w-fit bg-white p-3 shadow-[0_18px_50px_-20px_rgba(0,0,0,0.75)]">
                            <span class="absolute -left-1 -top-1 h-5 w-5 border-l-2 border-t-2 border-primary" aria-hidden="true"></span>
                            <span class="absolute -right-1 -top-1 h-5 w-5 border-r-2 border-t-2 border-primary" aria-hidden="true"></span>
                            <span class="absolute -bottom-1 -left-1 h-5 w-5 border-b-2 border-l-2 border-primary" aria-hidden="true"></span>
                            <span class="absolute -bottom-1 -right-1 h-5 w-5 border-b-2 border-r-2 border-primary" aria-hidden="true"></span>
                            <img id="btc-qr" src="{{ $btcWallet?->qr ?? '' }}" alt="Bitcoin deposit address QR code" class="block h-44 w-44 bg-white [image-rendering:pixelated] sm:h-48 sm:w-48" width="192" height="192" decoding="async">
                        </div>

                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-faint">BTC address</p>
                            <div class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-stretch">
                                <input id="btc-address" type="text" readonly value="{{ $btcWallet?->address ?? '' }}" class="input tnum min-w-0 flex-1 font-mono text-xs sm:text-sm" aria-label="Bitcoin deposit address">
                                <button type="button" id="copy-btc-address" class="btn-outline shrink-0 px-4" aria-label="Copy Bitcoin deposit address">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    <span id="copy-btc-label">Copy address</span>
                                </button>
                            </div>
                            <div class="mt-4 flex items-start gap-2 border-t border-line pt-4 text-xs leading-5 text-muted">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
                                <p>This address is assigned to your account. Confirm the first and last characters before sending.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        @endif

        {{-- ============ CARD / TRANSAK PANEL ============ --}}
        @if($cryptoOn)
        <div data-tab-panel="card" class="hidden">
            <div class="card overflow-hidden">
                <div class="h-1 bg-brand-gradient" aria-hidden="true"></div>
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-primary/20 bg-primary-soft text-primary shadow-soft">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h2m2 0h2"/></svg>
                            </span>
                            <div>
                                <p class="mb-1 text-[11px] font-bold uppercase tracking-[0.18em] text-primary">Fiat on-ramp</p>
                                <h3 class="text-xl font-bold">Buy Bitcoin with a card</h3>
                                <p class="mt-1 text-sm text-muted">Pay by debit or credit card through secure BitPay checkout.</p>
                            </div>
                        </div>
                        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-line bg-bg-elev px-3 py-1.5 text-xs font-semibold text-muted">
                            <x-icon name="shield" class="h-3.5 w-3.5 text-positive" /> BitPay Secured
                        </span>
                    </div>

                    <div id="card-wallet-gate" class="{{ $btcWallet ? 'hidden' : '' }} mt-7 rounded-xl border border-warning/25 bg-warning/10 p-6 text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-warning/15 text-warning"><x-icon name="wallet" class="h-7 w-7"/></span>
                        <h4 class="mt-4 text-lg font-bold">Create your BTC wallet first</h4>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">A personal Bitcoin receiving address is required before buying Bitcoin with a card.</p>
                        <button type="button" id="open-crypto-wallet" class="btn-gradient mt-5 px-5">Generate BTC wallet</button>
                    </div>

                    <div id="card-payment-content" class="{{ $btcWallet ? '' : 'hidden' }} mt-7">
                        <div class="flex items-start gap-3 rounded-xl border border-positive/20 bg-positive/10 px-4 py-3.5 max-w-xl mx-auto">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-positive/15 text-positive"><x-icon name="shield" class="h-5 w-5"/></span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-content">Always use this generated BTC wallet</p>
                                <p class="mt-1 text-xs leading-5 text-muted">Your destination wallet address is automatically linked to your account.</p>
                                <code id="card-wallet-address" class="mt-2 block truncate font-mono text-xs text-positive">{{ $btcWallet?->address ?? '' }}</code>
                            </div>
                        </div>

                        <div class="mt-6 max-w-xl mx-auto rounded-xl border border-line bg-bg-elev p-6 sm:p-8">
                            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-faint">Purchase details</p>
                            <form id="card-payment-form" class="mt-4 space-y-5">
                                @csrf
                                <div>
                                    <label for="card-fiat-currency" class="field-label">Pay with</label>
                                    <div class="relative">
                                        <select id="card-fiat-currency" name="fiat_currency" class="select" required>
                                            <option value="USD">US Dollar (USD)</option>
                                            <option value="EUR">Euro (EUR)</option>
                                            <option value="GBP">British Pound (GBP)</option>
                                            <option value="INR">Indian Rupee (INR)</option>
                                        </select>
                                        <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                                    </div>
                                </div>
                                <div>
                                    <label for="card-fiat-amount" class="field-label">Amount</label>
                                    <div class="relative">
                                        <span id="card-currency-symbol" class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-sm font-semibold text-muted">$</span>
                                        <input id="card-fiat-amount" name="fiat_amount" type="number" min="10" max="10000" step="0.01" value="100" class="input pl-11 text-lg font-semibold tnum" required>
                                    </div>
                                    <p class="mt-1.5 text-xs text-faint">Your generated BTC receiving address will be automatically pre-filled in BitPay.</p>
                                </div>
                                <button id="card-payment-submit" type="submit" class="btn-gradient w-full py-3.5 text-sm font-semibold flex items-center justify-center gap-2">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                                    <span data-card-button-label>Continue to secure payment ↗</span>
                                </button>
                            </form>
                            <div id="card-payment-message" role="status" aria-live="polite" class="mt-4 hidden rounded-xl border px-4 py-3 text-sm"></div>
                            <div class="mt-5 space-y-2 border-t border-line pt-4 text-xs text-muted">
                                <p class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-positive"></span> Card processing powered securely by BitPay</p>
                                <p class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-positive"></span> Purchased BTC is delivered directly to your locked wallet</p>
                                <p class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-positive"></span> Opens in a new secure browser tab</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ============ USDT TRC20 MANUAL PANEL ============ --}}
        @if($cryptoOn)
        <div data-tab-panel="usdt" class="hidden">
            <div class="card overflow-hidden">
                <div class="h-1 bg-brand-gradient" aria-hidden="true"></div>
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-positive/20 bg-positive/10 text-positive shadow-soft">
                                <x-icon name="wallet" class="h-6 w-6"/>
                            </span>
                            <div>
                                <p class="mb-1 text-[11px] font-bold uppercase tracking-[0.18em] text-positive">Crypto Deposit</p>
                                <h3 class="text-xl font-bold">USDT ({{ $usdtCompanyWallet->network ?? 'TRC-20' }}) Deposit Wallet</h3>
                                <p class="mt-1 text-sm text-muted">Scan QR or copy address to transfer USDT, then submit your TxID below.</p>
                            </div>
                        </div>
                        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-positive/20 bg-positive/10 px-3 py-1.5 text-xs font-semibold text-positive">
                            <span class="h-1.5 w-1.5 rounded-full bg-positive shadow-[0_0_10px_var(--c-positive)]" aria-hidden="true"></span>
                            {{ $usdtCompanyWallet->network ?? 'TRC-20' }} Network
                        </span>
                    </div>

                    @if($usdtCompanyWallet && !empty($usdtCompanyWallet->address))
                        <div class="mt-6 grid gap-6 lg:grid-cols-[auto_minmax(0,1fr)] lg:items-center rounded-xl border border-line bg-bg-elev p-5 sm:p-6">
                            @if(!empty($usdtCompanyWallet->qr_code))
                                <div class="relative mx-auto w-fit bg-white p-3 shadow-[0_18px_50px_-20px_rgba(0,0,0,0.75)]">
                                    <span class="absolute -left-1 -top-1 h-5 w-5 border-l-2 border-t-2 border-primary" aria-hidden="true"></span>
                                    <span class="absolute -right-1 -top-1 h-5 w-5 border-r-2 border-t-2 border-primary" aria-hidden="true"></span>
                                    <span class="absolute -bottom-1 -left-1 h-5 w-5 border-b-2 border-l-2 border-primary" aria-hidden="true"></span>
                                    <span class="absolute -bottom-1 -right-1 h-5 w-5 border-b-2 border-r-2 border-primary" aria-hidden="true"></span>
                                    <img src="{{ $usdtCompanyWallet->qr_code }}" alt="USDT Deposit QR Code" class="block h-44 w-44 bg-white [image-rendering:pixelated] sm:h-48 sm:w-48">
                                </div>
                            @endif

                            <div class="min-w-0 flex-1 space-y-4">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-faint">USDT Deposit Address ({{ $usdtCompanyWallet->network ?? 'TRC-20' }})</p>
                                    <div class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-stretch">
                                        <input id="usdt-company-address" type="text" readonly value="{{ $usdtCompanyWallet->address }}" class="input tnum min-w-0 flex-1 font-mono text-xs sm:text-sm" aria-label="USDT deposit address">
                                        <button type="button" id="copy-usdt-company-address" onclick="navigator.clipboard.writeText('{{ $usdtCompanyWallet->address }}'); this.querySelector('.copy-txt').innerText = 'Copied!';" class="btn-outline shrink-0 px-4">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                            <span class="copy-txt">Copy address</span>
                                        </button>
                                    </div>
                                </div>

                                @if(!empty($usdtCompanyWallet->instructions))
                                    <div class="rounded-lg border border-line/60 bg-bg/50 p-3.5 text-xs leading-5 text-muted">
                                        <strong class="text-content font-semibold">Important Notes:</strong>
                                        <p class="mt-1">{!! nl2br(e($usdtCompanyWallet->instructions)) !!}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Manual USDT Deposit Submission Form --}}
                        <div class="mt-7 rounded-xl border border-line bg-bg-elev p-6">
                            <h4 class="text-base font-bold text-content mb-4 flex items-center gap-2">
                                <x-icon name="shield" class="h-5 w-5 text-positive"/> Submit Deposit Details for Verification
                            </h4>
                            <form action="/manual_usdt_deposit" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="usdt_amount" class="field-label">Deposit Amount (USDT)</label>
                                        <div class="relative">
                                            <input type="number" step="0.01" min="1" id="usdt_amount" name="amount" class="input pr-16 font-semibold tnum" placeholder="e.g. 500.00" required>
                                            <span class="pointer-events-none absolute inset-y-0 right-0 grid w-14 place-items-center text-xs font-bold text-positive">USDT</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="usdt_txid" class="field-label">Transaction Hash / TxID</label>
                                        <input type="text" id="usdt_txid" name="transaction_id" class="input font-mono text-xs sm:text-sm" placeholder="Paste your Tronscan / blockchain TxID" required>
                                    </div>
                                </div>

                                <div>
                                    <label for="usdt_proof" class="field-label">Payment Proof / Screenshot (Optional)</label>
                                    <input type="file" id="usdt_proof" name="depo_proof" accept="image/*" class="input py-2 text-xs">
                                </div>

                                <div>
                                    <label for="usdt_notes" class="field-label">Additional Notes (Optional)</label>
                                    <input type="text" id="usdt_notes" name="notes" class="input text-sm" placeholder="e.g. Sent from TrustWallet">
                                </div>

                                <button type="submit" class="btn-gradient mt-2 py-3 px-6 text-sm font-bold">
                                    Submit USDT Deposit Request
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="mt-7 rounded-xl border border-warning/25 bg-warning/10 p-6 text-center">
                            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-warning/15 text-warning"><x-icon name="wallet" class="h-7 w-7"/></span>
                            <h4 class="mt-4 text-lg font-bold">USDT Receiving Address Not Configured Yet</h4>
                            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">The administrator has not configured a public USDT receiving wallet yet. Please check back soon or use standard Bitcoin deposit.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- ============ BANK WIRE PANEL ============ --}}
        @if($bankOn)
        <div data-tab-panel="bank" class="@if($cryptoOn) hidden @endif">
            <div class="grid gap-5 lg:grid-cols-2">
                {{-- Bank details --}}
                <div class="card overflow-hidden">
                    <div class="bg-brand-gradient p-6 text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-white/15">
                            <svg class="h-7 w-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M4 10h16M5 10l7-6 7 6M6 10v11M18 10v11M10 10v11M14 10v11"/></svg>
                        </span>
                        <p class="text-white font-semibold mt-3">Bank transfer details</p>
                    </div>
                    <div class="p-5">
                        <p class="text-sm text-muted mb-4">Transfer to the account below, then upload your receipt. Funds are credited within 1–6 hours.</p>
                        <dl class="divide-y divide-line text-sm">
                            @foreach ([
                                ['Bank Name', $bank->name ?? null],
                                ['Account Number', $bank->account_number ?? null],
                                ['Bank Address', $bank->address ?? null],
                                ['Swift Code', $bank->swift_code ?? null],
                                ['IBAN', $bank->ibank_number ?? null],
                                ['Routing Number', $bank->rounting_number ?? null],
                                ['Description', $bank->description ?? null],
                            ] as $row)
                                @if(!empty($row[1]))
                                    <div class="flex items-center justify-between gap-4 py-3">
                                        <dt class="text-muted">{{ $row[0] }}</dt>
                                        <dd class="font-semibold text-right break-all">{{ $row[1] }}</dd>
                                    </div>
                                @endif
                            @endforeach
                        </dl>
                    </div>
                </div>

                {{-- Receipt form --}}
                <div class="card p-6">
                    <h3 class="font-bold text-lg">Send receipt</h3>
                    <p class="text-xs text-muted mt-1 mb-5">Complete the form and attach your bank transfer receipt.</p>
                    <form action="/wire_deposite" method="post" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="field-label" for="acc_no">Account number</label>
                            <input type="text" name="acc_no" id="acc_no" value="{{ $bank->account_number ?? '' }}" placeholder="Account number" class="input" required>
                        </div>
                        <div>
                            <label class="field-label" for="amount">Amount</label>
                            <input type="text" name="amount" id="amount" placeholder="Enter the amount" class="input tnum" required>
                        </div>
                        <div>
                            <label class="field-label" for="tranx_id">Transaction ID / Reference No.</label>
                            <input type="text" name="tranx_id" id="tranx_id" placeholder="e.g. TXN987654321 or UTR Ref No." class="input tnum">
                        </div>
                        <div>
                            <label class="field-label" for="notes">Notes</label>
                            <input type="text" name="notes" id="notes" placeholder="Reference / notes" class="input">
                        </div>
                        <div>
                            <label class="field-label" for="depo_proof">Upload receipt</label>
                            <label for="depo_proof" class="flex cursor-pointer items-center gap-3 rounded-xl border border-dashed border-line bg-bg-elev px-4 py-3 hover:border-primary transition-colors">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0 4 4m-4-4L8 8"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                                </span>
                                <span id="proof-name" class="text-sm text-muted truncate">Click to upload receipt</span>
                                <input type="file" name="depo_proof" id="depo_proof" class="sr-only" required>
                            </label>
                        </div>
                        <button type="submit" class="btn-gradient w-full py-3">Submit deposit</button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.transak.com/js/sdk/v1.1/transak.js"></script>
<script>
    const generateBtcButton = document.getElementById('generate-btc-address');
    const generateBtcLabel = document.getElementById('generate-btc-label');
    const btcError = document.getElementById('btc-error');
    const btcPanel = document.getElementById('btc-address-panel');
    const btcAddress = document.getElementById('btc-address');
    const btcQr = document.getElementById('btc-qr');
    const cardWalletGate = document.getElementById('card-wallet-gate');
    const cardPaymentContent = document.getElementById('card-payment-content');
    const cardWalletAddress = document.getElementById('card-wallet-address');
    let returnToCardAfterWallet = false;

    function unlockCardPayments(address) {
        if (cardWalletAddress) cardWalletAddress.textContent = address;
        if (cardWalletGate) cardWalletGate.classList.add('hidden');
        if (cardPaymentContent) cardPaymentContent.classList.remove('hidden');
    }

    const openCryptoWallet = document.getElementById('open-crypto-wallet');
    if (openCryptoWallet) openCryptoWallet.addEventListener('click', function () {
        returnToCardAfterWallet = true;
        document.querySelector('[data-tab-btn="crypto"]')?.click();
        window.setTimeout(function () { generateBtcButton?.focus(); }, 100);
    });

    if (generateBtcButton) generateBtcButton.addEventListener('click', async function () {
        generateBtcButton.disabled = true;
        generateBtcLabel.textContent = 'Generating secure address...';
        btcError.classList.add('hidden');

        try {
            const response = await fetch(@json(route('blockonomics.address')), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const result = await response.json().catch(function () { return {}; });

            if (!response.ok) throw new Error(result.message || 'Unable to generate a BTC address. Please try again.');

            btcAddress.value = result.address;
            btcQr.src = result.qrCodeUrl;
            btcPanel.classList.remove('hidden');
            generateBtcButton.classList.add('hidden');
            unlockCardPayments(result.address);
            if (returnToCardAfterWallet) {
                returnToCardAfterWallet = false;
                document.querySelector('[data-tab-btn="card"]')?.click();
            }
        } catch (error) {
            btcError.textContent = error.message;
            btcError.classList.remove('hidden');
            generateBtcLabel.textContent = 'Try again';
        } finally {
            generateBtcButton.disabled = false;
        }
    });

    const copyBtcButton = document.getElementById('copy-btc-address');
    const copyBtcLabel = document.getElementById('copy-btc-label');
    if (copyBtcButton) copyBtcButton.addEventListener('click', async function () {
        try {
            await navigator.clipboard.writeText(btcAddress.value);
        } catch (error) {
            btcAddress.select();
            document.execCommand('copy');
        }
        copyBtcLabel.textContent = 'Copied';
        setTimeout(function () { copyBtcLabel.textContent = 'Copy address'; }, 1500);
    });

    (function () {
        const form = document.getElementById('card-payment-form');
        if (!form) return;

        const submit = document.getElementById('card-payment-submit');
        const buttonLabel = submit.querySelector('[data-card-button-label]');
        const currency = document.getElementById('card-fiat-currency');
        const currencySymbol = document.getElementById('card-currency-symbol');
        const message = document.getElementById('card-payment-message');
        const cardWalletAddress = document.getElementById('card-wallet-address');

        const currencySymbols = { USD: '$', INR: '₹', EUR: '€', GBP: '£' };

        function setCurrencySymbol() {
            currencySymbol.textContent = currencySymbols[currency.value] || currency.value;
        }

        function showMessage(text, type) {
            message.textContent = text;
            message.className = 'mt-4 rounded-xl border px-4 py-3 text-sm ' + (type === 'error'
                ? 'border-negative/30 bg-negative/10 text-negative'
                : type === 'success'
                    ? 'border-positive/30 bg-positive/10 text-positive'
                    : 'border-warning/30 bg-warning/10 text-warning');
        }

        currency.addEventListener('change', setCurrencySymbol);

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const userBtcAddr = cardWalletAddress ? cardWalletAddress.textContent.trim() : '';
            if (!userBtcAddr) {
                showMessage('Please generate a BTC wallet first before proceeding.', 'error');
                return;
            }

            const fiatCurr = (currency.value || 'USD').toLowerCase();
            const bitpayUrl = 'https://www.bitpay.com/buy-bitcoin'
                + '?fiat_currency=' + encodeURIComponent(fiatCurr)
                + '&crypto_currency=btc'
                + '&crypto_chain=btc'
                + '&crypto_address=' + encodeURIComponent(userBtcAddr)
                + '&transaction_method=credit_card';

            showMessage('Opening BitPay secure checkout in a new tab…', 'success');
            window.open(bitpayUrl, '_blank', 'noopener,noreferrer');
        });

        setCurrencySymbol();
    })();

    // File name preview for receipt upload
    var proof = document.getElementById('depo_proof');
    if (proof) proof.addEventListener('change', function () {
        var el = document.getElementById('proof-name');
        el.textContent = proof.files && proof.files.length ? proof.files[0].name : 'Click to upload receipt';
    });
</script>
@endpush
