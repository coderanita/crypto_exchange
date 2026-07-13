@extends('layouts.auth')

@section('title', 'Log In')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold">Welcome back</h1>
        <p class="text-muted mt-2 text-sm">
            Don’t have an account?
            <a href="/signup" class="font-semibold text-primary hover:underline">Create one</a>
        </p>
    </div>

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" />
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form action="/login" method="post" class="space-y-5" id="login-form" novalidate>
        @csrf

        {{-- Email --}}
        <div>
            <label for="email-input" class="field-label">Email address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <x-icon name="bell" class="hidden" />
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/></svg>
                </span>
                <input name="email" id="email-input" type="email" required autocomplete="email"
                       value="{{ old('email') }}" placeholder="you@example.com"
                       class="input pl-11">
            </div>
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password-input" class="field-label mb-0">Password</label>
                <a href="/forgot-password" class="text-xs font-medium text-muted hover:text-primary">Forgot password?</a>
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <x-icon name="lock" class="h-[18px] w-[18px]" />
                </span>
                <input name="password" id="password-input" type="password" required autocomplete="current-password"
                       placeholder="Enter your password" class="input pl-11 pr-11">
                <button type="button" id="toggle-password"
                        class="absolute inset-y-0 right-0 grid w-11 place-items-center text-faint hover:text-content"
                        aria-label="Show password">
                    <svg id="eye-open" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg id="eye-closed" class="hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
                </button>
            </div>
        </div>

        {{-- Human verification (client-side gate, mirrors original captcha) --}}
        <div>
            <label for="captcha-input" class="field-label">Security check</label>
            <div class="flex items-center gap-3">
                <div class="flex select-none items-center gap-2 rounded-xl border border-line bg-bg-elev px-3 py-2.5">
                    <span id="captcha-code" class="font-mono text-lg font-bold tracking-[0.35em] text-gradient"
                          style="text-decoration: line-through; text-decoration-color: var(--c-primary);">-----</span>
                    <button type="button" id="captcha-refresh" class="grid h-7 w-7 place-items-center rounded-lg text-muted hover:text-primary hover:bg-primary-soft" aria-label="Refresh code">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.6-6.4M21 3v5h-5"/></svg>
                    </button>
                </div>
                <input id="captcha-input" type="text" inputmode="numeric" required autocomplete="off"
                       placeholder="Enter code" class="input flex-1">
            </div>
            <p id="captcha-error" class="mt-1.5 hidden text-xs text-negative">The code doesn’t match. Please try again.</p>
        </div>

        <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Sign in</button>
    </form>

    <p class="mt-8 text-center text-xs text-faint">
        Protected by industry-standard encryption. Only use the official site.
    </p>
@endsection

@push('scripts')
<script>
    (function () {
        // Password visibility toggle
        var pwd = document.getElementById('password-input');
        var toggle = document.getElementById('toggle-password');
        toggle && toggle.addEventListener('click', function () {
            var show = pwd.type === 'password';
            pwd.type = show ? 'text' : 'password';
            document.getElementById('eye-open').classList.toggle('hidden', show);
            document.getElementById('eye-closed').classList.toggle('hidden', !show);
        });

        // Lightweight client-side captcha (not submitted — mirrors legacy behaviour)
        var codeEl = document.getElementById('captcha-code');
        var input = document.getElementById('captcha-input');
        var err = document.getElementById('captcha-error');
        var current = '';
        function gen() {
            current = String(Math.floor(10000 + Math.random() * 90000));
            codeEl.textContent = current;
        }
        document.getElementById('captcha-refresh').addEventListener('click', function () { gen(); input.value=''; err.classList.add('hidden'); });
        input.addEventListener('input', function () { err.classList.add('hidden'); });
        gen();

        document.getElementById('login-form').addEventListener('submit', function (e) {
            var emailOk = document.getElementById('email-input').value.trim() !== '';
            var pwdOk = pwd.value !== '';
            if (!emailOk || !pwdOk) return; // let native required handle empties
            if (input.value.trim() !== current) {
                e.preventDefault();
                err.classList.remove('hidden');
                gen(); input.value=''; input.focus();
            }
        });
    })();
</script>
@endpush
