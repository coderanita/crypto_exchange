@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold">Reset your password</h1>
        <p class="text-muted mt-2 text-sm">Enter your account email and we’ll send you a secure link to set a new password.</p>
    </div>

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" />
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @error('email')
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ $message }}</span>
        </div>
    @enderror

    <form action="/forgot-password" method="post" class="space-y-5" novalidate>
        @csrf
        <div>
            <label for="email" class="field-label">Email address</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/></svg>
                </span>
                <input name="email" id="email" type="email" required autocomplete="email"
                       value="{{ old('email') }}" placeholder="you@example.com" class="input pl-11">
            </div>
        </div>

        <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Send reset link</button>
    </form>

    <p class="mt-8 text-center text-sm text-muted">
        Remembered it?
        <a href="/login" class="font-semibold text-primary hover:underline">Back to sign in</a>
    </p>
@endsection
