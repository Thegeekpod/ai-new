@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/industries.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- Subtle Architectural Canvas Backdrop Grid -->
<div class="relative w-full overflow-hidden">
<!-- Hero / Operational SLA Section -->
<section class="w-full relative pt-space-md pb-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<!-- Breadcrumb & Operational SLA Bar -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-sm mb-space-lg pb-space-sm">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-code text-code text-on-surface-variant">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="text-outline-variant font-bold">/</span>
<span class="text-tertiary">Industries</span>
<span class="text-outline-variant font-bold">/</span>
<span class="text-on-surface font-semibold">Enterprise Vertical Directory</span>
</nav>
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-1.5 h-1.5 rounded-full bg-secondary shadow-[0_0_8px_rgba(69,223,240,0.8)]"></span>
            6 Focused Verticals
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-tertiary-fixed-dim font-code text-[11px]">
<span class="material-symbols-outlined text-[13px] text-primary">cloud_done</span>
            ap-south-1 Sovereign In-VPC
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-tertiary-fixed-dim font-code text-[11px]">
<span class="material-symbols-outlined text-[13px] text-secondary">verified_user</span>
            DPDP Act 2023 Compliant
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-tertiary-fixed-dim font-code text-[11px]">
<span class="material-symbols-outlined text-[13px] text-primary">shield_lock</span>
            Zero Foreign Data Egress
          </span>
</div>
</div>
<!-- Hero Header -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center mb-space-xl">
<div class="lg:col-span-8 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-primary-container/20 text-primary-fixed font-label-md text-label-md uppercase tracking-wider">
<span class="material-symbols-outlined text-[16px] text-secondary">psychology</span>
            Domain-Specific Sovereign AI Infrastructure
          </div>
<h1 class="font-display text-display text-on-surface tracking-tight">
            Transforming Industries Through <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary via-primary-fixed-dim to-primary">Intelligent AI.</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed">
            Purpose-built, domain-tuned agentic systems and private SLMs engineered for Indian enterprises, high-growth startups, and MSMEs. We move beyond generic API wrappers to deploy deterministic AI pipelines that solve real operational bottlenecks within your own cloud boundary.
          </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="px-space-md py-3 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg tracking-wider uppercase flex items-center gap-2 shadow-[0_0_24px_rgba(115,87,255,0.4)] hover:shadow-[0_0_32px_rgba(115,87,255,0.65)] transition-all" href="#industry-matrix">
<span>Explore Industry Blueprints</span>
<span class="material-symbols-outlined text-[18px]">arrow_downward</span>
</a>
<a class="px-space-md py-3 rounded-lg bg-surface-container text-on-surface hover:text-secondary transition-all font-label-lg text-label-lg tracking-wider uppercase flex items-center gap-2 shadow-sm hover:bg-surface-container-high" href="#consultation-form">
<span class="material-symbols-outlined text-[18px] text-secondary">calendar_today</span>
<span>Schedule Feasibility Call</span>
</a>
</div>
</div>
<!-- Metric Accent Cluster -->
<div class="lg:col-span-4 flex flex-col gap-space-sm">
<div class="p-space-md rounded-xl bg-surface-container-high shadow-lg relative overflow-hidden">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">Active Verticals</span>
<span class="material-symbols-outlined text-secondary text-[20px]">domain</span>
</div>
<div class="font-display text-headline-lg text-on-surface font-bold">6 Dedicated</div>
<p class="font-body-sm text-body-sm text-tertiary">Precision-tuned for Indian regulatory &amp; ERP constraints</p>
</div>
<div class="p-space-md rounded-xl bg-surface-container shadow-sm">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">Indic Multilingual</span>
<span class="material-symbols-outlined text-primary text-[20px]">bolt</span>
</div>
<div class="font-display text-headline-lg text-secondary font-bold">&lt;450ms</div>
<p class="font-body-sm text-body-sm text-tertiary">Realtime token streaming in 12 Indian vernacular languages</p>
</div>
<div class="grid grid-cols-2 gap-space-sm">
<div class="p-space-sm rounded-lg bg-surface-container-low">
<div class="font-headline-sm text-headline-sm text-on-surface font-bold">100%</div>
<div class="font-code text-code text-tertiary-fixed-dim">In-VPC Sovereignty</div>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low">
<div class="font-headline-sm text-headline-sm text-on-surface font-bold">4-8 Wks</div>
<div class="font-code text-code text-tertiary-fixed-dim">Cutover Turnaround</div>
</div>
</div>
</div>
</div>
<!-- Strategic Comparison: Vertical vs Horizontal -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-xl mt-space-md">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-[11px] uppercase tracking-wider mb-space-xs">
              Architectural Reality Check
            </div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
              Why Verticalized AI Beats Horizontal Wrappers in Indian Business
            </h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">
            Commercial overseas foundation APIs falter when tasked with India-specific business realities: unstandardized GST billing, vernacular code-switching, and air-gapped on-prem data requirements.
          </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Col 1 -->
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col justify-between">
<div>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center mb-space-sm text-secondary">
<span class="material-symbols-outlined text-[20px]">translate</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Hinglish Code-Switching</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Standard LLMs treat Romanized Hindi/Tamil as low-entropy noise, generating erratic tokens and failing entity extraction.
              </p>
</div>
<div class="pt-space-xs font-code text-code text-secondary flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
              Sarvam IndicBERT + Hybrid Tokenizers
            </div>
</div>
<!-- Col 2 -->
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col justify-between">
<div>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center mb-space-sm text-primary">
<span class="material-symbols-outlined text-[20px]">dataset</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Fragmented Legacy ERPs</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Tally Prime XML schemas, Marg ERP, Busy, and custom SQL instances cannot interface with brittle zero-shot cloud plugins.
              </p>
</div>
<div class="pt-space-xs font-code text-code text-primary flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-primary"></span>
              Deterministic Schema Translators
            </div>
</div>
<!-- Col 3 -->
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col justify-between">
<div>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center mb-space-sm text-secondary">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">GST &amp; E-Invoicing Tax Nuance</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Tax deduction at source (TDS), e-Way bills, multi-state SGST/CGST/IGST breakdowns cause hallucination in generic vision models.
              </p>
</div>
<div class="pt-space-xs font-code text-code text-secondary flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
              LayoutLMv3 Indian Invoice Tuning
            </div>
</div>
<!-- Col 4 -->
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col justify-between">
<div>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center mb-space-sm text-primary">
<span class="material-symbols-outlined text-[20px]">policy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">DPDP Act 2023 Sovereignty</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Cloud inference across international boundaries exposes enterprise entities to regulatory penalties up to ₹250 Crores.
              </p>
</div>
<div class="pt-space-xs font-code text-code text-primary flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-primary"></span>
              100% In-VPC / Sovereign Air-Gap
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- Industry Grid Section -->
<section class="w-full py-space-xl" id="industry-matrix">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div>
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest font-semibold">Production Vertical Blueprints</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">
            Engineered For Sectoral Dominance
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-lg">
          Explore architectural frameworks tuned for regulatory compliance, sub-second vernacular inference, and deterministic workflow execution.
        </p>
</div>
<!-- 6 Dedicated Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
<!-- CARD 1: Healthcare & Clinics -->
<article class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-lg hover:bg-surface-container-high transition-all group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">medical_services</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
                ABDM Compliant
              </span>
</div>
<div>
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">Vertical 01 // HealthTech</span>
<h3 class="font-headline-md text-headline-md text-on-surface group-hover:text-secondary transition-colors mt-0.5">
                Healthcare &amp; Clinics
              </h3>
</div>
<!-- Problem / Solution Focus -->
<div class="p-space-sm rounded-lg bg-surface-container-lowest">
<span class="font-label-md text-[11px] text-tertiary uppercase tracking-wider block">Bottleneck Solved:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                Physician documentation burnout and unstructured OPD audio lost to clinical records without ABDM M1/M2/M3 linkage.
              </p>
</div>
<ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Clinical ambient scribe tuned for Hindi, Tamil &amp; Telugu consultation jargon.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Air-gapped radiological report data extraction and FHIR telemetry bridging.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Automated triage &amp; EHR injection adhering strictly to Ayushman Bharat guidelines.</span>
</li>
</ul>
<!-- Tech stack chips -->
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Whisper v3 Fine-Tuned</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">FHIR / ABDM API</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Qdrant Vector DB</span>
</div>
</div>
<div class="pt-space-lg">
<a class="inline-flex items-center gap-2 font-label-md text-label-md text-secondary group-hover:text-secondary-fixed transition-colors uppercase tracking-wider font-semibold" href="{{ route('industries.healthcare') }}"  >
<span>Inspect Healthcare Blueprint</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</article>
<!-- CARD 2: E-commerce & Retail -->
<article class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-lg hover:bg-surface-container-high transition-all group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">shopping_bag</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">
                WhatsApp Commerce
              </span>
</div>
<div>
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">Vertical 02 // Retail Ops</span>
<h3 class="font-headline-md text-headline-md text-on-surface group-hover:text-primary-fixed transition-colors mt-0.5">
                E-commerce &amp; Retail
              </h3>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-lowest">
<span class="font-label-md text-[11px] text-tertiary uppercase tracking-wider block">Bottleneck Solved:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                High RTO (Return-to-Origin) overhead on COD orders and severe support bottlenecks during festive sales surges.
              </p>
</div>
<ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Vernacular WhatsApp commerce agents (Hindi, Hinglish, Bengali, Marathi).</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Automated NDR verification pipeline cutting COD return rates by 34%.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Festive inventory forecasting engineered for Diwali &amp; Big Billion Day peaks.</span>
</li>
</ul>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">WhatsApp Cloud API</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">vLLM On-Prem</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Shopify / Shiprocket</span>
</div>
</div>
<div class="pt-space-lg">
<a class="inline-flex items-center gap-2 font-label-md text-label-md text-primary group-hover:text-primary-fixed transition-colors uppercase tracking-wider font-semibold" href="{{ route('industries.ecommerce') }}"  >
<span>Inspect E-Commerce Blueprint</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</article>
<!-- CARD 3: Education & EdTech -->
<article class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-lg hover:bg-surface-container-high transition-all group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">school</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
                NEP 2020 Aligned
              </span>
</div>
<div>
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">Vertical 03 // EdTech</span>
<h3 class="font-headline-md text-headline-md text-on-surface group-hover:text-secondary transition-colors mt-0.5">
                Education &amp; EdTech
              </h3>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-lowest">
<span class="font-label-md text-[11px] text-tertiary uppercase tracking-wider block">Bottleneck Solved:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                High faculty costs for subjective grading and student churn caused by non-vernacular doubt-resolution delays.
              </p>
</div>
<ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Multilingual Socratic AI tutor guiding step-by-step problem resolution.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Rubric-anchored subjective answer grading with human-in-the-loop arbitration.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Dropout risk prediction via student LMS activity and comprehension telemetry.</span>
</li>
</ul>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Llama-3.3 70B Quantized</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Sarvam AI Voice</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Moodle / Canvas SDK</span>
</div>
</div>
<div class="pt-space-lg">
<a class="inline-flex items-center gap-2 font-label-md text-label-md text-secondary group-hover:text-secondary-fixed transition-colors uppercase tracking-wider font-semibold" data-path="industries/education" href="#">
<span>Inspect EdTech Blueprint</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</article>
<!-- CARD 4: Real Estate & PropTech -->
<article class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-lg hover:bg-surface-container-high transition-all group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">apartment</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">
                RERA Vetted
              </span>
</div>
<div>
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">Vertical 04 // PropTech</span>
<h3 class="font-headline-md text-headline-md text-on-surface group-hover:text-primary-fixed transition-colors mt-0.5">
                Real Estate &amp; PropTech
              </h3>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-lowest">
<span class="font-label-md text-[11px] text-tertiary uppercase tracking-wider block">Bottleneck Solved:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                Massive lead dropoff from aggregators (99acres/MagicBricks) and non-standardized property title due diligence.
              </p>
</div>
<ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>24/7 autonomous buyer qualification agents scheduling verified site visits.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Multi-portal lead deduplication and cross-broker attribution mapping.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Automated State RERA compliance validation and brochure clause verification.</span>
</li>
</ul>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">LangGraph Agents</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">LeadSquared Bridge</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">OCR / LayoutLM</span>
</div>
</div>
<div class="pt-space-lg">
<a class="inline-flex items-center gap-2 font-label-md text-label-md text-primary group-hover:text-primary-fixed transition-colors uppercase tracking-wider font-semibold" data-path="industries/real-estate" href="#">
<span>Inspect PropTech Blueprint</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</article>
<!-- CARD 5: Manufacturing & MSMEs -->
<article class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-lg hover:bg-surface-container-high transition-all group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">precision_manufacturing</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
                Edge Compute Ready
              </span>
</div>
<div>
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">Vertical 05 // Industrial AI</span>
<h3 class="font-headline-md text-headline-md text-on-surface group-hover:text-secondary transition-colors mt-0.5">
                Manufacturing &amp; MSMEs
              </h3>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-lowest">
<span class="font-label-md text-[11px] text-tertiary uppercase tracking-wider block">Bottleneck Solved:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                Assembly defect escape rates, unscheduled CNC machine downtime, and manual, paper-heavy inventory logs.
              </p>
</div>
<ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Computer vision edge defect detection operating reliably without stable cloud link.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Acoustic and vibration predictive maintenance for industrial CNC machinery.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Vernacular voice-to-jobcard logging for shopfloor workers (Hindi/Kannada/Gujarati).</span>
</li>
</ul>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">YOLOv11 Edge</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Triton Inference</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Tally Prime XML Sync</span>
</div>
</div>
<div class="pt-space-lg">
<a class="inline-flex items-center gap-2 font-label-md text-label-md text-secondary group-hover:text-secondary-fixed transition-colors uppercase tracking-wider font-semibold" data-path="industries/manufacturing" href="#">
<span>Inspect MSME Blueprint</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</article>
<!-- CARD 6: Finance & Professional Services -->
<article class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-lg hover:bg-surface-container-high transition-all group">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">account_balance</span>
</div>
<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">
                RBI Compliant
              </span>
</div>
<div>
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">Vertical 06 // FinTech &amp; BFSI</span>
<h3 class="font-headline-md text-headline-md text-on-surface group-hover:text-primary-fixed transition-colors mt-0.5">
                Finance &amp; Services
              </h3>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-lowest">
<span class="font-label-md text-[11px] text-tertiary uppercase tracking-wider block">Bottleneck Solved:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                Multi-day turnaround for MSME lending underwriting due to manual parsing of non-standard bank statements and GST.
              </p>
</div>
<ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Deterministic bank statement and GST e-invoice extraction pipeline.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Explainable AI underwriting scoring compliant with RBI auditing rules.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] flex-shrink-0 mt-0.5">check_circle</span>
<span>Air-gapped legal contract indemnification extraction &amp; clause drift audit.</span>
</li>
</ul>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Pydantic Schema Gates</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Private SLM In-VPC</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Perfios / Finvu AA Sync</span>
</div>
</div>
<div class="pt-space-lg">
<a class="inline-flex items-center gap-2 font-label-md text-label-md text-primary group-hover:text-primary-fixed transition-colors uppercase tracking-wider font-semibold" data-path="industries/finance" href="#">
<span>Inspect BFSI Blueprint</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</article>
</div>
</div>
</section>
<!-- Cross-Industry Operational Challenges & Sovereign Mitigations -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="p-space-lg rounded-2xl bg-surface-container-low shadow-xl">
<div class="max-w-3xl mb-space-lg">
<span class="font-label-md text-label-md text-primary uppercase tracking-widest font-semibold">Sovereign Architecture Standards</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">
            4 Universal Friction Points. 4 Sovereign Engineering Mitigations.
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
            How our engineering fabric resolves systemic failure modes across Indian operating environments.
          </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Card 1 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface">1. The Vernacular &amp; Dialect Wall</span>
<span class="material-symbols-outlined text-secondary">record_voice_over</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Standard Western LLMs fail severely on colloquial Hinglish, Tanglish, and regional audio variations, resulting in high rejection rates and broken workflows.
              </p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high">
<span class="font-label-md text-label-md text-secondary block uppercase tracking-wider">Bharat Foundry Mitigation</span>
<p class="font-body-sm text-body-sm text-on-surface mt-0.5">
                Domain fine-tuned Sarvam AI IndicBERT &amp; localized Whisper v3 models operating with acoustic dialect weighting for seamless phonetic comprehension.
              </p>
</div>
</div>
<!-- Card 2 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface">2. Fragmented Legacy ERPs</span>
<span class="material-symbols-outlined text-primary">lan</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Over 78% of mid-market Indian enterprises operate proprietary versions of Tally Prime, Marg, Busy, or on-prem SAP without modern REST endpoints.
              </p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high">
<span class="font-label-md text-label-md text-primary block uppercase tracking-wider">Bharat Foundry Mitigation</span>
<p class="font-body-sm text-body-sm text-on-surface mt-0.5">
                Air-gapped gateway daemons that translate model intent directly into native Tally XML and ODBC batches with deterministic transactional guarantees.
              </p>
</div>
</div>
<!-- Card 3 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface">3. Regulatory Data Sovereignty</span>
<span class="material-symbols-outlined text-secondary">gavel</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                India’s Digital Personal Data Protection (DPDP) Act imposes harsh penalties for transferring sensitive financial, medical, or Aadhaar-linked records overseas.
              </p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high">
<span class="font-label-md text-label-md text-secondary block uppercase tracking-wider">Bharat Foundry Mitigation</span>
<p class="font-body-sm text-body-sm text-on-surface mt-0.5">
                Strict single-tenant deployment inside customer AWS ap-south-1 (Mumbai) or CtrlS / Yotta on-prem data centers with zero external egress.
              </p>
</div>
</div>
<!-- Card 4 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface">4. Probabilistic Hallucination</span>
<span class="material-symbols-outlined text-primary">verified</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Chatbot-style probabilistic outputs cannot be trusted for financial balance reconciliations, GST submissions, or clinical prescriptions.
              </p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high">
<span class="font-label-md text-label-md text-primary block uppercase tracking-wider">Bharat Foundry Mitigation</span>
<p class="font-body-sm text-body-sm text-on-surface mt-0.5">
                Strict Pydantic type validation filters, algebraic unit assertion gates, and deterministic Python fallbacks before any action executes.
              </p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Visual Architecture Schematic Section -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-2xl relative overflow-hidden">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div>
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest font-semibold">End-to-End Orchestration</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">
              Deterministic Industry Workflow Architecture
            </h2>
</div>
<div class="flex items-center gap-2 font-code text-code text-tertiary">
<span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
            Zero Cloud Leakage • End-to-End Audited
          </div>
</div>
<!-- 5-Step Pipeline Schematic -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-space-md relative">
<!-- Step 1 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-secondary font-bold">STAGE 01</span>
<span class="material-symbols-outlined text-on-surface-variant text-[18px]">cell_tower</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Omnichannel Ingress</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                WhatsApp Business API, Webhook feeds, IVR/telephony streams, Tally sync daemons, and shopfloor industrial cameras.
              </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
              Protocols: gRPC / WSS / REST
            </div>
</div>
<!-- Step 2 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-primary font-bold">STAGE 02</span>
<span class="material-symbols-outlined text-on-surface-variant text-[18px]">security</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">DPDP PII Scrubbing</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Regex &amp; NER redaction masking Aadhaar numbers, PAN cards, phone hashes, and sensitive clinical identifiers in-flight.
              </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
              Latency: &lt;14ms Scrub Gate
            </div>
</div>
<!-- Step 3 -->
<div class="p-space-md rounded-xl bg-surface-container-high flex flex-col justify-between shadow-lg">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-secondary font-bold">STAGE 03</span>
<span class="material-symbols-outlined text-secondary text-[18px]">hub</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Domain Agent Fabric</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                LangGraph state machines evaluating sector intents, executing specialized sub-agents, and asserting domain business rules.
              </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-secondary">
              State: Deterministic Loops
            </div>
</div>
<!-- Step 4 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-primary font-bold">STAGE 04</span>
<span class="material-symbols-outlined text-on-surface-variant text-[18px]">memory</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Sovereign In-VPC SLM</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Local inference on AWS Mumbai (ap-south-1) using quantized vLLM or Triton. Zero data egress to third-party model providers.
              </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
              Models: Llama-3.3 / IndicBERT
            </div>
</div>
<!-- Step 5 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-secondary font-bold">STAGE 05</span>
<span class="material-symbols-outlined text-on-surface-variant text-[18px]">output_circle</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Action Dispatch</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Direct write back to Core Banking, ABDM FHIR records, Tally accounting vouchers, or warehouse robotics endpoints.
              </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
              Guarantees: Two-Phase Commit
            </div>
</div>
</div>
<!-- Architecture Callout Footnote -->
<div class="mt-space-lg pt-space-md flex flex-col sm:flex-row items-center justify-between gap-space-sm font-code text-code text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[16px]">lock</span>
<span>All stages governed by Cryptographic Nonce Validation &amp; Dual Audit Logs</span>
</div>
<div class="text-tertiary">Cluster High-Availability: 99.98% SLA Guaranteed</div>
</div>
</div>
</div>
</section>
<!-- 4-Stage Enterprise Implementation Methodology -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div>
<span class="font-label-md text-label-md text-primary uppercase tracking-widest font-semibold">Deployment Playbook</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">
            Our 4-Stage Production Cutover Methodology
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          A disciplined, production-tested execution sequence that takes enterprise pilots to live production in 4 to 8 weeks.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-lg">
<!-- Stage 1 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-md relative">
<div>
<div class="flex items-center justify-between mb-space-md">
<span class="px-2.5 py-1 rounded bg-surface-container-high text-secondary font-code text-[12px] font-bold">WEEKS 1 - 2</span>
<span class="font-headline-sm text-headline-sm text-outline-variant font-bold">01</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Domain Discovery &amp; Token Economics</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Deep-dive telemetry audit of existing workflows, edge cases, legacy database topologies, and projection of recurring GPU/token cost models.
            </p>
</div>
<div class="pt-space-md mt-space-md font-code text-code text-tertiary-fixed-dim">
            Deliverable: Architectural Spec &amp; ROI Model
          </div>
</div>
<!-- Stage 2 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-md relative">
<div>
<div class="flex items-center justify-between mb-space-md">
<span class="px-2.5 py-1 rounded bg-surface-container-high text-primary font-code text-[12px] font-bold">WEEKS 3 - 4</span>
<span class="font-headline-sm text-headline-sm text-outline-variant font-bold">02</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Adversarial Guardrails &amp; Datasets</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Curation of localized Hindi/regional datasets, building domain Pydantic schemas, and stress-testing red-team jailbreak boundaries.
            </p>
</div>
<div class="pt-space-md mt-space-md font-code text-code text-tertiary-fixed-dim">
            Deliverable: Guardrail Benchmark Report
          </div>
</div>
<!-- Stage 3 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-md relative">
<div>
<div class="flex items-center justify-between mb-space-md">
<span class="px-2.5 py-1 rounded bg-surface-container-high text-secondary font-code text-[12px] font-bold">WEEKS 5 - 6</span>
<span class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Air-Gapped In-VPC Staging</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Deploying model inference clusters into customer AWS ap-south-1 or on-prem hardware with custom Tally/SAP/DB connectors wired in.
              </p>
</div>
</div>
<div class="pt-space-md mt-space-md font-code text-code text-tertiary-fixed-dim">
            Deliverable: Fully Functional In-VPC Cluster
          </div>
</div>
<!-- Stage 4 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col justify-between shadow-md relative">
<div>
<div class="flex items-center justify-between mb-space-md">
<span class="px-2.5 py-1 rounded bg-surface-container-high text-primary font-code text-[12px] font-bold">WEEKS 7 - 8</span>
<span class="font-headline-sm text-headline-sm text-outline-variant font-bold">04</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Shadow Execution &amp; Production SLA</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Parallel execution alongside human teams, telemetry tuning, automated rollback triggers, and handover of audited operational playbooks.
            </p>
</div>
<div class="pt-space-md mt-space-md font-code text-code text-tertiary-fixed-dim">
            Deliverable: 99.98% SLA Production Live
          </div>
</div>
</div>
</div>
</section>
<!-- Technology Ecosystem & Enterprise Connectors Section -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="p-space-lg rounded-2xl bg-surface-container-lowest shadow-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest font-semibold">Engineered Interoperability</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">
              Technology Ecosystem &amp; Enterprise Connectors
            </h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-sm">
            Native integrations with open AI standards and India's ubiquitous business ERP systems.
          </p>
</div>
<!-- Two Tier Badges -->
<div class="flex flex-col gap-space-md">
<!-- AI & Inference Frameworks -->
<div class="flex flex-col gap-space-xs">
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">AI Frameworks &amp; Inference Engines</span>
<div class="flex flex-wrap gap-2.5">
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">memory</span>
<span class="font-code text-code text-on-surface">LangGraph Multi-Agent</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">speed</span>
<span class="font-code text-code text-on-surface">vLLM Inference Server</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">database</span>
<span class="font-code text-code text-on-surface">Qdrant Vector Engine</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">translate</span>
<span class="font-code text-code text-on-surface">Sarvam Indic Language Models</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">graphic_eq</span>
<span class="font-code text-code text-on-surface">OpenAI Whisper v3 Large</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">deployed_code</span>
<span class="font-code text-code text-on-surface">Llama 3.3 70B Sovereign</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">dns</span>
<span class="font-code text-code text-on-surface">Triton Inference Server</span>
</div>
</div>
</div>
<!-- Enterprise Connectors -->
<div class="flex flex-col gap-space-xs pt-space-xs">
<span class="font-code text-code text-tertiary-fixed-dim uppercase tracking-wider">India Enterprise &amp; ERP Connectors</span>
<div class="flex flex-wrap gap-2.5">
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">receipt</span>
<span class="font-code text-code text-on-surface">Tally Prime XML Engine</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">corporate_fare</span>
<span class="font-code text-code text-on-surface">SAP S/4HANA &amp; ECC</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">inventory</span>
<span class="font-code text-code text-on-surface">Marg ERP Pharma &amp; FMCG</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">storefront</span>
<span class="font-code text-code text-on-surface">Shopify &amp; WooCommerce</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">contacts</span>
<span class="font-code text-code text-on-surface">Salesforce &amp; LeadSquared</span>
</div>
<div class="px-3.5 py-2 rounded-lg bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">account_balance_wallet</span>
<span class="font-code text-code text-on-surface">Zoho Books &amp; Razorpay</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Cross-Link Cards to Other Core Services -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<span class="font-label-md text-label-md text-primary uppercase tracking-widest font-semibold">Specialized Capabilities</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">
            Explore Supporting AI Engineering Services
          </h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-sm">
          Vertical applications build directly on our foundational sovereign AI service offerings.
        </p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Service 1 -->
<a class="p-space-md rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors group flex flex-col justify-between" href="{{ route('services.strategy') }}"  >
<div>
<span class="material-symbols-outlined text-secondary text-[24px] mb-space-xs">strategy</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">AI Strategy &amp; Feasibility</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Token budgeting, architecture roadmapping, and data moat engineering for Indian leadership.
            </p>
</div>
<div class="pt-space-md font-label-md text-label-md text-secondary flex items-center gap-1">
<span>Learn More</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</div>
</a>
<!-- Service 2 -->
<a class="p-space-md rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors group flex flex-col justify-between" href="{{ route('insights.rag-systems-fail') }}"  >
<div>
<span class="material-symbols-outlined text-primary text-[24px] mb-space-xs">model_training</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Enterprise RAG &amp; LoRA</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Private fine-tuning with LoRA/QLoRA on internal domain corpora without exposing intellectual property.
            </p>
</div>
<div class="pt-space-md font-label-md text-label-md text-primary flex items-center gap-1">
<span>Learn More</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</div>
</a>
<!-- Service 3 -->
<a class="p-space-md rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors group flex flex-col justify-between" href="{{ route('technology') }}"  >
<div>
<span class="material-symbols-outlined text-secondary text-[24px] mb-space-xs">terminal</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">Full Tech Stack Audit</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Hardware provisioning, GPU cluster optimization, and low-latency inference routing architectures.
            </p>
</div>
<div class="pt-space-md font-label-md text-label-md text-secondary flex items-center gap-1">
<span>Learn More</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</div>
</a>
<!-- Service 4 -->
<a class="p-space-md rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors group flex flex-col justify-between" href="{{ route('case-studies') }}"  >
<div>
<span class="material-symbols-outlined text-primary text-[24px] mb-space-xs">folder_open</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Verified Case Studies</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Real-world telemetry metrics, operational cutovers, and audit logs from deployed enterprise systems.
            </p>
</div>
<div class="pt-space-md font-label-md text-label-md text-primary flex items-center gap-1">
<span>Learn More</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</div>
</a>
</div>
</div>
</section>
<!-- Industry Implementation FAQ Section -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="p-space-lg rounded-2xl bg-surface-container-low shadow-xl">
<div class="max-w-3xl mb-space-lg">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest font-semibold">Technical Clarifications</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-1">
            Frequently Asked Implementation Questions
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
            Direct answers on security guarantees, ERP integrations, dialect support, and proof-of-concept timelines.
          </p>
</div>
<div class="flex flex-col gap-space-sm" id="faq-accordion">
<!-- FAQ Item 1 -->
<div class="p-space-md rounded-xl bg-surface-container">
<button class="w-full flex items-center justify-between text-left group" onclick="toggleFaq(this)">
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
                How does Bharat AI Foundry guarantee that data never leaves Indian territory?
              </span>
<span class="material-symbols-outlined text-secondary transition-transform transform">expand_more</span>
</button>
<div class="mt-space-sm font-body-sm text-body-sm text-on-surface-variant">
              Every production workload is provisioned exclusively in customer-owned cloud tenancies located within India (such as AWS ap-south-1 Mumbai/Hyderabad, Azure Central India, or tier-IV on-premise hardware facilities like CtrlS and Yotta). We do not pipe prompt tokens or embeddings through overseas foundational API endpoints. All models run self-hosted via Triton or vLLM with zero outbound telemetric leakage.
            </div>
</div>
<!-- FAQ Item 2 -->
<div class="p-space-md rounded-xl bg-surface-container">
<button class="w-full flex items-center justify-between text-left group" onclick="toggleFaq(this)">
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                Can your agents integrate with closed, non-REST Indian ERPs like Tally Prime or Marg ERP?
              </span>
<span class="material-symbols-outlined text-primary transition-transform transform">expand_more</span>
</button>
<div class="mt-space-sm font-body-sm text-body-sm text-on-surface-variant">
              Yes. We have developed sovereign bi-directional XML connectors and ODBC bridge micro-services specifically designed for Tally Prime and Marg ERP. Our agents do not rely on generic browser automation; they emit validated XML schema payloads that are ingested into Tally via native XML-over-HTTP interfaces with full ledger validation and automated voucher rollback if an invariant fails.
            </div>
</div>
<!-- FAQ Item 3 -->
<div class="p-space-md rounded-xl bg-surface-container">
<button class="w-full flex items-center justify-between text-left group" onclick="toggleFaq(this)">
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
                How is conversational code-switching (Hinglish/Tamil-English) handled accurately?
              </span>
<span class="material-symbols-outlined text-secondary transition-transform transform">expand_more</span>
</button>
<div class="mt-space-sm font-body-sm text-body-sm text-on-surface-variant">
              We employ a two-tier phonetic translation and intent classification pipeline. Audio streams first pass through custom-tuned Whisper v3 instances trained on native Indian accent corpora, followed by IndicBERT tokenization that recognizes Romanized Hindi/Tamil syntax rather than treating them as spelling errors. This produces over 94.2% intent extraction accuracy compared to ~62% in generic GPT-4 implementations.
            </div>
</div>
<!-- FAQ Item 4 -->
<div class="p-space-md rounded-xl bg-surface-container">
<button class="w-full flex items-center justify-between text-left group" onclick="toggleFaq(this)">
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                What happens in manufacturing environments with intermittent or zero internet connectivity?
              </span>
<span class="material-symbols-outlined text-primary transition-transform transform">expand_more</span>
</button>
<div class="mt-space-sm font-body-sm text-body-sm text-on-surface-variant">
              For shopfloors and assembly lines, we deploy containerized edge appliances utilizing NVIDIA Jetson Orin or on-premise micro-servers. Computer vision defect classification and acoustic anomaly detection execute entirely local on edge hardware at 60 FPS. Data synchronizes back to enterprise ERP systems asynchronously whenever local network connectivity is re-established.
            </div>
</div>
<!-- FAQ Item 5 -->
<div class="p-space-md rounded-xl bg-surface-container">
<button class="w-full flex items-center justify-between text-left group" onclick="toggleFaq(this)">
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
                What is the typical turnaround time for an enterprise Proof-of-Concept (PoC)?
              </span>
<span class="material-symbols-outlined text-secondary transition-transform transform">expand_more</span>
</button>
<div class="mt-space-sm font-body-sm text-body-sm text-on-surface-variant">
              A standard, production-grade Proof of Concept is executed within 14 business days. This includes token budget modeling, synthetic data validation, private LoRA tuning on your sanitized domain samples, and an interactive prototype hooked into your staging environment under a Bilateral Non-Disclosure Agreement.
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- Final High-Converting Consultation CTA Module -->
<section class="w-full py-space-xl mb-space-lg" id="consultation-form">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="p-space-lg lg:p-space-xl rounded-2xl bg-gradient-to-br from-surface-container-high via-surface-container to-surface-container-lowest shadow-2xl relative overflow-hidden">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- Left Intake Context -->
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-secondary/10 text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
              Architectural Engagement Portal
            </div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
              Ready to Architect Domain-Specific AI for Your Industry?
            </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
              Skip generic consultant slide decks. Speak directly with lead machine learning architects who design deterministic systems inside Indian enterprise cloud boundaries.
            </p>
<!-- Trust points -->
<div class="flex flex-col gap-space-sm pt-space-xs font-body-sm text-body-sm text-tertiary">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-secondary text-[20px]">verified</span>
<span>Mutual Bilateral NDA executed prior to any telemetry or dataset access.</span>
</div>
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-secondary text-[20px]">lock</span>
<span>Full compliance with India's DPDP Act 2023 &amp; ISO 27001 security controls.</span>
</div>
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-secondary text-[20px]">terminal</span>
<span>Architecture feasibility roadmap delivered within 48 hours of initial intake.</span>
</div>
</div>
<!-- Hotline Box -->
<div class="p-space-md rounded-xl bg-surface-container-lowest flex items-center justify-between gap-space-md mt-space-sm">
<div>
<span class="font-label-md text-[11px] text-tertiary uppercase tracking-wider block">Priority Direct Architect Hotline</span>
<a class="font-code text-body-lg text-secondary font-bold hover:text-secondary-fixed transition-colors" href="tel:+918049208100">
                  +91 80 4920 8100
                </a>
</div>
<div class="text-right">
<span class="font-code text-[11px] text-on-surface-variant block">BLR • BOM • DEL</span>
<span class="font-label-md text-label-md text-primary font-semibold">Live Mon-Sat</span>
</div>
</div>
</div>
<!-- Right Form Module -->
<div class="lg:col-span-6 p-space-lg rounded-xl bg-surface-container shadow-xl">
<form class="flex flex-col gap-space-md" onsubmit="handleConsultationSubmit(event)" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Full Name</label>
<input class="px-space-sm py-2.5 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary font-body-sm text-body-sm shadow-inner" placeholder="e.g. Vikramaditya Sharma" required="" type="text"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Corporate Email</label>
<input class="px-space-sm py-2.5 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary font-body-sm text-body-sm shadow-inner" placeholder="v.sharma@enterprise.in" required="" type="email"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Target Vertical</label>
<select class="px-space-sm py-2.5 rounded-lg bg-surface-container-lowest text-on-surface focus:outline-none focus:ring-1 focus:ring-primary font-body-sm text-body-sm shadow-inner">
<option value="healthcare">Healthcare &amp; Clinics</option>
<option value="ecommerce">E-commerce &amp; Retail</option>
<option value="education">Education &amp; EdTech</option>
<option value="realestate">Real Estate &amp; PropTech</option>
<option value="manufacturing">Manufacturing &amp; MSMEs</option>
<option value="finance">Finance &amp; Services</option>
</select>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Deployment Boundary</label>
<select class="px-space-sm py-2.5 rounded-lg bg-surface-container-lowest text-on-surface focus:outline-none focus:ring-1 focus:ring-primary font-body-sm text-body-sm shadow-inner">
<option value="aws-mumbai">AWS ap-south-1 (Mumbai / Hyd)</option>
<option value="azure-india">Azure Central / South India</option>
<option value="on-prem">Strict Private On-Prem Datacenter</option>
<option value="hybrid-edge">Hybrid Edge IoT + VPC</option>
</select>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Core Operational Bottleneck</label>
<textarea class="px-space-sm py-2.5 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary font-body-sm text-body-sm shadow-inner resize-none" placeholder="Briefly describe the specific manual process, vernacular barrier, or ERP sync challenge..." required="" rows="3"></textarea>
</div>
<div class="flex items-center gap-2">
<input class="w-4 h-4 rounded bg-surface-container-lowest accent-primary" id="nda-agree" required="" type="checkbox"/>
<label class="font-body-sm text-body-sm text-on-surface-variant cursor-pointer" for="nda-agree">
                  Request automatic bilateral mutual NDA before deep architectural discussion.
                </label>
</div>
<button class="w-full py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg uppercase tracking-wider font-bold shadow-[0_0_24px_rgba(115,87,255,0.4)] hover:shadow-[0_0_32px_rgba(115,87,255,0.7)] transition-all flex items-center justify-center gap-2" type="submit">
<span>Book Feasibility Consultation</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
<div class="hidden p-space-sm rounded-lg bg-surface-container-high text-secondary font-code text-code text-center" id="form-feedback">
                Inquiry received. A principal AI architect will review your VPC constraints within 4 hours.
              </div>
</form>
</div>
</div>
<!-- Compliance Badges Banner -->
<div class="mt-space-lg pt-space-md flex flex-wrap items-center justify-between gap-space-md text-tertiary font-code text-[12px]">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[16px]">verified</span>
<span>ISO 27001 Certified Enterprise Practice</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[16px]">security</span>
<span>DPDP Act 2023 Statutory Compliance</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[16px]">encrypted</span>
<span>AES-256 At Rest &amp; In-Transit Encrypted</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[16px]">location_on</span>
<span>Zero Cross-Border Data Transfer Guarantee</span>
</div>
</div>
</div>
</div>
</section>
</div>
</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/industries.js') }}"></script>
@endpush
