@extends('emails.layout')
@php
    $company = \App\Models\Config::first();
    $base = rtrim($company->url ?? env('APP_URL') ?? '', '/');
    $co = config('app.name') ?? ($company->name ?? 'BRICS');
@endphp

@section('title', 'Welcome to ' . $co)
@section('preheader', 'Your account is ready — start your crypto journey today.')
@section('emoji', '🎉')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $username ?? 'there' }},</p>
    <p style="margin:0 0 16px;">Your account has been created successfully. You now have everything you need to buy, store, send and grow your digital assets — all in one secure place.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#f3f4f6;border:1px solid rgba(0,0,0,0.08);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @include('emails._row', ['label' => 'Username', 'value' => e($username ?? '—')])
                @include('emails._row', ['label' => 'Email', 'value' => e($email ?? '—')])
                @isset($password)
                    @include('emails._row', ['label' => 'Temporary password', 'value' => e($password)])
                @endisset
            </table>
        </td></tr>
    </table>

    @isset($password)
        <p style="margin:0 0 16px;font-size:13px;color:#f59e0b;">🔒 For your security, please sign in and change your password right away.</p>
    @endisset

    @include('emails._button', ['url' => $base . '/login', 'label' => 'Go to my dashboard'])
@endsection
