@php
    $active = fn(...$paths) => collect($paths)->contains(fn ($p) => request()->is(trim($p, '/')));

    $linkBase   = 'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200';
    $linkIdle   = 'text-muted hover:text-content hover:bg-surface';
    $linkActive = 'text-primary-contrast bg-brand-gradient shadow-glow';

    $subBase   = 'flex items-center gap-3 rounded-lg px-3 py-2 text-[13px] font-medium transition-colors duration-200';
    $subIdle   = 'text-muted hover:text-content hover:bg-surface';
    $subActive = 'text-primary bg-primary-soft';

    $usersOpen   = $active('users', 'add_user', 'veiw_user/*', 'blacklisted_user');
    $fundsOpen   = $active('deposits', 'withrawals', 'crypto_deposit', 'app_depo/*', 'app_withdrawal/*', 'bw_view/*', 'user_transfer', 'all_send_tranx', 'wallet_finder');
    $toolsOpen   = $active('ip_logs', 'newsletter', 'all_newsletter', 'system_config', 'bank_info', 'access_control');
@endphp

<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-50 w-[272px] -translate-x-full lg:translate-x-0
              transition-transform duration-300 ease-out
              border-r border-line bg-bg-elev/95 backdrop-blur-xl flex flex-col">

    <div class="flex items-center justify-between gap-2 px-5 h-16 border-b border-line shrink-0">
        <a href="/admin_dashboard" class="flex items-center gap-2.5 min-w-0">
            @if($brandLogo)
                <img src="{{ asset($brandLogo) }}" alt="{{ $brandName }}" class="h-8 w-auto max-w-[130px] object-contain">
            @else
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-gradient shadow-glow">
                    <span class="font-display text-base font-extrabold text-white">{{ strtoupper(substr($brandName,0,1)) }}</span>
                </span>
            @endif
            <span class="font-display text-[13px] font-extrabold truncate text-primary">Admin</span>
        </a>
        <button data-sidebar-close class="lg:hidden grid h-8 w-8 place-items-center rounded-lg text-muted hover:bg-surface" aria-label="Close menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto no-scrollbar px-3 py-4 space-y-1">

        <p class="px-3 pb-1.5 pt-1 text-[10px] font-semibold uppercase tracking-widest text-faint">Overview</p>

        <a href="/admin_dashboard" class="{{ $linkBase }} {{ $active('admin_dashboard') ? $linkActive : $linkIdle }}">
            <x-icon name="home" />
            <span>Dashboard</span>
        </a>

        <p class="px-3 pb-1.5 pt-4 text-[10px] font-semibold uppercase tracking-widest text-faint">People</p>

        <div>
            <button type="button" data-accordion-trigger aria-expanded="{{ $usersOpen ? 'true' : 'false' }}"
                    class="{{ $linkBase }} w-full justify-between {{ $usersOpen ? 'text-content bg-surface' : $linkIdle }}">
                <span class="flex items-center gap-3"><x-icon name="users" /> Users</span>
                <x-icon name="chevron" class="h-4 w-4 transition-transform duration-200 group-aria-expanded:rotate-180" />
            </button>
            <div data-accordion-panel class="grid {{ $usersOpen ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]' }} transition-[grid-template-rows] duration-300 ease-out">
                <div class="overflow-hidden">
                    <div class="mt-1 ml-4 space-y-0.5 border-l border-line pl-3">
                        <a href="/users" class="{{ $subBase }} {{ $active('users') ? $subActive : $subIdle }}">All Users</a>
                        <a href="/add_user" class="{{ $subBase }} {{ $active('add_user') ? $subActive : $subIdle }}">Add User</a>
                        <a href="/blacklisted_user" class="{{ $subBase }} {{ $active('blacklisted_user') ? $subActive : $subIdle }}">Blacklisted</a>
                    </div>
                </div>
            </div>
        </div>

        <p class="px-3 pb-1.5 pt-4 text-[10px] font-semibold uppercase tracking-widest text-faint">Finance</p>

        <div>
            <button type="button" data-accordion-trigger aria-expanded="{{ $fundsOpen ? 'true' : 'false' }}"
                    class="{{ $linkBase }} w-full justify-between {{ $fundsOpen ? 'text-content bg-surface' : $linkIdle }}">
                <span class="flex items-center gap-3"><x-icon name="wallet" /> Funds</span>
                <x-icon name="chevron" class="h-4 w-4 transition-transform duration-200 group-aria-expanded:rotate-180" />
            </button>
            <div data-accordion-panel class="grid {{ $fundsOpen ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]' }} transition-[grid-template-rows] duration-300 ease-out">
                <div class="overflow-hidden">
                    <div class="mt-1 ml-4 space-y-0.5 border-l border-line pl-3">
                        <a href="/deposits" class="{{ $subBase }} {{ $active('deposits') ? $subActive : $subIdle }}">Deposits</a>
                        <a href="/withrawals" class="{{ $subBase }} {{ $active('withrawals') ? $subActive : $subIdle }}">Withdrawals</a>
                        <a href="/crypto_deposit" class="{{ $subBase }} {{ $active('crypto_deposit') ? $subActive : $subIdle }}">Crypto Deposits</a>
                        <a href="/user_transfer" class="{{ $subBase }} {{ $active('user_transfer') ? $subActive : $subIdle }}">Transfer Funds</a>
                        <a href="/all_send_tranx" class="{{ $subBase }} {{ $active('all_send_tranx') ? $subActive : $subIdle }}">Sent Transactions</a>
                        <a href="/wallet_finder" class="{{ $subBase }} {{ $active('wallet_finder') ? $subActive : $subIdle }}">Wallet Finder</a>
                    </div>
                </div>
            </div>
        </div>

        <a href="/trs_history" class="{{ $linkBase }} {{ $active('trs_history') ? $linkActive : $linkIdle }}">
            <x-icon name="book" />
            <span>Transaction History</span>
        </a>

        <p class="px-3 pb-1.5 pt-4 text-[10px] font-semibold uppercase tracking-widest text-faint">System</p>

        <div>
            <button type="button" data-accordion-trigger aria-expanded="{{ $toolsOpen ? 'true' : 'false' }}"
                    class="{{ $linkBase }} w-full justify-between {{ $toolsOpen ? 'text-content bg-surface' : $linkIdle }}">
                <span class="flex items-center gap-3"><x-icon name="settings" /> Tools</span>
                <x-icon name="chevron" class="h-4 w-4 transition-transform duration-200 group-aria-expanded:rotate-180" />
            </button>
            <div data-accordion-panel class="grid {{ $toolsOpen ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]' }} transition-[grid-template-rows] duration-300 ease-out">
                <div class="overflow-hidden">
                    <div class="mt-1 ml-4 space-y-0.5 border-l border-line pl-3">
                        <a href="/system_config" class="{{ $subBase }} {{ $active('system_config') ? $subActive : $subIdle }}">System Config</a>
                        <a href="/bank_info" class="{{ $subBase }} {{ $active('bank_info') ? $subActive : $subIdle }}">Bank Info</a>
                        <a href="/access_control" class="{{ $subBase }} {{ $active('access_control') ? $subActive : $subIdle }}">Access Control</a>
                        <a href="/ip_logs" class="{{ $subBase }} {{ $active('ip_logs') ? $subActive : $subIdle }}">IP Logs</a>
                        <a href="/newsletter" class="{{ $subBase }} {{ $active('newsletter') ? $subActive : $subIdle }}">Newsletter</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="shrink-0 border-t border-line p-3 space-y-1">
        <a href="/c_password" class="{{ $linkBase }} {{ $active('c_password') ? $linkActive : $linkIdle }}">
            <x-icon name="lock" />
            <span>Change Password</span>
        </a>
        <a href="/admin_logout" class="{{ $linkBase }} text-negative hover:bg-negative/10">
            <x-icon name="logout" />
            <span>Logout</span>
        </a>
    </div>
</aside>
