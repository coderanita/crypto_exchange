@extends('layouts.app')
@section('title', 'Crypto Deposit')
@section('page-title', 'Crypto Deposit')
@section('page-subtitle', 'Fund your account with cryptocurrency')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="card p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-5">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="wallet" class="h-6 w-6"/></span>
                <div>
                    <h3 class="font-bold text-lg">Cryptocurrency deposit</h3>
                    <p class="text-xs text-muted">Secure on-chain funding</p>
                </div>
            </div>

            <div class="rounded-xl border border-line bg-bg-elev p-4 text-sm space-y-1.5 mb-6">
                <p class="font-semibold text-content mb-1">How it works</p>
                <p class="text-muted">1. Enter an amount and press <strong>Pay</strong>.</p>
                <p class="text-muted">2. A BTC wallet address opens in a secure window.</p>
                <p class="text-muted">3. Send your crypto to that address to complete the deposit.</p>
                <p class="text-warning text-xs mt-2">⚠ Ensure the address and network match the selected currency, or funds may be lost.</p>
            </div>

            {{-- EXTERNAL BTCPay (demo) form — action, storeId, hidden fields, names & .btcpay-form class preserved verbatim --}}
            <form method="POST" action="https://mainnet.demo.btcpayserver.org/api/v1/invoices" class="btcpay-form btcpay-form--block">
                <input type="hidden" name="storeId" value="6HhP9n62Z11HVszAwPA3catP2Rh7qnjbD23jCnw6xS5j" />
                <input type="hidden" name="jsonResponse" value="true" />
                <input type="hidden" name="serverIpn" value="{{ env('APP_URL') }}/api_btcpay.php?user_id={{ session('s_user')['user_id'] }}" />
                <input type="hidden" name="browserRedirect" value="{{ env('APP_URL') }}/dashboard" />

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label" for="price">Amount</label>
                        <input class="input tnum" type="number" name="price" id="price" min="1" max="20000" step="1" value="1" data-price="1" required>
                    </div>
                    <div>
                        <label class="field-label" for="currency">Currency</label>
                        <div class="relative">
                            <select name="currency" id="currency" class="select">
                                <option value="USD" selected>USD</option>
                            </select>
                            <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-gradient mt-6 w-full py-3 text-[15px]">
                    <x-icon name="wallet" class="h-4 w-4"/> Generate payment address
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
{{-- BTCPay modal integration — preserved from the original crypto_pay page (demo server) --}}
<script>
    if (!window.btcpay) {
        var script = document.createElement('script');
        script.src = "https://mainnet.demo.btcpayserver.org/modal/btcpay.js";
        document.getElementsByTagName('head')[0].append(script);
    }
    function handleFormSubmit(event) {
        event.preventDefault();
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200 && this.responseText) {
                window.btcpay.appendInvoiceFrame(JSON.parse(this.responseText).invoiceId);
            }
        };
        xhttp.open('POST', event.target.getAttribute('action'), true);
        xhttp.send(new FormData(event.target));
    }
    document.querySelectorAll(".btcpay-form").forEach(function(el) {
        if (!el.dataset.initialized) {
            el.addEventListener('submit', handleFormSubmit);
            el.dataset.initialized = true;
        }
    });
</script>
@endpush
