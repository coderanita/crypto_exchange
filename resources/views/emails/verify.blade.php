@extends('emails.layout')
@php $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/'); @endphp

@section('title', 'Verify your email address')
@section('preheader', 'Confirm your email to activate your account and start trading.')
@section('emoji', '✉️')

@section('content')
    <p style="margin:0 0 16px;">Welcome aboard 👋</p>
    <p style="margin:0 0 16px;">You're one step away from unlocking your account. Confirm your email address to activate secure access to your wallet, deposits, and the markets.</p>

    @include('emails._button', ['url' => $base . '/verify/' . $user_id, 'label' => 'Verify my email'])

    <p style="margin:22px 0 0;font-size:13px;color:#5b6070;">If the button doesn’t work, copy and paste this link into your browser:</p>
    <p style="margin:6px 0 0;font-size:13px;word-break:break-all;"><a href="{{ $base }}/verify/{{ $user_id }}" style="color:#07128f;text-decoration:none;">{{ $base }}/verify/{{ $user_id }}</a></p>

    <p style="margin:24px 0 0;font-size:13px;color:#8b90a3;">If you didn’t create this account, you can safely ignore this email.</p>
@endsection
