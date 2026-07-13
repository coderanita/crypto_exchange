@php
    // Dynamic company details (name/url/logo) — resolved once for every email.
    try { $company = \App\Models\Config::first(); } catch (\Throwable $e) { $company = null; }
    $coName = $company->name ?? 'Our Platform';
    $coUrl  = $company->url ?? (env('APP_URL') ? rtrim(env('APP_URL'), '/') . '/' : '#');
    $coLogo = $company->logo ?? null;
    $logoSrc = $coLogo ? rtrim($coUrl, '/') . '/' . ltrim($coLogo, '/') : null;
    $support = $company->email ?? null;
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="dark">
    <meta name="supported-color-schemes" content="dark light">
    <title>@yield('title', $coName)</title>
</head>
<body style="margin:0;padding:0;background-color:#0a0c12;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">

    {{-- Hidden preheader (inbox preview text) --}}
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;font-size:1px;line-height:1px;color:#0a0c12;">
        @yield('preheader', $coName . ' — secure crypto platform')
        &nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#0a0c12;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background-color:#12151f;border:1px solid rgba(255,255,255,0.08);border-radius:18px;overflow:hidden;">

                    {{-- Header / brand bar --}}
                    <tr>
                        <td align="center" style="padding:28px 32px;background-color:#6d5ef6;background-image:linear-gradient(135deg,#6d5ef6 0%,#22d3ee 100%);">
                            @if($logoSrc)
                                <img src="{{ $logoSrc }}" alt="{{ $coName }}" height="34" style="height:34px;max-height:34px;display:inline-block;border:0;outline:none;text-decoration:none;">
                            @else
                                <span style="font-size:22px;font-weight:800;letter-spacing:-0.02em;color:#ffffff;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">{{ $coName }}</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:36px 32px 8px;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">

                            @hasSection('emoji')
                                <div style="width:64px;height:64px;line-height:64px;margin:0 auto 20px;text-align:center;font-size:30px;background-color:rgba(109,94,246,0.14);border-radius:16px;">@yield('emoji')</div>
                            @endif

                            <h1 style="margin:0 0 12px;text-align:center;font-size:24px;line-height:1.25;font-weight:800;letter-spacing:-0.02em;color:#ffffff;">@yield('title')</h1>

                            <div style="font-size:15px;line-height:1.7;color:#c3c7d4;">
                                @yield('content')
                            </div>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:28px 32px 32px;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;border-top:1px solid rgba(255,255,255,0.08);">
                            <p style="margin:0 0 6px;font-size:13px;color:#9aa0b4;line-height:1.6;">
                                Need help? @if($support)Contact us at <a href="mailto:{{ $support }}" style="color:#8b7ff9;text-decoration:none;">{{ $support }}</a> or @endif visit
                                <a href="{{ $coUrl }}" style="color:#8b7ff9;text-decoration:none;">{{ $coName }}</a>.
                            </p>
                            <p style="margin:0 0 14px;font-size:12px;color:#6b7188;line-height:1.6;">
                                For your security, {{ $coName }} will never ask for your password, 2FA codes, or wallet keys by email.
                            </p>
                            <p style="margin:0;font-size:12px;color:#6b7188;">
                                &copy; {{ date('Y') }} {{ $coName }}. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>

                <p style="margin:18px 0 0;font-size:11px;color:#4b5163;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
                    You received this email because you have an account with {{ $coName }}.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
