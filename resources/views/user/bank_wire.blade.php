@extends('layouts.app')

@section('title', 'Bank Wire Deposit')
@section('page-title', 'Bank Wire Deposit')
@section('page-subtitle', 'Fund your account via bank transfer')

@section('content')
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

    <div class="grid gap-5 lg:grid-cols-2">
        {{-- Bank details --}}
        <div class="card overflow-hidden h-fit">
            <div class="bg-brand-gradient p-6 text-center relative overflow-hidden">
                <div class="absolute -top-8 -right-8 h-28 w-28 rounded-full bg-white/15 blur-2xl"></div>
                <span class="relative mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-white/15">
                    <svg class="h-7 w-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M4 10h16M5 10l7-6 7 6M6 10v11M18 10v11M10 10v11M14 10v11"/></svg>
                </span>
                <p class="relative text-white font-semibold mt-3">Bank transfer details</p>
            </div>
            <div class="p-5">
                <div class="rounded-xl border border-line bg-bg-elev p-4 text-sm mb-4">
                    <p class="font-semibold text-content mb-1">Instructions</p>
                    <p class="text-muted">1. Transfer to the account below, ensuring your full name and amount are clear.</p>
                    <p class="text-muted">2. Allow 1–6 hours for funds to be credited.</p>
                </div>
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
        <div class="card p-6 sm:p-8 h-fit">
            <h3 class="font-bold text-lg">Send receipt</h3>
            <p class="text-xs text-muted mt-1 mb-5">Once you’ve made the transfer, submit the details and attach your receipt.</p>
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
@endsection

@push('scripts')
<script>
    (function () {
        var proof = document.getElementById('depo_proof');
        if (proof) proof.addEventListener('change', function () {
            document.getElementById('proof-name').textContent = proof.files && proof.files.length ? proof.files[0].name : 'Click to upload receipt';
        });
    })();
</script>
@endpush
