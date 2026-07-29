@extends('admin.layout.main')
@section('title', 'Manage Password')
@section('main-container')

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

<div class="mx-auto max-w-lg">
    <div class="overflow-hidden rounded-2xl border border-line bg-surface shadow-card">
        <div class="border-b border-line px-5 py-4">
            <h3 class="font-display text-lg font-bold text-content">Manage Login Details</h3>
        </div>
        <div class="p-5 sm:p-6">
            <form action="/c_password" method="post" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="field-label">Admin Email</label>
                    <input id="email" type="email" value="{{$data->email}}" name="email" required class="input">
                </div>

                <div>
                    <label for="o_pass" class="field-label">Old Password</label>
                    <input id="o_pass" type="password" name="o_pass" placeholder="Enter Your Old Password" required class="input">
                </div>

                <div>
                    <label for="n_pass" class="field-label">New Password</label>
                    <input id="n_pass" type="password" name="n_pass" placeholder="Enter Your New Password" required class="input">
                </div>

                <div>
                    <label for="c_pass" class="field-label">Confirm Password</label>
                    <input id="c_pass" type="password" name="c_pass" placeholder="Enter New Password Again" required class="input">
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full">Update Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection