@php
    // Defensive data derivation so this layout renders whether or not a user
    // session / DB row exists (real authenticated pages + standalone previews).
    try { $__cfg = app(\App\Services\CompanySettings::class)->get(); } catch (\Throwable $e) { $__cfg = null; }

    $su = session('s_user');
    $navUser = [
        'name'   => $su['name']   ?? ($previewUser['name']   ?? 'Guest User'),
        'email'  => $su['email']  ?? ($previewUser['email']  ?? ''),
        'image'  => $su['image']  ?? ($previewUser['image']  ?? null),
        'status' => $su['status'] ?? ($previewUser['status'] ?? 'Active'),
        'id'     => $su['user_id'] ?? ($previewUser['id']    ?? null),
    ];

    $brandName = $__cfg->name ?? 'NEW CRYPTO';
    $brandLogo = $__cfg->logo ?? null;
    $isKycVerified = isset($authenticatedUser) && $authenticatedUser->isKycVerified();

    $balanceLabel = $balanceLabel ?? null; // e.g. "0.606 BTC" — pages may pass this
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ $brandName }}</title>

    @if($__cfg && $__cfg->favicon)
        <link rel="shortcut icon" type="image/png" href="{{ asset($__cfg->favicon) }}">
    @endif

    {{-- No-FOUC theme init: runs before first paint --}}
    <script>
        (function () {
            try {
                var t = localStorage.getItem('ncs-theme');
                if (t !== 'light' && t !== 'dark') {
                    t = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
                }
                var r = document.documentElement;
                r.classList.remove('light', 'dark'); r.classList.add(t); r.style.colorScheme = t;
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen antialiased" data-app-shell="user">

    {{-- Mobile overlay --}}
    <div id="app-overlay" data-sidebar-close
         class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm lg:hidden"></div>

    @include('layouts.partials.sidebar')

    {{-- Main column --}}
    <div class="lg:pl-[272px] min-h-screen flex flex-col">
        @include('layouts.partials.topbar')

        <main id="app-main" class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-7xl animate-fade-up">
                @yield('content')
            </div>
        </main>

        @include('layouts.partials.footer')
    </div>

    <div id="app-page-scripts">@stack('scripts')</div>
</body>
</html>
