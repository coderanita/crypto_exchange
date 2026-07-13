@extends('layouts.app')

@section('title', 'Contact Us')
@section('page-title', 'Contact Us')
@section('page-subtitle', 'We’re here to help — reach out any time')

@section('content')
    @php $su = session('s_user'); @endphp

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

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- Contact info --}}
        <div class="card p-6 h-fit">
            <h3 class="font-bold text-lg">Get in touch</h3>
            <p class="text-sm text-muted mt-2">Have a question or need support? Send us a message and our team will get back to you shortly.</p>
            <div class="mt-6 space-y-4 text-sm">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="support" class="h-5 w-5"/></span>
                    <div><p class="font-medium">Support</p><p class="text-muted text-xs">24/7 response</p></div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-primary-soft text-primary"><x-icon name="shield" class="h-5 w-5"/></span>
                    <div><p class="font-medium">Secure &amp; private</p><p class="text-muted text-xs">Your data is protected</p></div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="lg:col-span-2 card p-6 sm:p-8">
            <form action="/contact_Send" method="post" class="space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="field-label">Full name</label>
                        <input type="text" name="name" id="name" value="{{ $su['name'] ?? '' }}" class="input" required>
                    </div>
                    <div>
                        <label for="email" class="field-label">Email address</label>
                        <input type="email" name="email" id="email" value="{{ $su['email'] ?? '' }}" class="input" required>
                    </div>
                    <div>
                        <label for="phone" class="field-label">Phone number</label>
                        <input type="tel" name="phone" id="phone" value="{{ $su['phone'] ?? '' }}" class="input" placeholder="+1 555 000 0000">
                    </div>
                    <div>
                        <label for="subject" class="field-label">Subject</label>
                        <input type="text" name="subject" id="subject" class="input" placeholder="How can we help?" required>
                    </div>
                </div>
                <div>
                    <label for="message" class="field-label">Message</label>
                    <textarea name="message" id="message" rows="5" class="input resize-y" placeholder="Write your message…" required></textarea>
                </div>
                <button type="submit" class="btn-gradient px-6 py-3">Send message</button>
            </form>
        </div>
    </div>
@endsection
