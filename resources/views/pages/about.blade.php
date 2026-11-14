@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/about.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full text-on-surface">
<!-- Section 1: Breadcrumb & Status Ribbon -->
<section class="w-full bg-surface-container-lowest py-3">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-3 text-body-sm font-body-sm">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-medium">About Us</span>
</nav>
<div class="flex flex-wrap items-center gap-2 lg:gap-3 text-label-md font-label-md">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-secondary">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
<span>AI Engineering &amp; Applied Research Collective</span>
</div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-primary">hub</span>
<span>Pan-India Delivery Hubs: BLR • BOM • DEL</span>
</div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-secondary">verified</span>
<span>ISO 27001 &amp; DPDP Compliant</span>
</div>
</div>
</div>
</section>
<!-- Section 2: Hero Section & Foundry Architecture Core Visualizer -->
<section class="relative w-full pt-10 pb-16 overflow-hidden">
<!-- Ambient glowing backdrops -->
<div class="absolute -top-32 left-1/4 w-96 h-96 rounded-full bg-primary-container/15 blur-[120px] pointer-events-none"></div>
<div class="absolute top-1/3 -right-20 w-[500px] h-[500px] rounded-full bg-secondary/10 blur-[140px] pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-10">
<div class="flex flex-col items-start gap-4 max-w-4xl">
<span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md tracking-wider uppercase">
<span class="material-symbols-outlined text-[16px]">domain_verification</span>
          About AI Consultant Agency
        </span>
<h1 class="font-display text-display-mobile lg:text-display text-on-surface tracking-tight leading-tight">
          Engineering Pragmatic Intelligence for Indian Enterprises &amp; High-Growth Startups
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed">
          We are an India-first AI development agency bridging the gap between frontier AI research and battle-tested production software. We build autonomous agent swarms, vernacular automation, domain-trained RAG, and custom AI SaaS products that deliver measurable business impact.
        </p>
<div class="flex flex-wrap items-center gap-4 pt-2">
<a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-lg shadow-primary-container/25 hover:bg-primary hover:text-on-primary transition-all" href="#consultation-inquiry">
<span>Schedule an Intro Consultation</span>
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
</a>
<a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high hover:text-secondary transition-all" href="#capabilities">
<span>Explore Engineering Capabilities</span>
<span class="material-symbols-outlined text-[18px]">arrow_downward</span>
</a>
</div>
</div>
<!-- Metrics High-Density Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 w-full">
<div class="p-5 rounded-xl bg-surface-container flex flex-col justify-between">
<div class="flex items-center justify-between text-secondary">
<span class="material-symbols-outlined text-[24px]">rocket_launch</span>
<span class="font-label-md text-label-md text-on-surface-variant">Live Projects</span>
</div>
<div class="mt-4">
<div class="font-display text-headline-lg text-on-surface">50+</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">Enterprise AI Deployments Across India &amp; GCC</div>
</div>
</div>
<div class="p-5 rounded-xl bg-surface-container flex flex-col justify-between">
<div class="flex items-center justify-between text-primary">
<span class="material-symbols-outlined text-[24px]">lock_open_right</span>
<span class="font-label-md text-label-md text-on-surface-variant">Client IP</span>
</div>
<div class="mt-4">
<div class="font-display text-headline-lg text-on-surface">100%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">Code &amp; Weight Ownership (Zero Lock-In)</div>
</div>
</div>
<div class="p-5 rounded-xl bg-surface-container flex flex-col justify-between">
<div class="flex items-center justify-between text-secondary">
<span class="material-symbols-outlined text-[24px]">bolt</span>
<span class="font-label-md text-label-md text-on-surface-variant">Cycle Velocity</span>
</div>
<div class="mt-4">
<div class="font-display text-headline-lg text-on-surface">3-Week</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">Production-Ready Rapid MVP Delivery Sprints</div>
</div>
</div>
<div class="p-5 rounded-xl bg-surface-container flex flex-col justify-between">
<div class="flex items-center justify-between text-primary">
<span class="material-symbols-outlined text-[24px]">troubleshoot</span>
<span class="font-label-md text-label-md text-on-surface-variant">Performance</span>
</div>
<div class="mt-4">
<div class="font-display text-headline-lg text-on-surface">99.4%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">Average Benchmarked Pipeline Accuracy</div>
</div>
</div>
</div>
<!-- Interactive Foundry Architecture Core Visualizer -->
<div class="w-full p-6 md:p-8 rounded-xl bg-surface-container-low shadow-xl">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6">
<div class="flex items-center gap-3">
<div class="w-3 h-3 rounded-full bg-secondary animate-ping"></div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Foundry Architecture Core ™</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Real-time enterprise inference pipeline topology &amp; active telemetry stream</p>
</div>
</div>
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded bg-surface-container text-secondary font-code text-code">TPOT: 14.2ms</span>
<span class="px-2.5 py-1 rounded bg-surface-container text-primary font-code text-code">P99: 184ms</span>
<span class="px-2.5 py-1 rounded bg-surface-container text-on-surface font-code text-code">DPDP Guard: ACTIVE</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
<!-- Node 1 -->
<div class="p-4 rounded-lg bg-surface-container flex flex-col justify-between min-h-[160px]">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">LAYER 01</span>
<span class="material-symbols-outlined text-[20px] text-secondary">cleaning_services</span>
</div>
<div>
<div class="font-headline-sm text-[16px] text-on-surface font-semibold">Data Ingest &amp; Sanitization</div>
<p class="font-body-sm text-[13px] text-on-surface-variant mt-1">Redaction of Aadhaar, PAN, phone numbers &amp; unmasked PII via local SpaCy-Bharat models.</p>
</div>
<div class="flex items-center gap-1.5 text-secondary font-code text-[11px] mt-2">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> 0 PII Leakage Rate
            </div>
</div>
<!-- Node 2 -->
<div class="p-4 rounded-lg bg-surface-container flex flex-col justify-between min-h-[160px]">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">LAYER 02</span>
<span class="material-symbols-outlined text-[20px] text-primary">memory</span>
</div>
<div>
<div class="font-headline-sm text-[16px] text-on-surface font-semibold">Sovereign Foundation Weights</div>
<p class="font-body-sm text-[13px] text-on-surface-variant mt-1">Quantized AWQ/GGUF models (DeepSeek-R1, LLaMA-3.3-70B) orchestrated on Indian VPC clusters.</p>
</div>
<div class="flex items-center gap-1.5 text-primary font-code text-[11px] mt-2">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> 4x Lower Token Cost
            </div>
</div>
<!-- Node 3 -->
<div class="p-4 rounded-lg bg-surface-container flex flex-col justify-between min-h-[160px]">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">LAYER 03</span>
<span class="material-symbols-outlined text-[20px] text-secondary">alt_route</span>
</div>
<div>
<div class="font-headline-sm text-[16px] text-on-surface font-semibold">Autonomous Agent Swarm</div>
<p class="font-body-sm text-[13px] text-on-surface-variant mt-1">LangGraph micro-agents managing dynamic query resolution, tool execution, and SQL triggers.</p>
</div>
<div class="flex items-center gap-1.5 text-secondary font-code text-[11px] mt-2">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> 8 Sub-agents Parallel
            </div>
</div>
<!-- Node 4 -->
<div class="p-4 rounded-lg bg-surface-container flex flex-col justify-between min-h-[160px]">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">LAYER 04</span>
<span class="material-symbols-outlined text-[20px] text-primary">security</span>
</div>
<div>
<div class="font-headline-sm text-[16px] text-on-surface font-semibold">Secure DPDP Gateway</div>
<p class="font-body-sm text-[13px] text-on-surface-variant mt-1">Cryptographic output validation, citation grounding index, and audit logging to AWS Mumbai.</p>
</div>
<div class="flex items-center gap-1.5 text-primary font-code text-[11px] mt-2">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> 100% India-Regulated
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 3: Brand Story & Origin -->
<section class="w-full py-16 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
<div class="lg:col-span-7 flex flex-col gap-6">
<span class="inline-flex items-center gap-1.5 font-label-md text-label-md text-secondary tracking-widest uppercase">
<span class="material-symbols-outlined text-[16px]">history_edu</span>
          The Origin Story
        </span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight">
          Why We Built AI Consultant Agency
        </h2>
<div class="space-y-4 font-body-md text-body-md text-on-surface-variant leading-relaxed">
<p>
            In late 2023, while watching Indian tech teams experiment with frontier AI, we noticed a critical systemic paradox: enterprise leaders and founders were consistently trapped between two unproductive extremes.
          </p>
<p>
            On one side stood <span class="text-on-surface font-medium">surface-level wrapper tools</span>—fragile generic chatbot integrations that hallucinated on Indian vernaculars, leaked customer data to foreign data centers, and collapsed under real enterprise traffic. On the other side were <span class="text-on-surface font-medium">multi-million dollar legacy IT conglomerates</span> pitching 14-month research PoCs with slide decks but no functioning code.
          </p>
<p>
            We founded <span class="text-secondary font-medium">AI Consultant Agency</span> to be the hands-on engineering partners Indian businesses actually need. We build high-throughput, sovereign, unit-economically viable AI systems designed specifically for Indian operational realities: multi-dialect vernacular code-switching, razor-sharp DPDP compliance, zero vendor lock-in, and aggressive inference cost minimization.
          </p>
</div>
<div class="flex items-center gap-6 pt-2">
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-secondary">Zero</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Generic Wrapper Code</span>
</div>
<div class="w-px h-10 bg-surface-container-high"></div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary">100%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dedicated Lead Engineers</span>
</div>
<div class="w-px h-10 bg-surface-container-high"></div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-secondary">10x</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Efficiency vs In-House Hiring</span>
</div>
</div>
</div>
<!-- Side Card: Founding Commitments -->
<div class="lg:col-span-5 p-8 rounded-xl bg-surface-container flex flex-col gap-6 shadow-2xl relative">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">verified</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Our Founding Commitments</h3>
<span class="font-body-sm text-body-sm text-on-surface-variant">Contractual guarantees on every engagement</span>
</div>
</div>
<div class="space-y-4">
<div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">terminal</span>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Production Over Prototypes</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">We build resilient, load-tested services with automated evaluation harnesses—never vaporware demos.</span>
</div>
</div>
<div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">shield_lock</span>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Absolute Data Sovereignty</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Client data resides on designated VPCs within Indian territorial jurisdiction. No third-party weight training.</span>
</div>
</div>
<div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">key_off</span>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Zero Vendor Lock-In</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">You receive complete source code, Git repositories, LoRA weights, and deployment playbooks on project closeout.</span>
</div>
</div>
<div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">badge</span>
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Direct Senior Technical Access</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Zero project management buffers. You work directly with veteran ML architects who review code daily.</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 4: Mission & Vision -->
<section class="w-full py-16 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-10">
<div class="flex flex-col items-start lg:items-center text-left lg:text-left lg:text-center max-w-2xl mx-auto gap-3">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Purpose &amp; Trajectory</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface">Architecting India's AI Infrastructure</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<!-- Mission Card -->
<div class="p-8 lg:p-10 rounded-2xl bg-surface-container flex flex-col justify-between gap-6 shadow-xl relative overflow-hidden group hover:bg-surface-container-high transition-colors">
<div class="flex items-start justify-between">
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">track_changes</span>
</div>
<span class="font-code text-code text-secondary tracking-widest uppercase">CORE MISSION</span>
</div>
<div class="space-y-4">
<h3 class="font-headline-md text-headline-md text-on-surface">Democratize Industrial-Grade AI</h3>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
              “Democratize industrial-grade artificial intelligence for Indian startups, SMBs, and enterprises—transforming manual friction into deterministic, self-improving digital workflows.”
            </p>
</div>
<div class="flex items-center gap-3 pt-4 text-on-surface font-label-md text-label-md">
<span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-secondary"></span> Verifiable ROI</span>
<span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-secondary"></span> 10x Operational Speed</span>
</div>
</div>
<!-- Vision Card -->
<div class="p-8 lg:p-10 rounded-2xl bg-surface-container flex flex-col justify-between gap-6 shadow-xl relative overflow-hidden group hover:bg-surface-container-high transition-colors">
<div class="flex items-start justify-between">
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">visibility</span>
</div>
<span class="font-code text-code text-primary tracking-widest uppercase">OUR VISION</span>
</div>
<div class="space-y-4">
<h3 class="font-headline-md text-headline-md text-on-surface">Premier AI Foundry of India</h3>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
              “To serve as India's premier AI engineering foundry, recognized globally for building sovereign, cost-optimized, and resilient AI products that power the nation's digital growth.”
            </p>
</div>
<div class="flex items-center gap-3 pt-4 text-on-surface font-label-md text-label-md">
<span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary"></span> Sovereign Models</span>
<span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary"></span> Global Standards</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 5: Business & Engineering Philosophy (4 Pillars) -->
<section class="w-full py-16 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Engineering Doctrine</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight mt-1">
            Our Business &amp; Engineering Philosophy
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          How we architect intelligent software designed to remain resilient, cost-efficient, and audited over 5-year operational horizons.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Pillar 1 -->
<div class="p-8 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary font-bold">PILLAR // 01</span>
<span class="material-symbols-outlined text-[24px] text-secondary">balance</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Pragmatic Build vs. Buy Logic</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            We reject the dogma that one model fits every problem. We select open-source weights (DeepSeek-V3, LLaMA-3.3, Qwen) vs commercial proprietary APIs (Claude 3.5 Sonnet, OpenAI GPT-4o) strictly based on cost-per-million tokens, cold-start latency, and data sensitivity requirements.
          </p>
<div class="flex items-center gap-2 pt-2 text-label-md text-secondary">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Optimized per token economics</span>
</div>
</div>
<!-- Pillar 2 -->
<div class="p-8 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary font-bold">PILLAR // 02</span>
<span class="material-symbols-outlined text-[24px] text-primary">policy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Zero PHI/PII Leakage &amp; Data Sovereignty</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Guaranteeing client datasets are never used to train third-party public foundation models. We enforce air-gapped on-premise deployments or strictly isolated sovereign Indian VPC infrastructure under DPDP 2023 regulations and ISO 27001 data governance frameworks.
          </p>
<div class="flex items-center gap-2 pt-2 text-label-md text-primary">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Indian Data Protection Act Ready</span>
</div>
</div>
<!-- Pillar 3 -->
<div class="p-8 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary font-bold">PILLAR // 03</span>
<span class="material-symbols-outlined text-[24px] text-secondary">rule</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Deterministic Guardrails &amp; Human-in-the-Loop</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Black-box hallucinations have no place in production enterprise software. We bind generation steps with strict Pydantic JSON schemas, vector verification indices, knowledge-graph validation, and human-in-the-loop review queues for mission-critical decisions.
          </p>
<div class="flex items-center gap-2 pt-2 text-label-md text-secondary">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Zero Hallucination Tolerance</span>
</div>
</div>
<!-- Pillar 4 -->
<div class="p-8 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary font-bold">PILLAR // 04</span>
<span class="material-symbols-outlined text-[24px] text-primary">savings</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Unit Economics from Day One</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Uncontrolled AI model costs crush gross margins. We implement multi-tier semantic prompt caching, int4/int8 AWQ quantization, vLLM continuous batching, and dynamic model routing to slash inference compute bills by up to 75% at high-volume production scale.
          </p>
<div class="flex items-center gap-2 pt-2 text-label-md text-primary">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>Scalable Gross Margin Protection</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 6: Core AI Development Capabilities -->
<section class="w-full py-16 bg-surface" id="capabilities">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col items-start gap-3">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Full-Spectrum Engineering</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight">
          Core AI Development Capabilities
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
          Six foundational engineering pillars customized to solve complex workflow automation across Indian enterprise environments.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Capability 1 -->
<div class="p-6 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col justify-between gap-6 group">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary group-hover:bg-primary-container group-hover:text-on-primary-container transition-all">
<span class="material-symbols-outlined text-[24px]">device_hub</span>
</div>
<span class="font-code text-code text-on-surface-variant">AGENTS</span>
</div>
<div class="space-y-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous Multi-Agent Swarms</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Coordinated agentic networks using LangGraph and CrewAI. Self-evaluating pipelines executing multi-step tasks across SQL databases, external REST APIs, and third-party SaaS tools.
            </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-2 font-code text-code text-[11px] text-secondary">
<span class="px-2 py-0.5 rounded bg-surface-container-low">LangGraph</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">CrewAI</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Stateful Workflows</span>
</div>
</div>
<!-- Capability 2 -->
<div class="p-6 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col justify-between gap-6 group">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary-container group-hover:text-on-primary-container transition-all">
<span class="material-symbols-outlined text-[24px]">record_voice_over</span>
</div>
<span class="font-code text-code text-on-surface-variant">VERNACULAR</span>
</div>
<div class="space-y-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Vernacular Voice &amp; WhatsApp Bots</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Conversational interfaces supporting 12+ Indian languages (Hindi, Tamil, Telugu, Marathi, Bengali) with natural Hinglish/Tanglish code-switching and ultra-low voice response latencies.
            </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-2 font-code text-code text-[11px] text-primary">
<span class="px-2 py-0.5 rounded bg-surface-container-low">12+ Indic Languages</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">WhatsApp Business API</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Sarvam AI</span>
</div>
</div>
<!-- Capability 3 -->
<div class="p-6 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col justify-between gap-6 group">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary group-hover:bg-primary-container group-hover:text-on-primary-container transition-all">
<span class="material-symbols-outlined text-[24px]">database</span>
</div>
<span class="font-code text-code text-on-surface-variant">RAG &amp; WEIGHTS</span>
</div>
<div class="space-y-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Domain Fine-Tuning &amp; Sovereign RAG</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Parameter-efficient fine-tuning (LoRA, QLoRA) on custom domain vocabularies, paired with Qdrant hybrid BM25 + dense vector search pipelines with deterministic source citation metadata.
            </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-2 font-code text-code text-[11px] text-secondary">
<span class="px-2 py-0.5 rounded bg-surface-container-low">LoRA / QLoRA</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Qdrant Vector DB</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Hybrid Reranking</span>
</div>
</div>
<!-- Capability 4 -->
<div class="p-6 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col justify-between gap-6 group">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary-container group-hover:text-on-primary-container transition-all">
<span class="material-symbols-outlined text-[24px]">document_scanner</span>
</div>
<span class="font-code text-code text-on-surface-variant">IDP &amp; OCR</span>
</div>
<div class="space-y-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Intelligent Document Processing (IDP)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              High-accuracy layout-aware extraction for Indian documents: GST B2B invoices, hospital discharge summaries, e-way bills, land records, and vernacular bank statements with 99%+ field precision.
            </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-2 font-code text-code text-[11px] text-primary">
<span class="px-2 py-0.5 rounded bg-surface-container-low">GST Invoices</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">KYC OCR</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Vision LLMs</span>
</div>
</div>
<!-- Capability 5 -->
<div class="p-6 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col justify-between gap-6 group">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary group-hover:bg-primary-container group-hover:text-on-primary-container transition-all">
<span class="material-symbols-outlined text-[24px]">cloud_queue</span>
</div>
<span class="font-code text-code text-on-surface-variant">SAAS FOUNDRY</span>
</div>
<div class="space-y-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI SaaS Product Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              End-to-end commercial software buildouts: multi-tenant organizations, token quota metering, Stripe &amp; Razorpay payment webhooks, usage analytics, and sub-second web app interfaces.
            </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-2 font-code text-code text-[11px] text-secondary">
<span class="px-2 py-0.5 rounded bg-surface-container-low">Multi-Tenant</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Token Metering</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Next.js / FastAPI</span>
</div>
</div>
<!-- Capability 6 -->
<div class="p-6 rounded-xl bg-surface-container hover:bg-surface-container-high transition-all flex flex-col justify-between gap-6 group">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary group-hover:bg-primary-container group-hover:text-on-primary-container transition-all">
<span class="material-symbols-outlined text-[24px]">sync_alt</span>
</div>
<span class="font-code text-code text-on-surface-variant">ENTERPRISE SYNC</span>
</div>
<div class="space-y-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Legacy ERP / CRM Neural Integration</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Building resilient bi-directional neural middleware connecting modern LLM agents directly into SAP ECC/S4HANA, Tally Prime, Zoho Books, and Salesforce without code breaks.
            </p>
</div>
<div class="flex flex-wrap gap-1.5 pt-2 font-code text-code text-[11px] text-primary">
<span class="px-2 py-0.5 rounded bg-surface-container-low">SAP &amp; Tally</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Zoho Integration</span>
<span class="px-2 py-0.5 rounded bg-surface-container-low">Kafka Streaming</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 7: 6-Step Development Methodology -->
<section class="w-full py-16 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Delivery Lifecycle</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight mt-1">
            Our 6-Step Development Methodology
          </h2>
</div>
<div class="flex items-center gap-2 text-label-md text-secondary bg-surface-container px-4 py-2 rounded-lg">
<span class="material-symbols-outlined text-[18px]">timer</span>
<span>Fast 3-Week Production MVP Sprints</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Step 1 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-4 border-l-2 border-secondary">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary font-bold">STEP 01 // WEEK 1</span>
<span class="font-label-md text-label-md text-on-surface-variant">AUDIT</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Discovery &amp; Feasibility Matrix</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">
              We audit your operational workflows, data schemas, API endpoints, and compute budgets to evaluate ROI potential and eliminate algorithmic dead ends before code is written.
            </p>
</div>
<div class="text-secondary text-[12px] font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">task_alt</span> Deliverable: Feasibility Blueprint &amp; TCO
          </div>
</div>
<!-- Step 2 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-4 border-l-2 border-primary">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary font-bold">STEP 02 // WEEK 1</span>
<span class="font-label-md text-label-md text-on-surface-variant">ARCH</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Architecture &amp; Sandbox PoC</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">
              We select optimal base weights, design vector ingestion pipelines, and build a rapid live sandbox proof-of-concept tested on 50 representative enterprise sample queries.
            </p>
</div>
<div class="text-primary text-[12px] font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">task_alt</span> Deliverable: Working Sandbox PoC
          </div>
</div>
<!-- Step 3 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-4 border-l-2 border-secondary">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary font-bold">STEP 03 // WEEK 2</span>
<span class="font-label-md text-label-md text-on-surface-variant">BENCHMARK</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Prototype &amp; Model Benchmarking</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">
              Automated testing across latency, accuracy, token cost, and hallucination rate using benchmark harnesses (Ragas, TruLens). Prompt iteration and fine-tuning calibration.
            </p>
</div>
<div class="text-secondary text-[12px] font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">task_alt</span> Deliverable: Quantified Accuracy Report
          </div>
</div>
<!-- Step 4 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-4 border-l-2 border-primary">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary font-bold">STEP 04 // WEEK 3</span>
<span class="font-label-md text-label-md text-on-surface-variant">ENGINEER</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Production Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">
              Hardening code into modular microservices with FastAPI, Celery asynchronous workers, semantic Redis caching, and robust Pydantic data validation contracts.
            </p>
</div>
<div class="text-primary text-[12px] font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">task_alt</span> Deliverable: Production Container Images
          </div>
</div>
<!-- Step 5 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-4 border-l-2 border-secondary">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary font-bold">STEP 05 // WEEK 3</span>
<span class="font-label-md text-label-md text-on-surface-variant">DEPLOY</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Secure Sovereign Deployment</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">
              Containerized CI/CD rollout directly into your Indian cloud infrastructure (AWS Mumbai / Azure Pune / Yotta / On-Prem). Zero external telemetry leakage.
            </p>
</div>
<div class="text-secondary text-[12px] font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">task_alt</span> Deliverable: Live VPC Deployment &amp; Keys
          </div>
</div>
<!-- Step 6 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-4 border-l-2 border-primary">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary font-bold">STEP 06 // DAY 21+</span>
<span class="font-label-md text-label-md text-on-surface-variant">OBSERVE</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Observability &amp; Continuous Tuning</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">
              Langfuse/OpenTelemetry monitoring tracing latency drifts, feedback tagging, and monthly retraining pipelines to maintain accuracy against evolving enterprise schemas.
            </p>
</div>
<div class="text-primary text-[12px] font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">task_alt</span> Deliverable: 24/7 Telemetry &amp; SLA Deck
          </div>
</div>
</div>
</div>
</section>
<!-- Section 8: Company Values & Working Principles -->
<section class="w-full py-16 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-10">
<div class="flex flex-col items-start lg:items-center text-left lg:text-left lg:text-center max-w-2xl mx-auto gap-3">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Ethos &amp; Standards</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface">How We Work With You</h2>
<p class="font-body-md text-body-md text-on-surface-variant">The contractual values that set us apart from traditional offshore IT consultancies.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">fact_check</span>
</div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Transparency &amp; Verifiable Results</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            We report actual benchmark metrics, real inference costs, and explicit failure modes. No inflated vanity slide decks or glossed-over limitations.
          </p>
</div>
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">copyright</span>
</div>
<h3 class="font-headline-sm text-[18px] text-on-surface">100% Client IP Ownership</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Every line of code, Dockerfile, fine-tuned LoRA adapter, and sanitized training dataset belongs 100% to our clients. No proprietary agency locks.
          </p>
</div>
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">speed</span>
</div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Speed with Rigor</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Fast 2-to-3-week MVP iterations backed by comprehensive automated test suites, golden evaluation datasets, and deterministic fallback logic.
          </p>
</div>
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">handshake</span>
</div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Customer-Centric Empathy</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            We understand Indian business realities inside out: low margins, razor-sharp unit economics, payment cycles, and real frontline operational constraints.
          </p>
</div>
</div>
</div>
</section>
<!-- Section 9: Leadership & Engineering Team Structure -->
<section class="w-full py-16 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">The Foundry Collective</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight mt-1">
            Senior Engineering Leadership
          </h2>
</div>
<div class="p-3 rounded-lg bg-surface-container text-body-sm text-on-surface-variant max-w-md">
<span class="text-secondary font-medium">“Senior engineering talent with hands-on commit access—no junior hand-offs or outsourced agency layers.”</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Team Card 1 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-5 hover:bg-surface-container-high transition-colors">
<div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center text-secondary border border-surface-container-high">
<span class="material-symbols-outlined text-[32px]">terminal</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Principal AI Architect</h3>
<span class="font-label-md text-label-md text-secondary block mt-0.5">Founder &amp; Technical Lead</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Ex-Enterprise ML Lead. 11+ years in distributed training, high-throughput inference optimization, and sovereign LLM deployments across fintech &amp; defense sectors.
            </p>
</div>
<div class="pt-2 text-on-surface-variant font-code text-[12px] flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> BLR Engineering Hub
          </div>
</div>
<!-- Team Card 2 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-5 hover:bg-surface-container-high transition-colors">
<div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center text-primary border border-surface-container-high">
<span class="material-symbols-outlined text-[32px]">schema</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Head of Autonomous Systems</h3>
<span class="font-label-md text-label-md text-primary block mt-0.5">Agentic Frameworks Lead</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Specialist in multi-agent orchestration (LangGraph, CrewAI), recursive query planning, deterministic tool calling, and human-in-the-loop validation meshes.
            </p>
</div>
<div class="pt-2 text-on-surface-variant font-code text-[12px] flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> BLR Engineering Hub
          </div>
</div>
<!-- Team Card 3 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-5 hover:bg-surface-container-high transition-colors">
<div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center text-secondary border border-surface-container-high">
<span class="material-symbols-outlined text-[32px]">tune</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Lead Data Scientist</h3>
<span class="font-label-md text-label-md text-secondary block mt-0.5">Fine-Tuning &amp; Sovereign RAG</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Deep expertise in domain adaptation, LoRA/QLoRA, synthetic dataset distillation, and high-accuracy parsing of complex Indian healthcare and legal documents.
            </p>
</div>
<div class="pt-2 text-on-surface-variant font-code text-[12px] flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Mumbai BKC Hub
          </div>
</div>
<!-- Team Card 4 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-5 hover:bg-surface-container-high transition-colors">
<div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center text-primary border border-surface-container-high">
<span class="material-symbols-outlined text-[32px]">dns</span>
</div>
<div>
<h3 class="font-headline-sm text-[18px] text-on-surface">Staff Infrastructure Engineer</h3>
<span class="font-label-md text-label-md text-primary block mt-0.5">Cloud, vLLM &amp; Kubernetes</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Orchestrating TensorRT-LLM, multi-GPU vLLM clusters, DPDP-air-gapped private networks, and sub-100ms API routing layers on hybrid Indian cloud providers.
            </p>
</div>
<div class="pt-2 text-on-surface-variant font-code text-[12px] flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span> Delhi-NCR Hub
          </div>
</div>
</div>
<!-- Extended Advisory Strip -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">diversity_3</span>
</div>
<div>
<h4 class="font-headline-sm text-[16px] text-on-surface">Extended Applied Research &amp; Advisory Network</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Backed by vetted senior fractional ML engineers, clinical advisors, and fintech regulatory consultants across India.</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="px-3 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">Healthcare Domain</span>
<span class="px-3 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">Fintech &amp; NBFC</span>
<span class="px-3 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">Logistics AI</span>
</div>
</div>
</div>
</section>
<!-- Section 10: Technology Expertise Ecosystem -->
<section class="w-full py-16 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-10">
<div class="flex flex-col items-start lg:items-center text-left lg:text-left lg:text-center max-w-2xl mx-auto gap-3">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Architectural Arsenal</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface">Technology Expertise Ecosystem</h2>
<p class="font-body-md text-body-md text-on-surface-variant">We build on top-tier open weights and production-grade runtime runtimes.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Category 1 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="flex items-center gap-2 pb-2 text-secondary">
<span class="material-symbols-outlined text-[20px]">neurology</span>
<span class="font-label-lg text-label-lg font-semibold uppercase tracking-wider text-on-surface">Frontier &amp; Open Weights</span>
</div>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">DeepSeek V3 / R1</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">LLaMA 3.3 70B</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Claude 3.5 Sonnet</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">OpenAI GPT-4o</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Mistral Large 2</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Qwen 2.5 Coder</span>
</div>
</div>
<!-- Category 2 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="flex items-center gap-2 pb-2 text-primary">
<span class="material-symbols-outlined text-[20px]">smart_toy</span>
<span class="font-label-lg text-label-lg font-semibold uppercase tracking-wider text-on-surface">Agentic Frameworks</span>
</div>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">LangGraph</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">CrewAI</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Microsoft AutoGen</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">DSPy Pipeline</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Semantic Kernel</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Pydantic AI</span>
</div>
</div>
<!-- Category 3 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="flex items-center gap-2 pb-2 text-secondary">
<span class="material-symbols-outlined text-[20px]">storage</span>
<span class="font-label-lg text-label-lg font-semibold uppercase tracking-wider text-on-surface">Vector &amp; Memory</span>
</div>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Qdrant Vector DB</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Milvus Distributed</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">pgvector Postgres</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Redis Semantic Cache</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Pinecone Serverless</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Chroma Core</span>
</div>
</div>
<!-- Category 4 -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col gap-4">
<div class="flex items-center gap-2 pb-2 text-primary">
<span class="material-symbols-outlined text-[20px]">speed</span>
<span class="font-label-lg text-label-lg font-semibold uppercase tracking-wider text-on-surface">Inference &amp; Infra</span>
</div>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">vLLM Engine</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">NVIDIA TensorRT-LLM</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Triton Server</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">AWS Bedrock VPC</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">RunPod Bare-Metal</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-code text-code">Azure AI Studio</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 11: Delivery Hubs & Regional Presence -->
<section class="w-full py-16 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-10">
<div class="flex flex-col items-start gap-3">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Geographic Footprint</span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight">
          Pan-India Engineering Hubs
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          Strategically positioned across India's three major technology and commercial epicenters to support on-site architectural audits and continuous collaboration.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Bengaluru Hub -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-6 hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="px-2.5 py-1 rounded bg-surface-container-high text-secondary font-code text-[11px] font-semibold">CORE HQ</span>
<span class="material-symbols-outlined text-secondary text-[24px]">location_on</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Bengaluru Foundry Hub</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Outer Ring Road, Bellandur • AI Research, model fine-tuning clusters, and core software engineering collective.
            </p>
</div>
<div class="space-y-1.5 text-body-sm text-on-surface-variant border-t border-surface-container-high pt-4">
<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary">apartment</span> 100ft Rd / Bellandur Tech Corridor</div>
<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary">mail</span> blr@ai-consultant.agency</div>
</div>
</div>
<!-- Mumbai Hub -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-6 hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="px-2.5 py-1 rounded bg-surface-container-high text-primary font-code text-[11px] font-semibold">FINTECH &amp; ENTERPRISE</span>
<span class="material-symbols-outlined text-primary text-[24px]">apartment</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Mumbai Financial Hub</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Bandra Kurla Complex (BKC) • Enterprise banking integrations, NBFC underwriting models, and capital market intelligence solutions.
            </p>
</div>
<div class="space-y-1.5 text-body-sm text-on-surface-variant border-t border-surface-container-high pt-4">
<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-primary">domain</span> BKC Cyber City, Mumbai 400051</div>
<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-primary">mail</span> bom@ai-consultant.agency</div>
</div>
</div>
<!-- Delhi Hub -->
<div class="p-6 rounded-xl bg-surface-container flex flex-col justify-between gap-6 hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="px-2.5 py-1 rounded bg-surface-container-high text-secondary font-code text-[11px] font-semibold">POLICY &amp; PUBLIC SECTOR</span>
<span class="material-symbols-outlined text-secondary text-[24px]">corporate_fare</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Delhi-NCR Operations</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Cyber City, Gurugram • Healthcare IDP pipelines, logistics routing models, and India AI Mission compute grant advisory.
            </p>
</div>
<div class="space-y-1.5 text-body-sm text-on-surface-variant border-t border-surface-container-high pt-4">
<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span> DLF Cyber City, Phase II, Gurugram</div>
<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-secondary">mail</span> del@ai-consultant.agency</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 12: High-Converting Consultation & Partnership CTA -->
<section class="w-full py-20 bg-surface relative overflow-hidden" id="consultation-inquiry">
<!-- Kinetic edge glow -->
<div class="absolute bottom-0 right-0 w-96 h-96 rounded-full bg-primary-container/20 blur-[130px] pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin p-8 md:p-12 lg:p-14 rounded-2xl bg-surface-container-low shadow-2xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
<!-- Left Column: Value Pitch & Guarantees -->
<div class="lg:col-span-5 flex flex-col gap-6">
<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md tracking-wider uppercase">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
            Direct Technical Inquiry
          </span>
<h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight">
            Ready to Build Your Enterprise AI Advantage?
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Skip the generic sales pitching. Schedule a focused 30-minute discovery call directly with a Principal AI Architect to review technical feasibility, architectural options, and token unit economics.
          </p>
<div class="space-y-4 pt-2">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[18px]">av_timer</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Guaranteed 4-hour technical response time</span>
</div>
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Standard Mutual NDA signed prior to code/data review</span>
</div>
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[18px]">terminal</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Direct conversation with active core ML committers</span>
</div>
</div>
<div class="p-4 rounded-xl bg-surface-container flex items-center gap-3 mt-4">
<span class="material-symbols-outlined text-secondary text-[24px]">call</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant">Prefer direct phone advisory?</span>
<span class="font-body-sm text-body-sm text-on-surface font-semibold">+91 (80) 4122-AI-FOUNDRY • IST 9am-8pm</span>
</div>
</div>
</div>
<!-- Right Column: Interactive Consultation Form -->
<div class="lg:col-span-7 p-6 md:p-8 rounded-xl bg-surface-container shadow-xl">
<form class="flex flex-col gap-4" id="about-consultation-form" onsubmit="event.preventDefault(); document.getElementById('form-feedback').classList.remove('hidden');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant" for="fullName">Full Name *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary-container" id="fullName" placeholder="e.g. Vikram Malhotra" required="" type="text"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant" for="workEmail">Corporate Email *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary-container" id="workEmail" placeholder="vikram@enterprise.in" required="" type="email"/>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant" for="phoneWhatsApp">Phone / WhatsApp *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary-container" id="phoneWhatsApp" placeholder="+91 98765 43210" required="" type="tel"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant" for="companyName">Company Name &amp; URL</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary-container" id="companyName" placeholder="e.g. Bharat Logistics Ltd" type="text"/>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant" for="interestDomain">Primary Area of Interest *</label>
<select class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary-container" id="interestDomain" required="">
<option value="multi-agent">Autonomous Multi-Agent Swarms &amp; Workflow Automation</option>
<option value="vernacular">Vernacular Voice &amp; WhatsApp Bot Systems (Indic LLMs)</option>
<option value="rag">Enterprise RAG &amp; Sovereign DeepSeek / LLaMA Fine-Tuning</option>
<option value="idp">Intelligent Document Processing (GST Invoices, OCR, KYC)</option>
<option value="ai-saas">Full-Stack AI SaaS Product Engineering</option>
<option value="audit">Architecture Audit &amp; Token Cost Optimization</option>
</select>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant" for="projectScope">Brief Scope / Current Architecture Bottleneck</label>
<textarea class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary-container" id="projectScope" placeholder="Tell us about your target latency, data privacy requirements, or operational friction points..." rows="3"></textarea>
</div>
<div class="pt-2">
<button class="w-full py-4 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-lg shadow-primary-container/30 hover:bg-primary hover:text-on-primary transition-all flex items-center justify-center gap-2" type="submit">
<span>Schedule Discovery Consultation</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
<div class="hidden p-4 rounded-lg bg-surface-container-low text-secondary font-body-sm text-body-sm text-center" id="form-feedback">
              Thank you. Your inquiry has been routed to our Principal AI Lead. We will confirm your session within 4 hours.
            </div>
<div class="flex items-center justify-center gap-4 text-outline font-label-md text-[11px] pt-1">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">lock</span> 256-bit Encrypted</span>
<span>•</span>
<span>No Spam Guaranteed</span>
<span>•</span>
<span>Mutual NDA Included</span>
</div>
</form>
</div>
</div>
</div>
</section>
</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/about.js') }}"></script>
@endpush
