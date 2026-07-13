@extends('layouts.app')

@section('title', 'Manage Password')
@section('page-title', 'Manage Password')
@section('page-subtitle', 'Keep your account secure')

@section('content')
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

    <div class="mx-auto max-w-lg">
        <div class="card p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="lock" class="h-6 w-6"/></span>
                <div>
                    <h3 class="font-bold text-lg">Change password</h3>
                    <p class="text-xs text-muted">Choose a strong, unique password.</p>
                </div>
            </div>

            <form action="/update_password" method="post" class="space-y-4" id="password-form">
                @csrf
                @foreach ([
                    ['old_pass', 'Current password', 'current-password'],
                    ['n_pass', 'New password', 'new-password'],
                    ['c_pass', 'Confirm new password', 'new-password'],
                ] as $f)
                    <div>
                        <label for="{{ $f[0] }}" class="field-label">{{ $f[1] }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-faint"><x-icon name="lock" class="h-[18px] w-[18px]"/></span>
                            <input type="password" name="{{ $f[0] }}" id="{{ $f[0] }}" required autocomplete="{{ $f[2] }}"
                                   class="input pl-11 pr-11" placeholder="{{ $f[1] }}">
                            <button type="button" data-toggle="#{{ $f[0] }}" class="pw-toggle absolute inset-y-0 right-0 grid w-11 place-items-center text-faint hover:text-content" aria-label="Show password">
                                <svg class="eye-open h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-closed hidden h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
                            </button>
                        </div>
                        @if($f[0] === 'c_pass')<p id="pw-mismatch" class="mt-1.5 hidden text-xs text-negative">New passwords do not match.</p>@endif
                    </div>
                @endforeach

                <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Update password</button>
            </form>
        </div>
    </div>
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
