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
    <div class="card p-6 sm:p-8 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <img src="{{ $avatar }}" alt="" class="h-24 w-24 rounded-full object-cover border border-line shrink-0">
                <div class="min-w-0">
                    <h2 class="text-2xl font-bold text-content">{{ $data->name ?: 'Your name' }}</h2>
                    <p class="text-sm text-muted mt-1">{{ $data->email }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="badge-muted font-mono text-xs">ID #{{ $data->user_id }}</span>
                @if(($data->status ?? '') === 'Active')<span class="badge-positive">● Active</span>@endif
            </div>
        </div>
    </div>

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
