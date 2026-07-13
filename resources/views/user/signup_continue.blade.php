@extends('layouts.auth')

@section('title', 'Complete your profile')
@section('form-width', 'max-w-2xl')

@php
    $countries = [
        'Afghanistan','Albania','Algeria','Argentina','Australia','Austria','Bangladesh','Belgium','Brazil','Bulgaria',
        'Canada','Chile','China','Colombia','Croatia','Czech Republic','Denmark','Egypt','Estonia','Finland','France',
        'Germany','Ghana','Greece','Hong Kong','Hungary','India','Indonesia','Ireland','Israel','Italy','Japan','Kenya',
        'Malaysia','Mexico','Morocco','Netherlands','New Zealand','Nigeria','Norway','Pakistan','Peru','Philippines',
        'Poland','Portugal','Qatar','Romania','Saudi Arabia','Singapore','Slovakia','South Africa','South Korea','Spain',
        'Sweden','Switzerland','Thailand','Turkey','Ukraine','United Arab Emirates','United Kingdom','United States','Vietnam',
    ];
@endphp

@section('content')
    <div class="mb-8">
        <span class="eyebrow mb-3">Step 2 of 2</span>
        <h1 class="text-3xl font-extrabold">Complete your profile</h1>
        <p class="text-muted mt-2 text-sm">A few details to activate your account and stay compliant.</p>
    </div>

    @if (session('error'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-negative/30 bg-negative/10 px-4 py-3 text-sm text-negative">
            <x-icon name="shield" class="h-5 w-5 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form action="/signup_continue/{{ $user_id }}" method="POST" enctype="multipart/form-data" class="space-y-5" id="continue-form">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            {{-- First name --}}
            <div>
                <label for="first_name" class="field-label">First name</label>
                <input required name="first_name" id="first_name" type="text" value="{{ old('first_name') }}" placeholder="John" class="input">
            </div>
            {{-- Last name --}}
            <div>
                <label for="last_name" class="field-label">Last name</label>
                <input required name="last_name" id="last_name" type="text" value="{{ old('last_name') }}" placeholder="Doe" class="input">
            </div>

            {{-- Country --}}
            <div>
                <label for="country" class="field-label">Country</label>
                <div class="relative">
                    <select required name="country" id="country" class="select">
                        <option value="" selected disabled>Select a country</option>
                        @foreach ($countries as $c)
                            <option value="{{ $c }}" @selected(old('country') === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                    <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                </div>
            </div>

            {{-- Phone --}}
            <div>
                <label for="phone" class="field-label">Phone number</label>
                <input required name="phone" id="phone" type="tel" value="{{ old('phone') }}" placeholder="+1 555 000 0000" class="input">
            </div>

            {{-- DOB --}}
            <div>
                <label for="dob" class="field-label">Date of birth</label>
                <input required name="dob" id="dob" type="date" value="{{ old('dob') }}" class="input">
            </div>

            {{-- ID type --}}
            <div>
                <label for="id_type" class="field-label">ID type</label>
                <div class="relative">
                    <select required name="id_type" id="id_type" class="select">
                        <option value="" selected disabled>Select ID type</option>
                        @foreach (["Driver's License", 'National ID', "Voter's Card"] as $t)
                            <option value="{{ $t }}" @selected(old('id_type') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                    <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                </div>
            </div>
        </div>

        {{-- Address --}}
        <div>
            <label for="address" class="field-label">Residential address</label>
            <input required name="address" id="address" type="text" value="{{ old('address') }}" placeholder="Street, city, postal code" class="input">
        </div>

        {{-- Photo upload --}}
        <div>
            <label class="field-label">Profile photo</label>
            <label for="photo" class="flex cursor-pointer items-center gap-4 rounded-xl border border-dashed border-line bg-bg-elev px-4 py-4 transition-colors hover:border-primary">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0 4 4m-4-4L8 8"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                </span>
                <span class="min-w-0">
                    <span id="photo-name" class="block text-sm font-medium truncate">Click to upload a photo</span>
                    <span class="block text-xs text-faint mt-0.5">PNG or JPG · max 10MB</span>
                </span>
                <input required name="photo" id="photo" type="file" accept="image/*" class="sr-only">
            </label>
        </div>

        <button type="submit" class="btn-gradient w-full py-3 text-[15px]">Finish setup</button>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('photo');
        var name = document.getElementById('photo-name');
        input.addEventListener('change', function () {
            name.textContent = input.files && input.files.length ? input.files[0].name : 'Click to upload a photo';
        });
    })();
</script>
@endpush
