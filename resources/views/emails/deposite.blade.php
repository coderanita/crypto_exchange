@extends('emails.layout')
@php
    $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/');
    // Amount may arrive as $amount, or $currency_amounts (scalar or [currency => amount] map)
    $amt = null;
    if (isset($amount)) { $amt = $amount; }
    elseif (isset($currency_amounts)) {
        $amt = is_array($currency_amounts)
            ? collect($currency_amounts)->map(fn ($v, $k) => is_string($k) ? "$v $k" : $v)->implode(', ')
            : $currency_amounts;
    }
@endphp

@section('title', 'Deposit confirmed')
@section('preheader', 'Your funds have been credited to your account.')
@section('emoji', '💰')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $name ?? 'there' }},</p>
    <p style="margin:0 0 16px;">Good news — your deposit has been received and credited to your account. It's ready to trade or invest.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#161a26;border:1px solid rgba(255,255,255,0.07);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @if($amt !== null)@include('emails._row', ['label' => 'Amount', 'value' => '<span style="color:#22c55e;">' . e($amt) . '</span>'])@endif
                @isset($currency)@include('emails._row', ['label' => 'Currency', 'value' => e($currency)])@endisset
                @include('emails._row', ['label' => 'Status', 'value' => '<span style="color:#22c55e;">✓ Approved</span>'])
                @include('emails._row', ['label' => 'Date', 'value' => now()->format('M d, Y · H:i')])
            </table>
        </td></tr>
    </table>

    @include('emails._button', ['url' => $base . '/dashboard', 'label' => 'View my balance'])
@endsection
