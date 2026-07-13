@extends('emails.layout')
@php
    $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/');
    $amt = isset($currency_amounts)
        ? (is_array($currency_amounts) ? collect($currency_amounts)->map(fn ($v, $k) => is_string($k) ? "$v $k" : $v)->implode(', ') : $currency_amounts)
        : null;
@endphp

@section('title', 'Crypto deposit received')
@section('preheader', 'Your on-chain deposit has been confirmed.')
@section('emoji', '🪙')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $name ?? 'there' }},</p>
    <p style="margin:0 0 16px;">We’ve confirmed your cryptocurrency deposit on-chain and credited it to your account balance.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#161a26;border:1px solid rgba(255,255,255,0.07);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @if($amt !== null)@include('emails._row', ['label' => 'Crypto amount', 'value' => '<span style="color:#22c55e;">' . e($amt) . '</span>'])@endif
                @isset($usd_amount)@include('emails._row', ['label' => 'Value (USD)', 'value' => '$' . e(number_format((float) $usd_amount, 2))])@endisset
                @include('emails._row', ['label' => 'Network status', 'value' => '<span style="color:#22c55e;">✓ Confirmed</span>'])
                @include('emails._row', ['label' => 'Date', 'value' => now()->format('M d, Y · H:i')])
            </table>
        </td></tr>
    </table>

    @include('emails._button', ['url' => $base . '/dashboard', 'label' => 'View my wallet'])
@endsection
