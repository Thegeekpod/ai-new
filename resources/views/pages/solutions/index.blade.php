@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/solutions.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- 1. Breadcrumb & Operational SLA Bar -->
<section class="w-full bg-surface-container-lowest py-space-sm border-b-0">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}">Home</a>
<span class="text-outline">/</span>
<span class="text-on-surface">Solutions</span>
<span class="text-outline">/</span>
<span class="text-secondary font-code">Enterprise Archetypes Directory</span>
</div>
<div class="flex flex-wrap items-center gap-space-xs font-label-md text-label-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface">
<span class="w-2 h-2 rounded-full bg-secondary shadow-[0_0_8px_rgba(69,223,240,0.8)]"></span>
<span>9 Production Archetypes</span>
</div>
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface">
<span class="material-symbols-outlined text-primary text-[14px]">shield</span>
<span>DPDP Act 2023 Conformance</span>
</div>
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface">
<span class="material-symbols-outlined text-secondary text-[14px]">share_location</span>
<span>Pan-India Implementation Hubs</span>
</div>
</div>
</div>
</section>
<!-- 2. Hero Section with Cyber Grid Accent & Dual CTAs -->
<section class="relative w-full py-space-xl overflow-hidden bg-gradient-to-b from-surface-container-low via-surface to-background">
<!-- Ambient Radial Glow backdrop -->
<div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[720px] h-[360px] bg-primary/10 rounded-full blur-[140px] pointer-events-none"></div>
<div class="absolute top-1/4 right-[-10%] w-[420px] h-[420px] bg-secondary/10 rounded-full blur-[120px] pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin relative flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-sm max-w-4xl">
<div class="inline-flex items-center gap-space-xs self-start px-space-sm py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md uppercase tracking-widest">
<span class="material-symbols-outlined text-[16px]">terminal</span>
<span>Sovereign Enterprise Architectures</span>
</div>
<h1 class="font-display text-display text-on-surface tracking-tight">
          Intelligent AI Solutions for <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary via-primary to-primary-fixed">Real Business Challenges.</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">
          Move beyond generic experimentation and brittle wrapper demos. We engineer sovereign, domain-tuned, deterministic AI architectures that orchestrate cross-department workflows, eliminate friction, and enforce strict Indian DPDP Act compliance inside your VPC.
        </p>
</div>
<!-- Action Cluster -->
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_24px_rgba(115,87,255,0.45)] inline-flex items-center gap-space-xs" href="#solutions-grid">
<span>Explore Solution Blueprints</span>
<span class="material-symbols-outlined text-[18px]">arrow_downward</span>
</a>
<a class="px-space-lg py-space-sm rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:bg-surface-bright transition-all inline-flex items-center gap-space-xs shadow-sm" href="#consultation" data-open-modal="consultation">
<span>Schedule Technical Consultation</span>
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
</a>
<div class="flex items-center gap-space-sm pl-space-xs text-on-surface-variant font-code text-code">
<span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
<span>Average Proof-of-Architecture: 14 Days</span>
</div>
</div>
<!-- 4-Pillar Enterprise Assurance Strip -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter pt-space-md">
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">lock_open</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">Zero Vendor Lock-in</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Open-weight execution with vLLM, Ollama, and Triton inference servers, portable across private clusters.</p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">cloud_off</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">Air-Gapped Deployment</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Runs within your dedicated AWS Mumbai (ap-south-1) or Azure Central India VPC with zero public perimeter leaks.</p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[20px]">verified</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">Deterministic SLAs</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">LangGraph cyclic state machines featuring hard fallback routes, circuit breakers, and human-in-the-loop review nodes.</p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">code_blocks</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">Full Source &amp; Weights</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">100% intellectual property transfer. You own all fine-tuned adapters, LoRA weights, evaluation harnesses, and pipeline code.</p>
</div>
</div>
</div>
</section>
<!-- 3. Strategic Framing: Bharat AI Foundry Methodology -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs text-secondary font-label-md text-label-md tracking-wider uppercase">
<span class="material-symbols-outlined text-[16px]">account_tree</span>
<span>Architectural Philosophy</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
          Why Standard Enterprise AI Initiatives Fail — And How We Decouple Domain Logic.
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Most corporate AI pilots stall because foundation models are treated as autonomous decision-makers rather than probabilistic token engines. Bharat AI Foundry enforces a separation of concerns: we wrap stochastic LLMs inside rigid, deterministic orchestrators, schema validators, and air-gapped vector pipelines.
        </p>
<div class="flex flex-col gap-space-sm pt-space-xs">
<div class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container">
<span class="material-symbols-outlined text-secondary text-[22px] mt-0.5">check_circle</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Strict Unit Economics &amp; Token Budgeting</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Semantic cache layers (Redis) reduce repetitive query compute by up to 64%, keeping inference operational costs flat even as user volume spikes.</span>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm rounded-lg bg-surface-container">
<span class="material-symbols-outlined text-primary text-[22px] mt-0.5">security</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Zero Data Bleed Across Tenancies</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Row-level security combined with metadata-partitioned Qdrant / Weaviate vector collections ensures that cross-department data is never exposed.</span>
</div>
</div>
</div>
</div>
<!-- Architectural Schematic Card -->
<div class="lg:col-span-6 p-space-lg rounded-2xl bg-surface-container-low shadow-xl flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface">Sovereign Agent Stack</span>
<span class="font-code text-code text-secondary">ACTIVE PROTOCOL v4.8</span>
</div>
<div class="flex flex-col gap-space-sm font-code text-code">
<div class="p-space-sm rounded-lg bg-surface-container flex items-center justify-between text-on-surface">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">input</span>
<span>1. Ingress &amp; DPDP Redaction Filter</span>
</div>
<span class="text-secondary font-semibold">&lt; 14ms</span>
</div>
<div class="w-0.5 h-4 bg-outline-variant ml-6"></div>
<div class="p-space-sm rounded-lg bg-surface-container flex items-center justify-between text-on-surface">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px]">schema</span>
<span>2. Semantic Router &amp; Schema Validator</span>
</div>
<span class="text-primary font-semibold">Deterministic</span>
</div>
<div class="w-0.5 h-4 bg-outline-variant ml-6"></div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex items-center justify-between text-on-surface shadow-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">hub</span>
<span>3. LangGraph Cyclic Multi-Agent Core</span>
</div>
<span class="px-space-xs py-0.5 rounded bg-surface-container text-xs text-secondary">Checkpoint DB</span>
</div>
<div class="w-0.5 h-4 bg-outline-variant ml-6"></div>
<div class="p-space-sm rounded-lg bg-surface-container flex items-center justify-between text-on-surface">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">output</span>
<span>4. Enterprise System Action (SAP / CRM / SQL)</span>
</div>
<span class="text-secondary font-semibold">100% Audited</span>
</div>
</div>
<div class="pt-space-xs flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span>Target Accuracy SLA: 99.4%</span>
<span class="text-secondary font-code">P99 Latency: 420ms</span>
</div>
</div>
</div>
</section>
<!-- 4. 9 Comprehensive AI Solution Category Cards (Interactive Grid) -->
<section class="w-full py-space-xl bg-background" id="solutions-grid">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="text-secondary font-label-md text-label-md uppercase tracking-wider">Solution Directory</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">9 Enterprise AI Archetypes</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Each category represents a production-hardened blueprint developed for tier-1 enterprises, fintechs, healthcare providers, and high-growth Indian startups.
          </p>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-high p-1 rounded-lg">
<button class="px-space-sm py-1 rounded bg-primary-container text-on-primary-container font-label-md text-label-md">All (9)</button>
<button class="px-space-sm py-1 rounded text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors">Core Operations</button>
<button class="px-space-sm py-1 rounded text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-colors">Customer Facing</button>
</div>
</div>
<!-- Grid of 9 Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<!-- Card 1: AI Customer Support -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">Multilingual Support</span>
<span class="material-symbols-outlined text-secondary text-[24px]">support_agent</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">AI Customer Support</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              24/7 autonomous support agents with vernacular Indian language capability (Hindi, Tamil, Telugu, Marathi, English). Includes dynamic sentiment guardrails and deterministic escalation gates.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">LangGraph Swarms</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Indic LLMs</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Vector DB</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 2: AI Sales & Lead Gen -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">Pipeline Velocity</span>
<span class="material-symbols-outlined text-primary text-[24px]">trending_up</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Sales &amp; Lead Generation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Conversational inbound qualification, automated enterprise RFP triage, contextual company research agents, dynamic email sequence synthesis, and bi-directional CRM syncing.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">CrewAI Swarms</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Apollo API</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Salesforce Sync</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary group-hover:text-secondary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 3: AI Marketing Automation -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">Creative Engines</span>
<span class="material-symbols-outlined text-secondary text-[24px]">auto_fix_high</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">Marketing Automation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Multi-modal content generation engines adhering strictly to brand stylebooks. Dynamic copy localization across regional dialects, automated SEO audits, and multi-variant campaign pipelines.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">Diffusion Loops</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Editorial Agents</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Next.js Edge</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 4: AI Business Process Automation (BPA) -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">Enterprise Workflows</span>
<span class="material-symbols-outlined text-primary text-[24px]">sync_alt</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Business Process Automation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Cross-functional autonomous agents bridging ERPs (SAP/Oracle), legacy SQL databases, mainframes, and modern SaaS tools via deterministic robotic cognitive loops with rollback safeguards.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">n8n Self-Hosted</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Temporal.io</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">FastAPI Engine</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary group-hover:text-secondary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 5: Intelligent Document Processing (IDP) -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">Multi-Modal OCR</span>
<span class="material-symbols-outlined text-secondary text-[24px]">document_scanner</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">Document Intelligence (IDP)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Sovereign parsing of Indian GST e-invoices, complex bank statements, bilingual legal agreements, and clinical trial records with zero external data leaks and automated field-level confidence tagging.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">LayoutLMv3</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Surya OCR</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">LLaMA 3.3 Airgapped</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 6: AI Predictive Insights & Analytics -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">Natural Language SQL</span>
<span class="material-symbols-outlined text-primary text-[24px]">query_stats</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Data Analytics &amp; Predictive AI</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Conversational Text-to-SQL agents enabling C-suite leaders to query enterprise data lakes in plain English or Hindi. Integrated supply chain inventory forecasting and real-time fraud alerts.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">DuckDB</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">vLLM SQL Coders</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">ClickHouse OLAP</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary group-hover:text-secondary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 7: AI Knowledge Management -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">Enterprise RAG</span>
<span class="material-symbols-outlined text-secondary text-[24px]">menu_book</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">Knowledge Management</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Hybrid dense-sparse semantic retrieval systems indexing SharePoint, Confluence, internal Slack archives, and enterprise codebases with role-based access control (RBAC) synchronization.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">Qdrant Vector</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">BGE-M3 Multilingual</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Cross-Encoders</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 8: AI Voice Assistants -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">Sub-500ms Voice</span>
<span class="material-symbols-outlined text-primary text-[24px]">record_voice_over</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Voice Assistant Solutions</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Full-duplex real-time voice agents adept at Indian accents and conversational code-switching (Hinglish, Tanglish). Direct PSTN/telephony SIP trunking with sub-half-second latency round-trips.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">Whisper v3 Turbo</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Cartesia Real-time</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Twilio SIP Trunk</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary group-hover:text-secondary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
<!-- Card 9: AI Workflow & Operations -->
<div class="group p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">Autonomous SOPs</span>
<span class="material-symbols-outlined text-secondary text-[24px]">precision_manufacturing</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">Workflow &amp; Operations</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Digital worker swarms that autonomously execute standard operating procedures (SOPs), supply chain reordering schedules, vendor compliance cross-checks, and Tier-1 incident triage.
            </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 font-code text-[11px] text-tertiary">
<span class="bg-surface-container-high px-2 py-0.5 rounded">LangGraph Cycles</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">Postgres Checkpoints</span>
<span class="bg-surface-container-high px-2 py-0.5 rounded">OpenTelemetry</span>
</div>
</div>
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary group-hover:text-primary transition-colors" href="#">
<span>Inspect Blueprint Architecture</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</a>
</div>
</div>
</div>
</section>
<!-- 5. Solutions by Business Function Matrix -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="text-primary font-label-md text-label-md uppercase tracking-wider">Functional Alignment</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Solutions by Enterprise Department</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Map direct measurable outcomes to your functional C-suite sponsors without rearchitecting foundational workflows.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-secondary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[22px]">local_shipping</span>
<span>Operations &amp; Logistics</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Real-time dynamic route optimization, warehouse replenishment predictions, automated vendor invoice discrepancy audits.</p>
<ul class="pt-space-xs flex flex-col gap-1.5 font-code text-code text-on-surface">
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Predictive Fleet Routing</li>
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Vendor Compliance Validation</li>
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Autonomous SOP Execution</li>
</ul>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-primary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[22px]">payments</span>
<span>Finance &amp; Accounting</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Automated three-way invoice matching, Indian GST cross-verification, balance sheet variance analysis, and fraud screening.</p>
<ul class="pt-space-xs flex flex-col gap-1.5 font-code text-code text-on-surface">
<li class="flex items-center gap-2"><span class="text-primary">▸</span> 3-Way Invoice Reconciliation</li>
<li class="flex items-center gap-2"><span class="text-primary">▸</span> Underwriting Risk Modeling</li>
<li class="flex items-center gap-2"><span class="text-primary">▸</span> Real-Time Anomaly Interception</li>
</ul>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-secondary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[22px]">sentiment_satisfied</span>
<span>Customer Experience</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">High-volume vernacular voice self-service bots, proactive ticket resolution, and unified omnichannel customer history synthesis.</p>
<ul class="pt-space-xs flex flex-col gap-1.5 font-code text-code text-on-surface">
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Vernacular Hinglish Voice Bots</li>
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Sentiment-Based Auto-Escalation</li>
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> 24/7 First Contact Resolution</li>
</ul>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-primary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[22px]">gavel</span>
<span>Legal &amp; Human Resources</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Bilingual contract deviation redlining, regulatory compliance auditing, and intelligent employee knowledge query assistants.</p>
<ul class="pt-space-xs flex flex-col gap-1.5 font-code text-code text-on-surface">
<li class="flex items-center gap-2"><span class="text-primary">▸</span> DPDP Privacy Risk Auditing</li>
<li class="flex items-center gap-2"><span class="text-primary">▸</span> Employee Policy RAG Assistant</li>
<li class="flex items-center gap-2"><span class="text-primary">▸</span> Automated Onboarding Verification</li>
</ul>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-secondary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[22px]">rocket_launch</span>
<span>Sales &amp; Revenue Growth</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Inbound lead scoring via real-time firmographic enrichment, hyper-personalized outreach draft agents, and RFP response bots.</p>
<ul class="pt-space-xs flex flex-col gap-1.5 font-code text-code text-on-surface">
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Multi-Agent RFP Auto-Responder</li>
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Dynamic Inbound Scoring</li>
<li class="flex items-center gap-2"><span class="text-secondary">▸</span> Bi-Directional CRM Synchronization</li>
</ul>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-primary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[22px]">terminal</span>
<span>Engineering &amp; Security</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Codebase semantic search, automated bug triage, internal API documentation synthesizers, and synthetic test data generators.</p>
<ul class="pt-space-xs flex flex-col gap-1.5 font-code text-code text-on-surface">
<li class="flex items-center gap-2"><span class="text-primary">▸</span> Air-Gapped Code RAG Search</li>
<li class="flex items-center gap-2"><span class="text-primary">▸</span> Static Vulnerability Interception</li>
<li class="flex items-center gap-2"><span class="text-primary">▸</span> Synthetic Data Generation Engine</li>
</ul>
</div>
</div>
</div>
</section>
<!-- 6. How Our AI Solutions Work (The 4-Stage Implementation Pipeline) -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="text-secondary font-label-md text-label-md uppercase tracking-wider">Engineering Rigor</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">The 4-Stage Sovereign Implementation Pipeline</h2>
<p class="font-body-md text-body-md text-on-surface-variant">How Bharat AI Foundry delivers production systems with deterministic performance and SLA guarantees.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm relative overflow-hidden shadow-sm">
<span class="font-display text-4xl text-outline-variant font-bold">01</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Domain Discovery &amp; Token Modeling</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            We evaluate your existing database schemas, API latencies, and regulatory boundaries. We define the token budget and determine whether to use open-weight fine-tunes or frontier API routing.
          </p>
<div class="mt-auto pt-space-xs font-code text-xs text-secondary">Week 1-2 • Scope &amp; Architecture Spec</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm relative overflow-hidden shadow-sm">
<span class="font-display text-4xl text-outline-variant font-bold">02</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Adversarial Evaluation &amp; Guardrails</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            We synthesize hundreds of domain-specific adversarial edge cases to benchmark model safety, hallucination tolerance, and strict JSON output conformity before any client data is ingested.
          </p>
<div class="mt-auto pt-space-xs font-code text-xs text-primary">Week 3-4 • Evaluation Harness Setup</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm relative overflow-hidden shadow-sm">
<span class="font-display text-4xl text-outline-variant font-bold">03</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Air-Gapped In-VPC Staging</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Deploy microservices inside your AWS Mumbai (ap-south-1) or Azure VPC via Terraform and Helm charts. We establish private connections to internal databases and enterprise single sign-on (SSO).
          </p>
<div class="mt-auto pt-space-xs font-code text-xs text-secondary">Week 5-6 • Private Network Integration</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm relative overflow-hidden shadow-sm">
<span class="font-display text-4xl text-outline-variant font-bold">04</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Telemetry &amp; Human Gates</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Full release under strict OpenTelemetry logging. Fallback routing triggers alerts if confidence scores dip below 98%, seamlessly passing edge queries to human-in-the-loop operational desks.
          </p>
<div class="mt-auto pt-space-xs font-code text-xs text-primary">Week 7+ • Production Cutover &amp; SLAs</div>
</div>
</div>
</div>
</section>
<!-- 7. Architecture Spotlight Diagram (Visual Breakdown) -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="text-secondary font-label-md text-label-md uppercase tracking-wider">System Blueprints</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">End-to-End Enterprise Solution Topology</h2>
<p class="font-body-md text-body-md text-on-surface-variant">A bird's-eye schematic of how data, privacy checks, agentic swarms, and enterprise backends harmonize inside your perimeter.</p>
</div>
<div class="p-space-xl rounded-2xl bg-surface-container-low shadow-2xl flex flex-col gap-space-lg relative overflow-hidden">
<!-- Architectural Topology Grid -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-space-md text-left">
<!-- Column 1: Ingress -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-secondary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[20px]">sensors</span>
<span>1. Ingress Layer</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Omnichannel data ingestion with instant TLS termination.</p>
<div class="flex flex-col gap-1 font-code text-xs text-on-surface pt-space-xs">
<span class="p-1 rounded bg-surface-container-high">▸ WhatsApp Webhook</span>
<span class="p-1 rounded bg-surface-container-high">▸ Telephony SIP Stream</span>
<span class="p-1 rounded bg-surface-container-high">▸ SAP / Salesforce REST</span>
<span class="p-1 rounded bg-surface-container-high">▸ Kafka Event Stream</span>
</div>
</div>
<!-- Column 2: Guardrails -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-primary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[20px]">verified_user</span>
<span>2. DPDP Guardrail</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Instant PII redaction and compliance pre-processing.</p>
<div class="flex flex-col gap-1 font-code text-xs text-on-surface pt-space-xs">
<span class="p-1 rounded bg-surface-container-high">▸ Aadhaar / PAN Redaction</span>
<span class="p-1 rounded bg-surface-container-high">▸ NeMo Guardrail Rails</span>
<span class="p-1 rounded bg-surface-container-high">▸ Pydantic Output Filter</span>
<span class="p-1 rounded bg-surface-container-high">▸ Prompt Injection Shield</span>
</div>
</div>
<!-- Column 3: Agent Core -->
<div class="p-space-md rounded-xl bg-surface-container-high flex flex-col gap-space-sm shadow-md">
<div class="flex items-center gap-space-xs text-secondary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[20px]">psychology</span>
<span>3. Agentic Core</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">LangGraph multi-agent decision cycles with memory state.</p>
<div class="flex flex-col gap-1 font-code text-xs text-on-surface pt-space-xs">
<span class="p-1 rounded bg-surface-container">▸ Supervisor Meta-Agent</span>
<span class="p-1 rounded bg-surface-container">▸ Tool Router &amp; Fallback</span>
<span class="p-1 rounded bg-surface-container">▸ Short/Long Term Memory</span>
<span class="p-1 rounded bg-surface-container">▸ Human Review Gate</span>
</div>
</div>
<!-- Column 4: Sovereign Inference -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-primary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[20px]">dns</span>
<span>4. Private Compute</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Air-gapped model serving within customer VPC.</p>
<div class="flex flex-col gap-1 font-code text-xs text-on-surface pt-space-xs">
<span class="p-1 rounded bg-surface-container-high">▸ vLLM on L40S Cluster</span>
<span class="p-1 rounded bg-surface-container-high">▸ Qdrant Vector Cluster</span>
<span class="p-1 rounded bg-surface-container-high">▸ Sarvam Indic Tokenizers</span>
<span class="p-1 rounded bg-surface-container-high">▸ LoRA Adapter Switcher</span>
</div>
</div>
<!-- Column 5: Audit & Actions -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-secondary font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
<span>5. Enterprise Action</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Audited execution into systems of record.</p>
<div class="flex flex-col gap-1 font-code text-xs text-on-surface pt-space-xs">
<span class="p-1 rounded bg-surface-container-high">▸ SQL Mutation Engine</span>
<span class="p-1 rounded bg-surface-container-high">▸ ERP Transaction Commit</span>
<span class="p-1 rounded bg-surface-container-high">▸ OpenTelemetry Tracing</span>
<span class="p-1 rounded bg-surface-container-high">▸ Zero-Loss Rollback Log</span>
</div>
</div>
</div>
<!-- Metric Footer Strip -->
<div class="pt-space-md bg-surface-container p-space-md rounded-xl flex flex-wrap items-center justify-between gap-space-md font-code text-code">
<div class="flex items-center gap-space-xs text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
<span>Target Response SLA: &lt; 850ms Full Pipeline Roundtrip</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface">
<span class="material-symbols-outlined text-primary text-[18px]">verified</span>
<span>Air-Gapped: Zero Outbound Egress Outside VPC</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface">
<span class="material-symbols-outlined text-secondary text-[18px]">history</span>
<span>Deterministic Replay Enabled</span>
</div>
</div>
</div>
</div>
</section>
<!-- 8. Technology Ecosystem Supporting Our Solutions -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs text-left lg:text-center max-w-3xl mx-auto">
<span class="text-secondary font-label-md text-label-md uppercase tracking-wider">Engineered Without Shortcuts</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">The Technology Engine Behind Our Deployments</h2>
<p class="font-body-md text-body-md text-on-surface-variant">We don't rely on brittle high-level wrappers. We build with low-level orchestration frameworks, optimized tensor runtimes, and enterprise vector databases.</p>
</div>
<div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-space-md pt-space-xs">
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col items-start lg:items-center justify-center gap-space-xs text-left lg:text-center shadow-sm">
<span class="font-headline-sm text-headline-sm text-on-surface">LangGraph</span>
<span class="font-code text-xs text-secondary">Cyclic State Machine</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col items-start lg:items-center justify-center gap-space-xs text-left lg:text-center shadow-sm">
<span class="font-headline-sm text-headline-sm text-on-surface">vLLM Engine</span>
<span class="font-code text-xs text-primary">PagedAttention 4.0</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col items-start lg:items-center justify-center gap-space-xs text-left lg:text-center shadow-sm">
<span class="font-headline-sm text-headline-sm text-on-surface">Qdrant</span>
<span class="font-code text-xs text-secondary">Hybrid Vector Store</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col items-start lg:items-center justify-center gap-space-xs text-left lg:text-center shadow-sm">
<span class="font-headline-sm text-headline-sm text-on-surface">Sarvam AI</span>
<span class="font-code text-xs text-primary">Indic Vernacular</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col items-start lg:items-center justify-center gap-space-xs text-left lg:text-center shadow-sm">
<span class="font-headline-sm text-headline-sm text-on-surface">Whisper v3</span>
<span class="font-code text-xs text-secondary">Sub-Second ASR</span>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col items-start lg:items-center justify-center gap-space-xs text-left lg:text-center shadow-sm">
<span class="font-headline-sm text-headline-sm text-on-surface">Temporal.io</span>
<span class="font-code text-xs text-primary">Durable Execution</span>
</div>
</div>
</div>
</section>
<!-- 9. Related AI Services & Cross-Navigation -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="text-primary font-label-md text-label-md uppercase tracking-wider">Extended Capabilities</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Explore Related Services &amp; Proofs</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<a class="group p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-sm" href="#">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">psychology_alt</span>
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">AI Strategy &amp; Feasibility</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Roadmap modeling, ROI verification, and token unit economics calculation before code is written.</p>
</div>
<span class="font-label-md text-label-md text-secondary group-hover:text-primary transition-colors flex items-center gap-1">
<span>Learn More</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
<a class="group p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-sm" href="#">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px]">layers</span>
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Enterprise RAG &amp; LoRA</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Domain-specific fine-tuning on proprietary enterprise corpora with private embedding spaces.</p>
</div>
<span class="font-label-md text-label-md text-primary group-hover:text-secondary transition-colors flex items-center gap-1">
<span>Learn More</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
<a class="group p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-sm" href="#">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">developer_board</span>
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">Complete Tech Stack</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">In-depth overview of hardware, inference runtimes, vector clusters, and orchestration frameworks.</p>
</div>
<span class="font-label-md text-label-md text-secondary group-hover:text-primary transition-colors flex items-center gap-1">
<span>Inspect Stack</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
<a class="group p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all hover:-translate-y-1 shadow-sm" href="#">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px]">fact_check</span>
<span class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">Verified Case Studies</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">See how top Indian logistics, healthcare, and fintech brands achieve 80%+ automation rates.</p>
</div>
<span class="font-label-md text-label-md text-primary group-hover:text-secondary transition-colors flex items-center gap-1">
<span>View Case Studies</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
</div>
</div>
</section>
<!-- 10. Technical Frequently Asked Questions (Accordion) -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs text-left lg:text-center">
<span class="text-secondary font-label-md text-label-md uppercase tracking-wider">Implementation Clarity</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Frequently Asked Technical Questions</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Clear, zero-fluff engineering answers to common enterprise security, accuracy, and deployment concerns.</p>
</div>
<div class="flex flex-col gap-space-sm pt-space-xs" id="faq-list">
<!-- Question 1 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm cursor-pointer" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">Can these solutions run entirely within our private on-premises cloud or AWS Mumbai VPC?</span>
<span class="material-symbols-outlined text-secondary text-[20px] transition-transform faq-icon">expand_more</span>
</div>
<div class="faq-content hidden pt-space-xs">
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Yes. 100% of our enterprise solutions can be containerized and deployed via Terraform and Kubernetes Helm charts directly into your private AWS Mumbai (ap-south-1), Azure Central India (Pune), or on-premises bare-metal GPU clusters. Data never leaves your security perimeter, ensuring total DPDP Act 2023 compliance and strict adherence to RBI/IRDAI financial guidelines.
            </p>
</div>
</div>
<!-- Question 2 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm cursor-pointer" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">How do you guarantee accuracy and prevent hallucinations in customer-facing and financial workflows?</span>
<span class="material-symbols-outlined text-secondary text-[20px] transition-transform faq-icon">expand_more</span>
</div>
<div class="faq-content hidden pt-space-xs">
<p class="font-body-sm text-body-sm text-on-surface-variant">
              We eliminate hallucinations through deterministic guardrails: cross-encoder rerankers confirm that answers are strictly grounded in retrieved source context, Pydantic schemas enforce type safety on outputs, and LangGraph cyclic checks verify reasoning steps. If the confidence metric falls below a pre-set threshold (typically 98%), the system triggers an automated fallback route to a human agent.
            </p>
</div>
</div>
<!-- Question 3 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm cursor-pointer" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">How long does a typical enterprise solution implementation take from PoC to production?</span>
<span class="material-symbols-outlined text-secondary text-[20px] transition-transform faq-icon">expand_more</span>
</div>
<div class="faq-content hidden pt-space-xs">
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Our 4-stage pipeline typically achieves a fully functioning Proof-of-Architecture running on your data within 14 business days. Full production hardening, including VPC isolation, SSO integration, legacy ERP connector hooks, and load testing, is typically completed in 6 to 8 weeks.
            </p>
</div>
</div>
<!-- Question 4 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm cursor-pointer" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">Do you provide ongoing maintenance, model updates, and monitoring after deployment?</span>
<span class="material-symbols-outlined text-secondary text-[20px] transition-transform faq-icon">expand_more</span>
</div>
<div class="faq-content hidden pt-space-xs">
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Yes. We offer Tier-1 24/7 Managed AI Operations (MmAIOps) with guaranteed response SLAs. This covers real-time latency monitoring, drift detection in embedding distributions, automated re-indexing, quarterly LoRA weight retraining, and seamless upgrades to new foundation model releases.
            </p>
</div>
</div>
<!-- Question 5 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs shadow-sm cursor-pointer" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">How do your solutions handle Indian regional languages and mixed code-switching (e.g., Hinglish)?</span>
<span class="material-symbols-outlined text-secondary text-[20px] transition-transform faq-icon">expand_more</span>
</div>
<div class="faq-content hidden pt-space-xs">
<p class="font-body-sm text-body-sm text-on-surface-variant">
              We leverage specialized Indic tokenizer pipelines and multi-lingual acoustic models (including Sarvam AI, Whisper fine-tunes, and IndicBART). Our custom acoustic and phoneme models understand rapid code-switching (Hinglish, Tanglish, Manglish) with sub-500ms synthesis latency and accurate intent extraction.
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- 11. Final High-Conversion Architecture Consultation CTA -->
<section class="relative w-full py-space-xl bg-gradient-to-t from-surface-container-lowest to-surface overflow-hidden" id="consultation">
<!-- Ambient glow accent -->
<div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[800px] h-[300px] bg-primary/15 rounded-full blur-[140px] pointer-events-none"></div>
<div class="relative max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin p-space-xl rounded-3xl bg-surface-container-low shadow-2xl flex flex-col items-start lg:items-center text-left lg:text-left lg:text-center gap-space-md">
<div class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary shadow-[0_0_8px_rgba(69,223,240,0.8)]"></span>
<span>High-Priority Architecture Advisory</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface max-w-3xl">
        Ready to Solve Your Core Operational Bottlenecks with AI?
      </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
        Book a confidential 45-minute architecture feasibility session with our Principal AI Engineers. We will analyze your system topology, token economics, and data security requirements under mutual NDA.
      </p>
<div class="flex flex-wrap items-center justify-center gap-space-md pt-space-xs">
<a class="px-space-xl py-space-sm rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_24px_rgba(115,87,255,0.4)] inline-flex items-center gap-space-xs" href="#">
<span>Book Architecture Feasibility Session</span>
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
</a>
<a class="px-space-lg py-space-sm rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:bg-surface-bright transition-all inline-flex items-center gap-space-xs shadow-sm" href="tel:+918049208100">
<span class="material-symbols-outlined text-secondary text-[18px]">call</span>
<span>+91 80 4920 8100</span>
</a>
</div>
<div class="flex flex-wrap items-center justify-center gap-space-md text-on-surface-variant font-code text-code pt-space-xs">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[16px]">speed</span>
          SLA Response: Under 4 Hours
        </span>
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[16px]">lock</span>
          Standard Mutual NDA Provided
        </span>
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[16px]">check_circle</span>
          Zero Sales Fluff
        </span>
</div>
</div>
</section>
</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/solutions.js') }}"></script>
@endpush
