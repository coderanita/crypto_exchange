@extends('emails.layout')

@section('title', 'Reset your password')
@section('preheader', 'Use the secure link below to set a new password.')
@section('emoji', '🔑')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $user ?? 'there' }},</p>
    <p style="margin:0 0 16px;">We received a request to reset the password for your account. Click the button below to choose a new one. This link is valid for <strong style="color:#ffffff;">60 minutes</strong>.</p>

    @include('emails._button', ['url' => $reset_url, 'label' => 'Reset my password'])

    <p style="margin:22px 0 0;font-size:13px;color:#9aa0b4;">If the button doesn’t work, copy and paste this link into your browser:</p>
    <p style="margin:6px 0 0;font-size:13px;word-break:break-all;"><a href="{{ $reset_url }}" style="color:#8b7ff9;text-decoration:none;">{{ $reset_url }}</a></p>

    <p style="margin:24px 0 0;font-size:13px;color:#6b7188;">Didn’t request this? You can safely ignore this email — your password won’t change until you create a new one.</p>
@endsection
