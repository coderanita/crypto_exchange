@extends('layouts.app')
@section('title', 'Transfer Successful')
@section('page-title', 'Transfer Successful')

@section('content')
    @php $d = $data ?? session('transfer_success_data'); @endphp
    <div class="mx-auto max-w-lg">
        <div class="card p-8 text-center">
            <div class="mx-auto mb-6 grid h-16 w-16 place-items-center rounded-2xl bg-positive/15 text-positive">
                <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            </div>
            <h1 class="text-2xl font-extrabold">Transfer successful</h1>
            @if($d)
                <p class="text-muted mt-2 text-sm">Your funds are on their way.</p>
                <p class="tnum text-4xl font-display font-extrabold mt-6 text-gradient">${{ number_format((float) data_get($d, 'amount'), 2) }}</p>

                <div class="mt-6 rounded-2xl border border-line bg-bg-elev p-5 text-left text-sm divide-y divide-line">
                    <div class="flex items-center justify-between py-2.5"><span class="text-muted">Recipient</span><span class="font-semibold text-right">{{ data_get($d, 'receiver') }}</span></div>
                    @if(data_get($d, 'receiver_email'))<div class="flex items-center justify-between py-2.5"><span class="text-muted">Email</span><span class="font-medium text-right break-all">{{ data_get($d, 'receiver_email') }}</span></div>@endif
                    <div class="flex items-center justify-between py-2.5"><span class="text-muted">Transaction ID</span><span class="font-mono text-xs text-right">{{ data_get($d, 'transaction_id') }}</span></div>
                </div>
            @else
                <p class="text-muted mt-2 text-sm">Your transfer has been processed.</p>
            @endif

            <div class="mt-7 flex gap-3">
                <a href="/all_transfer" class="btn-ghost flex-1 py-3">View transfers</a>
                <a href="/dashboard" class="btn-gradient flex-1 py-3">Go to dashboard</a>
            </div>
        </div>
    </div>
@endsection
