@extends('layouts.app')

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
    <section class="w-full py-12">
        <div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                Legal Terms
            </span>
            <h1 class="font-display text-4xl sm:text-5xl font-bold text-on-surface tracking-tight">Terms of Engagement</h1>
            <p class="font-body-md text-on-surface-variant mt-2">Effective Date: November 2026 | Bharat AI Foundry (AI Consultant Agency India)</p>
        </div>

        <div class="p-8 sm:p-10 rounded-2xl bg-surface-container-low border border-surface-container-high space-y-8 text-on-surface-variant leading-relaxed">
            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">1. Enterprise Engagements &amp; Master Services Agreements</h2>
                <p>
                    All technical development, consulting sprints, and deployment deliverables undertaken by AI Consultant Agency are governed by formal Master Services Agreements (MSAs), Statements of Work (SOWs), and bilateral Non-Disclosure Agreements (NDAs).
                </p>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">2. Intellectual Property (IP) Ownership</h2>
                <div class="p-4 rounded-xl bg-surface-container border border-primary/30 text-on-surface">
                    <strong class="text-primary">Full Client IP Ownership:</strong> All bespoke fine-tuned weights, domain-specific LoRA adapters, bespoke agent state machines, RAG embedding databases, and application code authored specifically for client contracts become the sole and exclusive intellectual property of the client upon final milestone settlement.
                </div>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">3. Service Level Agreements (SLAs) &amp; Uptime</h2>
                <p>
                    Production deployments architected under our Turnkey &amp; Managed MLOps tiers maintain a target SLA of 99.4% inference availability, guaranteed failover protocols, and automated circuit breakers to protect against foundation model API outages.
                </p>
            </section>

            <section class="w-full space-y-3">
                <h2 class="font-display text-xl font-bold text-on-surface">4. Governing Law &amp; Dispute Resolution</h2>
                <p>
                    These terms and any agreements arising hereunder shall be construed and governed in accordance with the laws of the Republic of India. The courts located at Bengaluru, Karnataka, shall hold exclusive jurisdiction.
                </p>
            </section>
        </div>
    </div>
    </section>
</main>
@endsection

