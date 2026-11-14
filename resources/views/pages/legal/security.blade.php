@extends('layouts.app')

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
    <section class="w-full py-12">
        <div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                Security &amp; Sovereignty
            </span>
            <h1 class="font-display text-4xl sm:text-5xl font-bold text-on-surface tracking-tight">Data Security &amp; Sovereign AI Policy</h1>
            <p class="font-body-md text-on-surface-variant mt-2">Enterprise Defense-in-Depth Architecture</p>
        </div>

        <div class="p-8 sm:p-10 rounded-2xl bg-surface-container-low border border-surface-container-high space-y-8 text-on-surface-variant leading-relaxed">
            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">1. Sovereign AI Infrastructure &amp; Isolation</h2>
                <p>
                    Every client workload is segregated within an isolated Virtual Private Cloud (VPC) or deployed directly on-premise onto dedicated NVIDIA GPU clusters. No shared inference tenancy, no leakage between model states, and no multi-tenant memory stores.
                </p>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">2. Encryption Standards</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 rounded-xl bg-surface-container border border-surface-container-high">
                        <div class="font-bold text-secondary mb-1">Data at Rest</div>
                        <div>Encrypted with AES-256 using client-managed AWS KMS / GCP Cloud KMS keys.</div>
                    </div>
                    <div class="p-4 rounded-xl bg-surface-container border border-surface-container-high">
                        <div class="font-bold text-secondary mb-1">Data in Transit</div>
                        <div>Enforced TLS 1.3 with mTLS (Mutual TLS) across all microservice &amp; agent node interfaces.</div>
                    </div>
                </div>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">3. Regulatory &amp; Industry Alignment</h2>
                <ul class="list-disc pl-5 space-y-2 text-sm">
                    <li><strong>RBI Digital Lending &amp; IT Directives:</strong> Strict audit trails, synthetic data scrubbing, and localized credit risk parameter logging.</li>
                    <li><strong>DPDP Act 2023:</strong> Granular consent logging, purpose-bound data ingestion, and cryptographic erasure verification.</li>
                    <li><strong>HIPAA &amp; ABDM (Ayushman Bharat Digital Mission):</strong> Full de-identification pipelines (Safe Harbor method) prior to vectorization.</li>
                </ul>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">4. Prompt Injection &amp; Guardrails</h2>
                <p>
                    All inference endpoints are wrapped with programmable guardrails (NeMo Guardrails &amp; Llama-Guard 3) executing real-time semantic filters for jailbreak attempts, PII detection/masking, and hallucination bounds before returning responses to user interfaces.
                </p>
            </section>
        </div>
    </div>
    </section>
</main>
@endsection

