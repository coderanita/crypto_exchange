@php
    $avatar = ($navUser['image'] && file_exists(public_path($navUser['image'])))
        ? asset($navUser['image'])
        : asset('default/man.png');
    $isActive = ($navUser['status'] ?? '') === 'Active';
@endphp

<header data-app-topbar class="sticky top-0 z-30 h-16 border-b border-line bg-bg-elev/70 backdrop-blur-xl">
    <div class="flex h-full items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">

        {{-- Left --}}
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

        {{-- Right --}}
        <div class="flex items-center gap-1.5 sm:gap-2">

            @if($balanceLabel)
                <span class="hidden sm:inline-flex items-center gap-2 rounded-xl border border-line bg-surface px-3 py-2 text-sm font-semibold tnum">
                    <x-icon name="wallet" class="h-4 w-4 text-primary" />
                    {{ $balanceLabel }}
                </span>
            @endif

            {{-- Theme toggle --}}
            <button type="button" data-theme-toggle aria-pressed="true"
                    class="grid h-9 w-9 place-items-center rounded-xl border border-line bg-surface text-muted hover:text-content transition-colors"
                    aria-label="Toggle theme">
                <x-icon name="sun" class="h-[18px] w-[18px] hidden dark:block" />
                <x-icon name="moon" class="h-[18px] w-[18px] block dark:hidden" />
            </button>

            {{-- Notifications --}}
            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-trigger aria-expanded="false"
                        class="relative grid h-9 w-9 place-items-center rounded-xl border border-line bg-surface text-muted hover:text-content transition-colors"
                        aria-label="Notifications">
                    <x-icon name="bell" class="h-[18px] w-[18px]" />
                    <span data-notification-count class="absolute -top-0.5 -right-0.5 hidden h-4 min-w-4 place-items-center rounded-full bg-negative px-1 text-[10px] font-bold text-white"></span>
                </button>
                <div data-dropdown-menu
                     class="hidden absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] origin-top-right rounded-2xl border border-line bg-bg-elev shadow-card overflow-hidden">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-line">
                        <p class="font-semibold text-sm">Notifications</p>
                        <a href="/notifications" class="text-xs text-primary hover:underline">View all</a>
                    </div>
                    <div data-notification-list data-url="/api_header_notification" class="max-h-80 overflow-y-auto no-scrollbar divide-y divide-line">
                        <div class="px-4 py-10 text-center text-sm text-muted">Loading notifications…</div>
                    </div>
                </div>
            </div>

            {{-- Profile --}}
            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-trigger aria-expanded="false"
                        class="flex items-center gap-2 rounded-xl border border-line bg-surface p-1 pr-2 hover:text-content transition-colors">
                    <img src="{{ $avatar }}" alt="" class="h-7 w-7 rounded-lg object-cover">
                    <span class="hidden sm:block max-w-[120px] truncate text-sm font-medium">{{ $navUser['name'] }}</span>
                    <x-icon name="chevron" class="hidden sm:block h-4 w-4 text-muted" />
                </button>
                <div data-dropdown-menu
                     class="hidden absolute right-0 mt-2 w-64 origin-top-right rounded-2xl border border-line bg-bg-elev shadow-card overflow-hidden">
                    <div class="flex items-center gap-3 px-4 py-3 border-b border-line">
                        <img src="{{ $avatar }}" alt="" class="h-10 w-10 rounded-xl object-cover">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate">{{ $navUser['name'] }}</p>
                            <p class="text-xs text-muted truncate">{{ $navUser['email'] }}</p>
                        </div>
                    </div>
                    <div class="p-1.5">
                        <a href="/profile" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-muted hover:text-content hover:bg-surface"><x-icon name="user" class="h-4 w-4"/> Profile</a>
                        @if($isActive)
                            <a href="/manage_password" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-muted hover:text-content hover:bg-surface"><x-icon name="lock" class="h-4 w-4"/> Change Password</a>
                        @endif
                    </div>
                    <div class="p-1.5 border-t border-line">
                        <a href="/user_logout" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-negative hover:bg-negative/10"><x-icon name="logout" class="h-4 w-4"/> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
