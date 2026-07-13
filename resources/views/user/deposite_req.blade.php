@extends('layouts.app')

@section('title', 'Request Deposit')
@section('page-title', 'Request Deposit')
@section('page-subtitle', 'Submit a manual deposit request')

@section('content')
    <div class="mx-auto max-w-lg card p-6 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="wallet" class="h-6 w-6"/></span>
            <div>
                <h3 class="font-bold text-lg">Deposit request</h3>
                <p class="text-xs text-muted">Your request will be reviewed by our team</p>
            </div>
        </div>

        <form action="/deposite_funds" method="post" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="field-label">Name</label>
                <input type="text" name="name" id="name" value="{{ session('s_user')['name'] ?? '' }}" class="input opacity-80" readonly>
            </div>
            <div>
                <label for="amount" class="field-label">Amount</label>
                <input type="text" name="amount" id="amount" placeholder="Enter the amount" class="input tnum" required>
            </div>
            <div class="flex gap-3 pt-1">
                <a href="/dashboard" class="btn-ghost flex-1 py-3">Cancel</a>
                <button type="submit" class="btn-gradient flex-1 py-3">Submit request</button>
            </div>
        </form>
    </div>
@endsection
