@extends('emails.layout')
@php $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/'); @endphp

@section('title', 'Withdrawal Request Approved')
@section('preheader', 'Your withdrawal request has been processed.')
@section('emoji', '💸')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $name ?? 'there' }},</p>
    <p style="margin:0 0 16px;">Great news! Your withdrawal request has been approved and successfully processed. Here are the details of your transaction:</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f3f4f6;border:1px solid rgba(0,0,0,0.08);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @isset($amount)@include('emails._row', ['label' => 'Amount', 'value' => '$' . number_format((float) $amount, 2)])@endisset
                @isset($destination)@include('emails._row', ['label' => 'Destination', 'value' => e($destination)])@endisset
                @isset($transaction_id)@include('emails._row', ['label' => 'Reference / Tx ID', 'value' => '<span style="font-family:monospace;font-size:12px;">' . e($transaction_id) . '</span>'])@endisset
                @include('emails._row', ['label' => 'Status', 'value' => '<span style="color:#22c55e;font-weight:bold;">✓ Approved</span>'])
            </table>
        </td></tr>
    </table>

    @include('emails._button', ['url' => $base . '/history', 'label' => 'View transaction history'])
@endsection
