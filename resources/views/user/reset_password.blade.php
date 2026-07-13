@extends('layouts.auth')

@section('title', 'Set a new password')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold">Set a new password</h1>
        <p class="text-muted mt-2 text-sm">Choose a strong password you haven’t used before.</p>
    </div>

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="/reset-password" method="post" class="space-y-5" id="reset-form" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="field-label">Email address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/></svg>
                </span>
                <input name="email" id="email" type="email" required autocomplete="email"
                       value="{{ $email ?? old('email') }}" placeholder="you@example.com" class="input pl-11">
            </div>
        </div>

        <div>
            <label for="password" class="field-label">New password</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint"><x-icon name="lock" class="h-[18px] w-[18px]"/></span>
                <input name="password" id="password" type="password" required autocomplete="new-password"
                       placeholder="Create a password" class="input pl-11 pr-11">
                <button type="button" data-toggle="#password" class="pw-toggle absolute inset-y-0 right-0 grid w-11 place-items-center text-faint hover:text-content" aria-label="Show password">
                    <svg class="eye-open h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="eye-closed hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
                </button>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="field-label">Confirm new password</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint"><x-icon name="lock" class="h-[18px] w-[18px]"/></span>
                <input name="password_confirmation" id="password_confirmation" type="password" required autocomplete="new-password"
                       placeholder="Re-enter your password" class="input pl-11 pr-11">
                <button type="button" data-toggle="#password_confirmation" class="pw-toggle absolute inset-y-0 right-0 grid w-11 place-items-center text-faint hover:text-content" aria-label="Show password">
                    <svg class="eye-open h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="eye-closed hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
                </button>
            </div>
            <p id="pw-mismatch" class="mt-1.5 hidden text-xs text-negative">Passwords do not match.</p>
        </div>

        <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Reset password</button>
    </form>

    <p class="mt-8 text-center text-sm text-muted">
        <a href="/login" class="font-semibold text-primary hover:underline">Back to sign in</a>
    </p>
@endsection

@push('scripts')
<script>
    (function () {
        document.querySelectorAll('.pw-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.querySelector(btn.getAttribute('data-toggle'));
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('.eye-open').classList.toggle('hidden', show);
                btn.querySelector('.eye-closed').classList.toggle('hidden', !show);
            });
        });
        var form = document.getElementById('reset-form');
        var p = document.getElementById('password');
        var c = document.getElementById('password_confirmation');
        var err = document.getElementById('pw-mismatch');
        form.addEventListener('submit', function (e) {
            if (p.value && c.value && p.value !== c.value) { e.preventDefault(); err.classList.remove('hidden'); c.focus(); }
        });
        c.addEventListener('input', function () { err.classList.add('hidden'); });
    })();
</script>
@endpush
