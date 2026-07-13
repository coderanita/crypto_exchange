@php
    $adminName = $adminSession->name ?? ($adminSession->email ?? 'Admin');
@endphp

<header data-app-topbar class="sticky top-0 z-30 h-16 border-b border-line bg-bg-elev/70 backdrop-blur-xl">
    <div class="flex h-full items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-3 min-w-0">
            <button data-sidebar-toggle class="lg:hidden grid h-9 w-9 shrink-0 place-items-center rounded-lg text-muted hover:bg-surface" aria-label="Open menu">
                <x-icon name="menu" />
            </button>
            <div class="min-w-0">
                <h1 class="font-display text-lg font-bold leading-none truncate">@yield('page-title', 'Dashboard')</h1>
                @hasSection('page-subtitle')
                    <p class="text-xs text-muted mt-1 truncate">@yield('page-subtitle')</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-2">
            <button type="button" data-theme-toggle aria-pressed="true"
                    class="grid h-9 w-9 place-items-center rounded-xl border border-line bg-surface text-muted hover:text-content transition-colors"
                    aria-label="Toggle theme">
                <x-icon name="sun" class="h-[18px] w-[18px] hidden dark:block" />
                <x-icon name="moon" class="h-[18px] w-[18px] block dark:hidden" />
            </button>

            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-trigger aria-expanded="false"
                        class="flex items-center gap-2 rounded-xl border border-line bg-surface p-1 pr-2 hover:text-content transition-colors">
                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary text-xs font-bold">{{ strtoupper(substr($adminName,0,1)) }}</span>
                    <span class="hidden sm:block max-w-[140px] truncate text-sm font-medium">{{ $adminName }}</span>
                    <x-icon name="chevron" class="hidden sm:block h-4 w-4 text-muted" />
                </button>
                <div data-dropdown-menu
                     class="hidden absolute right-0 mt-2 w-56 origin-top-right rounded-2xl border border-line bg-bg-elev shadow-card overflow-hidden">
                    <div class="p-1.5">
                        <a href="/c_password" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-muted hover:text-content hover:bg-surface"><x-icon name="lock" class="h-4 w-4"/> Change Password</a>
                    </div>
                    <div class="p-1.5 border-t border-line">
                        <a href="/admin_logout" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-negative hover:bg-negative/10"><x-icon name="logout" class="h-4 w-4"/> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
