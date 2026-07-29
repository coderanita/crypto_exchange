@extends('layouts.auth')

@section('title', 'Create account')

@section('content')
    @php $appName = optional(app(\App\Services\CompanySettings::class)->get())->name ?? 'this platform'; @endphp
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold">Create your account</h1>
        <p class="text-muted mt-2 text-sm">
            Already have an account?
            <a href="/login" class="font-semibold text-primary hover:underline">Sign in</a>
        </p>
    </div>

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ url('/signup') }}" method="post" class="space-y-4" id="signup-form" novalidate>
        @csrf

        {{-- Username --}}
        <div>
            <label for="username-input" class="field-label">Username</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <x-icon name="user" class="h-[18px] w-[18px]" />
                </span>
                <input name="username" id="username-input" type="text" required autocomplete="username"
                       value="{{ old('username') }}" placeholder="Choose a username" class="input pl-11">
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label for="email-input" class="field-label">Email address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/></svg>
                </span>
                <input name="email" id="email-input" type="email" required autocomplete="email"
                       value="{{ old('email') }}" placeholder="you@example.com" class="input pl-11">
            </div>
        </div>

        {{-- Password --}}
        <div>
            <label for="password-input" class="field-label">Password</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <x-icon name="lock" class="h-[18px] w-[18px]" />
                </span>
                <input name="password" id="password-input" type="password" required autocomplete="new-password"
                       placeholder="Create a password" class="input pl-11 pr-11">
                <button type="button" data-toggle="#password-input"
                        class="pw-toggle absolute inset-y-0 right-0 grid w-11 place-items-center text-faint hover:text-content" aria-label="Show password">
                    <svg class="eye-open h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="eye-closed hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
                </button>
            </div>
            <div class="mt-2 h-1 rounded-full bg-surface overflow-hidden">
                <div id="pw-strength" class="h-full w-0 rounded-full bg-negative transition-all duration-300"></div>
            </div>
        </div>

        {{-- Confirm password (client-side only) --}}
        <div>
            <label for="password-input-2" class="field-label">Confirm password</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <x-icon name="lock" class="h-[18px] w-[18px]" />
                </span>
                <input id="password-input-2" type="password" required autocomplete="new-password"
                       placeholder="Re-enter your password" class="input pl-11 pr-11">
                <button type="button" data-toggle="#password-input-2"
                        class="pw-toggle absolute inset-y-0 right-0 grid w-11 place-items-center text-faint hover:text-content" aria-label="Show password">
                    <svg class="eye-open h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="eye-closed hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
                </button>
            </div>
            <p id="match-error" class="mt-1.5 hidden text-xs text-negative">Passwords do not match.</p>
        </div>

        {{-- Agreements (client-side gates, mirror legacy) --}}
        <div class="space-y-3 pt-1">
            <label class="flex items-start gap-3 cursor-pointer">
                <input id="checkbox-policy-input" type="checkbox" required
                       class="mt-0.5 h-4 w-4 shrink-0 rounded border-line bg-bg-elev text-primary focus:ring-2 focus:ring-[var(--c-primary-ring)]">
                <span class="text-xs text-muted leading-relaxed">
                    I agree with the <a href="/terms" class="text-primary hover:underline" target="_blank">Terms of Use</a>
                    and <a href="/privacy" class="text-primary hover:underline" target="_blank">Privacy Policy</a>.
                </span>
            </label>
            <label class="flex items-start gap-3 cursor-pointer">
                <input id="checkbox-countries-input" type="checkbox" required
                       class="mt-0.5 h-4 w-4 shrink-0 rounded border-line bg-bg-elev text-primary focus:ring-2 focus:ring-[var(--c-primary-ring)]">
                <span class="text-xs text-muted leading-relaxed">
                    I confirm I am not a citizen or resident of a restricted territory and am eligible to use {{ $appName }}.
                </span>
            </label>
        </div>

        <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Create account</button>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        // Password visibility toggles (multiple)
        document.querySelectorAll('.pw-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.querySelector(btn.getAttribute('data-toggle'));
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('.eye-open').classList.toggle('hidden', show);
                btn.querySelector('.eye-closed').classList.toggle('hidden', !show);
            });
        });

        // Password strength meter
        var pwd = document.getElementById('password-input');
        var meter = document.getElementById('pw-strength');
        pwd.addEventListener('input', function () {
            var v = pwd.value, score = 0;
            if (v.length >= 8) score++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
            if (/\d/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            var pct = [0, 25, 50, 75, 100][score];
            var colors = ['bg-negative','bg-negative','bg-warning','bg-warning','bg-positive'];
            meter.className = 'h-full rounded-full transition-all duration-300 ' + colors[score];
            meter.style.width = pct + '%';
        });

        // Confirm-match validation
        var pwd2 = document.getElementById('password-input-2');
        var matchErr = document.getElementById('match-error');
        document.getElementById('signup-form').addEventListener('submit', function (e) {
            if (pwd.value && pwd2.value && pwd.value !== pwd2.value) {
                e.preventDefault();
                matchErr.classList.remove('hidden');
                pwd2.focus();
            }
        });
        pwd2.addEventListener('input', function () { matchErr.classList.add('hidden'); });
    })();
</script>
@endpush
