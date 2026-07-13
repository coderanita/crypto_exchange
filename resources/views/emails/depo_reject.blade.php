@extends('emails.layout')
@php
    $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/');
    $amtFmt = isset($amount) ? '$' . number_format((float) str_replace(',', '', $amount), 2) : null;
    $introAmt = $amtFmt ? ' of ' . $amtFmt : '';
@endphp

@section('title', 'Deposit could not be processed')
@section('preheader', 'Action needed regarding your recent deposit.')
@section('emoji', '❌')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $name ?? 'there' }},</p>
    <p style="margin:0 0 16px;">Unfortunately, we were unable to process your recent deposit{{ $introAmt }}. No funds have been credited to your account.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#161a26;border:1px solid rgba(255,255,255,0.07);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @if($amtFmt)@include('emails._row', ['label' => 'Amount', 'value' => e($amtFmt)])@endif
                @include('emails._row', ['label' => 'Status', 'value' => '<span style="color:#f43f5e;">✕ Rejected</span>'])
            </table>
        </td></tr>
    </table>

    <p style="margin:0 0 16px;">This can happen if the payment details didn’t match or the proof of payment couldn’t be verified. Please try again or reach out to support for assistance.</p>

    @include('emails._button', ['url' => $base . '/deposite_funds', 'label' => 'Try again'])
@endsection
