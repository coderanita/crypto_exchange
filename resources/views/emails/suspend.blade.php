@extends('emails.layout')
@php
    $company = \App\Models\Config::first();
    $support = $company->email ?? null;
@endphp

@section('title', 'Your account has been suspended')
@section('preheader', 'Important information about your account status.')
@section('emoji', '🔒')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $name ?? 'there' }},</p>
    <p style="margin:0 0 16px;">We’re writing to inform you that access to your account has been temporarily suspended. During this time, trading, deposits, and withdrawals are paused.</p>
    <p style="margin:0 0 16px;">This is often a routine security or compliance measure. To restore access or learn more, please get in touch with our support team.</p>

    @if($support)
        @include('emails._button', ['url' => 'mailto:' . $support, 'label' => 'Contact support'])
    @endif

    <p style="margin:22px 0 0;font-size:13px;color:#8b90a3;">We appreciate your understanding and are here to help resolve this as quickly as possible.</p>
@endsection
