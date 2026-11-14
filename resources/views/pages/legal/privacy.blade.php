@extends('layouts.app')

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
    <section class="w-full py-12">
        <div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                Legal &amp; Compliance
            </span>
            <h1 class="font-display text-4xl sm:text-5xl font-bold text-on-surface tracking-tight">Privacy Policy</h1>
            <p class="font-body-md text-on-surface-variant mt-2">Effective Date: November 2026 | Bharat AI Foundry (AI Consultant Agency India)</p>
        </div>

        <div class="p-8 sm:p-10 rounded-2xl bg-surface-container-low border border-surface-container-high space-y-8 text-on-surface-variant leading-relaxed">
            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">1. Introduction &amp; Scope</h2>
                <p>
                    Bharat AI Foundry and AI Consultant Agency India ("we", "our", or "us") are committed to safeguarding the privacy and data security of our enterprise clients, prospective partners, and website visitors. This Privacy Policy details how we collect, process, isolate, and protect your information in full alignment with the <strong>Digital Personal Data Protection (DPDP) Act, 2023</strong> of India.
                </p>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">2. Zero Client Data Retention for Model Training</h2>
                <div class="p-4 rounded-xl bg-surface-container border border-secondary/30 text-on-surface">
                    <strong class="text-secondary">Core Guarantee:</strong> Under no circumstance do we store, index, or use proprietary customer documents, database records, prompts, or proprietary weights to train general foundation models or third-party architectures. All enterprise engagements operate under dedicated, single-tenant or client-owned private VPC infrastructure.
                </div>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">3. Information Collected</h2>
                <ul class="list-disc pl-5 space-y-2 text-sm">
                    <li><strong>Contact &amp; Discovery Inquiries:</strong> Name, professional email, phone number, organization name, and technical project parameters provided through discovery scheduling forms.</li>
                    <li><strong>Telemetry &amp; Site Logs:</strong> Pseudonymized technical logs (IP address, browser type, interaction timing) strictly to maintain uptime, prevent denial-of-service, and improve user navigation.</li>
                    <li><strong>Cookies:</strong> Essential session cookies required for authentication, security validation, and CSRF protection. We do not deploy third-party advertising cookies.</li>
                </ul>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">4. Data Sovereignty &amp; Residency</h2>
                <p>
                    All telemetry, analytics, and inquiry databases are hosted exclusively within certified tier-4 Indian data centers (MeitY empaneled cloud providers in Mumbai, Hyderabad, and Bengaluru regions) ensuring that your metadata never exits sovereign Indian jurisdiction without explicit contractual authorization.
                </p>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">5. Your Statutory Rights</h2>
                <p>
                    Under the DPDP Act 2023, you hold the right to access, rectify, or demand the deletion of any personal identification records retained by our advisory team. Inquiries may be directed to our designated Data Protection Officer at <a href="mailto:privacy@ai-consultant.agency" class="text-secondary hover:underline">privacy@ai-consultant.agency</a>.
                </p>
            </section>
        </div>
    </div>
    </section>
</main>
@endsection

