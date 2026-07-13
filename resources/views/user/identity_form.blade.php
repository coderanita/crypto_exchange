@extends('layouts.app')

@section('title', 'Identity Verification')
@section('page-title', 'Identity Verification')
@section('page-subtitle', 'Step 1 of 2 — verify your identity')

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
        <form action="/id_verification" method="post" enctype="multipart/form-data" class="space-y-6" id="identity-form">
            @csrf
            {{-- Personal details --}}
            <div class="card p-6 sm:p-8">
                <h3 class="text-lg font-bold">Your details</h3>
                <p class="text-xs text-muted mt-1 mb-6">Enter your information exactly as it appears on your ID.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="fname" class="field-label">Full legal name</label>
                        <input type="text" name="fname" id="fname" value="{{ old('fname', $kyc?->name ?? $user->name) }}" class="input" placeholder="As shown on your ID" required>
                    </div>
                    <div>
                        <label for="id_type" class="field-label">ID type</label>
                        <div class="relative">
                            <select name="id_type" id="id_type" class="select" required>
                                <option value="" selected disabled>Select ID type</option>
                                @foreach (['Passport', "Driver's License", 'National ID', "Voter's Card"] as $t)
                                    <option value="{{ $t }}" @selected(old('id_type', $kyc?->id_type) === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                        </div>
                    </div>
                    <div>
                        <label for="id_no" class="field-label">ID number</label>
                        <input type="text" name="id_no" id="id_no" value="{{ old('id_no', $kyc?->id_no) }}" class="input" placeholder="Document number" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="nationality" class="field-label">Nationality</label>
                        <div class="relative">
                            <select name="nationality" id="nationality" class="select" required>
                                <option value="" selected disabled>Select nationality</option>
                                @foreach ($countries as $c)
                                    <option value="{{ $c }}" @selected(old('nationality', $kyc?->nationality) === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Uploads --}}
            <div class="card p-6 sm:p-8">
                <h3 class="text-lg font-bold">Identity document</h3>
                <p class="text-xs text-muted mt-1 mb-6">Upload a clear image or PDF showing the full document. Only one identity document is required.</p>

                <div>
                        <label class="field-label">ID document</label>
                        <label for="id_image" class="flex h-48 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-line bg-bg-elev p-4 text-center transition-colors hover:border-primary">
                            <img id="id-preview" class="hidden max-h-full rounded-lg object-contain" alt="">
                            <span id="id-placeholder" class="flex flex-col items-center gap-2 text-muted">
                                <x-icon name="shield" class="h-7 w-7 text-primary"/>
                                <span id="id-file-name" class="text-xs">Upload passport, ID card, license, or voter card</span>
                                <span class="text-[11px] text-faint">JPG, PNG, WEBP, or PDF · Maximum 5 MB</span>
                            </span>
                            <input type="file" name="id_image" id="id_image" accept="image/*,application/pdf" class="sr-only" required>
                        </label>
                </div>

                <p class="mt-4 text-xs text-faint">Your document is used solely for identity verification.</p>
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
        var input = document.getElementById('id_image');
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;

            var image = document.getElementById('id-preview');
            var fileName = document.getElementById('id-file-name');
            fileName.textContent = file.name;

            if (file.type.indexOf('image/') !== 0) return;

            var reader = new FileReader();
            reader.onload = function (event) {
                image.src = event.target.result;
                image.classList.remove('hidden');
                document.getElementById('id-placeholder').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endpush
