@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/solution-customer-support.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- 1. BREADCRUMB & STATUS TELEMETRY BAR -->
<section class="w-full bg-surface-container-lowest/80 backdrop-blur-md py-space-sm">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-space-sm text-on-surface-variant font-code text-code">
<!-- Breadcrumb Nav -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs flex-wrap">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}">Home</a>
<span class="text-outline-variant">/</span>
<a class="hover:text-secondary transition-colors" href="{{ route('solutions') }}">Solutions</a>
<span class="text-outline-variant">/</span>
<span class="text-on-surface font-semibold">AI Customer Support Solutions</span>
</nav>
<!-- Live Telemetry Badges -->
<div class="flex items-center gap-space-xs flex-wrap">
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container text-secondary font-label-md text-label-md">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse shadow-[0_0_8px_currentColor]"></span>
<span>Blueprint v3.2</span>
</div>
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[14px] text-primary">translate</span>
<span>12+ Indic Dialects &amp; Hinglish</span>
</div>
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[14px] text-secondary">shield_lock</span>
<span>DPDP Act 2023 Air-Gapped</span>
</div>
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container text-tertiary font-label-md text-label-md">
<span>Zero Vendor Lock-In</span>
</div>
</div>
</div>
</section>
<!-- 2. SOLUTION HERO SECTION -->
<section class="relative w-full overflow-hidden py-space-xl bg-surface">
<!-- Ambient Canvas Luminescence -->
<div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-primary-container/10 blur-[120px] pointer-events-none"></div>
<div class="absolute top-1/2 -right-40 w-96 h-96 rounded-full bg-secondary/10 blur-[130px] pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center relative z-10">
<div class="lg:col-span-8 flex flex-col gap-space-md">
<!-- Archetype Eyebrow -->
<div class="inline-flex items-center gap-space-xs self-start px-space-sm py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md tracking-wider">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span>PRODUCTION ARCHETYPE 01 // VERNACULAR &amp; DETERMINISTIC ESCALATION</span>
</div>
<!-- Master Headline -->
<h1 class="font-headline-lg text-headline-lg lg:text-display text-on-surface leading-tight">
          Autonomous Enterprise Customer Support with Deterministic Human Oversight
        </h1>
<!-- Subtitle -->
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">
          Eliminate repetitive Tier-1 support queues and operational latency bottlenecks. We architect domain-tuned agent swarms that converse fluently in Indic dialects, execute real-time CRM and ERP transactions, and enforce zero-hallucination compliance guardrails.
        </p>
<!-- Dual Action Group -->
<div class="flex flex-wrap items-center gap-space-md pt-space-sm">
<a class="px-space-lg py-space-md rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_24px_rgba(115,87,255,0.45)] inline-flex items-center gap-space-xs" href="#consultation-intake">
<span>Schedule Architecture Feasibility Call</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<a class="px-space-lg py-space-md rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:bg-surface-bright transition-all inline-flex items-center gap-space-xs" href="#workflow-pipeline">
<span>Explore Runtime Architecture</span>
<span class="material-symbols-outlined text-[18px]">south</span>
</a>
</div>
</div>
<!-- Quick Archetype Snapshot Card -->
<div class="lg:col-span-4 bg-surface-container-low rounded-xl p-space-lg shadow-xl relative overflow-hidden flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Active Cluster Telemetry</span>
<span class="inline-flex items-center gap-1 font-code text-code text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-emerald-400"></span> ap-south-1
          </span>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-md font-code text-code text-on-surface-variant flex flex-col gap-2">
<div class="flex justify-between items-center text-xs">
<span class="text-outline">RUNTIME:</span>
<span class="text-primary font-semibold">LangGraph 0.2.14</span>
</div>
<div class="flex justify-between items-center text-xs">
<span class="text-outline">BASE ENGINE:</span>
<span class="text-secondary font-semibold">Llama 3.3 70B (vLLM)</span>
</div>
<div class="flex justify-between items-center text-xs">
<span class="text-outline">VERNACULAR LID:</span>
<span class="text-on-surface">Sarvam IndicLID 12L</span>
</div>
<div class="flex justify-between items-center text-xs">
<span class="text-outline">SOVEREIGNTY:</span>
<span class="text-tertiary">Zero Cloud Egress VPC</span>
</div>
</div>
<div class="p-space-sm bg-surface-container rounded-lg flex items-center gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[24px]">verified_user</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Production Ready</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Stress-tested to 12,000 req/min</span>
</div>
</div>
</div>
</div>
<!-- Engineering Metrics Banner -->
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin mt-space-xl pt-space-lg grid grid-cols-2 md:grid-cols-4 gap-gutter">
<div class="flex flex-col gap-1 p-space-md rounded-lg bg-surface-container-low">
<span class="font-headline-md text-headline-md text-secondary">24/7/365</span>
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Continuous Resolution</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Zero shift fatigue or weekend backlog</span>
</div>
<div class="flex flex-col gap-1 p-space-md rounded-lg bg-surface-container-low">
<span class="font-headline-md text-headline-md text-primary">&lt;450ms</span>
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Median TTFT</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">First-token streaming latency on local GPUs</span>
</div>
<div class="flex flex-col gap-1 p-space-md rounded-lg bg-surface-container-low">
<span class="font-headline-md text-headline-md text-secondary">100% Sub-VPC</span>
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Data Privacy (Mumbai)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Air-gapped AWS ap-south-1 execution</span>
</div>
<div class="flex flex-col gap-1 p-space-md rounded-lg bg-surface-container-low">
<span class="font-headline-md text-headline-md text-tertiary">Deterministic</span>
<span class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Human Handoff Gates</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Contextual escalation to human teams</span>
</div>
</div>
</section>
<!-- 3. SOLUTION OVERVIEW & CORE PHILOSOPHY -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary tracking-widest uppercase">
<span>Engineering Architecture</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Why Generic Chatbot Wrappers Fail in Indian Enterprise Commerce
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Off-the-shelf LLM wrappers fail when deployed into Indian commercial contexts. They choke on rapid Hinglish code-switching, hallucinate return deadlines on edge cases, and lack strict deterministic gates required to authenticate transactions securely across legacy ERPs.
          </p>
<div class="p-space-md rounded-lg bg-surface-container-low text-on-surface-variant flex flex-col gap-2">
<span class="font-label-md text-label-md text-error flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">cancel</span> The Fragility of Toy Chatbots:
            </span>
<span class="font-body-sm text-body-sm">Unchecked multi-tenant APIs leaking corporate customer databases, rigid static intent trees that trap customers, and inability to read colloquial Indic phonetics written in Latin script.</span>
</div>
</div>
<div class="lg:col-span-7 bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md shadow-lg">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface uppercase tracking-wider">How Bharat AI Foundry Re-engineers Support</span>
<span class="font-code text-code text-secondary">LangGraph State Orchestrator</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
            We isolate conversational parsing into discrete, specialized micro-agents coordinated by a deterministic state machine. Semantic parsing, policy retrieval, transactional execution, and escalation are never combined into a single prompt.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md pt-space-xs">
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col gap-1">
<span class="material-symbols-outlined text-secondary text-[24px]">dialpad</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Decoupled Reasoning</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Intent categorization runs on specialized small-footprint models before invoking heavy transactional agents.</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col gap-1">
<span class="material-symbols-outlined text-primary text-[24px]">database</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Stateful Memory</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Thread persistence via Redis cluster guarantees users never repeat themselves across channel hops.</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col gap-1">
<span class="material-symbols-outlined text-secondary text-[24px]">lock_reset</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Strict Guardrails</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pydantic schemas force structured JSON outputs. Invalid outputs trigger automated retries before user display.</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col gap-1">
<span class="material-symbols-outlined text-tertiary text-[24px]">transfer_within_a_station</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Deterministic Escalation</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sentiment decay or policy edge cases immediately bridge into live human helpdesk queues with full state dossiers.</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- 4. CRITICAL BUSINESS PROBLEMS ADDRESSED -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Systemic Support Bottlenecks</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Critical Operational Challenges We Eliminate</h2>
<p class="font-body-md text-body-md text-on-surface-variant">High employee churn, repetitive tier-1 queries, and strict regional regulatory mandates require purpose-built infrastructure.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Challenge 1 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[22px]">translate</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Indian Vernacular &amp; Hinglish Friction</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Western NLP models fail when a Bangalore user types in mixed Tanglish, or a Delhi consumer blends colloquial Hindi slang with English. Customers abandon bots that demand pure Oxford English.
            </p>
</div>
<div class="pt-space-sm bg-surface-container/40 p-space-sm rounded-lg font-code text-code text-secondary flex items-center gap-1 text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Indic tokenizers resolve mixed script
          </div>
</div>
<!-- Challenge 2 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[22px]">heart_broken</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Escalation Gaps &amp; Customer Churn</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Static bots force angry users to re-explain their context multiple times, compounding frustration. Lacking sentiment tracking, churn risks escalate unnoticed until a public social media blast occurs.
            </p>
</div>
<div class="pt-space-sm bg-surface-container/40 p-space-sm rounded-lg font-code text-code text-primary flex items-center gap-1 text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Real-time negative sentiment routing
          </div>
</div>
<!-- Challenge 3 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[22px]">sync_problem</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Legacy CRM &amp; ERP Data Silos</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Support teams manually pivot across Freshdesk, SAP, and custom PostgreSQL inventory databases to confirm tracking numbers, consuming 8-12 minutes per single inquiry.
            </p>
</div>
<div class="pt-space-sm bg-surface-container/40 p-space-sm rounded-lg font-code text-code text-secondary flex items-center gap-1 text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Authenticated tool-calling API nodes
          </div>
</div>
<!-- Challenge 4 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-tertiary text-[22px]">policy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Data Privacy (DPDP Act 2023)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Routing Aadhaar numbers, PAN cards, or payment histories to shared overseas cloud models risks multimillion-rupee fines under Indian digital personal data protection laws.
            </p>
</div>
<div class="pt-space-sm bg-surface-container/40 p-space-sm rounded-lg font-code text-code text-tertiary flex items-center gap-1 text-xs">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Automatic PII scrubbing &amp; local VPC
          </div>
</div>
</div>
</div>
</section>
<!-- 5. 4-STAGE RUNTIME PIPELINE -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Under the Hood</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">The 4-Stage Autonomous Runtime Pipeline</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Every inbound query passes through a four-stage, high-throughput pipeline engineered for sub-second execution.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter relative">
<!-- Stage 01 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-headline-lg text-headline-lg text-secondary/30">01</span>
<span class="px-2 py-0.5 rounded bg-surface-container font-code text-code text-secondary text-xs">INGRESS</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Omnichannel Ingress &amp; PII Redaction</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Inbound payloads from WhatsApp Cloud API, IVR voice transcription, or web chat are tokenized. Native regex and SpaCy NER models immediately scrub Aadhaar, PAN, and credit card numbers before any LLM exposure.
          </p>
<div class="mt-auto pt-space-sm font-code text-code text-outline text-xs">
            Latency budget: &lt;45ms
          </div>
</div>
<!-- Stage 02 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-headline-lg text-headline-lg text-secondary/30">02</span>
<span class="px-2 py-0.5 rounded bg-surface-container font-code text-code text-secondary text-xs">ROUTING</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Intent Classification &amp; Dialect Routing</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            A specialized 8B parameter Indic model classifies intent (e.g., Refund, Status Check, Technical Escalation), isolates user emotion, and detects language mixtures (Hindi, Marathi, Tamil, Hinglish) for precise persona matching.
          </p>
<div class="mt-auto pt-space-sm font-code text-code text-outline text-xs">
            Latency budget: &lt;110ms
          </div>
</div>
<!-- Stage 03 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-headline-lg text-headline-lg text-primary/30">03</span>
<span class="px-2 py-0.5 rounded bg-surface-container font-code text-code text-primary text-xs">AGENTIC</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Stateful Execution &amp; Hybrid RAG</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            The LangGraph controller queries Qdrant vector database for brand policy documentation and calls authenticated enterprise REST endpoints (e.g., checking package status in Shiprocket or BlueDart API) to synthesize ground truth.
          </p>
<div class="mt-auto pt-space-sm font-code text-code text-outline text-xs">
            Latency budget: &lt;280ms
          </div>
</div>
<!-- Stage 04 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-headline-lg text-headline-lg text-secondary/30">04</span>
<span class="px-2 py-0.5 rounded bg-surface-container font-code text-code text-secondary text-xs">EGRESS</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Deterministic Guardrails &amp; Dispatch</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Drafted responses undergo strict schema validation and policy check filters. If negative sentiment passes threshold &gt;0.75 or confidence drops below 95%, conversation state instantly bridges into Zendesk or Freshdesk for a human agent.
          </p>
<div class="mt-auto pt-space-sm font-code text-code text-outline text-xs">
            Latency budget: &lt;65ms
          </div>
</div>
</div>
</div>
</section>
<!-- 6. INTERACTIVE WORKFLOW & ARCHITECTURE DIAGRAM -->
<section class="w-full bg-surface py-space-xl" id="workflow-pipeline">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">System Topology</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Multi-Agent Support Architecture</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Visualizing state propagation from customer message ingress through guardrails to deterministic resolution.</p>
</div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded bg-surface-container text-xs font-code text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span>AIR-GAPPED AWS MUMBAI (ap-south-1)</span>
</div>
</div>
<!-- Architecture Interactive Canvas -->
<div class="w-full bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-lg shadow-2xl relative overflow-hidden">
<!-- Channels & Ingress Tier -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 1: Multi-Channel Ingress Gateway</span>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm">
<div class="bg-surface-container p-space-sm rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">chat</span>
<span class="font-label-md text-label-md text-on-surface">WhatsApp Cloud API</span>
</div>
<div class="bg-surface-container p-space-sm rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">support_agent</span>
<span class="font-label-md text-label-md text-on-surface">Zendesk / Intercom</span>
</div>
<div class="bg-surface-container p-space-sm rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">call</span>
<span class="font-label-md text-label-md text-on-surface">Telephony SIP / Exotel</span>
</div>
<div class="bg-surface-container p-space-sm rounded-lg flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">web</span>
<span class="font-label-md text-label-md text-on-surface">Custom Mobile / Web SDK</span>
</div>
</div>
</div>
<!-- Central Micro-Agent Processing Grid -->
<div class="p-space-md rounded-xl bg-surface-container-lowest flex flex-col gap-space-md">
<div class="flex flex-wrap items-center justify-between gap-2">
<span class="font-label-md text-label-md text-primary font-bold uppercase tracking-wider flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px]">hub</span>
              VPC Core: LangGraph Cyclic State Engine
            </span>
<div class="flex items-center gap-2 text-xs font-code text-on-surface-variant">
<span>Redis Thread Memory: <span class="text-secondary">ACTIVE</span></span>
<span class="text-outline-variant">|</span>
<span>Guardrail Engine: <span class="text-primary">ENFORCED</span></span>
</div>
</div>
<!-- Nodes Visual Layout -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md items-stretch">
<!-- Node A -->
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary">NODE 01</span>
<span class="material-symbols-outlined text-[16px] text-secondary">security</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">PII Sanitizer &amp; LID</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Regex scrubbing of Indian identifiers (PAN, Aadhaar) + Sarvam Indic dialect tagging.
              </p>
</div>
<!-- Node B -->
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary">NODE 02</span>
<span class="material-symbols-outlined text-[16px] text-primary">psychology</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">Autonomous Swarm</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Llama 3.3 70B runs tool-calling to fetch ERP status, inventory, and internal policy vectors.
              </p>
</div>
<!-- Node C -->
<div class="p-space-md rounded-lg bg-surface-container-high flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-tertiary">NODE 03</span>
<span class="material-symbols-outlined text-[16px] text-tertiary">fact_check</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">Pydantic Schema Gate</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Ensures exact output structure and audits sentiment threshold before dispatch.
              </p>
</div>
</div>
<!-- Connected Backends -->
<div class="pt-space-xs grid grid-cols-2 md:grid-cols-4 gap-space-xs text-xs font-code text-on-surface-variant">
<div class="p-2 rounded bg-surface-container flex items-center justify-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Qdrant Vectors
            </div>
<div class="p-2 rounded bg-surface-container flex items-center justify-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> SAP / Salesforce REST
            </div>
<div class="p-2 rounded bg-surface-container flex items-center justify-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Shopify / WooCommerce
            </div>
<div class="p-2 rounded bg-surface-container flex items-center justify-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Freshdesk Ticketing
            </div>
</div>
</div>
<!-- Output Decision Fork -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="p-space-md rounded-lg bg-surface-container flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[24px]">task_alt</span>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">Deterministic Direct Delivery</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Confidence score &gt;95%. Synthesized response streamed instantly back to customer via native channel in &lt;450ms.</span>
</div>
</div>
<div class="p-space-md rounded-lg bg-surface-container flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px]">support</span>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">Escalation Bridge to Human Helpdesk</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sentiment decay or policy ambiguity triggers priority ticket creation in Zendesk with complete JSON conversation dossiers.</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- 7. KEY FEATURES & CAPABILITIES GRID -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">System Specifications</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Enterprise-Grade Features &amp; Guardrails</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Built to handle complex Indian commercial realities at enterprise volume.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<!-- Feature 1 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-secondary text-[28px]">chat_bubble</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Natural Indic Code-Switching</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Native understanding of Hinglish, Tanglish, and regional speech nuances. The system captures colloquial intent without requiring rigid transliteration or clumsy translation intermediaries.
          </p>
</div>
<!-- Feature 2 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-primary text-[28px]">bolt</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous Action Execution</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Execute address modifications, instant refund validations, warranty registrations, and replacement dispatches directly via authenticated, rate-limited REST webhooks.
          </p>
</div>
<!-- Feature 3 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-secondary text-[28px]">speed</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Real-Time Sentiment Monitoring</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Continuously computes user frustration indices across multi-turn sessions. Sudden sentiment spikes automatically trigger live agent handoffs with full conversation dossiers.
          </p>
</div>
<!-- Feature 4 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-tertiary text-[28px]">verified</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">RAG-Powered Truth Grounding</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Every statement is strictly anchored to your enterprise knowledge repositories. Dense and sparse hybrid vector search prevents speculative AI hallucination.
          </p>
</div>
<!-- Feature 5 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-primary text-[28px]">supervisor_account</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Human-in-the-Loop Handoff</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Zero friction transfer. Human agents in Zendesk, Freshdesk, or Salesforce receive an instant summary dossier, detected sentiment trajectory, and pre-computed suggested resolutions.
          </p>
</div>
<!-- Feature 6 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-secondary text-[28px]">analytics</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Audit Telemetry &amp; Compliance</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Complete OpenTelemetry distributed tracing. Every agent prompt, vector retrieval, and external tool invocation is immutably logged for internal compliance and DPDP auditability.
          </p>
</div>
</div>
</div>
</section>
<!-- 8. PRACTICAL BUSINESS USE CASES FOR INDIAN ENTERPRISE -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Field Deployments</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">High-Impact Indian Enterprise Scenarios</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Engineered specifically to solve peak volume strains and localized workflows.</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<!-- Scenario 1 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md shadow-lg">
<div class="flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">E-Commerce &amp; D2C Brands</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Festive Peak Volume Management</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Absorb 15,000+ daily inquiries during Diwali and Big Billion Day sales over WhatsApp. Automatically resolves "Where is my order?", address updates before courier pickup, and instant wallet refunds without hiring temporary support contractors.
            </p>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col gap-1 font-code text-code text-xs">
<div class="flex justify-between">
<span class="text-outline">CHANNELS:</span>
<span class="text-on-surface">WhatsApp Cloud API, Shiprocket</span>
</div>
<div class="flex justify-between">
<span class="text-outline">AVG DEFLECTION:</span>
<span class="text-secondary font-bold">78% Tier-1 automated</span>
</div>
</div>
</div>
<!-- Scenario 2 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md shadow-lg">
<div class="flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">Fintech &amp; NBFC Lending</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Sovereign KYC &amp; Loan Servicing</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Guide loan applicants through localized KYC document requirements, EMI schedule inquiries, and repayment mandate reminders in Hindi, Marathi, or English with strict air-gapped banking-grade PII masking.
            </p>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col gap-1 font-code text-code text-xs">
<div class="flex justify-between">
<span class="text-outline">COMPLIANCE:</span>
<span class="text-on-surface">RBI Master Direction &amp; DPDP</span>
</div>
<div class="flex justify-between">
<span class="text-outline">SECURITY:</span>
<span class="text-primary font-bold">Private Subnet / On-Prem vLLM</span>
</div>
</div>
</div>
<!-- Scenario 3 -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md shadow-lg">
<div class="flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-tertiary uppercase tracking-wider">SaaS &amp; B2B Service Desks</span>
<h3 class="font-headline-md text-headline-md text-on-surface">Technical Triage &amp; Incident Dispatch</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Parse API log errors, guide onboarding developers through SDK integration steps, and route high-severity production outage tickets directly to on-call engineering rotations via Jira Service Management.
            </p>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col gap-1 font-code text-code text-xs">
<div class="flex justify-between">
<span class="text-outline">INTEGRATIONS:</span>
<span class="text-on-surface">Jira, GitHub, Slack Ops</span>
</div>
<div class="flex justify-between">
<span class="text-outline">MTTR IMPACT:</span>
<span class="text-tertiary font-bold">62% faster diagnostic triage</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- 9. TANGIBLE BUSINESS BENEFITS -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Operational Mechanics</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Measurable Operational Benefits</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Realistic structural enhancements achieved through deterministic automation.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">timer_off</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Elimination of Tier-1 Support Latency</h3>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
            Routine status, policy, and transactional lookups resolve within seconds at 2:00 AM or midday. Your skilled human support representatives stop copying tracking IDs and refocus solely on high-touch account management.
          </p>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px]">verified_user</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Standardized Policy Compliance</h3>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
            Prevent human fatigue errors where support representatives misquote cancellation fees or promise invalid refunds. Agents enforce identical business logic across 100,000 interactions without deviations.
          </p>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px]">trending_up</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Linear Scaling Without Headcount Creep</h3>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
            Scale from 2,000 daily tickets to 40,000 during marketing pushes without leasing floor space or hiring temporary shift workers. Your cost per ticket scales predictably with compute, not seats.
          </p>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-tertiary text-[24px]">sync_alt</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Continuous Knowledge Base Evolution</h3>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
            The platform surfaces recurring queries that lacked clear retrieval matches, alerting product and documentation managers to user pain points before they become broad dissatisfaction trends.
          </p>
</div>
</div>
</div>
</section>
<!-- 10. TECH STACK & INTEGRATION ECOSYSTEM -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Sovereign Tech Foundation</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Technology &amp; Integration Ecosystem</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Composed exclusively of production-proven enterprise runtimes and connectors.</p>
</div>
<!-- Core Engine Logos/Badges Grid -->
<div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-space-sm">
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-1">
<span class="material-symbols-outlined text-secondary text-[24px]">schema</span>
<span class="font-label-md text-label-md text-on-surface">LangGraph</span>
<span class="font-code text-code text-[11px] text-outline">State Engine</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-1">
<span class="material-symbols-outlined text-primary text-[24px]">neurology</span>
<span class="font-label-md text-label-md text-on-surface">Llama 3.3</span>
<span class="font-code text-code text-[11px] text-outline">vLLM 70B</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-1">
<span class="material-symbols-outlined text-secondary text-[24px]">translate</span>
<span class="font-label-md text-label-md text-on-surface">Sarvam AI</span>
<span class="font-code text-code text-[11px] text-outline">IndicLID</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-1">
<span class="material-symbols-outlined text-tertiary text-[24px]">database</span>
<span class="font-label-md text-label-md text-on-surface">Qdrant</span>
<span class="font-code text-code text-[11px] text-outline">Vector DB</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-1">
<span class="material-symbols-outlined text-secondary text-[24px]">rocket_launch</span>
<span class="font-label-md text-label-md text-on-surface">FastAPI</span>
<span class="font-code text-code text-[11px] text-outline">Async Core</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-1">
<span class="material-symbols-outlined text-primary text-[24px]">memory</span>
<span class="font-label-md text-label-md text-on-surface">Redis Cluster</span>
<span class="font-code text-code text-[11px] text-outline">State Cache</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col items-start lg:items-center justify-center text-left lg:text-center gap-1">
<span class="material-symbols-outlined text-secondary text-[24px]">deployed_code</span>
<span class="font-label-md text-label-md text-on-surface">Docker / K8s</span>
<span class="font-code text-code text-[11px] text-outline">ap-south-1</span>
</div>
</div>
<!-- Native CRM & Systems Connectors -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md">
<span class="font-label-lg text-label-lg text-on-surface uppercase tracking-wider">Pre-Engineered CRM &amp; Commerce Integrations</span>
<div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-space-sm font-label-md text-label-md text-on-surface-variant">
<div class="p-space-sm rounded bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">forum</span>
<span>WhatsApp Cloud</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">cloud</span>
<span>Salesforce CRM</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">headset_mic</span>
<span>Zendesk Support</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">support</span>
<span>Freshdesk Suite</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">shopping_bag</span>
<span>Shopify / REST</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">corporate_fare</span>
<span>SAP S/4HANA</span>
</div>
</div>
</div>
</div>
</section>
<!-- 11. 4-STAGE IMPLEMENTATION PROCESS -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Implementation Roadmap</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">4-Week Production Deployment Timeline</h2>
<p class="font-body-md text-body-md text-on-surface-variant">From historical audit to sovereign, air-gapped production roll-out.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm relative">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">WEEK 01</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Support Audit &amp; Intent Taxonomy</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Ingest and sanitize 6 months of historical helpdesk tickets to cluster top customer intents, identify policy edge cases, and define API authentication requirements.
          </p>
<div class="mt-auto pt-space-xs font-code text-code text-xs text-outline">Deliverable: Intent Topology Matrix</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm relative">
<span class="font-label-md text-label-md text-primary uppercase tracking-widest">WEEK 02</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Guardrails &amp; Dialect Tuning</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Inject brand tone guidelines, establish PII filter regex patterns, configure Pydantic schemas, and fine-tune multilingual routing for regional Hinglish nuances.
          </p>
<div class="mt-auto pt-space-xs font-code text-code text-xs text-outline">Deliverable: LangGraph Agent Scaffold</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm relative">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">WEEK 03</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Air-Gapped In-VPC Staging</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Deploy models and databases strictly into your AWS Mumbai or Azure India VPC. Execute 500+ automated adversarial penetration and red-teaming stress tests.
          </p>
<div class="mt-auto pt-space-xs font-code text-code text-xs text-outline">Deliverable: VPC Security Audit Report</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm relative">
<span class="font-label-md text-label-md text-tertiary uppercase tracking-widest">WEEK 04</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Shadow Mode &amp; Live Cutover</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Run agents in silent shadow mode alongside human support teams to validate answers, followed by gradual 10% to 100% traffic shifting to full production.
          </p>
<div class="mt-auto pt-space-xs font-code text-code text-xs text-outline">Deliverable: Full Sovereign Go-Live</div>
</div>
</div>
</div>
</section>
<!-- 12. DATA SECURITY & DPDP COMPLIANCE -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin bg-surface-container-low rounded-2xl p-space-lg md:p-space-xl shadow-2xl relative overflow-hidden">
<!-- Glow Decorator -->
<div class="absolute top-0 right-0 w-80 h-80 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center relative z-10">
<div class="lg:col-span-8 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs text-secondary font-label-md text-label-md uppercase tracking-wider">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
<span>Indian Regulatory Compliance Framework</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Architected for Total DPDP Act 2023 Sovereignty
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Never risk cross-border data leakage or regulatory scrutiny. Our deployments operate strictly within client-owned, air-gapped Indian cloud regions with granular PII sanitization.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md pt-space-xs">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">Local In-Country Residency (AWS ap-south-1 / Azure Central India)</span>
</div>
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">Automated Aadhaar / PAN / Phone Ingress Masking</span>
</div>
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">Zero Data Retention on Third-Party Foreign Servers</span>
</div>
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">Immutable Role-Based Audit Logging for Statutory Inquiries</span>
</div>
</div>
</div>
<div class="lg:col-span-4 bg-surface-container rounded-xl p-space-md flex flex-col gap-space-sm font-code text-code">
<span class="text-xs text-secondary uppercase font-bold tracking-wider">// COMPLIANCE CHECKLIST</span>
<div class="flex items-center justify-between text-xs py-1">
<span class="text-on-surface-variant">DPDP Act (India)</span>
<span class="text-emerald-400 font-bold">CERTIFIED</span>
</div>
<div class="flex items-center justify-between text-xs py-1">
<span class="text-on-surface-variant">ISO/IEC 27001</span>
<span class="text-emerald-400 font-bold">COMPLIANT</span>
</div>
<div class="flex items-center justify-between text-xs py-1">
<span class="text-on-surface-variant">RBI Local Residency</span>
<span class="text-emerald-400 font-bold">100% IN-COUNTRY</span>
</div>
<div class="flex items-center justify-between text-xs py-1">
<span class="text-on-surface-variant">Data Rest Encryption</span>
<span class="text-primary font-bold">AES-256 KMS</span>
</div>
<div class="pt-space-xs text-[11px] text-outline">
            Full compliance documentation and bilateral NDAs executed prior to architecture access.
          </div>
</div>
</div>
</div>
</section>
<!-- 13. SIBLING AI SOLUTIONS & CORE SERVICES -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Ecosystem Expansion</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Sibling Enterprise AI Solutions</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Explore adjacent modular systems designed to integrate into a unified sovereign enterprise backbone.</p>
</div>
<a class="text-secondary font-label-md text-label-md hover:underline inline-flex items-center gap-1" href="{{ route('solutions') }}">
<span>View All 9 Solution Blueprints</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
<a class="p-space-lg rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-space-md group" href="{{ route('solutions.customer-support') }}">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[28px] group-hover:scale-110 transition-transform">phone_in_talk</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI Voice Assistants</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Real-time low-latency Indian vernacular IVR and conversational outbound telephony.</p>
</div>
<span class="font-label-md text-label-md text-secondary flex items-center gap-1">
            Explore Solution <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
<a class="p-space-lg rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-space-md group" href="{{ route('solutions') }}#sales-automation">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-primary text-[28px] group-hover:scale-110 transition-transform">point_of_sale</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI Sales Automation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Inbound lead qualification, CRM enrichment, and automated B2B pipeline acceleration.</p>
</div>
<span class="font-label-md text-label-md text-primary flex items-center gap-1">
            Explore Solution <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
<a class="p-space-lg rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-space-md group" href="{{ route('solutions') }}#document-processing">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[28px] group-hover:scale-110 transition-transform">document_scanner</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI Document Processing</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">OCR and layout parsing for complex Indian tax invoices, GST filings, and bill-of-ladings.</p>
</div>
<span class="font-label-md text-label-md text-secondary flex items-center gap-1">
            Explore Solution <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
<a class="p-space-lg rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col justify-between gap-space-md group" href="{{ route('solutions') }}#process-automation">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-tertiary text-[28px] group-hover:scale-110 transition-transform">account_tree</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Business Process RPA</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Autonomous multi-agent orchestration of cross-departmental ERP and procurement workflows.</p>
</div>
<span class="font-label-md text-label-md text-tertiary flex items-center gap-1">
            Explore Solution <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</span>
</a>
</div>
</div>
</section>
<!-- 14. FREQUENTLY ASKED QUESTIONS -->
<section class="w-full bg-surface py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs text-left lg:text-center items-start lg:items-center">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Deep Technical FAQ</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Frequently Asked Questions</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Key technical and architectural considerations answered by our engineering team.</p>
</div>
<div class="flex flex-col gap-space-md">
<!-- FAQ 1 -->
<details class="group bg-surface-container-low rounded-xl p-space-md transition-all [&amp;_summary::-webkit-details-marker]:hidden">
<summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm text-on-surface select-none">
<span>Can this solution run completely inside our Indian AWS/Azure VPC without external API calls?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-300 group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-space-sm font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Yes, absolutely. We deploy self-hosted open-weights models (such as Llama 3.3 70B and Sarvam IndicLID) via optimized inference servers (vLLM/TGI) strictly on your dedicated GPU instances inside your private AWS Mumbai (ap-south-1) or Azure Central India VPC. No customer conversation text, tokens, or PII ever egresses outside your security boundary.
          </div>
</details>
<!-- FAQ 2 -->
<details class="group bg-surface-container-low rounded-xl p-space-md transition-all [&amp;_summary::-webkit-details-marker]:hidden">
<summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm text-on-surface select-none">
<span>How does the system handle mixed Hinglish and regional vernacular messages accurately?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-300 group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-space-sm font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Unlike standard English-centric LLMs that choke on romanized Indic syntax, our routing stage incorporates specialized language identification (Sarvam AI / IndicLID) alongside phonetic vocabulary mapping. The system parses the colloquial semantic intent rather than forcing literal word-by-word transliteration, preserving natural conversational flow.
          </div>
</details>
<!-- FAQ 3 -->
<details class="group bg-surface-container-low rounded-xl p-space-md transition-all [&amp;_summary::-webkit-details-marker]:hidden">
<summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm text-on-surface select-none">
<span>What happens if the AI agent encounters an ambiguous question or novel scenario?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-300 group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-space-sm font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Our LangGraph architecture is strictly deterministic. If knowledge retrieval similarity scores fall below the configurable confidence threshold (e.g., &lt;92%), or if customer sentiment drops below safety parameters, the workflow automatically bypasses speculative generation. It routes the active session directly into Zendesk/Freshdesk, arming your human agent with the transcript and suggested replies.
          </div>
</details>
<!-- FAQ 4 -->
<details class="group bg-surface-container-low rounded-xl p-space-md transition-all [&amp;_summary::-webkit-details-marker]:hidden">
<summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm text-on-surface select-none">
<span>How does the solution integrate with our existing Zendesk, Freshdesk, or Salesforce setup?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-300 group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-space-sm font-body-md text-body-md text-on-surface-variant leading-relaxed">
            We do not require you to replace your helpdesk software. The agentic system acts as a front-line proxy: handling WhatsApp, web chat, and portal queries directly. When escalation is triggered, it invokes native REST APIs to create or update tickets, assigns priority tags, and preserves full conversation telemetry within your existing agent workspace.
          </div>
</details>
<!-- FAQ 5 -->
<details class="group bg-surface-container-low rounded-xl p-space-md transition-all [&amp;_summary::-webkit-details-marker]:hidden">
<summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm text-on-surface select-none">
<span>What is the typical timeframe from initial contract to live production deployment?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-300 group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-space-sm font-body-md text-body-md text-on-surface-variant leading-relaxed">
            A standard enterprise deployment requires 4 weeks: Week 1 for historical ticket auditing and intent taxonomy; Week 2 for guardrails and integration connector scaffolding; Week 3 for in-VPC stress testing and red-teaming; and Week 4 for shadow mode evaluation followed by phased production cutover.
          </div>
</details>
</div>
</div>
</section>
<!-- 15. HIGH-CONVERTING ARCHITECTURE CONSULTATION CTA -->
<section class="w-full bg-surface-container-lowest py-space-xl" id="consultation-intake">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin bg-surface-container-low rounded-2xl p-space-lg md:p-space-xl shadow-2xl relative overflow-hidden">
<!-- Ambient Glow -->
<div class="absolute -bottom-24 -left-24 w-80 h-80 bg-secondary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center relative z-10">
<!-- Left Explanatory Column -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs text-secondary font-label-md text-label-md uppercase tracking-wider">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span>Direct Principal Architect Session</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Ready to Deploy Sovereign Customer Support Agents?
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Schedule a confidential 45-minute architecture feasibility consultation with our lead AI systems architects in Bengaluru. We review your current ticket volume, existing CRM architecture, and compute sizing.
          </p>
<div class="flex flex-col gap-space-sm pt-space-xs font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">handshake</span>
<span>Bilateral Non-Disclosure Agreement (NDA) before call</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">terminal</span>
<span>Custom GPU sizing &amp; inference latency projection report</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">verified</span>
<span>Zero sales pitch; 100% technical architecture review</span>
</div>
</div>
<div class="pt-space-md flex flex-col">
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Immediate Engineering Inquiry:</span>
<a class="font-code text-code text-secondary font-bold text-lg hover:underline" href="tel:+918049208100">
              +91 80 4920 8100
            </a>
</div>
</div>
<!-- Right Intake Form Column -->
<div class="lg:col-span-7 bg-surface-container rounded-xl p-space-lg flex flex-col gap-space-md shadow-xl">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Reserve Your Architecture Review</h3>
<form class="flex flex-col gap-space-md" onsubmit="event.preventDefault(); alert('Inquiry received. A senior AI architect will contact you within 4 business hours.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Full Name *</label>
<input class="px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline text-body-sm focus:outline-none focus:ring-1 focus:ring-secondary" placeholder="e.g. Vikramaditya Sharma" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Work Email *</label>
<input class="px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline text-body-sm focus:outline-none focus:ring-1 focus:ring-secondary" placeholder="vikram@enterprise.in" required="" type="email"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Current Support CRM / Channel</label>
<select class="px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-secondary">
<option value="zendesk">Zendesk / Intercom</option>
<option value="freshdesk">Freshdesk / Zoho Desk</option>
<option value="salesforce">Salesforce Service Cloud</option>
<option value="whatsapp">WhatsApp Business API Direct</option>
<option value="custom">Custom In-House Stack</option>
</select>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Monthly Support Ticket Volume</label>
<select class="px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-secondary">
<option value="tier1">&lt; 10,000 tickets/mo</option>
<option value="tier2">10,000 - 50,000 tickets/mo</option>
<option value="tier3">50,000 - 250,000 tickets/mo</option>
<option value="tier4">250,000+ tickets/mo (Scale)</option>
</select>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Deployment &amp; Sovereignty Preference</label>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-xs text-xs font-body-sm text-on-surface-variant pt-1">
<label class="flex items-center gap-2 p-2 rounded bg-surface-container-lowest cursor-pointer hover:text-on-surface">
<input checked="" class="accent-secondary" name="residency" type="radio"/>
<span>Air-Gapped AWS/Azure Mumbai VPC</span>
</label>
<label class="flex items-center gap-2 p-2 rounded bg-surface-container-lowest cursor-pointer hover:text-on-surface">
<input class="accent-secondary" name="residency" type="radio"/>
<span>On-Premise Private Bare-Metal</span>
</label>
</div>
</div>
<button class="w-full py-space-md rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_24px_rgba(115,87,255,0.45)] flex items-center justify-center gap-space-xs mt-space-xs" type="submit">
<span>Book Architecture Feasibility Session</span>
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
</button>
</form>
</div>
</div>
</div>
</section>
</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/solution-customer-support.js') }}"></script>
@endpush
