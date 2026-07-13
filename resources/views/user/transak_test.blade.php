@extends('layouts.app')

@section('title', 'Buy Crypto Test')
@section('page-title', 'Buy Crypto Test')
@section('page-subtitle', 'Transak staging widget')

@section('content')
    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-warning/30 bg-warning/10 px-5 py-4 text-sm">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-warning/15 text-warning"><x-icon name="shield" class="h-5 w-5"/></span>
        <div>
            <p class="font-semibold text-content">Staging test only</p>
            <p class="mt-0.5 text-muted">Every launch creates a new single-use Transak session. The generated URL expires after five minutes.</p>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-[360px_minmax(0,1fr)]">
        <section class="card h-fit p-6">
            <div class="mb-6">
                <p class="eyebrow mb-2"><span class="h-1.5 w-1.5 rounded-full bg-accent"></span> On-ramp sandbox</p>
                <h2 class="text-xl font-bold">Configure purchase</h2>
                <p class="mt-1 text-sm text-muted">Choose a currency and create a secure BUY widget session.</p>
            </div>

            <form id="transak-form" class="space-y-4">
                @csrf
                <div>
                    <label for="crypto_currency" class="field-label">Cryptocurrency</label>
                    <div class="relative">
                        <select id="crypto_currency" name="crypto_currency" class="select" required>
                            <option value="BTC">Bitcoin (BTC)</option>
                            <option value="ETH">Ethereum (ETH)</option>
                            <option value="USDT">Tether (USDT)</option>
                        </select>
                        <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                    </div>
                </div>

                <div>
                    <label for="fiat_currency" class="field-label">Pay with</label>
                    <div class="relative">
                        <select id="fiat_currency" name="fiat_currency" class="select" required>
                            <option value="USD">US Dollar (USD)</option>
                            <option value="INR">Indian Rupee (INR)</option>
                            <option value="EUR">Euro (EUR)</option>
                        </select>
                        <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                    </div>
                </div>

                <div>
                    <label for="fiat_amount" class="field-label">Starting amount <span class="font-normal text-faint">(optional)</span></label>
                    <input id="fiat_amount" name="fiat_amount" type="number" min="10" max="10000" step="0.01" value="100" class="input" placeholder="100">
                    <p class="mt-1.5 text-xs text-faint">The customer can change this amount inside Transak.</p>
                </div>

                <button id="transak-submit" type="submit" class="btn-gradient w-full py-3">
                    <span data-button-label>Create secure widget</span>
                </button>
            </form>

            <div id="transak-message" role="status" aria-live="polite" class="mt-4 hidden rounded-xl border px-4 py-3 text-sm"></div>

            <div class="mt-6 space-y-2 border-t border-line pt-5 text-xs text-muted">
                <p class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-positive"></span> API secret stays on the Laravel server</p>
                <p class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-positive"></span> BUY-only staging experience</p>
                <p class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-positive"></span> Fresh session on every launch</p>
            </div>
        </section>

        <section class="card min-w-0 overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h2 class="font-semibold">Transak widget</h2>
                    <p id="transak-session-status" class="mt-0.5 text-xs text-muted">No active session</p>
                </div>
                <button id="transak-regenerate" type="button" class="btn-outline hidden text-xs">Generate new session</button>
            </div>

            <div id="transak-placeholder" class="grid min-h-[680px] place-items-center p-8 text-center">
                <div class="max-w-sm">
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-primary-soft text-primary"><x-icon name="wallet" class="h-8 w-8"/></span>
                    <h3 class="mt-4 text-lg font-semibold">Widget not started</h3>
                    <p class="mt-2 text-sm text-muted">Configure the purchase and create a secure session to load Transak here.</p>
                </div>
            </div>

            <iframe
                id="transak-frame"
                class="hidden h-[760px] w-full border-0 bg-white"
                title="Transak cryptocurrency purchase widget"
                allow="camera; microphone; payment; clipboard-read; clipboard-write"
                referrerpolicy="strict-origin-when-cross-origin"
            ></iframe>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('transak-form');
        var submit = document.getElementById('transak-submit');
        var regenerate = document.getElementById('transak-regenerate');
        var frame = document.getElementById('transak-frame');
        var placeholder = document.getElementById('transak-placeholder');
        var message = document.getElementById('transak-message');
        var sessionStatus = document.getElementById('transak-session-status');
        var expiryTimer = null;

        function showMessage(text, type) {
            message.textContent = text;
            message.className = 'mt-4 rounded-xl border px-4 py-3 text-sm ' + (type === 'error'
                ? 'border-negative/30 bg-negative/10 text-negative'
                : 'border-positive/30 bg-positive/10 text-positive');
        }

        function setLoading(loading) {
            submit.disabled = loading;
            submit.classList.toggle('opacity-60', loading);
            submit.querySelector('[data-button-label]').textContent = loading ? 'Creating secure session…' : 'Create secure widget';
        }

        function startExpiryTimer() {
            window.clearTimeout(expiryTimer);
            expiryTimer = window.setTimeout(function () {
                sessionStatus.textContent = 'Session expired — generate a new session';
                sessionStatus.classList.add('text-warning');
                regenerate.classList.remove('hidden');
                showMessage('This single-use widget URL has expired. Generate a new session to continue.', 'error');
            }, 5 * 60 * 1000);
        }

        async function createSession() {
            setLoading(true);
            message.classList.add('hidden');
            sessionStatus.textContent = 'Creating session…';
            sessionStatus.classList.remove('text-warning');

            var payload = {
                crypto_currency: form.crypto_currency.value,
                fiat_currency: form.fiat_currency.value,
                fiat_amount: form.fiat_amount.value || null
            };

            try {
                var response = await fetch('{{ route('transak.session') }}', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                var data = await response.json().catch(function () { return {}; });

                if (!response.ok || !data.widgetUrl) {
                    throw new Error(data.message || 'Unable to create the Transak widget session.');
                }

                frame.src = data.widgetUrl;
                frame.classList.remove('hidden');
                placeholder.classList.add('hidden');
                regenerate.classList.remove('hidden');
                sessionStatus.textContent = 'Session created — loading widget';
                showMessage('A fresh single-use Transak session was created.', 'success');
                startExpiryTimer();
            } catch (error) {
                sessionStatus.textContent = 'Session creation failed';
                showMessage(error.message || 'Unable to create the Transak widget session.', 'error');
            } finally {
                setLoading(false);
            }
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            createSession();
        });
        regenerate.addEventListener('click', createSession);
        frame.addEventListener('load', function () {
            sessionStatus.textContent = 'Widget loaded — session expires in five minutes';
        });
    })();
</script>
@endpush
