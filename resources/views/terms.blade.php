@extends('layouts.auth')

@section('title', 'Terms of Use')

@section('content')
    <div class="mb-8 max-w-3xl mx-auto text-left">
        <h1 class="text-3xl font-extrabold mb-4">Terms of Use</h1>
        <p class="text-sm text-muted mb-8">Last updated: {{ now()->format('F j, Y') }}</p>
        
        <div class="space-y-6 text-sm text-content">
            <section>
                <h2 class="text-xl font-bold mb-2">1. Acceptance of Terms</h2>
                <p>By accessing or using our platform, you agree to be bound by these Terms of Use and all applicable laws and regulations. If you do not agree with any part of these terms, you may not use our services.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">2. Eligibility</h2>
                <p>You must be at least 18 years old and capable of forming a binding contract to use our services. By using our platform, you represent and warrant that you meet all eligibility requirements.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">3. Account Security</h2>
                <p>You are responsible for maintaining the confidentiality of your account credentials, including your password and any two-factor authentication methods. You agree to notify us immediately of any unauthorized access to your account.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">4. Prohibited Activities</h2>
                <p>You may not use our platform for any illegal, fraudulent, or unauthorized purpose. This includes, but is not limited to, money laundering, financing terrorism, or attempting to exploit vulnerabilities in our system.</p>
            </section>
            
            <section>
                <h2 class="text-xl font-bold mb-2">5. Disclaimer of Warranties</h2>
                <p>Our services are provided on an "as is" and "as available" basis without any warranties of any kind. We do not guarantee that our platform will be uninterrupted, error-free, or fully secure at all times.</p>
            </section>
        </div>
        
        <div class="mt-8 pt-6 border-t border-muted/20">
            <a href="/login" class="text-primary font-semibold hover:underline">&larr; Back to Login</a>
        </div>
    </div>
@endsection
