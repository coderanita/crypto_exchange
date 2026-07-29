@extends('layouts.auth')

@section('title', 'Privacy Policy')

@section('content')
    <div class="mb-8 max-w-3xl mx-auto text-left">
        <h1 class="text-3xl font-extrabold mb-4">Privacy Policy</h1>
        <p class="text-sm text-muted mb-8">Last updated: {{ now()->format('F j, Y') }}</p>
        
        <div class="space-y-6 text-sm text-content">
            <section>
                <h2 class="text-xl font-bold mb-2">1. Information We Collect</h2>
                <p>We collect information you provide directly to us, such as when you create an account, complete identity verification (KYC), or contact support. This includes your name, email, phone number, and identification documents.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">2. How We Use Your Information</h2>
                <p>We use the collected information to provide, maintain, and improve our services, process your transactions, comply with legal obligations, and protect against fraudulent or illegal activity.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">3. Information Sharing</h2>
                <p>We do not sell your personal information. We may share your data with third-party service providers (like payment processors and identity verification services) only as necessary to provide our services and ensure compliance.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">4. Data Security</h2>
                <p>We implement industry-standard security measures, including encryption and secure storage, to protect your personal information from unauthorized access, alteration, or disclosure.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">5. Your Rights</h2>
                <p>You have the right to access, update, or request deletion of your personal information, subject to our legal and regulatory retention obligations. Please contact our support team to exercise these rights.</p>
            </section>
        </div>
        
        <div class="mt-8 pt-6 border-t border-muted/20">
            <a href="/login" class="text-primary font-semibold hover:underline">&larr; Back to Login</a>
        </div>
    </div>
@endsection
