@php
    try { $__cfg = app(\App\Services\CompanySettings::class)->get(); } catch (\Throwable $e) { $__cfg = null; }
    $brandName = $__cfg->name ?? 'NEW CRYPTO';
    $brandLogo = $__cfg->logo ?? null;
    $adminSession = session('admin');
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ $brandName }} Admin</title>
    @if($__cfg && $__cfg->favicon)<link rel="shortcut icon" type="image/png" href="{{ asset($__cfg->favicon) }}">@endif

    <script>
        (function () {
            try {
                var t = localStorage.getItem('ncs-theme');
                if (t !== 'light' && t !== 'dark') t = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
                var r = document.documentElement; r.classList.remove('light','dark'); r.classList.add(t); r.style.colorScheme = t;
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen antialiased" data-app-shell="admin">

    <div id="app-overlay" data-sidebar-close
         class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm lg:hidden"></div>

    @include('layouts.partials.admin-sidebar')

    <div class="lg:pl-[272px] min-h-screen flex flex-col">
        @include('layouts.partials.admin-topbar')

        <main id="app-main" class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-7xl animate-fade-up">
                @yield('content')
            </div>
        </main>

        <footer class="border-t border-line px-4 py-5 sm:px-6 lg:px-8">
            <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-2 sm:flex-row">
                <p class="text-xs text-muted">© {{ date('Y') }} {{ $brandName }} Admin. All rights reserved.</p>
                <span class="inline-flex items-center gap-1.5 text-xs text-muted">
                    <span class="h-2 w-2 rounded-full bg-positive animate-pulse"></span> Systems operational
                </span>
            </div>
        </footer>
    </div>

    <div id="app-page-scripts">@stack('scripts')</div>
</body>
</html>
