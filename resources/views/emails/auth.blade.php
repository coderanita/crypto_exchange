@extends('emails.layout')

@section('title', 'Your verification code')
@section('preheader', 'Use this one-time code to authenticate securely.')
@section('emoji', '🛡️')

@section('content')
    <p style="margin:0 0 16px;">Hi {{ $user ?? 'there' }},</p>
    <p style="margin:0 0 20px;">Use the one-time security code below to complete your authentication. This helps keep your funds and account safe.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:8px 0 22px;">
        <tr>
            <td align="center" style="padding:22px;background-color:#161a26;border:1px solid rgba(109,94,246,0.35);border-radius:14px;">
                <div style="font-family:'Courier New',Courier,monospace;font-size:38px;font-weight:800;letter-spacing:12px;color:#ffffff;padding-left:12px;">{{ $otpCode }}</div>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 16px;font-size:14px;color:#9aa0b4;">This code expires shortly. Do not share it with anyone.</p>
    <p style="margin:0;font-size:13px;color:#6b7188;">If you didn’t request this code, please secure your account and contact support immediately.</p>
@endsection
