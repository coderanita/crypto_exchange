@extends('layouts.app')

@section('title', 'Confirm Transfer')
@section('page-title', 'Confirm Transfer')
@section('page-subtitle', 'Review the recipient before sending')

@section('content')
    @php
        $avatar = ($user->image && file_exists(public_path($user->image))) ? asset($user->image) : asset('default/man.png');
    @endphp

    <div class="mx-auto max-w-lg">
        <div class="card p-6 sm:p-8">
            {{-- Amount --}}
            <div class="text-center">
                <p class="text-sm text-muted">You are sending</p>
                <p class="tnum text-4xl sm:text-5xl font-display font-extrabold mt-2 text-gradient">${{ number_format((float) $amount, 2) }}</p>
            </div>

            {{-- Recipient --}}
            <div class="mt-7 rounded-2xl border border-line bg-bg-elev p-5">
                <p class="text-xs font-semibold uppercase tracking-widest text-faint mb-3">Recipient</p>
                <div class="flex items-center gap-3">
                    <img src="{{ $avatar }}" alt="" class="h-12 w-12 rounded-xl object-cover">
                    <div class="min-w-0">
                        <p class="font-semibold truncate">{{ $user->name ?: 'Account holder' }}</p>
                        <p class="text-sm text-muted truncate">{{ $user->email }}</p>
                    </div>
                    <span class="ml-auto badge-muted font-mono">#{{ $user->user_id }}</span>
                </div>
            </div>

            {{-- Confirm form --}}
            <form action="/transfer_now" method="post" class="mt-6 space-y-3">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->user_id }}">
                <input type="hidden" name="name" value="{{ $user->name }}">
                <input type="hidden" name="email" value="{{ $user->email }}">
                <input type="hidden" name="amount" value="{{ $amount }}">

                <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Confirm &amp; send</button>
                <a href="/transfer" class="btn-ghost w-full py-3 text-sm">Cancel</a>
            </form>

            <p class="mt-5 flex items-center justify-center gap-2 text-xs text-faint">
                <x-icon name="shield" class="h-4 w-4"/> This transfer is instant and cannot be reversed.
            </p>
        </div>
    </div>
@endsection
