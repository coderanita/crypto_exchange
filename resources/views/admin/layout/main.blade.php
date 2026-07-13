@extends('layouts.admin')

@section('content')
    <div class="admin-command mb-6 overflow-hidden rounded-2xl border border-line bg-surface-solid shadow-card">
        <div class="h-1 bg-brand-gradient"></div>
        <div class="flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <p class="eyebrow mb-2"><span class="h-1.5 w-1.5 rounded-full bg-accent"></span> Admin operations</p>
                <h1 class="text-2xl font-bold text-content sm:text-3xl">@yield('title', 'Administration')</h1>
                <p class="mt-1 text-sm text-muted">Manage platform records, approvals, and configuration.</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-muted">
                <span class="h-2 w-2 rounded-full bg-positive"></span>
                Live workspace
            </div>
        </div>
    </div>

    <div class="admin-legacy">
        @yield('main-container')
    </div>
@endsection
