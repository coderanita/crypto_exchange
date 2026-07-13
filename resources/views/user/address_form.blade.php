@extends('layouts.app')

@section('title', 'Address Verification')
@section('page-title', 'Address Verification')
@section('page-subtitle', 'Step 2 of 2 — verify your address')

@section('content')
    @php
        $countries = ['Afghanistan','Albania','Algeria','Argentina','Australia','Austria','Bangladesh','Belgium','Brazil','Bulgaria','Canada','Chile','China','Colombia','Croatia','Czech Republic','Denmark','Egypt','Estonia','Finland','France','Germany','Ghana','Greece','Hong Kong','Hungary','India','Indonesia','Ireland','Israel','Italy','Japan','Kenya','Malaysia','Mexico','Morocco','Netherlands','New Zealand','Nigeria','Norway','Pakistan','Peru','Philippines','Poland','Portugal','Qatar','Romania','Saudi Arabia','Singapore','Slovakia','South Africa','South Korea','Spain','Sweden','Switzerland','Thailand','Turkey','Ukraine','United Arab Emirates','United Kingdom','United States','Vietnam'];
    @endphp

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" /> <span>{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <p class="font-semibold">Please correct the following:</p>
            <ul class="mt-1 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="mx-auto max-w-2xl">
        <form action="/add_verify" method="post" enctype="multipart/form-data" class="space-y-6" id="address-form">
            @csrf

            {{-- Address details --}}
            <div class="card p-6 sm:p-8">
                <h3 class="text-lg font-bold">Residential address</h3>
                <p class="text-xs text-muted mt-1 mb-6">Enter your current residential address.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="address" class="field-label">Street address</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $kyc->address) }}" class="input" placeholder="House no., street" required>
                    </div>
                    <div>
                        <label for="city" class="field-label">City</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $kyc->city) }}" class="input" required>
                    </div>
                    <div>
                        <label for="state" class="field-label">State / Province</label>
                        <input type="text" name="state" id="state" value="{{ old('state', $kyc->state) }}" class="input" required>
                    </div>
                    <div>
                        <label for="pincode" class="field-label">Postal / ZIP code</label>
                        <input type="text" name="pincode" id="pincode" value="{{ old('pincode', $kyc->code) }}" class="input" required>
                    </div>
                    <div>
                        <label for="country" class="field-label">Country</label>
                        <div class="relative">
                            <select name="country" id="country" class="select" required>
                                <option value="" selected disabled>Select country</option>
                                @foreach ($countries as $c)
                                    <option value="{{ $c }}" @selected(old('country', $kyc->adrs_country) === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="nationality" class="field-label">Nationality</label>
                        <div class="relative">
                            <select name="nationality" id="nationality" class="select" required>
                                <option value="" selected disabled>Select nationality</option>
                                @foreach ($countries as $c)
                                    <option value="{{ $c }}" @selected(old('nationality', $kyc->adrs_nationality ?: $kyc->nationality) === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Proof of address --}}
            <div class="card p-6 sm:p-8">
                <h3 class="text-lg font-bold">Proof of address</h3>
                <p class="text-xs text-muted mt-1 mb-6">Upload a utility bill or bank statement (issued within the last 3 months) showing your name and address.</p>
                <label for="address_proof" class="flex h-40 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-line bg-bg-elev p-4 text-center transition-colors hover:border-primary">
                    <img id="proof-preview" class="hidden max-h-full rounded-lg object-contain" alt="">
                    <span id="proof-placeholder" class="flex flex-col items-center gap-2 text-muted">
                        <svg class="h-7 w-7 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0 4 4m-4-4L8 8"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                        <span id="proof-name" class="text-xs">Click to upload document (PDF or image)</span>
                    </span>
                    <input type="file" name="address_proof" id="address_proof" accept="image/*,application/pdf" class="sr-only" required>
                </label>
            </div>

            <div class="flex gap-3">
                <a href="/authentication" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-gradient flex-1 py-3">Submit for verification</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('address_proof');
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;
            var name = document.getElementById('proof-name');
            var img = document.getElementById('proof-preview');
            if (file.type.indexOf('image/') === 0) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result; img.classList.remove('hidden');
                    document.getElementById('proof-placeholder').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                name.textContent = file.name;
            }
        });
    })();
</script>
@endpush
