@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/service-strategy.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- TOP BREADCRUMB & STATUS BAR -->
<section class="w-full bg-surface-container-lowest py-4">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row md:items-center justify-between gap-3 text-body-sm">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="text-outline">/</span>
<a class="hover:text-secondary transition-colors" href="{{ route('services') }}"  >Services</a>
<span class="text-outline">/</span>
<span class="text-primary font-semibold">AI Strategy &amp; Consulting</span>
</nav>
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container font-label-md text-label-md text-secondary">
<span class="material-symbols-outlined text-[14px]">terminal</span>
          Service Code: SVC-01 • Strategic ML Advisory
        </span>
<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary animate-ping"></span>
          Q3 Advisory Sprints Open • Bangalore &amp; Mumbai Hubs
        </span>
</div>
</div>
</section>
<!-- HERO SECTION -->
<section class="relative w-full bg-surface py-16 lg:py-24 overflow-hidden">
<!-- Ambient kinetic glow backdrops -->
<div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-primary-container/20 blur-3xl pointer-events-none"></div>
<div class="absolute top-1/2 -right-40 w-96 h-96 rounded-full bg-secondary/15 blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">
<!-- Left Column: Copy & CTAs -->
<div class="lg:col-span-6 flex flex-col gap-6">
<div class="inline-flex items-center gap-2 self-start px-3.5 py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md shadow-sm">
<span class="material-symbols-outlined text-[16px]">psychology</span>
          High-Velocity Enterprise AI Advisory
        </div>
<h1 class="font-display text-display text-on-surface tracking-tight">
          Turn AI Opportunities Into <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Business Growth</span>.
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
          Cut through the generative AI hype with clear technical feasibility, unit economic modeling, and an actionable 18-month AI roadmap. We audit your proprietary data readiness, benchmark frontier vs. open-source models, and design an enterprise-grade AI architecture tailored to Indian regulatory and sovereign computing requirements.
        </p>
<!-- CTA Cluster -->
<div class="flex flex-wrap items-center gap-4 pt-2">
<a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary shadow-[0_0_24px_rgba(115,87,255,0.45)] transition-all" href="#consultation-booking">
            Schedule Strategy Consultation
            <span class="material-symbols-outlined text-[18px]">calendar_month</span>
</a>
<a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high hover:text-secondary transition-all" href="#readiness-framework">
<span class="material-symbols-outlined text-[18px]">download</span>
            Download AI Readiness Framework
          </a>
</div>
<!-- Key Metrics Strip -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6">
<div class="flex flex-col p-3 rounded-lg bg-surface-container-low">
<span class="font-display text-headline-sm text-secondary">100+</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Feasibility Audits</span>
</div>
<div class="flex flex-col p-3 rounded-lg bg-surface-container-low">
<span class="font-display text-headline-sm text-primary">35-65%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Token TCO Cut</span>
</div>
<div class="flex flex-col p-3 rounded-lg bg-surface-container-low">
<span class="font-display text-headline-sm text-secondary">100%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">DPDP &amp; ISO 27001</span>
</div>
<div class="flex flex-col p-3 rounded-lg bg-surface-container-low">
<span class="font-display text-headline-sm text-primary">2-Wk</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Readiness Sprint</span>
</div>
</div>
</div>
<!-- Right Column: Interactive Blueprint Diagram -->
<div class="lg:col-span-6 relative">
<div class="rounded-xl bg-surface-container-low p-6 lg:p-7 shadow-xl">
<!-- Terminal-like Title bar -->
<div class="flex items-center justify-between pb-5 mb-5 bg-surface-container px-4 py-2.5 rounded-lg">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-error"></span>
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
<span class="w-3 h-3 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-on-surface-variant ml-2">ARCH_ENGINE_SPEC // V-4.18</span>
</div>
<span class="font-label-md text-label-md text-secondary">LIVE ARCHITECTURE</span>
</div>
<!-- 4-Layer Architecture Stack -->
<div class="space-y-3.5">
<!-- Layer 1 -->
<div class="p-4 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors">
<div class="flex items-center justify-between text-body-sm pb-1">
<span class="font-label-md text-label-md text-primary font-bold">LAYER 1: DATA AUDIT &amp; SANITIZATION</span>
<span class="text-on-surface-variant text-[11px] font-label-md">INPUT INGESTION</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">PostgreSQL • SAP/ERP • Amazon S3 • OCR Scans • DPDP Redaction Proxy</p>
</div>
<!-- Layer 2 -->
<div class="p-4 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors">
<div class="flex items-center justify-between text-body-sm pb-1">
<span class="font-label-md text-label-md text-secondary font-bold">LAYER 2: MODEL EVALUATION &amp; BENCHMARK</span>
<span class="text-on-surface-variant text-[11px] font-label-md">MULTI-MODAL</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">DeepSeek V3 • LLaMA 3.3 (70B) • Claude 3.5 Sonnet • GPT-4o • Custom Domain SLMs</p>
</div>
<!-- Layer 3 -->
<div class="p-4 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors">
<div class="flex items-center justify-between text-body-sm pb-1">
<span class="font-label-md text-label-md text-primary font-bold">LAYER 3: TOKEN ROUTING &amp; SEMANTIC CACHE</span>
<span class="text-on-surface-variant text-[11px] font-label-md">TCO OPTIMIZER</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">Redis Vector Caching • Local vLLM Inference Hub • Dynamic Cost Switcher</p>
</div>
<!-- Layer 4 -->
<div class="p-4 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors">
<div class="flex items-center justify-between text-body-sm pb-1">
<span class="font-label-md text-label-md text-secondary font-bold">LAYER 4: AUTONOMOUS EXECUTION &amp; RAG</span>
<span class="text-on-surface-variant text-[11px] font-label-md">WORKFLOW FABRIC</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">LangGraph Multi-Agent Workflows • Milvus Vectors • Legacy Webhook Connectors</p>
</div>
</div>
<!-- Bottom Telemetry Metric Panel -->
<div class="mt-5 p-4 rounded-lg bg-surface-container-highest flex flex-wrap items-center justify-between gap-3 font-label-md text-label-md text-on-surface">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-secondary">verified</span>
<span>Feasibility: <strong class="text-secondary">94.8%</strong></span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">trending_up</span>
<span>12-Mo ROI: <strong class="text-primary">4.2x</strong></span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-secondary">speed</span>
<span>Latency: <strong class="text-secondary">&lt;220ms</strong></span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- EXECUTIVE OVERVIEW & 3 CORE PILLARS -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3 max-w-3xl">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Executive Assessment</span>
<h2 class="font-display text-headline-lg text-on-surface">The Strategic Advantage: Why 85% of AI Prototypes Never Make It to Production</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Most enterprises run into severe roadblocks right after the initial proof of concept: runaway token costs, unstable hallucinations, and regulatory pushback. Our advisory bridges raw AI research and hardened enterprise engineering.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Pillar 1 -->
<div class="p-8 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-4">
<div class="w-12 h-12 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">payments</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">1. Commercial Feasibility &amp; Unit Economics</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            We model token volumes, GPU cluster hosting expenses, and inference scaling requirements before writing a single line of production code. You avoid unexpected $25k+ cloud bills and ensure positive margins from day one.
          </p>
<div class="mt-auto pt-2 flex items-center gap-2 text-secondary font-label-md text-label-md">
<span>Dynamic Token-Routing ROI</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Pillar 2 -->
<div class="p-8 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-4">
<div class="w-12 h-12 rounded-lg bg-secondary-container/20 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">shield</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">2. Data Sovereignty &amp; DPDP Compliance</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Ensure customer records, financial ledgers, and proprietary internal documentation are strictly protected under India's Digital Personal Data Protection (DPDP) Act. We enforce on-premise or sovereign Indian VPC data boundaries.
          </p>
<div class="mt-auto pt-2 flex items-center gap-2 text-secondary font-label-md text-label-md">
<span>Air-Gapped Privacy Architecture</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- Pillar 3 -->
<div class="p-8 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-4">
<div class="w-12 h-12 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">compare_arrows</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">3. Pragmatic Build vs. Buy Matrix</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Receive unvarnished, vendor-neutral analysis on when to leverage existing SaaS AI endpoints, when to host private open-weight models (LLaMA 3.3, DeepSeek, Mistral), and when domain fine-tuning genuinely delivers an enterprise moat.
          </p>
<div class="mt-auto pt-2 flex items-center gap-2 text-secondary font-label-md text-label-md">
<span>Independent Model Benchmarking</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
</div>
</div>
</section>
<!-- BUSINESS CHALLENGES & AI OPPORTUNITIES -->
<section class="w-full bg-surface py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Pain Point Transformation</span>
<h2 class="font-display text-headline-lg text-on-surface">Solving Critical AI Bottlenecks for Growing Enterprises</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          Scale your enterprise AI initiatives with confidence by neutralizing common deployment traps with proven, production-grade solutions.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Card 1 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6 shadow-md hover:bg-surface-container transition-all">
<div class="space-y-4">
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded bg-error-container text-on-error-container font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">warning</span> Enterprise Challenge
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Spiraling API Bills with Zero Proprietary Moat</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Relying entirely on generic third-party LLM endpoints results in unpredictable monthly operational overhead while generating zero intellectual property ownership for your cap table.
            </p>
</div>
<div class="p-4 rounded-lg bg-surface-container">
<div class="flex items-center gap-2 pb-1.5 text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">verified</span>
              The Strategic Opportunity
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Deploy sovereign, locally hosted open-weight models (DeepSeek / LLaMA) with deterministic semantic caching. Reduces baseline inference costs by up to 65% while creating an authentic defensible proprietary asset.
            </p>
</div>
</div>
<!-- Card 2 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6 shadow-md hover:bg-surface-container transition-all">
<div class="space-y-4">
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded bg-error-container text-on-error-container font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">gavel</span> Enterprise Challenge
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Regulatory Apprehension Surrounding India's DPDP Act</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Stringent financial, health, and consumer data localization rules freeze executive action for fear of substantial legal fines and non-compliant third-party cloud data exposure.
            </p>
</div>
<div class="p-4 rounded-lg bg-surface-container">
<div class="flex items-center gap-2 pb-1.5 text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">verified</span>
              The Strategic Opportunity
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Architect air-gapped, sovereign Indian VPC deployments with automated differential privacy masks and in-line PII sanitization pipelines that exceed ISO 27001 and DPDP benchmarks.
            </p>
</div>
</div>
<!-- Card 3 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6 shadow-md hover:bg-surface-container transition-all">
<div class="space-y-4">
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded bg-error-container text-on-error-container font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">group_off</span> Enterprise Challenge
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Severe Scarcity of Principal ML &amp; GenAI Engineers</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Indian tech companies face 6-month hiring cycles and inflated salaries for senior machine learning talent, stalling time-sensitive roadmap delivery.
            </p>
</div>
<div class="p-4 rounded-lg bg-surface-container">
<div class="flex items-center gap-2 pb-1.5 text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">verified</span>
              The Strategic Opportunity
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Deploy Fractional CAIO leadership and ready-to-code senior ML strike squads on day one. Accelerates production deployment schedules while systematically training your existing internal developers.
            </p>
</div>
</div>
<!-- Card 4 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6 shadow-md hover:bg-surface-container transition-all">
<div class="space-y-4">
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded bg-error-container text-on-error-container font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">sms_failed</span> Enterprise Challenge
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Uncontrolled Hallucinations Damaging Client Trust</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Off-the-shelf generative models generate factually incorrect claims, causing customer backlash, compliance headaches, and loss of brand credibility.
            </p>
</div>
<div class="p-4 rounded-lg bg-surface-container">
<div class="flex items-center gap-2 pb-1.5 text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px]">verified</span>
              The Strategic Opportunity
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Design deterministic Graph-RAG (Retrieval-Augmented Generation) coupled with strict guardrails and confidence-weighted verifiers that drop hallucinations to near zero.
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- 4-PILLAR AI READINESS DIAGNOSTIC -->
<section class="w-full bg-surface-container-lowest py-20" id="readiness-framework">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Diagnostic Framework</span>
<h2 class="font-display text-headline-lg text-on-surface">The 4-Pillar AI Readiness Diagnostic</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          Before committing capital to model training or fine-tuning, our engineering audit benchmarks your enterprise readiness across four foundational pillars:
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Pillar Diagnostic 1 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="text-secondary font-display text-headline-sm">01</span>
<span class="p-2 rounded bg-surface-container text-secondary material-symbols-outlined">database</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Data Quality &amp; Hygiene</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Assessment of structured SQL databases, unstructured PDF/OCR pipelines, vectorization throughput, and deduplication rigor.
          </p>
<div class="pt-4 space-y-2 font-label-md text-label-md text-on-surface-variant">
<div class="flex items-center justify-between">
<span>Embedding Readiness</span>
<span class="text-secondary">High</span>
</div>
<div class="w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-secondary h-full w-[85%] rounded-full"></div>
</div>
</div>
</div>
<!-- Pillar Diagnostic 2 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="text-primary font-display text-headline-sm">02</span>
<span class="p-2 rounded bg-surface-container text-primary material-symbols-outlined">memory</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Cloud &amp; GPU Infrastructure</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Evaluation of AWS/Azure/GCP cloud environments, on-premise compute options, network interconnect latency, and autoscaling.
          </p>
<div class="pt-4 space-y-2 font-label-md text-label-md text-on-surface-variant">
<div class="flex items-center justify-between">
<span>Latency &amp; Throughput</span>
<span class="text-primary">92%</span>
</div>
<div class="w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[92%] rounded-full"></div>
</div>
</div>
</div>
<!-- Pillar Diagnostic 3 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="text-secondary font-display text-headline-sm">03</span>
<span class="p-2 rounded bg-surface-container text-secondary material-symbols-outlined">lock</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Privacy &amp; Governance</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Full compliance mapping with India's DPDP Act, role-based access control, prompt injection defense, and automated audit logs.
          </p>
<div class="pt-4 space-y-2 font-label-md text-label-md text-on-surface-variant">
<div class="flex items-center justify-between">
<span>DPDP Compliance</span>
<span class="text-secondary">Optimal</span>
</div>
<div class="w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-secondary h-full w-[95%] rounded-full"></div>
</div>
</div>
</div>
<!-- Pillar Diagnostic 4 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="text-primary font-display text-headline-sm">04</span>
<span class="p-2 rounded bg-surface-container text-primary material-symbols-outlined">hub</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Operational Workflow Fit</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Identification of high-friction internal processes, quantifiable baseline ROI targets, team enablement, and change management.
          </p>
<div class="pt-4 space-y-2 font-label-md text-label-md text-on-surface-variant">
<div class="flex items-center justify-between">
<span>Business ROI Impact</span>
<span class="text-primary">88%</span>
</div>
<div class="w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[88%] rounded-full"></div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- 18-MONTH PHASED IMPLEMENTATION ROADMAP -->
<section class="w-full bg-surface py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Execution Roadmap</span>
<h2 class="font-display text-headline-lg text-on-surface">From Fragmented Ideation to Production: The 18-Month Phased Roadmap</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          We replace open-ended experimentation with an aggressive, milestone-driven technical execution timeline designed for maximum commercial velocity.
        </p>
</div>
<div class="flex flex-col gap-4">
<!-- Phase 1 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-surface-container transition-all">
<div class="flex items-start gap-4">
<span class="w-12 h-12 rounded-lg bg-primary-container text-on-primary-container font-display text-headline-sm flex items-center justify-center shrink-0">P1</span>
<div>
<div class="flex items-center gap-3">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Audit, Readiness Diagnostic &amp; Business Case Formulation</h3>
<span class="px-2.5 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-label-md">Weeks 1-3</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Deep-dive technical assessment of data architectures, compliance liabilities, and model choice feasibility analysis.</p>
</div>
</div>
<div class="shrink-0 p-3 rounded-lg bg-surface-container font-label-md text-label-md text-primary">
            Deliverable: AI Readiness Scorecard &amp; Architecture Blueprint
          </div>
</div>
<!-- Phase 2 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-surface-container transition-all">
<div class="flex items-start gap-4">
<span class="w-12 h-12 rounded-lg bg-surface-container-high text-secondary font-display text-headline-sm flex items-center justify-center shrink-0">P2</span>
<div>
<div class="flex items-center gap-3">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Proof of Concept (PoC) &amp; Benchmark Sandbox</h3>
<span class="px-2.5 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-label-md">Weeks 4-7</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Benchmarking 3 to 5 candidate LLM/SLM models against proprietary synthetic data to validate accuracy and latency.</p>
</div>
</div>
<div class="shrink-0 p-3 rounded-lg bg-surface-container font-label-md text-label-md text-secondary">
            Deliverable: Working Prototype Tested on Real Enterprise Datasets
          </div>
</div>
<!-- Phase 3 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-surface-container transition-all">
<div class="flex items-start gap-4">
<span class="w-12 h-12 rounded-lg bg-primary-container text-on-primary-container font-display text-headline-sm flex items-center justify-center shrink-0">P3</span>
<div>
<div class="flex items-center gap-3">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Production MVP &amp; Core Workflow Integration</h3>
<span class="px-2.5 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-label-md">Weeks 8-16</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Deploying the initial production service with deterministic fallback routes, semantic caching, and full CI/CD test coverage.</p>
</div>
</div>
<div class="shrink-0 p-3 rounded-lg bg-surface-container font-label-md text-label-md text-primary">
            Deliverable: First Operational Multi-Agent / RAG System Live
          </div>
</div>
<!-- Phase 4 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-surface-container transition-all">
<div class="flex items-start gap-4">
<span class="w-12 h-12 rounded-lg bg-surface-container-high text-secondary font-display text-headline-sm flex items-center justify-center shrink-0">P4</span>
<div>
<div class="flex items-center gap-3">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Full Enterprise Rollout &amp; Multi-Tenant Scaling</h3>
<span class="px-2.5 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-label-md">Months 4-8</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Expanding across enterprise divisions, deep ERP/CRM connector bindings, and localized high-availability clusters.</p>
</div>
</div>
<div class="shrink-0 p-3 rounded-lg bg-surface-container font-label-md text-label-md text-secondary">
            Deliverable: Unified Vector Memory &amp; Automated Failovers
          </div>
</div>
<!-- Phase 5 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-surface-container transition-all">
<div class="flex items-start gap-4">
<span class="w-12 h-12 rounded-lg bg-primary-container text-on-primary-container font-display text-headline-sm flex items-center justify-center shrink-0">P5</span>
<div>
<div class="flex items-center gap-3">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous Evolution &amp; Continuous Fine-Tuning</h3>
<span class="px-2.5 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-label-md">Months 9-18</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Autonomous RLHF feedback loops, domain-specific 4-bit edge quantization, and bespoke proprietary foundation models.</p>
</div>
</div>
<div class="shrink-0 p-3 rounded-lg bg-surface-container font-label-md text-label-md text-primary">
            Deliverable: Self-Improving Feedback Loops &amp; Domain Specialization
          </div>
</div>
</div>
</div>
</section>
<!-- CUSTOM USE CASES FOR INDIAN STARTUPS & SMBS -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Market-Specific Implementations</span>
<h2 class="font-display text-headline-lg text-on-surface">High-ROI Strategic Use Cases Built for Indian Realities</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          Engineered to perform in complex operating environments featuring multilingual customer interactions, high transaction volumes, and strict regulatory standards.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<!-- Use Case 1 -->
<div class="p-8 rounded-xl bg-surface-container-low flex flex-col gap-6 shadow-sm hover:bg-surface-container transition-all">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">chat</span>
</div>
<span class="font-label-md text-label-md px-3 py-1 rounded-full bg-surface-container text-secondary">Commerce &amp; Retail</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Hyperlocal Conversational Commerce &amp; Vernacular Bots</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Automated WhatsApp order routing and dispute settlement supporting Hindi, Tamil, Telugu, Kannada, and Hinglish. Uses speech-to-text combined with lightweight quantized models to keep per-message cost under 8 paise.
          </p>
<div class="grid grid-cols-2 gap-4 pt-2">
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Language Coverage</span>
<p class="font-display text-headline-sm text-primary">12+ Dialects</p>
</div>
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Deflection Rate</span>
<p class="font-display text-headline-sm text-secondary">84.2%</p>
</div>
</div>
</div>
<!-- Use Case 2 -->
<div class="p-8 rounded-xl bg-surface-container-low flex flex-col gap-6 shadow-sm hover:bg-surface-container transition-all">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-secondary-container/20 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">receipt_long</span>
</div>
<span class="font-label-md text-label-md px-3 py-1 rounded-full bg-surface-container text-secondary">FinTech &amp; NBFC</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous Financial Document Underwriting</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Automated reconciliation for GST filings, multi-bank statement analysis, and ITR tax disclosures. Extracts tabular ledger data instantly to provide a synthesized credit score vector in under 90 seconds.
          </p>
<div class="grid grid-cols-2 gap-4 pt-2">
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Processing Latency</span>
<p class="font-display text-headline-sm text-secondary">&lt; 90 Sec</p>
</div>
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Extraction Accuracy</span>
<p class="font-display text-headline-sm text-primary">99.4%</p>
</div>
</div>
</div>
<!-- Use Case 3 -->
<div class="p-8 rounded-xl bg-surface-container-low flex flex-col gap-6 shadow-sm hover:bg-surface-container transition-all">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">local_shipping</span>
</div>
<span class="font-label-md text-label-md px-3 py-1 rounded-full bg-surface-container text-secondary">Logistics &amp; D2C</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Intelligent Supply Chain &amp; Demand Forecasting</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Multi-hub inventory rebalancing engine that ingests monsoon weather patterns, regional festival demand, and localized transport strikes to continuously optimize SKU distributions across Tier 2 &amp; Tier 3 hubs.
          </p>
<div class="grid grid-cols-2 gap-4 pt-2">
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Stockout Reduction</span>
<p class="font-display text-headline-sm text-primary">-42%</p>
</div>
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Dead Stock Cut</span>
<p class="font-display text-headline-sm text-secondary">28.5%</p>
</div>
</div>
</div>
<!-- Use Case 4 -->
<div class="p-8 rounded-xl bg-surface-container-low flex flex-col gap-6 shadow-sm hover:bg-surface-container transition-all">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-secondary-container/20 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">account_tree</span>
</div>
<span class="font-label-md text-label-md px-3 py-1 rounded-full bg-surface-container text-secondary">Enterprise Ops</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Enterprise Knowledge Graphs &amp; Internal Co-Pilots</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Zero-hallucination semantic search and conversational policies across 50,000+ proprietary internal standard operating procedures, HR guidelines, and engineering handbooks with strict role-level security.
          </p>
<div class="grid grid-cols-2 gap-4 pt-2">
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Search Retrieval Time</span>
<p class="font-display text-headline-sm text-secondary">180ms</p>
</div>
<div class="p-3 rounded-lg bg-surface-container">
<span class="font-label-md text-label-md text-on-surface-variant">Hallucination Rate</span>
<p class="font-display text-headline-sm text-primary">&lt; 0.2%</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- ENGAGEMENT MODELS & PRICING TIERS -->
<section class="w-full bg-surface py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Collaboration Framework</span>
<h2 class="font-display text-headline-lg text-on-surface">How We Collaborate: Flexible, High-Velocity Engagement Models</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          Whether you need a rapid two-week technical validation sprint or an embedded team of senior AI specialists, we adapt directly to your stage of maturity.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<!-- Tier 1 -->
<div class="p-8 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6 relative">
<div class="space-y-4">
<span class="font-label-md text-label-md text-secondary font-bold">SPRINT ENGAGEMENT</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">2-Week AI Readiness &amp; Architecture Sprint</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Fixed-scope audit for fast-moving startups and product teams. Benchmarks your data readiness, models candidate architectures, and produces a complete token budget forecast.
            </p>
<ul class="space-y-2 pt-2 text-body-sm text-on-surface">
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
                Data hygiene &amp; compliance review
              </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
                Unit economic modeling &amp; model selection
              </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
                Target architecture diagram &amp; RFC spec
              </li>
</ul>
</div>
<a class="w-full py-3 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md text-center hover:bg-surface-container-high hover:text-secondary transition-all" href="#consultation-booking">
            Book 2-Week Sprint
          </a>
</div>
<!-- Tier 2 -->
<div class="p-8 rounded-xl bg-surface-container flex flex-col justify-between gap-6 shadow-[0_0_24px_rgba(115,87,255,0.2)] relative">
<div class="absolute -top-3 right-6 px-3 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label-md text-label-md">
            MOST POPULAR
          </div>
<div class="space-y-4">
<span class="font-label-md text-label-md text-primary font-bold">CO-ENGINEERING</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Dedicated AI Strike Team / Co-Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Embedded Principal ML architects and full-stack engineers working directly alongside your existing engineering team to rapidly implement your technical roadmap.
            </p>
<ul class="space-y-2 pt-2 text-body-sm text-on-surface">
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">check</span>
                2 to 4 senior ML and MLOps engineers
              </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">check</span>
                Daily standups, PR reviews &amp; sprint tracking
              </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">check</span>
                Full IP transfer and CI/CD automation
              </li>
</ul>
</div>
<a class="w-full py-3 rounded-lg bg-primary-container text-on-primary-container font-label-md text-label-md text-center hover:bg-primary transition-all shadow-[0_0_15px_rgba(115,87,255,0.35)]" href="#consultation-booking">
            Deploy AI Strike Team
          </a>
</div>
<!-- Tier 3 -->
<div class="p-8 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6 relative">
<div class="space-y-4">
<span class="font-label-md text-label-md text-secondary font-bold">EXECUTIVE GOVERNANCE</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Fractional Chief AI Officer (CAIO) Advisory</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Monthly high-level strategic counsel for boards, founders, and CTOs. Encompasses cloud contract negotiations, senior hiring reviews, and architecture gatekeeping.
            </p>
<ul class="space-y-2 pt-2 text-body-sm text-on-surface">
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
                Bi-weekly strategic executive sessions
              </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
                Vendor &amp; GPU cloud contract reviews
              </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
                Technical interviews for in-house hires
              </li>
</ul>
</div>
<a class="w-full py-3 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md text-center hover:bg-surface-container-high hover:text-secondary transition-all" href="#consultation-booking">
            Retain Fractional CAIO
          </a>
</div>
</div>
</div>
</section>
<!-- PRODUCTION-GRADE TECHNOLOGY EVALUATION MATRIX -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Stack Agnostic</span>
<h2 class="font-display text-headline-lg text-on-surface">Agnostic, Production-Grade Technology Evaluation</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          We maintain absolute vendor independence. Our architecture recommendations are driven purely by latency, privacy constraints, and verifiable cost-per-token metrics.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Tech Category 1 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">neurology</span>
<span class="font-label-md text-label-md uppercase tracking-wide">Frontier &amp; Open Weights</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">DeepSeek V3, LLaMA 3.3 (70B), Claude 3.5 Sonnet, GPT-4o, Mistral Large 2, Qwen 2.5.</p>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">DeepSeek-V3</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">LLaMA-3.3</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Claude 3.5</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Qwen 2.5</span>
</div>
</div>
<!-- Tech Category 2 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center gap-2 text-secondary">
<span class="material-symbols-outlined">smart_toy</span>
<span class="font-label-md text-label-md uppercase tracking-wide">Agent Frameworks</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">LangGraph, CrewAI, AutoGen, DSPy, Microsoft Semantic Kernel for multi-agent coordination.</p>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">LangGraph</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">CrewAI</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">DSPy</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">AutoGen</span>
</div>
</div>
<!-- Tech Category 3 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">dataset</span>
<span class="font-label-md text-label-md uppercase tracking-wide">High-Throughput Vector DBs</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Qdrant, Pinecone Serverless, Milvus, pgvector (PostgreSQL), and Chroma for real-time RAG.</p>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Qdrant</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">pgvector</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Milvus</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Pinecone</span>
</div>
</div>
<!-- Tech Category 4 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center gap-2 text-secondary">
<span class="material-symbols-outlined">speed</span>
<span class="font-label-md text-label-md uppercase tracking-wide">Inference Engines</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">vLLM, TensorRT-LLM, Triton Inference Server, Ollama, and TGI for sub-100ms response targets.</p>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">vLLM</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">TensorRT</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Triton</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Ollama</span>
</div>
</div>
<!-- Tech Category 5 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">cloud</span>
<span class="font-label-md text-label-md uppercase tracking-wide">Cloud &amp; Sovereignty</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">AWS Bedrock India, Azure OpenAI Central India, RunPod, Lambda Labs, and On-Premise GPU Racks.</p>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">AWS Mumbai</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Azure India</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">RunPod</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Local Rack</span>
</div>
</div>
<!-- Tech Category 6 -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-4">
<div class="flex items-center gap-2 text-secondary">
<span class="material-symbols-outlined">verified_user</span>
<span class="font-label-md text-label-md uppercase tracking-wide">Governance &amp; Observability</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">LangSmith, Arize Phoenix, Guardrails AI, NeMo Guardrails, OpenTelemetry for strict production audit trails.</p>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">LangSmith</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">Phoenix</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">NeMo</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-code text-code">OTel</span>
</div>
</div>
</div>
</div>
</section>
<!-- REAL-WORLD BUSINESS SCENARIOS / MINI CASE STUDIES -->
<section class="w-full bg-surface py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-12">
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Case Records</span>
<h2 class="font-display text-headline-lg text-on-surface">Real-World Consulting Impact</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          Concrete technical outcomes achieved across Indian enterprise scaleups through disciplined AI advisory.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Scenario A -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6">
<div class="space-y-4">
<div class="flex items-center justify-between">
<span class="px-2.5 py-1 rounded bg-surface-container text-primary font-label-md text-label-md">Tier-1 FinTech NeoBank</span>
<span class="font-label-md text-label-md text-on-surface-variant">Mumbai</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">From $14,200/mo API Spend to $2,800/mo Self-Hosted</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Replaced 4 generic API endpoints with an air-gapped, fine-tuned DeepSeek model hosted inside an AWS Mumbai VPC. Reduced monthly operational LLM costs by 80% while eliminating customer PII exposure entirely.
            </p>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center justify-between text-body-sm">
<span class="text-on-surface-variant">Zero PII Leakage</span>
<span class="font-display text-headline-sm text-secondary">80% Saved</span>
</div>
</div>
<!-- Scenario B -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6">
<div class="space-y-4">
<div class="flex items-center justify-between">
<span class="px-2.5 py-1 rounded bg-surface-container text-secondary font-label-md text-label-md">B2B Logistics SaaS</span>
<span class="font-label-md text-label-md text-on-surface-variant">Bengaluru</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">120k Monthly Exceptions Resolved Autonomously</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Designed a deterministic multi-agent routing workflow handling supply-chain dispatch delays and invoice disputes across 28 states, achieving 99.1% autonomous resolution without human support intervention.
            </p>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center justify-between text-body-sm">
<span class="text-on-surface-variant">Automated Resolution</span>
<span class="font-display text-headline-sm text-primary">99.1%</span>
</div>
</div>
<!-- Scenario C -->
<div class="p-6 rounded-xl bg-surface-container-low flex flex-col justify-between gap-6">
<div class="space-y-4">
<div class="flex items-center justify-between">
<span class="px-2.5 py-1 rounded bg-surface-container text-primary font-label-md text-label-md">HealthTech Platform</span>
<span class="font-label-md text-label-md text-on-surface-variant">Delhi-NCR</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">DPDP-Compliant Automated Clinical Summaries</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Engineered an on-premise edge-quantized model extracting prescription notes and patient summaries during tele-consults. Full doctor turnaround time fell from 14 minutes to 90 seconds per consultation.
            </p>
</div>
<div class="p-3 rounded-lg bg-surface-container flex items-center justify-between text-body-sm">
<span class="text-on-surface-variant">Turnaround Speed</span>
<span class="font-display text-headline-sm text-secondary">9.3x Faster</span>
</div>
</div>
</div>
</div>
</section>
<!-- RELATED SERVICES NAVIGATION -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-10">
<div class="flex flex-col gap-2">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Engineering Services</span>
<h2 class="font-display text-headline-lg text-on-surface">Explore Our Full Engineering Lifecycle</h2>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Service Card 1 -->
<a class="p-6 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-4 group" href="{{ route('services') }}"  >
<div class="space-y-3">
<span class="font-label-md text-label-md text-primary">SVC-02</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">AI Agent Development</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Multi-agent autonomous swarms and deterministic tool calling.</p>
</div>
<div class="flex items-center gap-1 text-secondary font-label-md text-label-md">
<span>Learn more</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</div>
</a>
<!-- Service Card 2 -->
<a class="p-6 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-4 group" href="{{ route('services') }}"  >
<div class="space-y-3">
<span class="font-label-md text-label-md text-secondary">SVC-03</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">AI Automation &amp; RPA</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Replace legacy bots with adaptive neural and vision pipelines.</p>
</div>
<div class="flex items-center gap-1 text-primary font-label-md text-label-md">
<span>Learn more</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</div>
</a>
<!-- Service Card 3 -->
<a class="p-6 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-4 group" href="{{ route('services') }}"  >
<div class="space-y-3">
<span class="font-label-md text-label-md text-primary">SVC-04</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">Custom AI &amp; Fine-Tuning</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Domain-specific LoRA adapters and sovereign Graph-RAG.</p>
</div>
<div class="flex items-center gap-1 text-secondary font-label-md text-label-md">
<span>Learn more</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</div>
</a>
<!-- Service Card 4 -->
<a class="p-6 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-4 group" href="{{ route('services') }}"  >
<div class="space-y-3">
<span class="font-label-md text-label-md text-secondary">SVC-05</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">AI SaaS Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Turn AI prototypes into resilient, multi-tenant revenue products.</p>
</div>
<div class="flex items-center gap-1 text-primary font-label-md text-label-md">
<span>Learn more</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</div>
</a>
</div>
</div>
</section>
<!-- SEO-FOCUSED FAQS (ACCORDION) -->
<section class="w-full bg-surface py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-10">
<div class="flex flex-col gap-3 text-left lg:text-center items-start lg:items-center">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Inquiries &amp; Answers</span>
<h2 class="font-display text-headline-lg text-on-surface">Frequently Asked Questions</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          Everything you need to know about our strategic advisory methodology, compliance guarantees, and implementation scope.
        </p>
</div>
<div class="space-y-4" id="faq-container">
<!-- Item 1 -->
<details class="p-5 rounded-xl bg-surface-container-low group cursor-pointer" open="">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between list-none">
<span>What makes your AI strategy different from generic management consulting firms?</span>
<span class="material-symbols-outlined text-secondary transition-transform group-open:rotate-180">expand_more</span>
</summary>
<p class="font-body-md text-body-md text-on-surface-variant pt-3 leading-relaxed">
            We write production code and benchmark actual models rather than delivering abstract 100-slide slide decks. Our team consists of active Principal ML architects, distributed systems engineers, and MLOps practitioners who test latency, model accuracy, and token unit economics directly against your company's proprietary data pipelines.
          </p>
</details>
<!-- Item 2 -->
<details class="p-5 rounded-xl bg-surface-container-low group cursor-pointer">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between list-none">
<span>How do you guarantee compliance with the Indian Digital Personal Data Protection (DPDP) Act?</span>
<span class="material-symbols-outlined text-secondary transition-transform group-open:rotate-180">expand_more</span>
</summary>
<p class="font-body-md text-body-md text-on-surface-variant pt-3 leading-relaxed">
            We isolate all sensitive model operations within local Indian cloud regions (such as AWS Mumbai/Hyderabad or Azure Central India) or dedicated on-premise hardware. Data sanitization pipelines redact PII before embeddings are produced, ensuring customer data is never sent overseas or exposed to public foundation model training sets.
          </p>
</details>
<!-- Item 3 -->
<details class="p-5 rounded-xl bg-surface-container-low group cursor-pointer">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between list-none">
<span>What is the typical investment and timeline for an initial AI strategy sprint?</span>
<span class="material-symbols-outlined text-secondary transition-transform group-open:rotate-180">expand_more</span>
</summary>
<p class="font-body-md text-body-md text-on-surface-variant pt-3 leading-relaxed">
            Our standard AI Readiness &amp; Architecture Sprint runs for 2 weeks. During this period, our senior architects audit your current tech stack, run model feasibility sandboxes, and supply a clear 18-month execution blueprint alongside itemized unit economic forecasts.
          </p>
</details>
<!-- Item 4 -->
<details class="p-5 rounded-xl bg-surface-container-low group cursor-pointer">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between list-none">
<span>Should our company build custom models or use commercial APIs like OpenAI and Anthropic?</span>
<span class="material-symbols-outlined text-secondary transition-transform group-open:rotate-180">expand_more</span>
</summary>
<p class="font-body-md text-body-md text-on-surface-variant pt-3 leading-relaxed">
            Most businesses benefit from a hybrid architecture. High-reasoning edge tasks utilize frontier APIs, while core repetitive workflows run on local open-weight models (like DeepSeek V3 or LLaMA 3.3) with semantic caching. This protects IP, ensures data privacy, and lowers operational token expenses by 35-65%.
          </p>
</details>
<!-- Item 5 -->
<details class="p-5 rounded-xl bg-surface-container-low group cursor-pointer">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between list-none">
<span>What data or documentation do we need to prepare before our initial consultation?</span>
<span class="material-symbols-outlined text-secondary transition-transform group-open:rotate-180">expand_more</span>
</summary>
<p class="font-body-md text-body-md text-on-surface-variant pt-3 leading-relaxed">
            No formal preparation is required for the initial 45-minute discovery consultation. Bringing a summary of your target operational bottleneck, existing cloud footprint, and estimated scale is helpful. We will guide you through our data ingestion readiness checklist during the call.
          </p>
</details>
<!-- Item 6 -->
<details class="p-5 rounded-xl bg-surface-container-low group cursor-pointer">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between list-none">
<span>Do you help with team upskilling, hiring, and vendor negotiation during the engagement?</span>
<span class="material-symbols-outlined text-secondary transition-transform group-open:rotate-180">expand_more</span>
</summary>
<p class="font-body-md text-body-md text-on-surface-variant pt-3 leading-relaxed">
            Yes. Our Fractional CAIO and Co-Engineering tiers include conducting technical candidate screenings, running engineering bootcamps on agentic frameworks, and negotiating enterprise volume commitments directly with cloud GPU suppliers.
          </p>
</details>
</div>
</div>
</section>
<!-- HIGH-CONVERTING BOOKING & CONSULTATION SECTION -->
<section class="w-full bg-surface-container-lowest py-20" id="consultation-booking">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin rounded-2xl bg-surface-container-low p-8 lg:p-14 relative overflow-hidden shadow-2xl">
<!-- Background Ambient Glow -->
<div class="absolute -top-32 -right-32 w-80 h-80 rounded-full bg-primary-container/20 blur-3xl pointer-events-none"></div>
<div class="absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-secondary/15 blur-3xl pointer-events-none"></div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 relative z-10">
<!-- Left: Advisory Details -->
<div class="lg:col-span-5 flex flex-col justify-between gap-8">
<div class="flex flex-col gap-4">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Direct Advisory Booking</span>
<h2 class="font-display text-headline-lg text-on-surface">Ready to Build Your Strategic AI Advantage?</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
              Schedule a confidential 45-minute discovery consultation with our Principal AI Strategists. We will inspect your architecture, analyze unit economics, and formulate actionable implementation recommendations.
            </p>
</div>
<div class="space-y-4">
<div class="flex items-start gap-3 text-body-sm text-on-surface">
<span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5">timer</span>
<div>
<strong>Guaranteed 4-Hour Response SLA</strong>
<p class="text-on-surface-variant text-body-sm">All enterprise consultation requests are acknowledged within 4 business hours.</p>
</div>
</div>
<div class="flex items-start gap-3 text-body-sm text-on-surface">
<span class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5">location_on</span>
<div>
<strong>Physical Engineering Hubs</strong>
<p class="text-on-surface-variant text-body-sm">Bengaluru (Indiranagar), Mumbai (BKC Cyber City), Delhi-NCR (Aerocity).</p>
</div>
</div>
<div class="flex items-start gap-3 text-body-sm text-on-surface">
<span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5">verified_user</span>
<div>
<strong>Strict NDA Included</strong>
<p class="text-on-surface-variant text-body-sm">Mutual NDAs executed before any technical architectural evaluations.</p>
</div>
</div>
</div>
<div class="p-4 rounded-xl bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-3">
<span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
<span class="font-label-md text-label-md text-on-surface">Direct Advisory Desk</span>
</div>
<a class="text-secondary font-label-md text-label-md hover:underline" href="mailto:hello@ai-consultant.agency">hello@ai-consultant.agency</a>
</div>
</div>
<!-- Right: Booking Form -->
<div class="lg:col-span-7 rounded-xl bg-surface p-6 lg:p-8 shadow-md">
<form class="flex flex-col gap-4" onsubmit="event.preventDefault(); alert('Consultation request received. A Principal AI Strategist will reach out within 4 business hours.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Full Name *</label>
<input class="px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="e.g. Vikram Sharma" required="" type="text"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Work Email *</label>
<input class="px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="vikram@enterprise.in" required="" type="email"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Phone / WhatsApp (+91) *</label>
<input class="px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="+91 98765 43210" required="" type="tel"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Company / Organization *</label>
<input class="px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="e.g. Bharat Logistics Ltd" required="" type="text"/>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Current AI Maturity Level *</label>
<select class="px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary">
<option value="exploring">Stage 1: Exploring Use Cases &amp; Evaluating Feasibility</option>
<option value="poc">Stage 2: PoC Built, Experiencing High Latency or Cost Roadblocks</option>
<option value="scaling">Stage 3: Production System Deployed, Scaling Architecture &amp; Team</option>
<option value="governance">Stage 4: Seeking DPDP Compliance, Sovereignty &amp; CAIO Oversight</option>
</select>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface">Project Scope &amp; Key Bottlenecks</label>
<textarea class="px-4 py-2.5 rounded-lg bg-surface-container-low text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary resize-none" placeholder="Tell us about your target workflow, data sources, current monthly API expenses, or timeline constraints..." rows="3"></textarea>
</div>
<button class="w-full mt-2 py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary shadow-[0_0_20px_rgba(115,87,255,0.4)] transition-all flex items-center justify-center gap-2" type="submit">
<span>Schedule Strategy Consultation</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
<span class="font-body-sm text-[12px] text-outline text-center">
              We respect your privacy. No spam. Protected under mutual non-disclosure by default.
            </span>
</form>
</div>
</div>
</div>
</section>
</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/service-strategy.js') }}"></script>
@endpush
