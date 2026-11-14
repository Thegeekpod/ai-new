@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/services.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- BREADCRUMB & METADATA BAR -->
<section class="w-full pt-4 pb-6">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-wrap items-center justify-between gap-4">
<nav aria-label="Breadcrumb" class="flex items-center gap-2">
<a class="font-label-md text-label-md text-on-surface-variant hover:text-secondary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="text-outline-variant font-label-md text-label-md">/</span>
<span class="font-label-md text-label-md text-primary flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-secondary shadow-[0_0_8px_#45dff0]"></span>
          Services &amp; Capabilities
        </span>
</nav>
<div class="flex items-center gap-3">
<span class="font-code text-code text-on-surface-variant hidden sm:inline-flex items-center gap-1.5 bg-surface-container px-3 py-1 rounded-full">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
          SYS.STATUS: OPERATIONAL [INDIA-WEST REGION]
        </span>
<span class="font-code text-code text-secondary bg-surface-container-high px-3 py-1 rounded-full">
          v4.8 ENTERPRISE SUITE
        </span>
</div>
</div>
</div>
</section>
<!-- HERO SECTION -->
<section class="w-full pb-16 relative">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
<!-- Left Column: Narrative -->
<div class="lg:col-span-7 flex flex-col gap-6">
<div>
<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-secondary">memory</span>
            ENTERPRISE AI SERVICES &amp; ENGINEERING CAPABILITIES
          </span>
</div>
<h1 class="font-display text-display text-on-surface tracking-tight leading-none">
          AI Solutions Built Around <span class="text-primary">Your Business.</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed max-w-2xl">
          We architect, engineer, and deploy high-throughput production AI systems tailored for Indian enterprise scale. From sovereign on-premise LLMs and autonomous multi-agent swarms to sub-millisecond retrieval pipelines, we turn AI research into revenue-generating software.
        </p>
<div class="flex flex-wrap items-center gap-4 pt-2">
<a class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-[0_0_24px_rgba(115,87,255,0.4)] hover:bg-primary hover:text-on-primary transition-all" href="#consultation" data-open-modal="consultation"  >
<span>Schedule Services Consultation</span>
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
</a>
<a class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high hover:text-secondary transition-all" href="#case-studies">
<span>Explore Case Studies</span>
<span class="material-symbols-outlined text-[18px]">arrow_downward</span>
</a>
</div>
<!-- Capability Ticker Strip -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-6">
<div class="bg-surface-container-low p-3.5 rounded-lg flex flex-col gap-1">
<span class="font-headline-md text-headline-md text-secondary font-display">50+</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Enterprise AI Shipped</span>
</div>
<div class="bg-surface-container-low p-3.5 rounded-lg flex flex-col gap-1">
<span class="font-headline-md text-headline-md text-primary font-display">DPDP</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sovereign Compliance</span>
</div>
<div class="bg-surface-container-low p-3.5 rounded-lg flex flex-col gap-1">
<span class="font-headline-md text-headline-md text-secondary font-display">3 Weeks</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Rapid MVP Sprints</span>
</div>
<div class="bg-surface-container-low p-3.5 rounded-lg flex flex-col gap-1">
<span class="font-headline-md text-headline-md text-primary font-display">40-70%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">OpEx Automation</span>
</div>
</div>
</div>
<!-- Right Column: Interactive Architecture Visualizer Console -->
<div class="lg:col-span-5 bg-surface-container-lowest rounded-xl p-5 shadow-2xl relative overflow-hidden">
<div class="flex items-center justify-between pb-4">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-error"></span>
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
<span class="w-3 h-3 rounded-full bg-secondary"></span>
<span class="font-code text-code text-on-surface-variant ml-2">mesh-orchestrator.node.in-west</span>
</div>
<span class="inline-flex items-center gap-1 font-code text-code text-secondary">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-ping"></span>
            LIVE 4.2k req/s
          </span>
</div>
<!-- Telemetry Mesh Diagram Component -->
<div class="space-y-3 font-code text-code">
<div class="bg-surface-container p-3 rounded-lg flex items-center justify-between">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-secondary text-[20px]">hub</span>
<div>
<p class="text-on-surface font-label-md text-label-md">Ingress AI API Gateway</p>
<p class="text-on-surface-variant text-[11px]">Dynamic Model Router &amp; Semantic Cache</p>
</div>
</div>
<span class="text-secondary bg-surface-container-high px-2 py-0.5 rounded text-[11px]">8.2ms</span>
</div>
<div class="grid grid-cols-2 gap-3">
<div class="bg-surface-container p-3 rounded-lg flex flex-col gap-1">
<span class="text-on-surface-variant text-[11px] uppercase tracking-wider">Agent Swarm</span>
<span class="text-primary font-bold text-headline-sm">24 Active</span>
<span class="text-[10px] text-on-surface-variant">CrewAI + LangGraph Cluster</span>
</div>
<div class="bg-surface-container p-3 rounded-lg flex flex-col gap-1">
<span class="text-on-surface-variant text-[11px] uppercase tracking-wider">Vector Store</span>
<span class="text-secondary font-bold text-headline-sm">18.4M Docs</span>
<span class="text-[10px] text-on-surface-variant">Qdrant H100 Hybrid Index</span>
</div>
</div>
<div class="bg-surface-container p-3.5 rounded-lg space-y-2">
<div class="flex justify-between items-center text-[12px]">
<span class="text-on-surface-variant">Token Optimization Pipeline</span>
<span class="text-secondary font-semibold">68.4% Cost Reduction</span>
</div>
<div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden">
<div class="bg-gradient-to-r from-primary-container to-secondary h-2 rounded-full w-[68%]"></div>
</div>
<div class="flex justify-between text-[10px] text-on-surface-variant pt-1">
<span>Raw API: $0.0042/1k</span>
<span>Semantic Hit: $0.0003/1k</span>
</div>
</div>
<div class="bg-surface-container-low p-3 rounded-lg text-[11px] text-on-surface-variant font-code space-y-1">
<p class="text-secondary">&gt; dpdp_compliance_filter.enforce() -&gt; PASSED</p>
<p class="text-primary">&gt; guardrails_eval.hallucination_index: 0.0012</p>
<p class="text-on-surface">&gt; sovereign_payload_status: SECURE_IN_MUMBAI_DC</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- STRATEGIC VALUE PILLARS SECTION -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-12">
<div class="max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">The Engineering Differential</span>
<h2 class="font-display text-headline-lg text-on-surface mt-2">
            Bridging AI Research &amp; Production Software
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
            Most AI projects languish as disconnected prototypes. We construct end-to-end mission-ready systems integrated directly into your existing enterprise ERP, CRM, and cloud stack.
          </p>
</div>
<div class="shrink-0">
<div class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-secondary text-[20px]">verified</span>
            Production Grade Reliability Guaranteed
          </div>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Pillar 1 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between hover:bg-surface-container-high transition-colors shadow-md">
<div class="space-y-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">psychology</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Domain-Trained Architectures</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Generic model APIs lack company nuances. We train and fine-tune specialized models on your enterprise workflows, Indian multilingual dialect nuances, and industry regulations.
            </p>
</div>
<div class="pt-6">
<span class="font-code text-code text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
              High Precision Zero-Hallucination
            </span>
</div>
</div>
<!-- Pillar 2 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between hover:bg-surface-container-high transition-colors shadow-md">
<div class="space-y-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">security</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Data Sovereignty &amp; DPDP</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Engineered for absolute client ownership. Zero data escapes to unauthorized third parties; zero training on public multi-tenant APIs. Meets India DPDP Act and ISO 27001 criteria.
            </p>
</div>
<div class="pt-6">
<span class="font-code text-code text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
              Local VPC &amp; Air-Gapped Deployments
            </span>
</div>
</div>
<!-- Pillar 3 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between hover:bg-surface-container-high transition-colors shadow-md">
<div class="space-y-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">speed</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Cost &amp; Latency Optimized</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              We implement vLLM batching, speculative decoding, model distillation, and vector semantic caching to lower inference bills by up to 70% while keeping p99 response below 250ms.
            </p>
</div>
<div class="pt-6">
<span class="font-code text-code text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
              Multi-Cloud GPU Autoscaling
            </span>
</div>
</div>
</div>
</div>
</section>
<!-- 6 CORE SERVICES GRID -->
<section class="w-full py-24">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto pb-16">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Comprehensive Offerings</span>
<h2 class="font-display text-display text-on-surface mt-2">
        Engineered for Scalable Enterprise Impact
      </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-4">
        Six pillars of specialized AI engineering built to drive tangible business metrics, compress operations, and launch market-defining digital products.
      </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Service 1: AI Strategy & Consulting -->
<div class="bg-surface-container p-7 rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-lg hover:shadow-[0_12px_32px_-8px_rgba(115,87,255,0.2)]">
<div class="space-y-5">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[26px]">insights</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-lowest px-2.5 py-1 rounded">SVC-01</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface">AI Strategy &amp; Consulting</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2.5 leading-relaxed">
              De-risk your AI roadmap. We evaluate feasibility, benchmark infrastructure costs, identify revenue-multiplying use cases, and formulate a sovereign 18-month AI blueprint.
            </p>
</div>
<div class="space-y-2 pt-2">
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider block">Deliverables</span>
<ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>ROI Modeling &amp; Token Unit Economics</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Model Benchmark &amp; Selection Matrix</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Data Readiness &amp; Sovereign DPDP Audit</span>
</li>
</ul>
</div>
</div>
<div class="pt-6 mt-6 bg-surface-container-lowest/50 p-4 rounded-lg space-y-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Cost Matrix</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Govt Compute Subsidy</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Data Governance</span>
</div>
<a class="inline-flex items-center gap-1.5 font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="{{ route('services') }}"  >
<span>Explore Strategy Consulting</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 2: AI Agent Development -->
<div class="bg-surface-container p-7 rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-lg hover:shadow-[0_12px_32px_-8px_rgba(69,223,240,0.2)]">
<div class="space-y-5">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[26px]">smart_toy</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-lowest px-2.5 py-1 rounded">SVC-02</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface">AI Agent Development</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2.5 leading-relaxed">
              Move beyond basic chatbots. We architect deterministic multi-agent swarms equipped with long-term memory, self-reflection loops, and tool-calling execution engines.
            </p>
</div>
<div class="space-y-2 pt-2">
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider block">Deliverables</span>
<ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Multi-Agent Swarm Orchestration</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Deterministic API &amp; Web Scraping Tools</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Self-Correction &amp; Human-in-the-Loop Hooks</span>
</li>
</ul>
</div>
</div>
<div class="pt-6 mt-6 bg-surface-container-lowest/50 p-4 rounded-lg space-y-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">CrewAI</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">LangGraph</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">AutoGen</span>
</div>
<a class="inline-flex items-center gap-1.5 font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="{{ route('services') }}"  >
<span>Explore Agent Development</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 3: AI Automation -->
<div class="bg-surface-container p-7 rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-lg hover:shadow-[0_12px_32px_-8px_rgba(115,87,255,0.2)]">
<div class="space-y-5">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[26px]">precision_manufacturing</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-lowest px-2.5 py-1 rounded">SVC-03</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface">AI Automation &amp; RPA Modernization</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2.5 leading-relaxed">
              Replace brittle legacy RPA scripts with adaptive neural pipelines. Process messy unstructured invoices, contracts, receipts, and customer messages with 99.4% accuracy.
            </p>
</div>
<div class="space-y-2 pt-2">
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider block">Deliverables</span>
<ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Intelligent Document Processing (IDP/OCR)</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>SAP / Tally / Zoho Auto-Reconciliation</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Omnichannel WhatsApp Workflow Bots</span>
</li>
</ul>
</div>
</div>
<div class="pt-6 mt-6 bg-surface-container-lowest/50 p-4 rounded-lg space-y-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Vision OCR</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Temporal</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">n8n Enterprise</span>
</div>
<a class="inline-flex items-center gap-1.5 font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="{{ route('services') }}"  >
<span>Explore AI Automation</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 4: Custom AI Development & RAG -->
<div class="bg-surface-container p-7 rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-lg hover:shadow-[0_12px_32px_-8px_rgba(69,223,240,0.2)]">
<div class="space-y-5">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[26px]">terminal</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-lowest px-2.5 py-1 rounded">SVC-04</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface">Custom AI &amp; Sovereign RAG</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2.5 leading-relaxed">
              Fine-tuned open-weights models (LLaMA 3.3, Mistral, DeepSeek) trained on proprietary enterprise knowledge, paired with hybrid vector-graph indexing for zero-leakage reasoning.
            </p>
</div>
<div class="space-y-2 pt-2">
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider block">Deliverables</span>
<ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>LoRA / QLoRA Parameter Fine-Tuning</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Hybrid RAG (Sparse + Dense + Graph)</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Private Model Hosting (vLLM / TensorRT)</span>
</li>
</ul>
</div>
</div>
<div class="pt-6 mt-6 bg-surface-container-lowest/50 p-4 rounded-lg space-y-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">vLLM</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Qdrant</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">HuggingFace</span>
</div>
<a class="inline-flex items-center gap-1.5 font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="{{ route('services') }}"  >
<span>Explore Custom AI &amp; RAG</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 5: AI SaaS & Product Engineering -->
<div class="bg-surface-container p-7 rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-lg hover:shadow-[0_12px_32px_-8px_rgba(115,87,255,0.2)]">
<div class="space-y-5">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[26px]">rocket_launch</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-lowest px-2.5 py-1 rounded">SVC-05</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface">AI SaaS &amp; Product Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2.5 leading-relaxed">
              We help founders and product leaders build AI-native SaaS products. Multi-tenant architecture, usage-based billing, intelligent rate limiters, token tracking, and viral UX.
            </p>
</div>
<div class="space-y-2 pt-2">
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider block">Deliverables</span>
<ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Turnkey 3-Week Production MVP</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Token Usage Metering &amp; Razorpay / Stripe Billing</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Multi-Tenant Data Isolation Partitioning</span>
</li>
</ul>
</div>
</div>
<div class="pt-6 mt-6 bg-surface-container-lowest/50 p-4 rounded-lg space-y-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Next.js 15</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">FastAPI</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">PostgreSQL</span>
</div>
<a class="inline-flex items-center gap-1.5 font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="{{ route('services') }}"  >
<span>Explore SaaS Development</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 6: AI Integration & Data Intelligence -->
<div class="bg-surface-container p-7 rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-lg hover:shadow-[0_12px_32px_-8px_rgba(69,223,240,0.2)]">
<div class="space-y-5">
<div class="flex items-center justify-between">
<div class="w-12 h-12 rounded-lg bg-surface-container-highest flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[26px]">database</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-lowest px-2.5 py-1 rounded">SVC-06</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface">Data Intelligence &amp; Integration</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2.5 leading-relaxed">
              Unshackle legacy databases. We build real-time vector extractors, ETL pipelines, and executive Natural Language query interfaces over complex SQL, Snowflake, and BigQuery data lakes.
            </p>
</div>
<div class="space-y-2 pt-2">
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider block">Deliverables</span>
<ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Natural Language-to-SQL Query Engines</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Real-Time Change Data Capture (CDC) Embeddings</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
<span>Executive AI Dashboard &amp; Analytics</span>
</li>
</ul>
</div>
</div>
<div class="pt-6 mt-6 bg-surface-container-lowest/50 p-4 rounded-lg space-y-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Snowflake</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Kafka</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">DuckDB</span>
</div>
<a class="inline-flex items-center gap-1.5 font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="{{ route('services') }}"  >
<span>Explore Data Intelligence</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- BUSINESS PROBLEMS WE SOLVE -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="max-w-3xl pb-14">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Targeted Outcomes</span>
<h2 class="font-display text-headline-lg text-on-surface mt-2">
          Critical Enterprise Bottlenecks We Eliminate
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          We identify the operational choke points holding back high-growth Indian companies and replace them with automated, high-velocity neural software.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Problem 1 -->
<div class="bg-surface-container p-6 rounded-xl space-y-4">
<div class="flex items-center gap-3">
<span class="w-8 h-8 rounded-full bg-error/20 text-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">warning</span>
</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Escalating Back-Office Human Overhead</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Hiring operations squads to manually verify KYC documents, cross-check GST tax invoices, or manually copy-paste CRM data drains margins and slows response cycles down to days.
          </p>
<div class="p-3.5 bg-surface-container-low rounded-lg">
<span class="font-label-md text-label-md text-secondary uppercase block mb-1">Our Engineering Fix</span>
<p class="font-body-sm text-body-sm text-on-surface">
              Autonomous OCR and agentic routing pipelines that process 50,000+ complex docs daily with 99.4% straight-through processing and automated error escalations.
            </p>
</div>
</div>
<!-- Problem 2 -->
<div class="bg-surface-container p-6 rounded-xl space-y-4">
<div class="flex items-center gap-3">
<span class="w-8 h-8 rounded-full bg-error/20 text-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">trending_down</span>
</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">AI Talent Scarcity &amp; Slower Ship Cycles</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Hiring competent AI/ML researchers takes 6+ months and millions in payroll. Internal teams get stuck on basic wrapper apps that hallucinate and crumble under production load.
          </p>
<div class="p-3.5 bg-surface-container-low rounded-lg">
<span class="font-label-md text-label-md text-secondary uppercase block mb-1">Our Engineering Fix</span>
<p class="font-body-sm text-body-sm text-on-surface">
              Deploy our dedicated AI Strike Teams within 5 days. We provide senior model architects, ML engineers, and full-stack builders who ship validated MVPs in 3 weeks.
            </p>
</div>
</div>
<!-- Problem 3 -->
<div class="bg-surface-container p-6 rounded-xl space-y-4">
<div class="flex items-center gap-3">
<span class="w-8 h-8 rounded-full bg-error/20 text-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">payments</span>
</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Spiraling Token Bills &amp; Model Latency</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Relying solely on external commercial APIs causes unpredictably explosive monthly invoices and erratic response times during peak Indian ecommerce traffic spikes.
          </p>
<div class="p-3.5 bg-surface-container-low rounded-lg">
<span class="font-label-md text-label-md text-secondary uppercase block mb-1">Our Engineering Fix</span>
<p class="font-body-sm text-body-sm text-on-surface">
              Hybrid caching with Redis semantic layers, dynamic fallback to distilled local models, and quantized local execution, slashing inference spend by 40% to 70%.
            </p>
</div>
</div>
<!-- Problem 4 -->
<div class="bg-surface-container p-6 rounded-xl space-y-4">
<div class="flex items-center gap-3">
<span class="w-8 h-8 rounded-full bg-error/20 text-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">gavel</span>
</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">DPDP Compliance &amp; Data Leakage Worries</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Enterprise legal teams block generative AI adoption due to strict penalties under the Digital Personal Data Protection (DPDP) Act and cloud privacy breaches.
          </p>
<div class="p-3.5 bg-surface-container-low rounded-lg">
<span class="font-label-md text-label-md text-secondary uppercase block mb-1">Our Engineering Fix</span>
<p class="font-body-sm text-body-sm text-on-surface">
              Zero-leakage architecture deployed strictly in local AWS/Azure/GCP India datacenters or client on-premises clusters. PII redaction built into ingestion nodes.
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- 6-STEP AI DEVELOPMENT LIFECYCLE -->
<section class="w-full py-24">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-2xl mx-auto pb-16">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Methodology</span>
<h2 class="font-display text-display text-on-surface mt-2">
        The 6-Step Engineering Lifecycle
      </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
        A battle-tested production delivery loop optimized for extreme velocity, safety, and verifiable mathematical accuracy.
      </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 relative">
<!-- Step 01 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between relative group hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="font-display text-display text-primary/40 font-bold">01</span>
<span class="font-code text-code text-secondary">WEEK 1</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Discovery &amp; Audit</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Technical feasibility analysis, ingestion data health check, DPDP compliance review, and ROI simulation.
          </p>
</div>
<div class="pt-4">
<span class="font-code text-[11px] text-secondary">Output: System Architecture Blueprint</span>
</div>
</div>
<!-- Step 02 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between relative group hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="font-display text-display text-secondary/40 font-bold">02</span>
<span class="font-code text-code text-secondary">WEEK 2</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Architecture &amp; PoC</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Model benchmarking, synthetic dataset creation, prompt evaluation framework, and baseline accuracy tests.
          </p>
</div>
<div class="pt-4">
<span class="font-code text-[11px] text-secondary">Output: Validated Functional Sandbox</span>
</div>
</div>
<!-- Step 03 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between relative group hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="font-display text-display text-primary/40 font-bold">03</span>
<span class="font-code text-code text-secondary">WEEK 3-4</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Prototype &amp; Validation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Building the end-to-end prototype with stakeholder feedback loops, UX telemetry, and latency tuning.
          </p>
</div>
<div class="pt-4">
<span class="font-code text-[11px] text-secondary">Output: Interactive Beta Deployment</span>
</div>
</div>
<!-- Step 04 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between relative group hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="font-display text-display text-secondary/40 font-bold">04</span>
<span class="font-code text-code text-secondary">WEEK 5-6</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Production Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Multi-agent tool orchestration, semantic cache implementation, load testing up to 10k concurrent sessions.
          </p>
</div>
<div class="pt-4">
<span class="font-code text-[11px] text-secondary">Output: Hardened Enterprise Cluster</span>
</div>
</div>
<!-- Step 05 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between relative group hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="font-display text-display text-primary/40 font-bold">05</span>
<span class="font-code text-code text-secondary">WEEK 7</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Deployment &amp; Integration</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Zero-downtime integration with internal core ERP/CRM pipelines, SSO authentication, and role permissions.
          </p>
</div>
<div class="pt-4">
<span class="font-code text-[11px] text-secondary">Output: Live Production Cutover</span>
</div>
</div>
<!-- Step 06 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col justify-between relative group hover:bg-surface-container-high transition-colors">
<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="font-display text-display text-secondary/40 font-bold">06</span>
<span class="font-code text-code text-secondary">ONGOING</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Observability &amp; Drift Control</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            24/7 telemetry on model drift, automated re-ranking tuning, and continuous fine-tuning on domain edge cases.
          </p>
</div>
<div class="pt-4">
<span class="font-code text-[11px] text-secondary">Output: Continuous SLA Monitoring</span>
</div>
</div>
</div>
</div>
</section>
<!-- FEATURED CLIENT CASE STUDIES -->
<section class="w-full bg-surface-container-lowest py-20" id="case-studies">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-14">
<div>
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Proven Deployments</span>
<h2 class="font-display text-headline-lg text-on-surface mt-2">
            Real Client Implementations &amp; Verified ROI
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl">
            See how forward-thinking Indian enterprises rely on our engineers to build scalable competitive moats.
          </p>
</div>
<a class="inline-flex items-center gap-2 font-label-lg text-label-lg text-secondary hover:text-primary transition-colors" href="{{ route('case-studies') }}"  >
<span>View All 50+ Case Studies</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<!-- Case Study 1 -->
<div class="bg-surface-container rounded-xl overflow-hidden flex flex-col justify-between">
<div class="h-48 relative overflow-hidden bg-cover bg-center" data-alt="A clean top-down dark tech photograph of a modern logistics dispatch room in India with high-contrast digital displays showing autonomous fleet routing, glowing cybernetic lines, deep dark blues and subtle violet highlights." style="background-image: url('{{ asset('images/assets/bg_8c68e2b9d6.png') }}')">
<div class="absolute inset-0 bg-gradient-to-t from-surface-container via-surface-container/60 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="px-2.5 py-1 rounded bg-surface-container-high/90 backdrop-blur-md text-[11px] font-label-md text-secondary">
                Quick Commerce &amp; Logistics
              </span>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-4">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
                Autonomous Hyperlocal Dispatch Engine
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                Engineered a dynamic batch routing agent for a tier-1 Indian quick commerce brand handling 180,000+ orders during peak flash sales across Bengaluru and Mumbai.
              </p>
</div>
<div class="bg-surface-container-low p-3.5 rounded-lg space-y-2">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface-variant">Delivery Latency</span>
<span class="text-secondary">-31% Average Time</span>
</div>
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface-variant">Fuel / Route OpEx</span>
<span class="text-secondary">₹42L Saved Monthly</span>
</div>
</div>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">OR-Tools</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Ray Cluster</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Redis</span>
</div>
</div>
</div>
<!-- Case Study 2 -->
<div class="bg-surface-container rounded-xl overflow-hidden flex flex-col justify-between">
<div class="h-48 relative overflow-hidden bg-cover bg-center" data-alt="A modern fintech software office at night with subtle cyan and purple monitors displaying mathematical risk analysis charts, Indian financial document scans, clean minimal aesthetic, dark low-key lighting." style="background-image: url('{{ asset('images/assets/bg_72e3c27705.png') }}')">
<div class="absolute inset-0 bg-gradient-to-t from-surface-container via-surface-container/60 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="px-2.5 py-1 rounded bg-surface-container-high/90 backdrop-blur-md text-[11px] font-label-md text-primary">
                Fintech &amp; NBFC
              </span>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-4">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
                Real-Time Underwriting &amp; Document Extraction
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                Replaced manual verification desks with an air-gapped sovereign vision-LLM processing bank statements, GST reconciliations, and PAN/Aadhaar cards in seconds.
              </p>
</div>
<div class="bg-surface-container-low p-3.5 rounded-lg space-y-2">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface-variant">Decision Turnaround</span>
<span class="text-primary">48 Hours to 4 Minutes</span>
</div>
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface-variant">Underwriting Error</span>
<span class="text-primary">Drop of 94.6%</span>
</div>
</div>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Llama-3.3 Vision</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">PyTorch</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">AWS India</span>
</div>
</div>
</div>
<!-- Case Study 3 -->
<div class="bg-surface-container rounded-xl overflow-hidden flex flex-col justify-between">
<div class="h-48 relative overflow-hidden bg-cover bg-center" data-alt="A smartphone mockup resting on a brushed steel surface showing an enterprise conversational AI agent interacting in regional Indian languages with glowing telemetry lines in neon cyan and soft violet." style="background-image: url('{{ asset('images/assets/bg_b0cc091fe6.png') }}')">
<div class="absolute inset-0 bg-gradient-to-t from-surface-container via-surface-container/60 to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="px-2.5 py-1 rounded bg-surface-container-high/90 backdrop-blur-md text-[11px] font-label-md text-secondary">
                D2C &amp; Retail
              </span>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-4">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
                Multilingual Conversational Commerce Agent
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                Deployed autonomous sales and support agents over WhatsApp and mobile web, natively speaking Hindi, Hinglish, Tamil, Telugu, and English with zero prompt drift.
              </p>
</div>
<div class="bg-surface-container-low p-3.5 rounded-lg space-y-2">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface-variant">Support Deflection</span>
<span class="text-secondary">82% Handled by AI</span>
</div>
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="text-on-surface-variant">Cart Abandonment Recovery</span>
<span class="text-secondary">+28.4% Uplift</span>
</div>
</div>
<div class="pt-2 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Whisper-v3</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">FastAPI</span>
<span class="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-code text-on-surface-variant">Meta WhatsApp Cloud</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- TECHNOLOGY ECOSYSTEM & FRAMEWORKS -->
<section class="w-full py-24">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto pb-14">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Deep Tech Stack</span>
<h2 class="font-display text-display text-on-surface mt-2">
        Engineered on Production-Grade Frameworks
      </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
        We maintain no platform allegiance. We engineer using the precise foundation models, specialized vector stores, and GPU compute suited for your strict latency and sovereign data mandates.
      </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Category 1 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col gap-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[22px]">model_training</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Foundation Models</h4>
</div>
<div class="space-y-2 font-code text-body-sm text-on-surface-variant">
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>Claude 3.5 Sonnet</span>
<span class="text-secondary text-[11px]">Reasoning</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>LLaMA 3.3 70B</span>
<span class="text-primary text-[11px]">Self-Hosted</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>DeepSeek-V3 / R1</span>
<span class="text-secondary text-[11px]">Code &amp; Logic</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>OpenAI GPT-4o</span>
<span class="text-on-surface-variant text-[11px]">Multi-Modal</span>
</div>
</div>
</div>
<!-- Category 2 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col gap-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">account_tree</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Agent Frameworks</h4>
</div>
<div class="space-y-2 font-code text-body-sm text-on-surface-variant">
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>LangGraph Enterprise</span>
<span class="text-secondary text-[11px]">State Graphs</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>CrewAI Multi-Swarm</span>
<span class="text-primary text-[11px]">Autonomous</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>LlamaIndex RAG</span>
<span class="text-secondary text-[11px]">Indexing</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>Semantic Kernel</span>
<span class="text-on-surface-variant text-[11px]">Enterprise</span>
</div>
</div>
</div>
<!-- Category 3 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col gap-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[22px]">storage</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Vector &amp; Memory</h4>
</div>
<div class="space-y-2 font-code text-body-sm text-on-surface-variant">
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>Qdrant (Rust Native)</span>
<span class="text-secondary text-[11px]">High QPS</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>pgvector / Supabase</span>
<span class="text-primary text-[11px]">Relational</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>Pinecone Serverless</span>
<span class="text-secondary text-[11px]">Cloud Scale</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>Redis Semantic Cache</span>
<span class="text-on-surface-variant text-[11px]">Sub-5ms</span>
</div>
</div>
</div>
<!-- Category 4 -->
<div class="bg-surface-container p-6 rounded-xl flex flex-col gap-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">developer_board</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Cloud &amp; Compute</h4>
</div>
<div class="space-y-2 font-code text-body-sm text-on-surface-variant">
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>AWS Bedrock India</span>
<span class="text-secondary text-[11px]">Govt Ready</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>vLLM + Triton Server</span>
<span class="text-primary text-[11px]">Inference</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>RunPod &amp; Lambda Labs</span>
<span class="text-secondary text-[11px]">NVIDIA H100</span>
</div>
<div class="p-2.5 rounded bg-surface-container-low flex justify-between items-center">
<span>Azure OpenAI Hub</span>
<span class="text-on-surface-variant text-[11px]">Dedicated</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- WHY CHOOSE US / THE AGENCY ADVANTAGE -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
<div class="lg:col-span-5 space-y-6">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">The Agency Advantage</span>
<h2 class="font-display text-headline-lg text-on-surface">
            Zero Vendor Lock-In. You Own 100% of the Code.
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            We operate as an extension of your internal engineering leadership. Every line of Python, custom adapter weight, fine-tuned LoRA checkpoint, and cloud deployment terraform script is deposited directly into your company’s private GitHub or GitLab repository.
          </p>
<div class="pt-2">
<a class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-surface-container-high text-on-surface hover:text-secondary hover:bg-surface-container transition-all font-label-lg text-label-lg" href="#consultation" data-open-modal="consultation"  >
<span>Review Sample Master Service Agreement</span>
<span class="material-symbols-outlined text-[18px]">description</span>
</a>
</div>
</div>
<div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="bg-surface-container p-5 rounded-lg space-y-2">
<span class="material-symbols-outlined text-secondary text-[24px]">terminal</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Complete IP Ownership</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              No black-box subscriptions. You own models, training data, and pipeline scripts without paying recurring per-seat agency licenses.
            </p>
</div>
<div class="bg-surface-container p-5 rounded-lg space-y-2">
<span class="material-symbols-outlined text-primary text-[24px]">verified_user</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">DPDP &amp; ISO 27001 Strictest SLAs</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Comprehensive NDAs signed before data exchange. All systems conform strictly to India's DPDP and international InfoSec requirements.
            </p>
</div>
<div class="bg-surface-container p-5 rounded-lg space-y-2">
<span class="material-symbols-outlined text-primary text-[24px]">groups</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Fractional AI Leadership</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Access Principal AI Architects and seasoned MLOps leads without the $250k+ annual executive headcount commitment.
            </p>
</div>
<div class="bg-surface-container p-5 rounded-lg space-y-2">
<span class="material-symbols-outlined text-secondary text-[24px]">support_agent</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Active Production SLAs</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Dedicated 24/7 incident response, model re-training triggers, prompt defense updates, and 99.9% availability guarantees.
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- FAQ SECTION ACCORDION -->
<section class="w-full py-24">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="max-w-3xl mx-auto text-left lg:text-center pb-14">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Answers &amp; Clarifications</span>
<h2 class="font-display text-display text-on-surface mt-2">
        Frequently Asked Questions
      </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
        Everything you need to know about our engineering engagements, deployment timelines, and pricing model in India.
      </p>
</div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin space-y-4">
<!-- FAQ Item 1 -->
<details class="bg-surface-container rounded-xl p-6 group transition-colors open:bg-surface-container-high" open="">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between cursor-pointer list-none">
<span>What is the typical timeline to launch an AI prototype versus a production system?</span>
<span class="material-symbols-outlined text-secondary group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed border-t border-outline-variant/20 pt-4">
          Our rapid MVP cycle takes exactly <strong class="text-on-surface">3 weeks</strong> from initial scoping to functional beta deployment with real data pipelines. Full-scale production enterprise rollouts—complete with multi-agent orchestration, high-concurrency load testing, DPDP compliance documentation, and legacy ERP integration—typically take between <strong class="text-on-surface">6 to 10 weeks</strong>.
        </div>
</details>
<!-- FAQ Item 2 -->
<details class="bg-surface-container rounded-xl p-6 group transition-colors open:bg-surface-container-high">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between cursor-pointer list-none">
<span>How do you handle customer data privacy and the India DPDP Act?</span>
<span class="material-symbols-outlined text-secondary group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed border-t border-outline-variant/20 pt-4">
          Data sovereignty is the foundation of our engineering practice. We deploy open-weights models (such as LLaMA 3.3 or DeepSeek) strictly inside your private cloud VPC (AWS Mumbai, Azure Central India) or air-gapped on-premise servers. Your enterprise data never touches public training datasets or unapproved multi-tenant external endpoints.
        </div>
</details>
<!-- FAQ Item 3 -->
<details class="bg-surface-container rounded-xl p-6 group transition-colors open:bg-surface-container-high">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between cursor-pointer list-none">
<span>What engagement models do you offer for Indian startups and enterprises?</span>
<span class="material-symbols-outlined text-secondary group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed border-t border-outline-variant/20 pt-4">
          We operate across two primary models:
          <br/><br/>
<strong>1. Fixed-Scope Sprint (MVP Delivery):</strong> Best for startups or innovation labs wanting to launch a concrete AI product or internal automation within 3-4 weeks for a fixed investment.
          <br/>
<strong>2. Dedicated AI Strike Team:</strong> Cross-functional squad (AI Architect, Backend MLOps, Full-stack UI/UX) working as an embedded fractional team on a monthly retainer for continuous scaling and R&amp;D.
        </div>
</details>
<!-- FAQ Item 4 -->
<details class="bg-surface-container rounded-xl p-6 group transition-colors open:bg-surface-container-high">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between cursor-pointer list-none">
<span>Can your team integrate AI into our existing legacy ERP, CRM, or database systems?</span>
<span class="material-symbols-outlined text-secondary group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed border-t border-outline-variant/20 pt-4">
          Yes. Over 60% of our enterprise projects involve legacy modernization. We build middleware connectors, webhook ingestors, and event brokers that connect modern AI models to legacy systems like SAP, Oracle, Tally, Zoho, Salesforce, and custom SQL databases without disrupting active production operations.
        </div>
</details>
<!-- FAQ Item 5 -->
<details class="bg-surface-container rounded-xl p-6 group transition-colors open:bg-surface-container-high">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between cursor-pointer list-none">
<span>Who owns the intellectual property and trained weights after project delivery?</span>
<span class="material-symbols-outlined text-secondary group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed border-t border-outline-variant/20 pt-4">
          You own 100% of all intellectual property, source code, data pipelines, model adapters, and documentation. AI Consultant Agency does not retain proprietary claims or royalties on any deliverables built during the engagement.
        </div>
</details>
<!-- FAQ Item 6 -->
<details class="bg-surface-container rounded-xl p-6 group transition-colors open:bg-surface-container-high">
<summary class="font-headline-sm text-headline-sm text-on-surface flex items-center justify-between cursor-pointer list-none">
<span>What ongoing maintenance and model drift observability do you provide?</span>
<span class="material-symbols-outlined text-secondary group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed border-t border-outline-variant/20 pt-4">
          All client rollouts come with our standard 30-day post-launch warranty. Following release, we offer Managed AI Infrastructure Retainers that handle continuous evaluations, latency tuning, vector index rebalancing, prompt shield updates, and scheduled model retraining.
        </div>
</details>
</div>
</div>
</section>
<!-- INTERACTIVE HIGH-CONVERTING CONSULTATION SECTION -->
<section class="w-full bg-surface-container-lowest py-20">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
<!-- Left: Pitch & Hub Contacts -->
<div class="lg:col-span-5 space-y-6">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Immediate Onboarding</span>
<h2 class="font-display text-display text-on-surface">
            Ready to Build Your AI Advantage?
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Schedule an intensive 30-minute discovery call with our Chief AI Architect. We'll audit your system architecture, evaluate immediate ROI opportunities, and deliver an actionable technical execution plan.
          </p>
<div class="space-y-4 pt-4">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">location_city</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface">Bengaluru AI Hub</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">100ft Road, Indiranagar, Bengaluru, KA</p>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">apartment</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface">Mumbai &amp; NCR Hubs</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">BKC Cyber City &amp; Cyber Hub Gurugram</p>
</div>
</div>
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">mail</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface">Direct Advisory Desk</p>
<p class="font-body-sm text-body-sm text-secondary">enterprise@ai-consultant.agency</p>
</div>
</div>
</div>
</div>
<!-- Right: Interactive Consultation Form -->
<div class="lg:col-span-7 bg-surface-container p-8 sm:p-10 rounded-2xl shadow-2xl relative">
<div class="space-y-1 pb-6">
<h3 class="font-headline-md text-headline-md text-on-surface">Schedule an AI Discovery Session</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Direct feedback from our engineering team within 4 business hours.</p>
</div>
<form class="space-y-4" onsubmit="event.preventDefault(); alert('Consultation inquiry received. Our AI Lead will reach out shortly.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-1.5">Full Name *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-sm text-body-sm transition-all" placeholder="e.g. Vikram Sharma" required="" type="text"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-1.5">Corporate Email *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-sm text-body-sm transition-all" placeholder="name@company.com" required="" type="email"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-1.5">Phone Number *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-sm text-body-sm transition-all" placeholder="+91 98765 43210" required="" type="tel"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-1.5">Company / Organization *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-sm text-body-sm transition-all" placeholder="e.g. Acme Tech India" required="" type="text"/>
</div>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-1.5">Service You Are Interested In</label>
<select class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface focus:outline-none focus:ring-2 focus:ring-primary-container font-body-sm text-body-sm transition-all">
<option value="agents">AI Agent Development &amp; Swarms</option>
<option value="strategy">AI Feasibility Audit &amp; Enterprise Strategy</option>
<option value="automation">Workflow Automation &amp; Legacy RPA Replacement</option>
<option value="custom-rag">Custom LLMs &amp; Sovereign RAG Pipelines</option>
<option value="saas">AI SaaS / 3-Week Rapid MVP Build</option>
<option value="data">Data Modernization &amp; Real-Time Intelligence</option>
</select>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-1.5">Project Scope / Technical Requirements</label>
<textarea class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:ring-2 focus:ring-primary-container font-body-sm text-body-sm transition-all" placeholder="Tell us briefly about your existing tech stack, volume, and objectives..." rows="3"></textarea>
</div>
<div class="pt-2">
<button class="w-full py-3.5 px-6 rounded-lg bg-primary-container text-on-primary-container hover:bg-primary hover:text-on-primary font-label-lg text-label-lg shadow-[0_0_24px_rgba(115,87,255,0.4)] transition-all flex items-center justify-center gap-2" type="submit">
<span>Confirm Discovery Session</span>
<span class="material-symbols-outlined text-[18px]">bolt</span>
</button>
</div>
<div class="flex items-center justify-center gap-4 pt-2 text-[11px] text-on-surface-variant font-code">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-secondary">lock</span> Strict NDA Signed
              </span>
<span>•</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-secondary">verified</span> Zero Spam Guarantee
              </span>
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
    <script src="{{ asset('js/pages/services.js') }}"></script>
@endpush
