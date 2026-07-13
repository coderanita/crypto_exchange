@extends('layouts.app')

@section('title', 'Profile')
@section('page-title', 'Profile & Settings')
@section('page-subtitle', 'Manage your personal information and security')

@section('content')
    @php
        $countries = [
            'Afghanistan','Albania','Algeria','Argentina','Australia','Austria','Bangladesh','Belgium','Brazil','Bulgaria',
            'Canada','Chile','China','Colombia','Croatia','Czech Republic','Denmark','Egypt','Estonia','Finland','France',
            'Germany','Ghana','Greece','Hong Kong','Hungary','India','Indonesia','Ireland','Israel','Italy','Japan','Kenya',
            'Malaysia','Mexico','Morocco','Netherlands','New Zealand','Nigeria','Norway','Pakistan','Peru','Philippines',
            'Poland','Portugal','Qatar','Romania','Saudi Arabia','Singapore','Slovakia','South Africa','South Korea','Spain',
            'Sweden','Switzerland','Thailand','Turkey','Ukraine','United Arab Emirates','United Kingdom','United States','Vietnam',
        ];
        // Ensure the user's stored country is selectable even if not in the list
        if ($data->country && !in_array($data->country, $countries)) { array_unshift($countries, $data->country); }
        $avatar = ($data->photo && file_exists(public_path($data->photo))) ? asset($data->photo)
                : (($data->image && file_exists(public_path($data->image))) ? asset($data->image) : asset('default/man.png'));
    @endphp

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Profile header --}}
    <div class="card overflow-hidden mb-6">
        <div class="h-24 bg-brand-gradient relative">
            <div class="absolute -top-6 -right-6 h-28 w-28 rounded-full bg-white/15 blur-2xl"></div>
        </div>
        <div class="px-6 pb-6 -mt-10">
            <div class="flex flex-wrap items-end gap-4">
                <img src="{{ $avatar }}" alt="" class="h-20 w-20 rounded-2xl object-cover ring-4 ring-bg-elev">
                <div class="flex-1 min-w-0 pb-1">
                    <h2 class="text-xl font-bold truncate">{{ $data->name ?: 'Your name' }}</h2>
                    <p class="text-sm text-muted truncate">{{ $data->email }}</p>
                </div>
                <div class="flex items-center gap-2 pb-1">
                    <span class="badge-muted font-mono">ID #{{ $data->user_id }}</span>
                    @if(($data->status ?? '') === 'Active')<span class="badge-positive">● Active</span>@endif
                </div>
            </div>
        </div>
    </div>

    @if(($cardOrders ?? collect())->isNotEmpty())
        <div class="card mb-6 overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4">
                <div>
                    <h3 class="font-semibold">Recent card purchases</h3>
                    <p class="mt-1 text-xs text-muted">Bitcoin orders paid through Transak.</p>
                </div>
                <a href="/history" class="text-xs font-semibold text-primary hover:text-accent">View all</a>
            </div>
            <div class="grid gap-px bg-line sm:grid-cols-2 xl:grid-cols-5">
                @foreach($cardOrders as $cardOrder)
                    @php
                        $cardComplete = $cardOrder->status === 'COMPLETED';
                        $cardFailed = in_array($cardOrder->status, ['FAILED', 'CANCELLED', 'EXPIRED', 'REFUNDED', 'SESSION_FAILED'], true);
                    @endphp
                    <div class="bg-bg-elev p-4">
                        <div class="flex items-start justify-between gap-2">
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-primary-soft text-primary">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                            </span>
                            <span class="h-2 w-2 rounded-full {{ $cardComplete ? 'bg-positive' : ($cardFailed ? 'bg-negative' : 'bg-warning') }}" title="{{ str_replace('_', ' ', $cardOrder->status) }}"></span>
                        </div>
                        <p class="mt-3 font-semibold tnum">{{ $cardOrder->fiat_currency }} {{ number_format((float) $cardOrder->fiat_amount, 2) }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $cardOrder->crypto_amount ? number_format((float) $cardOrder->crypto_amount, 8).' BTC' : str_replace('_', ' ', strtolower($cardOrder->status)) }}</p>
                        <p class="mt-2 text-[11px] text-faint">{{ $cardOrder->created_at->format('M d, Y') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Personal information --}}
        <div class="lg:col-span-2 card p-6 sm:p-8">
            <h3 class="text-lg font-bold">Personal information</h3>
            <p class="text-xs text-muted mt-1 mb-6">Keep your details up to date.</p>

            <form action="/update_profile" method="post" class="space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="field-label">Full name</label>
                        <input type="text" name="name" id="name" value="{{ $data->name }}" class="input" required>
                    </div>
                    <div>
                        <label class="field-label">Email address</label>
                        <input type="email" value="{{ $data->email }}" class="input opacity-70 cursor-not-allowed" readonly>
                    </div>
                    <div>
                        <label for="phone" class="field-label">Phone number</label>
                        <input type="tel" name="phone" id="phone" value="{{ $data->phone }}" class="input" placeholder="+1 555 000 0000">
                    </div>
                    <div>
                        <label for="dob" class="field-label">Date of birth</label>
                        <input type="date" name="dob" id="dob" value="{{ $data->dob }}" class="input">
                    </div>
                    <div>
                        <label for="country" class="field-label">Country</label>
                        <div class="relative">
                            <select name="country" id="country" class="select">
                                <option value="" @selected(!$data->country)>Select a country</option>
                                @foreach ($countries as $c)
                                    <option value="{{ $c }}" @selected($data->country === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="field-label">Address</label>
                        <input type="text" name="address" id="address" value="{{ $data->address }}" class="input" placeholder="Street, city, postal code">
                    </div>
                </div>
                <div class="pt-2">
                    <button type="submit" class="btn-gradient px-6 py-2.5">Save changes</button>
                </div>
            </form>
        </div>

        {{-- Security --}}
        <div class="card p-6 sm:p-8 h-fit">
            <h3 class="text-lg font-bold">Security</h3>
            <p class="text-xs text-muted mt-1 mb-6">Change your password.</p>

            <form action="/update_password" method="post" class="space-y-4" id="password-form">
                @csrf
                <div>
                    <label for="old_pass" class="field-label">Current password</label>
                    <input type="password" name="old_pass" id="old_pass" class="input" required autocomplete="current-password">
                </div>
                <div>
                    <label for="n_pass" class="field-label">New password</label>
                    <input type="password" name="n_pass" id="n_pass" class="input" required autocomplete="new-password">
                </div>
                <div>
                    <label for="c_pass" class="field-label">Confirm new password</label>
                    <input type="password" name="c_pass" id="c_pass" class="input" required autocomplete="new-password">
                    <p id="pw-mismatch" class="mt-1.5 hidden text-xs text-negative">New passwords do not match.</p>
                </div>
                <button type="submit" class="btn-primary w-full">Update password</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('password-form');
        var n = document.getElementById('n_pass');
        var c = document.getElementById('c_pass');
        var err = document.getElementById('pw-mismatch');
        form.addEventListener('submit', function (e) {
            if (n.value && c.value && n.value !== c.value) { e.preventDefault(); err.classList.remove('hidden'); c.focus(); }
        });
        c.addEventListener('input', function () { err.classList.add('hidden'); });
    })();
</script>
@endpush
