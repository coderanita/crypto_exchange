@php
    $active = fn(...$paths) => collect($paths)->contains(fn ($p) => request()->is(trim($p, '/')));

    $linkBase   = 'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200';
    $linkIdle   = 'text-muted hover:text-content hover:bg-surface';
    $linkActive = 'text-primary-contrast bg-brand-gradient shadow-glow';

    $subBase   = 'flex items-center gap-3 rounded-lg px-3 py-2 text-[13px] font-medium transition-colors duration-200';
    $subIdle   = 'text-muted hover:text-content hover:bg-surface';
    $subActive = 'text-primary bg-primary-soft';

    $fundsOpen    = $active('deposite_funds', 'all_deposite', 'withraw_funds', 'all_withrawal', 'bank_wire', 'crypto_pay', 'deposite_req');
    $transferOpen = $active('transfer', 'all_transfer', 'success_transfer*');
@endphp

<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-50 w-[272px] -translate-x-full lg:translate-x-0
              transition-transform duration-300 ease-out
              border-r border-line bg-bg-elev/95 backdrop-blur-xl flex flex-col">

    {{-- Brand --}}
    <div class="flex items-center justify-between gap-2 px-5 h-16 border-b border-line shrink-0">
        <a href="/dashboard" class="flex items-center gap-2.5 min-w-0">
            @if($brandLogo)
                <div class="brand-logo-card flex items-center justify-center transition-all">
                    <img src="{{ asset($brandLogo) }}?v={{ filemtime(public_path($brandLogo)) }}" alt="{{ $brandName }}" class="h-8 max-h-8 w-auto max-w-[170px] object-contain">
                </div>
            @else
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-gradient shadow-glow">
                    <span class="font-display text-base font-extrabold text-white">{{ strtoupper(substr($brandName,0,1)) }}</span>
                </span>
                <span class="font-display text-[15px] font-extrabold truncate">{{ $brandName }}</span>
            @endif
        </a>
        <button data-sidebar-close class="lg:hidden grid h-8 w-8 place-items-center rounded-lg text-muted hover:bg-surface" aria-label="Close menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 overflow-y-auto no-scrollbar px-3 py-4 space-y-1">

        <p class="px-3 pb-1.5 pt-1 text-[10px] font-semibold uppercase tracking-widest text-faint">Overview</p>

        <a href="/dashboard" class="{{ $linkBase }} {{ $active('dashboard') ? $linkActive : $linkIdle }}">
            <x-icon name="home" />
            <span>Dashboard</span>
        </a>

        <a href="/authentication" class="{{ $linkBase }} {{ $active('authentication','auth') ? $linkActive : $linkIdle }}">
            <x-icon name="shield" />
            <span>Verification</span>
            <span class="ml-auto h-2 w-2 rounded-full {{ $isKycVerified ? 'bg-positive' : 'bg-warning' }}" title="{{ $isKycVerified ? 'Verified' : 'Verification required' }}"></span>
        </a>

        <p class="px-3 pb-1.5 pt-4 text-[10px] font-semibold uppercase tracking-widest text-faint">Wealth</p>

        {{-- Funds group --}}
        <div>
            <button type="button" data-accordion-trigger aria-expanded="{{ $fundsOpen ? 'true' : 'false' }}"
                    class="{{ $linkBase }} w-full justify-between {{ $fundsOpen ? 'text-content bg-surface' : $linkIdle }}">
                <span class="flex items-center gap-3"><x-icon name="wallet" /> Funds</span>
                <x-icon name="chevron" class="h-4 w-4 transition-transform duration-200 group-aria-expanded:rotate-180" />
            </button>
            <div data-accordion-panel class="grid {{ $fundsOpen ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]' }} transition-[grid-template-rows] duration-300 ease-out">
                <div class="overflow-hidden">
                    <div class="mt-1 ml-4 space-y-0.5 border-l border-line pl-3">
                        <a href="/deposite_funds" class="{{ $subBase }} {{ $active('deposite_funds','deposite_req','crypto_pay','bank_wire') ? $subActive : $subIdle }}">Deposit Funds</a>
                        <a href="/all_deposite" class="{{ $subBase }} {{ $active('all_deposite') ? $subActive : $subIdle }}">All Deposits</a>
                        <a href="{{ $isKycVerified ? '/withraw_funds' : '/authentication' }}" title="{{ $isKycVerified ? 'Withdraw funds' : 'Complete verification to withdraw' }}" class="{{ $subBase }} {{ $active('withraw_funds') ? $subActive : $subIdle }}">Withdraw Funds</a>
                        <a href="/all_withrawal" class="{{ $subBase }} {{ $active('all_withrawal') ? $subActive : $subIdle }}">All Withdrawals</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Transfers group --}}
        <div>
            <button type="button" data-accordion-trigger aria-expanded="{{ $transferOpen ? 'true' : 'false' }}"
                    class="{{ $linkBase }} w-full justify-between {{ $transferOpen ? 'text-content bg-surface' : $linkIdle }}">
                <span class="flex items-center gap-3"><x-icon name="transfer" /> Transfer</span>
                <x-icon name="chevron" class="h-4 w-4 transition-transform duration-200 group-aria-expanded:rotate-180" />
            </button>
            <div data-accordion-panel class="grid {{ $transferOpen ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]' }} transition-[grid-template-rows] duration-300 ease-out">
                <div class="overflow-hidden">
                    <div class="mt-1 ml-4 space-y-0.5 border-l border-line pl-3">
                        <a href="{{ $isKycVerified ? '/transfer' : '/authentication' }}" title="{{ $isKycVerified ? 'Transfer funds' : 'Complete verification to transfer' }}" class="{{ $subBase }} {{ $active('transfer') ? $subActive : $subIdle }}">Fund Transfer</a>
                        <a href="/all_transfer" class="{{ $subBase }} {{ $active('all_transfer') ? $subActive : $subIdle }}">All Transfers</a>
                    </div>
                </div>
            </div>
        </div>

        <p class="px-3 pb-1.5 pt-4 text-[10px] font-semibold uppercase tracking-widest text-faint">Activity</p>

        <a href="/history" class="{{ $linkBase }} {{ $active('history','view_all_transaction') ? $linkActive : $linkIdle }}">
            <x-icon name="book" />
            <span>Transaction History</span>
        </a>

        <a href="/notifications" class="{{ $linkBase }} {{ $active('notifications','news') ? $linkActive : $linkIdle }}">
            <x-icon name="bell" />
            <span>Newsletter</span>
        </a>
    </nav>

    {{-- Footer actions --}}
    <div class="shrink-0 border-t border-line p-3 space-y-1">
        <a href="/contact_us" target="_blank"
           class="{{ $linkBase }} {{ $active('contact_us') ? $linkActive : $linkIdle }}">
            <x-icon name="support" />
            <span>Help / Support</span>
        </a>
        <a href="/user_logout" class="{{ $linkBase }} text-negative hover:bg-negative/10">
            <x-icon name="logout" />
            <span>Logout</span>
        </a>
    </div>
</aside>
