@php
    use App\Models\User;
    use App\Models\Accesscontrol;
    use App\Models\Bank;
    use App\Models\Wallet;
    use App\Models\TransakOrder;

    $p_data = User::where('id', session('s_user')['id'])->first();
    $a_c    = Accesscontrol::where('id', 1)->first();
    $data   = User::where('user_id', session('s_user')['user_id'])->first();
    $bank   = Bank::find(1);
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
                    <x-icon name="wallet" class="h-4 w-4"/> Cryptocurrency
                </button>
                <button type="button" class="seg-tab" data-tab-btn="card">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h2"/></svg>
                    Pay by Card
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
                                <p class="mt-1 text-sm text-muted">Your private address for secure BTC deposits.</p>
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
                                <p class="mt-1 text-sm text-muted">Pay by debit or credit card through the secure Transak widget.</p>
                            </div>
                        </div>
                        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-line bg-bg-elev px-3 py-1.5 text-xs font-semibold text-muted">
                            <x-icon name="shield" class="h-3.5 w-3.5 text-positive" /> Secured checkout
                        </span>
                    </div>

                    <div id="card-wallet-gate" class="{{ $btcWallet ? 'hidden' : '' }} mt-7 rounded-xl border border-warning/25 bg-warning/10 p-6 text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-warning/15 text-warning"><x-icon name="wallet" class="h-7 w-7"/></span>
                        <h4 class="mt-4 text-lg font-bold">Create your BTC wallet first</h4>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">Transak needs your personal Bitcoin receiving address before it can deliver purchased BTC.</p>
                        <button type="button" id="open-crypto-wallet" class="btn-gradient mt-5 px-5">Generate BTC wallet</button>
                    </div>

                    <div id="card-payment-content" class="{{ $btcWallet ? '' : 'hidden' }} mt-7">
                        <div class="flex items-start gap-3 rounded-xl border border-positive/20 bg-positive/10 px-4 py-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-positive/15 text-positive"><x-icon name="shield" class="h-5 w-5"/></span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-content">Always use this generated BTC wallet</p>
                                <p class="mt-1 text-xs leading-5 text-muted">Your destination is locked in Transak so purchased Bitcoin is delivered to the wallet already linked to this account.</p>
                                <code id="card-wallet-address" class="mt-2 block truncate font-mono text-xs text-positive">{{ $btcWallet?->address ?? '' }}</code>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-5 xl:grid-cols-[340px_minmax(0,1fr)]">
                            <div class="rounded-xl border border-line bg-bg-elev p-5">
                                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-faint">Purchase details</p>
                                <form id="card-payment-form" class="mt-4 space-y-4">
                                    @csrf
                                    <div>
                                        <label for="card-fiat-currency" class="field-label">Pay with</label>
                                        <div class="relative">
                                            <select id="card-fiat-currency" name="fiat_currency" class="select" required>
                                                <option value="USD">US Dollar (USD)</option>
                                                <option value="INR">Indian Rupee (INR)</option>
                                                <option value="EUR">Euro (EUR)</option>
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
                                        <p class="mt-1.5 text-xs text-faint">The amount and BTC destination are locked for this checkout.</p>
                                    </div>
                                    <button id="card-payment-submit" type="submit" class="btn-gradient w-full py-3">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                                        <span data-card-button-label>Continue to secure payment</span>
                                    </button>
                                </form>
                                <div id="card-payment-message" role="status" aria-live="polite" class="mt-4 hidden rounded-xl border px-4 py-3 text-sm"></div>
                                <div class="mt-5 space-y-2 border-t border-line pt-4 text-xs text-muted">
                                    <p class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-positive"></span> Card details stay inside Transak</p>
                                    <p class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-positive"></span> Destination wallet cannot be changed</p>
                                    <p class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-positive"></span> Status is verified by Laravel</p>
                                </div>
                            </div>

                            <div id="card-widget-shell" class="hidden min-w-0 overflow-hidden rounded-xl border border-line bg-bg-elev">
                                <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-3">
                                    <div>
                                        <p class="text-sm font-semibold">Transak secure checkout</p>
                                        <p id="card-widget-status" class="mt-0.5 text-xs text-muted">Preparing your session</p>
                                    </div>
                                    <button id="card-new-session" type="button" class="btn-outline hidden px-3 py-2 text-xs">Start again</button>
                                </div>
                                <iframe id="card-transak-frame" class="h-[720px] w-full border-0 bg-white" title="Transak card payment widget" allow="camera; microphone; payment; clipboard-read; clipboard-write" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                            </div>

                            <div id="card-widget-placeholder" class="grid min-h-80 place-items-center rounded-xl border border-dashed border-line bg-bg-elev p-8 text-center">
                                <div class="max-w-sm">
                                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-primary-soft text-primary"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></span>
                                    <h4 class="mt-4 font-semibold">Enter an amount to begin</h4>
                                    <p class="mt-2 text-sm leading-6 text-muted">A single-use Transak checkout will open here with your BTC wallet already locked.</p>
                                </div>
                            </div>
                        </div>

                        @if($cardOrders->isNotEmpty())
                            <div class="mt-6 rounded-xl border border-line bg-bg-elev p-5">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-sm font-semibold">Recent card purchases</p>
                                    <a href="/history" class="text-xs font-semibold text-primary hover:text-accent">View history</a>
                                </div>
                                <div class="mt-3 divide-y divide-line">
                                    @foreach($cardOrders as $cardOrder)
                                        @php
                                            $cardComplete = $cardOrder->status === 'COMPLETED';
                                            $cardFailed = in_array($cardOrder->status, ['FAILED', 'CANCELLED', 'EXPIRED', 'REFUNDED', 'SESSION_FAILED'], true);
                                        @endphp
                                        <div class="flex items-center justify-between gap-4 py-3 text-sm">
                                            <div class="min-w-0">
                                                <p class="font-medium">{{ $cardOrder->fiat_currency }} {{ number_format((float) $cardOrder->fiat_amount, 2) }} card purchase</p>
                                                <p class="mt-1 truncate font-mono text-[11px] text-faint">{{ $cardOrder->transak_order_id ?: $cardOrder->partner_order_id }}</p>
                                            </div>
                                            <span class="{{ $cardComplete ? 'badge-positive' : ($cardFailed ? 'badge-negative' : 'badge-warning') }}">{{ str_replace('_', ' ', $cardOrder->status) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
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
                            <label class="field-label" for="notes">Notes</label>
                            <input type="text" name="notes" id="notes" placeholder="Reference / notes" class="input" required>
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
        const shell = document.getElementById('card-widget-shell');
        const placeholder = document.getElementById('card-widget-placeholder');
        const frame = document.getElementById('card-transak-frame');
        const widgetStatus = document.getElementById('card-widget-status');
        const newSession = document.getElementById('card-new-session');
        let partnerOrderId = null;
        let expiryTimer = null;
        let verificationTimer = null;

        const currencySymbols = { USD: '$', INR: '₹', EUR: '€' };

        function setCurrencySymbol() {
            currencySymbol.textContent = currencySymbols[currency.value] || currency.value;
        }

        function setLoading(loading) {
            submit.disabled = loading;
            buttonLabel.textContent = loading ? 'Creating secure checkout…' : 'Continue to secure payment';
        }

        function showMessage(text, type) {
            message.textContent = text;
            message.className = 'mt-4 rounded-xl border px-4 py-3 text-sm ' + (type === 'error'
                ? 'border-negative/30 bg-negative/10 text-negative'
                : type === 'success'
                    ? 'border-positive/30 bg-positive/10 text-positive'
                    : 'border-warning/30 bg-warning/10 text-warning');
        }

        function trustedTransakOrigin(origin) {
            try {
                const url = new URL(origin);
                return url.protocol === 'https:' && (url.hostname === 'transak.com' || url.hostname.endsWith('.transak.com'));
            } catch (error) {
                return false;
            }
        }

        function transakOrderId(payload) {
            if (!payload || typeof payload !== 'object') return null;
            const data = payload.data && typeof payload.data === 'object' ? payload.data : payload;
            const order = data.orderData && typeof data.orderData === 'object' ? data.orderData : data;
            return order.id || order._id || order.orderId || null;
        }

        async function syncOrder(orderId) {
            if (!partnerOrderId || !orderId) return;

            widgetStatus.textContent = 'Verifying order status with Transak…';

            try {
                const response = await fetch(@json(url('/transak/card/orders')) + '/' + encodeURIComponent(partnerOrderId) + '/sync', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    body: JSON.stringify({ transak_order_id: orderId })
                });
                const data = await response.json().catch(function () { return {}; });

                if (!response.ok) throw new Error(data.message || 'Unable to verify the card purchase yet.');

                const completed = data.status === 'COMPLETED';
                widgetStatus.textContent = completed ? 'Purchase completed and saved to history' : 'Purchase saved — status: ' + data.status.replaceAll('_', ' ').toLowerCase();
                showMessage(completed
                    ? 'Card purchase completed. The order is saved in your transaction history and profile.'
                    : 'Your card purchase is saved and still being processed by Transak.', completed ? 'success' : 'pending');
                return data;
            } catch (error) {
                widgetStatus.textContent = 'Status verification pending';
                showMessage(error.message || 'The purchase is saved, but its latest status could not be verified yet.', 'pending');
                return null;
            }
        }

        function pollOrderUntilSettled(orderId) {
            window.clearInterval(verificationTimer);
            let attempts = 0;

            verificationTimer = window.setInterval(async function () {
                attempts++;
                const order = await syncOrder(orderId);
                const terminal = order && ['COMPLETED', 'FAILED', 'CANCELLED', 'EXPIRED', 'REFUNDED'].includes(order.status);

                if (terminal || attempts >= 12) {
                    window.clearInterval(verificationTimer);
                }
            }, 10000);
        }

        async function createCardSession() {
            setLoading(true);
            message.classList.add('hidden');
            widgetStatus.textContent = 'Creating secure checkout…';

            try {
                const response = await fetch(@json(route('transak.card.session')), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    body: JSON.stringify({
                        fiat_currency: currency.value,
                        fiat_amount: form.fiat_amount.value
                    })
                });
                const data = await response.json().catch(function () { return {}; });

                if (!response.ok || !data.widgetUrl || !data.partnerOrderId) {
                    throw new Error(data.message || 'Unable to create the Transak checkout.');
                }

                partnerOrderId = data.partnerOrderId;
                frame.src = data.widgetUrl;
                shell.classList.remove('hidden');
                placeholder.classList.add('hidden');
                newSession.classList.remove('hidden');
                widgetStatus.textContent = 'Secure checkout loading…';
                showMessage('Checkout created. Your BTC destination wallet is locked for this purchase.', 'success');

                window.clearTimeout(expiryTimer);
                expiryTimer = window.setTimeout(function () {
                    widgetStatus.textContent = 'Session expired — start a new checkout';
                    showMessage('This single-use Transak session expired. Start again to continue.', 'error');
                }, 5 * 60 * 1000);
            } catch (error) {
                widgetStatus.textContent = 'Checkout unavailable';
                showMessage(error.message || 'Unable to create the Transak checkout.', 'error');
            } finally {
                setLoading(false);
            }
        }

        currency.addEventListener('change', setCurrencySymbol);
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            createCardSession();
        });
        newSession.addEventListener('click', createCardSession);
        frame.addEventListener('load', function () {
            widgetStatus.textContent = 'Checkout ready — complete payment securely';
        });
        window.addEventListener('message', function (event) {
            if (event.source !== frame.contentWindow || !trustedTransakOrigin(event.origin)) return;

            const eventId = event.data?.event_id;
            const orderId = transakOrderId(event.data);

            if (eventId === 'TRANSAK_ORDER_CREATED') {
                widgetStatus.textContent = 'Order created — awaiting card payment';
                syncOrder(orderId);
            }

            if (eventId === 'TRANSAK_ORDER_SUCCESSFUL') {
                widgetStatus.textContent = 'Payment submitted — verifying delivery';
                syncOrder(orderId);
                if (orderId) pollOrderUntilSettled(orderId);
            }

            if (eventId === 'TRANSAK_ORDER_FAILED' || eventId === 'TRANSAK_ORDER_CANCELLED') {
                widgetStatus.textContent = 'Payment was not completed';
                showMessage('The Transak payment was cancelled or failed. You can safely start a new checkout.', 'error');
                syncOrder(orderId);
            }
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
