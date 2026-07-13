@extends('layouts.app')

@section('title', 'Verification')
@section('page-title', 'Verification')
@section('page-subtitle', 'Verify your identity and address')

@section('content')
    @php
        $stateMeta = [
            0 => ['label' => 'Not started', 'cls' => 'badge-muted'],
            1 => ['label' => 'Under review', 'cls' => 'badge-warning'],
            2 => ['label' => 'Verified', 'cls' => 'badge-positive'],
            3 => ['label' => 'Rejected', 'cls' => 'badge-negative'],
        ];
        $identityStatus = (int) $u_info->id_status;
        $addressStatus = (int) $u_info->add_status;
        $identityState = $stateMeta[$identityStatus] ?? $stateMeta[0];
        $addressState = $stateMeta[$addressStatus] ?? $stateMeta[0];
        $verifiedCount = ($identityStatus === 2 ? 1 : 0) + ($addressStatus === 2 ? 1 : 0);
        $isVerified = $u_info->isKycVerified();
        $canSubmitAddress = in_array($identityStatus, [1, 2], true);
        $isUnderReview = ! $isVerified
            && in_array($identityStatus, [1, 2], true)
            && in_array($addressStatus, [1, 2], true);
        $heroTitle = $isVerified
            ? 'Account verified'
            : ($isUnderReview ? 'Verification under review' : 'Complete account verification');
        $heroBadge = $isVerified
            ? ['Verified', 'badge-positive']
            : ($isUnderReview ? ['Under review', 'badge-warning'] : ['Action required', 'badge-warning']);
        $progressCount = $isUnderReview ? 2 : $verifiedCount;
        $progressLabel = $isUnderReview ? 'checks submitted' : 'checks approved';
    @endphp

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
        </div>
    @endif
    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-positive/30 bg-positive/10 px-4 py-3 text-sm text-positive">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="card mb-6 overflow-hidden">
        <div class="h-1 {{ $isVerified ? 'bg-positive' : 'bg-brand-gradient' }}"></div>
        <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-4">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl {{ $isVerified ? 'bg-positive/10 text-positive' : 'bg-primary-soft text-primary' }}">
                    <x-icon name="shield" class="h-6 w-6" />
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-bold">{{ $heroTitle }}</h2>
                        <span class="{{ $heroBadge[1] }}">{{ $heroBadge[0] }}</span>
                    </div>
                    <p class="mt-1 max-w-2xl text-sm text-muted">
                        @if($isVerified)
                            Transfers and withdrawals are unlocked for your account.
                        @elseif($isUnderReview)
                            Both documents have been submitted. The admin team is reviewing your verification details.
                        @else
                            Deposits and all other account features remain available. Transfers and withdrawals unlock after both checks are approved.
                        @endif
                    </p>
                </div>
            </div>
            <div class="shrink-0 text-left sm:text-right">
                <p class="text-3xl font-display font-extrabold tnum">{{ $progressCount }}<span class="text-lg text-muted">/2</span></p>
                <p class="text-xs text-muted">{{ $progressLabel }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <div class="card flex flex-col p-6">
            <div class="flex items-center justify-between gap-3">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-primary-soft text-primary">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="9" cy="11" r="2"/><path d="M14 9h4M14 13h4M6.5 16a3 3 0 0 1 5 0"/></svg>
                </span>
                <span class="{{ $identityState['cls'] }}">{{ $identityState['label'] }}</span>
            </div>
            <p class="mt-5 text-xs font-semibold uppercase tracking-widest text-faint">Step 1</p>
            <h3 class="mt-1 text-lg font-bold">Identity verification</h3>
            <p class="mt-2 flex-1 text-sm text-muted">
                @switch($identityStatus)
                    @case(1) Your identity document is being reviewed by the admin team. @break
                    @case(2) Your identity document has been approved. @break
                    @case(3) Your identity document was rejected. Review it and submit again. @break
                    @default Upload a passport, national ID, driver’s license, or voter card.
                @endswitch
            </p>
            @if(in_array($identityStatus, [0, 3], true))
                <a href="/identity_form" class="btn-primary mt-5 w-full">{{ $identityStatus === 3 ? 'Submit identity again' : 'Verify identity' }}</a>
            @elseif($identityStatus === 1)
                <span class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-warning/10 px-4 py-3 text-sm font-semibold text-warning"><x-icon name="shield" class="h-4 w-4"/> Review in progress</span>
            @else
                <span class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-positive/10 px-4 py-3 text-sm font-semibold text-positive"><x-icon name="shield" class="h-4 w-4"/> Identity approved</span>
            @endif
        </div>

        <div class="card flex flex-col p-6">
            <div class="flex items-center justify-between gap-3">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-primary-soft text-primary">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <span class="{{ $addressState['cls'] }}">{{ $addressState['label'] }}</span>
            </div>
            <p class="mt-5 text-xs font-semibold uppercase tracking-widest text-faint">Step 2</p>
            <h3 class="mt-1 text-lg font-bold">Address verification</h3>
            <p class="mt-2 flex-1 text-sm text-muted">
                @switch($addressStatus)
                    @case(1) Your proof of address is being reviewed by the admin team. @break
                    @case(2) Your residential address has been approved. @break
                    @case(3) Your proof of address was rejected. Review it and submit again. @break
                    @default Upload a recent utility bill or bank statement after submitting identity verification.
                @endswitch
            </p>
            @if(in_array($addressStatus, [0, 3], true) && $canSubmitAddress)
                <a href="/address_form" class="btn-primary mt-5 w-full">{{ $addressStatus === 3 ? 'Submit address again' : 'Verify address' }}</a>
            @elseif(in_array($addressStatus, [0, 3], true))
                <span class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl border border-line bg-surface px-4 py-3 text-sm font-semibold text-muted"><x-icon name="lock" class="h-4 w-4"/> Submit identity first</span>
            @elseif($addressStatus === 1)
                <span class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-warning/10 px-4 py-3 text-sm font-semibold text-warning"><x-icon name="shield" class="h-4 w-4"/> Review in progress</span>
            @else
                <span class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-positive/10 px-4 py-3 text-sm font-semibold text-positive"><x-icon name="shield" class="h-4 w-4"/> Address approved</span>
            @endif
        </div>
    </div>
@endsection
