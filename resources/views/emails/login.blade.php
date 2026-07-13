@extends('emails.layout')
@php $base = rtrim(optional(\App\Models\Config::first())->url ?? env('APP_URL') ?? '', '/'); @endphp

@section('title', 'New sign-in to your account')
@section('preheader', 'We noticed a new login to your account.')
@section('emoji', '🔐')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $user ?? 'there' }},</p>
    <p style="margin:0 0 16px;">Your account was just accessed. If this was you, no action is needed — welcome back.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;background-color:#161a26;border:1px solid rgba(255,255,255,0.07);border-radius:14px;">
        <tr><td style="padding:2px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @include('emails._row', ['label' => 'Date &amp; time', 'value' => \Illuminate\Support\Carbon::parse($date ?? now())->format('M d, Y · H:i') . ' UTC'])
                @include('emails._row', ['label' => 'Status', 'value' => '<span style="color:#22c55e;">✓ Successful</span>'])
            </table>
        </td></tr>
    </table>

    <p style="margin:16px 0 0;">If this <strong style="color:#ffffff;">wasn’t you</strong>, secure your account immediately by resetting your password and enabling 2-factor authentication.</p>

    @include('emails._button', ['url' => $base . '/login', 'label' => 'Review account activity'])
@endsection
