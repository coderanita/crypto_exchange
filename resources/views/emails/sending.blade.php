@extends('emails.layout')
@php $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/'); @endphp

@section('title', 'Funds sent successfully')
@section('preheader', 'Your transfer has been processed.')
@section('emoji', '🔁')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $name ?? 'there' }},</p>
    <p style="margin:0 0 16px;">Your transfer has been processed successfully. Here are the details for your records.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#161a26;border:1px solid rgba(255,255,255,0.07);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @isset($amount)@include('emails._row', ['label' => 'Amount', 'value' => e($amount) . (isset($currency) ? ' ' . e($currency) : '')])@endisset
                @isset($sent_from)@include('emails._row', ['label' => 'From', 'value' => e($sent_from)])@endisset
                @isset($sent_to)@include('emails._row', ['label' => 'To', 'value' => e($sent_to)])@endisset
                @isset($transaction_id)@include('emails._row', ['label' => 'Transaction ID', 'value' => '<span style="font-family:monospace;font-size:12px;">' . e($transaction_id) . '</span>'])@endisset
                @include('emails._row', ['label' => 'Status', 'value' => '<span style="color:#22c55e;">✓ Completed</span>'])
            </table>
        </td></tr>
    </table>

    @include('emails._button', ['url' => $base . '/history', 'label' => 'View transaction history'])
@endsection
