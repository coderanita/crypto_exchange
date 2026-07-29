@extends('layouts.auth')

@section('title', 'Verify your email')

@section('content')
    <div class="text-center">
        {{-- Icon --}}
        <div class="mx-auto mb-6 grid h-16 w-16 place-items-center rounded-2xl bg-brand-gradient shadow-glow">
            <svg class="h-8 w-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/>
            </svg>
        </div>

        <h1 class="text-3xl font-extrabold">Check your inbox</h1>
        <p class="text-muted mt-3 text-sm leading-relaxed">
            We’ve sent a verification link to
        </p>
        @if(!empty($email))
            <p class="mt-1 font-semibold text-primary break-all">{{ $email }}</p>
        @endif

        @if(session('success'))
            <div class="mt-4 p-3 rounded-xl bg-positive/10 border border-positive/20 text-positive text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mt-4 p-3 rounded-xl bg-negative/10 border border-negative/20 text-negative text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <p class="text-muted mt-4 text-sm leading-relaxed">
            Click the link in that email to activate your account and continue setting up your profile.
        </p>

        {{-- Helper note --}}
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-line bg-bg-elev px-4 py-3 text-left">
            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-primary-soft text-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
            </span>
            <p class="text-xs text-muted leading-relaxed">
                Can’t find it? Check your spam or promotions folder — delivery can take a couple of minutes.
            </p>
        </div>

        {{-- Actions --}}
        <div class="mt-7 space-y-3">
            <form action="{{ route('resend_verification') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit" class="btn-gradient w-full py-3 text-[15px] inline-flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                    Resend email
                </button>
            </form>
            <a href="/login" class="btn-ghost w-full py-3 text-sm block">Back to sign in</a>
        </div>
    </div>
@endsection
