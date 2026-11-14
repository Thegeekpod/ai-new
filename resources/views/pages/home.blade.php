@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- SECTION 02: HERO SECTION WITH 3D NEURAL SWARM TOPOLOGY -->
<section class="relative w-full pt-6 pb-20 lg:pb-32 overflow-hidden">
<!-- Algorithmic Ambient Glow Backdrops -->
<div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[500px] bg-primary-container/15 rounded-full blur-[140px] pointer-events-none -z-10"></div>
<div class="absolute top-1/3 right-10 w-[450px] h-[450px] bg-secondary/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<!-- Pre-Title Badge -->
<div class="flex items-center justify-start mb-6">
<div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md shadow-sm">
<span class="text-base leading-none">🇮🇳</span>
<span class="tracking-wide">India’s Premier AI Development &amp; Automation Partner</span>
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-ping"></span>
</div>
</div>
<!-- Main Grid: Pitch & Dynamic Neural Centerpiece -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
<!-- Left Column: High-Impact Typography & Action -->
<div class="lg:col-span-7 flex flex-col text-left">
<h1 class="font-display text-display-mobile lg:text-display text-on-surface tracking-tight leading-tight">
            Build Smarter Businesses with <span class="bg-gradient-to-r from-primary via-primary-fixed to-secondary bg-clip-text text-transparent">Custom AI Solutions</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-6 leading-relaxed max-w-2xl mx-auto lg:mx-0">
            We help Indian startups, high-growth SMBs, and modern enterprises convert operational bottlenecks into autonomous engines with production-grade AI agents, workflow automation, and custom fine-tuned model architectures.
          </p>
<!-- Action Cluster -->
<div class="flex flex-col sm:flex-row items-center justify-start gap-4 mt-8">
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-space-xl py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-xl shadow-primary-container/25 hover:bg-primary hover:text-on-primary transition-all" href="#consultation" data-open-modal="consultation">
<span>Book a Free AI Consultation</span>
<span class="material-symbols-outlined text-sm font-bold">arrow_forward</span>
</a>
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-space-lg py-3.5 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:text-secondary hover:bg-surface-bright transition-all" href="#projects">
<span class="material-symbols-outlined text-lg text-secondary">explore</span>
<span>Discuss Your AI Project</span>
</a>
</div>
<!-- Micro Trust Proof Badges -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-12 pt-8 bg-surface-container-low/40 rounded-xl p-4">
<div class="flex flex-col items-start">
<span class="font-display text-headline-sm text-secondary font-bold">50+</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">AI Solutions Shipped</span>
</div>
<div class="flex flex-col items-start">
<span class="font-display text-headline-sm text-primary font-bold">40–70%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Efficiency Gain</span>
</div>
<div class="flex flex-col items-start">
<span class="font-display text-headline-sm text-secondary-fixed font-bold">3-Week</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">MVP Delivery Cycle</span>
</div>
<div class="flex flex-col items-start">
<span class="font-display text-headline-sm text-on-surface font-bold">100%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Data Sovereignty</span>
</div>
</div>
</div>
<!-- Right Column: Visual Centerpiece (Neural Swarm Dashboard & Active Architecture) -->
<div class="lg:col-span-5 relative w-full flex items-center justify-center">
<div class="relative w-full max-w-lg rounded-2xl bg-surface-container-low p-5 shadow-2xl overflow-hidden">
<!-- Header bar of Neural Hub -->
<div class="flex items-center justify-between pb-4 mb-4 bg-surface-container-lowest/50 -mx-5 -mt-5 px-5 pt-4">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-error inline-block"></span>
<span class="w-3 h-3 rounded-full bg-secondary-container inline-block"></span>
<span class="w-3 h-3 rounded-full bg-secondary inline-block"></span>
<span class="ml-2 font-code text-code text-on-surface-variant">mesh-node-india-south-01</span>
</div>
<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-secondary/10 text-secondary font-label-md text-label-md">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span> LIVE
              </span>
</div>
<!-- SVG Neural Topology Network -->
<div class="relative w-full h-56 flex items-center justify-center bg-surface-container-lowest rounded-xl overflow-hidden">
<svg class="w-full h-full text-surface-container-highest" fill="none" viewbox="0 0 400 220" xmlns="http://www.w3.org/2000/svg">
<!-- Grid Lines -->
<path d="M0 55 H400 M0 110 H400 M0 165 H400" stroke="currentColor" stroke-dasharray="3 3" stroke-opacity="0.15"></path>
<path d="M100 0 V220 M200 0 V220 M300 0 V220" stroke="currentColor" stroke-dasharray="3 3" stroke-opacity="0.15"></path>
<!-- Glowing Dynamic Connection Paths -->
<path d="M60 110 Q 130 30, 200 110 T 340 110" fill="none" stroke="#7357ff" stroke-opacity="0.7" stroke-width="2"></path>
<path d="M60 110 Q 130 190, 200 110 T 340 110" fill="none" stroke="#45dff0" stroke-opacity="0.8" stroke-width="2"></path>
<path d="M200 110 L 200 35 M200 110 L 200 185" stroke="#c8bfff" stroke-dasharray="4 4" stroke-opacity="0.5" stroke-width="1.5"></path>
<!-- Core Hubs -->
<circle cx="60" cy="110" fill="#102033" r="14" stroke="#45dff0" stroke-width="2"></circle>
<circle cx="60" cy="110" fill="#45dff0" r="5"></circle>
<circle cx="200" cy="110" fill="#1b2b3e" r="22" stroke="#7357ff" stroke-width="3"></circle>
<circle cx="200" cy="110" fill="#c8bfff" r="8"></circle>
<circle cx="340" cy="110" fill="#102033" r="14" stroke="#45dff0" stroke-width="2"></circle>
<circle cx="340" cy="110" fill="#45dff0" r="5"></circle>
<!-- Peripheral Agent Swarm Nodes -->
<circle cx="200" cy="35" fill="#1b2b3e" r="9" stroke="#bac6e9" stroke-width="1.5"></circle>
<circle cx="200" cy="185" fill="#1b2b3e" r="9" stroke="#bac6e9" stroke-width="1.5"></circle>
</svg>
<!-- Absolute Tag on Central Mesh -->
<div class="absolute top-3 left-3 bg-surface-container-high/90 backdrop-blur-md px-2.5 py-1 rounded text-on-surface font-label-md text-label-md shadow">
                Hybrid RAG + Multi-Agent Swarm
              </div>
</div>
<!-- Floating Telemetry Pills -->
<div class="grid grid-cols-2 gap-2.5 mt-4">
<div class="p-2.5 rounded-lg bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-base">smart_toy</span>
<span class="font-body-sm text-body-sm text-on-surface">Agent State</span>
</div>
<span class="font-code text-code text-secondary font-semibold">Active (99.8%)</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-base">speed</span>
<span class="font-body-sm text-body-sm text-on-surface">P95 Latency</span>
</div>
<span class="font-code text-code text-primary font-semibold">14ms</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-tertiary text-base">memory</span>
<span class="font-body-sm text-body-sm text-on-surface">Foundation</span>
</div>
<span class="font-code text-code text-on-surface font-semibold">LLaMA 3.1 70B</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-base">shield_lock</span>
<span class="font-body-sm text-body-sm text-on-surface">VPC Isolation</span>
</div>
<span class="font-code text-code text-secondary font-semibold">Protected</span>
</div>
</div>
<!-- Active Output Terminal Feed -->
<div class="mt-4 p-3 bg-surface-container-lowest rounded-lg font-code text-code text-on-surface-variant flex items-center gap-2 truncate">
<span class="text-secondary">&gt;</span>
<span class="text-on-surface truncate">dispatch_agent: Orchestrating CRM sync via India-South region...</span>
<span class="w-1.5 h-3 bg-secondary animate-pulse ml-auto shrink-0"></span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 03: TECHNOLOGY & MODEL ECOSYSTEM -->
<section class="w-full py-16 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin text-left lg:text-center">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Ecosystem Engineering</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
        Engineered Across the World’s Leading AI Foundations
      </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 max-w-2xl mx-auto">
        We architect vendor-agnostic, secure AI pipelines integrating state-of-the-art open and closed foundation models with hyperscale infrastructure.
      </p>
<div class="inline-block mt-2 font-body-sm text-body-sm text-outline">
        *Architected with industry foundation models; independent engineering &amp; deployment firm.
      </div>
<!-- Models & Frameworks Ticker Grid -->
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3 mt-10">
<div class="p-3.5 rounded-xl bg-surface-container flex flex-col items-center justify-center gap-1.5 transition-transform hover:-translate-y-1 shadow-sm">
<span class="material-symbols-outlined text-secondary text-2xl">neurology</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">OpenAI (GPT-4o)</span>
<span class="font-code text-[11px] text-on-surface-variant">Closed LLM</span>
</div>
<div class="p-3.5 rounded-xl bg-surface-container flex flex-col items-center justify-center gap-1.5 transition-transform hover:-translate-y-1 shadow-sm">
<span class="material-symbols-outlined text-primary text-2xl">cognition</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Claude 3.5 Sonnet</span>
<span class="font-code text-[11px] text-on-surface-variant">Anthropic</span>
</div>
<div class="p-3.5 rounded-xl bg-surface-container flex flex-col items-center justify-center gap-1.5 transition-transform hover:-translate-y-1 shadow-sm">
<span class="material-symbols-outlined text-secondary-container text-2xl">hub</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Meta LLaMA 3.1</span>
<span class="font-code text-[11px] text-on-surface-variant">Open Weights</span>
</div>
<div class="p-3.5 rounded-xl bg-surface-container flex flex-col items-center justify-center gap-1.5 transition-transform hover:-translate-y-1 shadow-sm">
<span class="material-symbols-outlined text-tertiary text-2xl">bolt</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Gemini 1.5 Pro</span>
<span class="font-code text-[11px] text-on-surface-variant">Google AI</span>
</div>
<div class="p-3.5 rounded-xl bg-surface-container flex flex-col items-center justify-center gap-1.5 transition-transform hover:-translate-y-1 shadow-sm">
<span class="material-symbols-outlined text-primary-fixed-dim text-2xl">account_tree</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">LangGraph &amp; CrewAI</span>
<span class="font-code text-[11px] text-on-surface-variant">Agent Orchestration</span>
</div>
<div class="p-3.5 rounded-xl bg-surface-container flex flex-col items-center justify-center gap-1.5 transition-transform hover:-translate-y-1 shadow-sm">
<span class="material-symbols-outlined text-secondary text-2xl">dataset</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">Pinecone &amp; Qdrant</span>
<span class="font-code text-[11px] text-on-surface-variant">Vector Retrieval</span>
</div>
<div class="p-3.5 rounded-xl bg-surface-container flex flex-col items-center justify-center gap-1.5 transition-transform hover:-translate-y-1 shadow-sm">
<span class="material-symbols-outlined text-primary text-2xl">cloud_sync</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">AWS Bedrock &amp; GCP</span>
<span class="font-code text-[11px] text-on-surface-variant">Enterprise Infra</span>
</div>
</div>
</div>
</section>
<!-- SECTION 04: BUSINESS CHALLENGES WE SOLVE -->
<section class="w-full py-20 lg:py-28 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-16">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">The Bottleneck Solvers</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          Bridging the AI Adoption Gap for Indian Businesses
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          Most enterprises run into fragmented experiments, unpredictable token bills, or unintegrated prototypes. We engineer hard ROI into everyday enterprise operations.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
<!-- Challenge 1 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-error mb-6">
<span class="material-symbols-outlined text-2xl">hourglass_disabled</span>
</div>
<span class="font-label-md text-label-md text-error tracking-wider uppercase">Pain Point 01</span>
<h3 class="font-headline-md text-headline-md text-on-surface mt-1">High Manual Overhead &amp; Repetitive Workflows</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
              Teams waste hundreds of human hours every month parsing vendor PDFs, manual billing reconciliation, and syncing mismatched ERP reports.
            </p>
</div>
<div class="mt-8 pt-6 bg-surface-container/50 -mx-8 -mb-8 p-8 rounded-b-2xl">
<div class="flex items-center gap-2 text-secondary font-label-md text-label-md uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-sm">check_circle</span> Our Solved Architecture
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Autonomous agentic RPA workflows that self-extract, validate, cross-match, and write directly into SAP/Tally/Zoho without manual intervention.
            </p>
</div>
</div>
<!-- Challenge 2 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary text-2xl mb-6">
<span class="material-symbols-outlined">rocket_launch</span>
</div>
<span class="font-label-md text-label-md text-primary tracking-wider uppercase">Pain Point 02</span>
<h3 class="font-headline-md text-headline-md text-on-surface mt-1">Slow Product Engineering &amp; Time-to-Market</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
              Founders lose market momentum waiting 6–9 months for internal dev teams to figure out model orchestration, token limits, and vector databases.
            </p>
</div>
<div class="mt-8 pt-6 bg-surface-container/50 -mx-8 -mb-8 p-8 rounded-b-2xl">
<div class="flex items-center gap-2 text-primary font-label-md text-label-md uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-sm">check_circle</span> Our Solved Architecture
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Full-lifecycle 3-Week MVP delivery cycles. We hand over production-grade, scalable full-stack code ready for investor demos and pilot onboarding.
            </p>
</div>
</div>
<!-- Challenge 3 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-secondary text-2xl mb-6">
<span class="material-symbols-outlined">forum</span>
</div>
<span class="font-label-md text-label-md text-secondary tracking-wider uppercase">Pain Point 03</span>
<h3 class="font-headline-md text-headline-md text-on-surface mt-1">Fragmented WhatsApp &amp; Vernacular Interactions</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
              Standard SaaS chatbots fail miserably when Indian end-users query in Hinglish, Tamil, Telugu, or send unstructured WhatsApp voice notes.
            </p>
</div>
<div class="mt-8 pt-6 bg-surface-container/50 -mx-8 -mb-8 p-8 rounded-b-2xl">
<div class="flex items-center gap-2 text-secondary font-label-md text-label-md uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-sm">check_circle</span> Our Solved Architecture
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Omnichannel voice + text conversational AI trained on 12+ Indian regional dialects with native WhatsApp Business API webhooks and CRM sync.
            </p>
</div>
</div>
<!-- Challenge 4 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-secondary-fixed text-2xl mb-6">
<span class="material-symbols-outlined">savings</span>
</div>
<span class="font-label-md text-label-md text-secondary-fixed tracking-wider uppercase">Pain Point 04</span>
<h3 class="font-headline-md text-headline-md text-on-surface mt-1">Data Privacy &amp; Exploding API Billing</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
              Sending sensitive corporate or customer documents to public US endpoints violates Indian DPDP regulations and racks up runaway OpenAI token bills.
            </p>
</div>
<div class="mt-8 pt-6 bg-surface-container/50 -mx-8 -mb-8 p-8 rounded-b-2xl">
<div class="flex items-center gap-2 text-secondary-fixed font-label-md text-label-md uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-sm">check_circle</span> Our Solved Architecture
            </div>
<p class="font-body-sm text-body-sm text-on-surface">
              Self-hosted open weights (LLaMA/Mistral) on local Indian cloud zones (AWS Mumbai/Azure Central India) slashing inference costs by up to 60%.
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 05: WHAT WE BUILD (CORE SOLUTION ARCHETYPES) -->
<section class="w-full py-20 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
<div>
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Engineered Capabilities</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
            What We Build: Intelligent Software That Drives Real ROI
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-4 md:mt-0 max-w-md">
          Bespoke AI architectures designed for high throughput, strict enterprise compliance, and low-latency response times.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Solution 1 -->
<div class="p-6 rounded-2xl bg-surface-container flex flex-col justify-between group hover:bg-surface-container-high transition-colors">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-secondary mb-4 group-hover:bg-secondary group-hover:text-on-secondary transition-colors">
<span class="material-symbols-outlined text-2xl">schema</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous AI Agents &amp; Swarms</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Multi-agent frameworks orchestrated via LangGraph &amp; CrewAI with tool-calling capabilities, recursive memory, web scraping, and automated decision branches.
            </p>
</div>
<div class="mt-6 pt-4 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">LangGraph</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Python</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Tool Calling</span>
</div>
</div>
<!-- Solution 2 -->
<div class="p-6 rounded-2xl bg-surface-container flex flex-col justify-between group hover:bg-surface-container-high transition-colors">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary mb-4 group-hover:bg-primary group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-2xl">mark_chat_read</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Intelligent Conversational Bots</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Omnichannel multilingual conversational interfaces integrated with WhatsApp Business API, Telegram, and web apps with zero hallucinations via RAG.
            </p>
</div>
<div class="mt-6 pt-4 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">WhatsApp API</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Whisper</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Vernacular TTS</span>
</div>
</div>
<!-- Solution 3 -->
<div class="p-6 rounded-2xl bg-surface-container flex flex-col justify-between group hover:bg-surface-container-high transition-colors">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-secondary-fixed mb-4 group-hover:bg-secondary-fixed group-hover:text-on-secondary-fixed transition-colors">
<span class="material-symbols-outlined text-2xl">analytics</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Custom Enterprise AI Systems</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Predictive models, semantic search across millions of internal documents, intelligent document understanding (IDU), and automated compliance engines.
            </p>
</div>
<div class="mt-6 pt-4 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Hybrid RAG</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">OCR Pipelines</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">FastAPI</span>
</div>
</div>
<!-- Solution 4 -->
<div class="p-6 rounded-2xl bg-surface-container flex flex-col justify-between group hover:bg-surface-container-high transition-colors">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-tertiary mb-4 group-hover:bg-tertiary group-hover:text-on-tertiary transition-colors">
<span class="material-symbols-outlined text-2xl">precision_manufacturing</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">End-to-End Workflow Automation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Self-healing data automation pipelines connecting ERP, CRM, marketing suites, and logistics software with enterprise n8n and event-driven microservices.
            </p>
</div>
<div class="mt-6 pt-4 flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">n8n Enterprise</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Kafka / SQS</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Zapier Hooks</span>
</div>
</div>
<!-- Solution 5 (Span 2 on large for asymmetric balance) -->
<div class="p-6 rounded-2xl bg-gradient-to-br from-surface-container to-surface-container-high md:col-span-2 flex flex-col justify-between group">
<div>
<div class="flex items-center justify-between mb-4">
<div class="w-12 h-12 rounded-xl bg-primary-container flex items-center justify-center text-on-primary-container">
<span class="material-symbols-outlined text-2xl">auto_awesome_motion</span>
</div>
<span class="px-3 py-1 rounded-full bg-secondary/10 text-secondary font-label-md text-label-md">Turnkey Venture Engine</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI SaaS Products &amp; MVPs</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed max-w-xl">
              Turnkey multi-tenant SaaS engineering for innovators. From auth, Razorpay/Stripe billing, and tenant data isolation to token-consumption throttles and clean customer UI. We launch your AI product in under 4 weeks.
            </p>
</div>
<div class="mt-6 pt-4 flex flex-wrap items-center justify-between gap-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Next.js 14</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">PostgreSQL</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Razorpay/Stripe</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-code text-code">Token Throttling</span>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary hover:underline" href="#consultation" data-open-modal="consultation">
              Launch Your SaaS MVP <span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 06: SIX CORE SERVICES -->
<section class="w-full py-20 lg:py-28 bg-surface" id="services">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-16">
<span class="font-label-lg text-label-lg text-primary tracking-widest uppercase">Deep Domain Expertise</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          Comprehensive AI Engineering Services
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          From executive strategic advisory to production multi-agent coding and cloud VPC hardening.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Service 1 -->
<div class="p-8 rounded-2xl bg-surface-container-low flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center justify-between mb-4">
<span class="font-code text-code text-secondary">01 // ADVISORY</span>
<span class="material-symbols-outlined text-secondary">psychology_alt</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI Consulting &amp; Strategy Roadmap</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Feasibility audits, tech stack selection, data governance frameworks, ROI models, and step-by-step implementation playbooks for your board.
            </p>
<ul class="mt-4 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>Technical Feasibility Audit</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>Cloud &amp; GPU Cost Forecast</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>Data Governance &amp; Compliance</li>
</ul>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary mt-8 hover:text-primary transition-colors" href="#consultation" data-open-modal="consultation">
            Explore Service <span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
<!-- Service 2 -->
<div class="p-8 rounded-2xl bg-surface-container-low flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center justify-between mb-4">
<span class="font-code text-code text-primary">02 // AGENTS</span>
<span class="material-symbols-outlined text-primary">smart_toy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Agent &amp; Swarm Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Design and deployment of goal-oriented multi-agent swarms using LangGraph and CrewAI capable of autonomous research, verification, and database commits.
            </p>
<ul class="mt-4 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary"></span>Multi-Agent Hierarchy Systems</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary"></span>Deterministic Fallback Safeguards</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary"></span>Memory &amp; Vector Embeddings</li>
</ul>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary mt-8 hover:text-secondary transition-colors" href="#consultation" data-open-modal="consultation">
            Explore Service <span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
<!-- Service 3 -->
<div class="p-8 rounded-2xl bg-surface-container-low flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center justify-between mb-4">
<span class="font-code text-code text-secondary-fixed">03 // AUTOMATION</span>
<span class="material-symbols-outlined text-secondary-fixed">sync_alt</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Enterprise Workflow Automation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Transforming complex multi-department human processes into self-running pipelines with zero human error and sub-second execution speeds.
            </p>
<ul class="mt-4 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed"></span>Self-Hosted n8n Architecture</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed"></span>CRM &amp; ERP Automated Ingestion</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed"></span>Real-time Telemetry &amp; Alerts</li>
</ul>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary-fixed mt-8 hover:text-secondary transition-colors" href="#consultation" data-open-modal="consultation">
            Explore Service <span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
<!-- Service 4 -->
<div class="p-8 rounded-2xl bg-surface-container-low flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center justify-between mb-4">
<span class="font-code text-code text-tertiary">04 // FINE-TUNING</span>
<span class="material-symbols-outlined text-tertiary">tune</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Custom Model &amp; Fine-Tuning</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              LoRA and QLoRA fine-tuning of open-weights models (LLaMA, Mistral, Qwen) on your confidential enterprise datasets with domain vernacular grounding.
            </p>
<ul class="mt-4 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>Synthetic Dataset Generation</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>GPU Quantization (AWQ/GGUF)</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>On-Premise Deployment Specs</li>
</ul>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-tertiary mt-8 hover:text-secondary transition-colors" href="#consultation" data-open-modal="consultation">
            Explore Service <span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
<!-- Service 5 -->
<div class="p-8 rounded-2xl bg-surface-container-low flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center justify-between mb-4">
<span class="font-code text-code text-primary-fixed-dim">05 // SAAS DEV</span>
<span class="material-symbols-outlined text-primary-fixed-dim">rocket</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI SaaS Product Engineering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              End-to-end full stack development for AI products: high-performance vector retrieval backends, clean modern frontend UX, and Stripe/Razorpay billing.
            </p>
<ul class="mt-4 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-fixed-dim"></span>Multi-Tenant DB Schemas</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-fixed-dim"></span>Real-Time Streaming Responses</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary-fixed-dim"></span>Usage Analytics Dashboard</li>
</ul>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-fixed-dim mt-8 hover:text-secondary transition-colors" href="#consultation" data-open-modal="consultation">
            Explore Service <span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
<!-- Service 6 -->
<div class="p-8 rounded-2xl bg-surface-container-low flex flex-col justify-between shadow-sm">
<div>
<div class="flex items-center justify-between mb-4">
<span class="font-code text-code text-secondary">06 // INTEGRATION</span>
<span class="material-symbols-outlined text-secondary">cable</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Legacy System &amp; API Integration</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 leading-relaxed">
              Injecting cutting-edge AI cognition directly into existing legacy databases, SAP, Tally, Zoho CRM, Salesforce, and core proprietary mainframe architectures.
            </p>
<ul class="mt-4 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>Zero-Downtime Migration</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>Custom REST &amp; GraphQL Middleware</li>
<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>Audit Trails &amp; Observability</li>
</ul>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary mt-8 hover:text-primary transition-colors" href="#consultation" data-open-modal="consultation">
            Explore Service <span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
</div>
</div>
</section>
<!-- SECTION 07: SOLUTIONS BY BUSINESS FUNCTION (INTERACTIVE TABS) -->
<section class="w-full py-20 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-12">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Cross-Functional Power</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          Tailored AI for Every Business Function
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          Deploy modular AI workers directly where your business spends the highest operational expenditure.
        </p>
</div>
<!-- Functional Tabs (Pure CSS & JS Driven) -->
<div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-10" id="func-tabs">
<button class="func-tab-btn active px-4 py-2 rounded-lg bg-primary-container text-on-primary-container font-label-md text-label-md transition-all" onclick="switchFunction('sales')" type="button">Sales &amp; Outreach</button>
<button class="func-tab-btn px-4 py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all" onclick="switchFunction('marketing')" type="button">Marketing &amp; Growth</button>
<button class="func-tab-btn px-4 py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all" onclick="switchFunction('support')" type="button">Customer Support</button>
<button class="func-tab-btn px-4 py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all" onclick="switchFunction('finance')" type="button">Finance &amp; Ops</button>
<button class="func-tab-btn px-4 py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface font-label-md text-label-md transition-all" onclick="switchFunction('operations')" type="button">Supply Chain &amp; Legal</button>
</div>
<!-- Tab Content Area -->
<div class="bg-surface-container p-6 sm:p-10 rounded-2xl shadow-sm">
<!-- Sales Content -->
<div class="func-panel grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" id="func-sales">
<div class="lg:col-span-6">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Function Matrix</span>
<h3 class="font-headline-lg text-headline-sm sm:text-headline-md text-on-surface mt-2">Autonomous B2B Sales &amp; Pipeline Accelerators</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed">
              Equip your sales organization with AI SDRs that research prospect tech stacks, construct personalized hyper-relevant hooks, clean CRM databases continuously, and alert account executives the moment intent spikes.
            </p>
<div class="grid grid-cols-2 gap-4 mt-6">
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-secondary font-bold">3.2x</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Increase in qualified demo bookings</p>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-primary font-bold">100%</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Autonomous CRM hygiene &amp; logging</p>
</div>
</div>
</div>
<div class="lg:col-span-6 bg-surface-container-lowest p-6 rounded-xl font-code text-code space-y-3">
<div class="text-on-surface-variant">// Pipeline Execution Spec: Sales Agent</div>
<div class="text-secondary">&gt; inbound_lead: "CTO at Series-A Fintech, Mumbai"</div>
<div class="text-primary-fixed-dim">&gt; enrichment_node: Fetched LinkedIn data, GitHub activity, 2024 tech stack</div>
<div class="text-on-surface">&gt; draft_proposal: Personalized pitch focusing on DPDP compliance generated in 420ms</div>
<div class="text-secondary">&gt; status: Scheduled WhatsApp follow-up via verified business green tick webhook</div>
</div>
</div>
<!-- Marketing Content -->
<div class="func-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" id="func-marketing">
<div class="lg:col-span-6">
<span class="font-label-md text-label-md text-primary tracking-widest uppercase">Function Matrix</span>
<h3 class="font-headline-lg text-headline-sm sm:text-headline-md text-on-surface mt-2">Programmatic Marketing &amp; Dynamic Vernacular Ad Engine</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed">
              Automatically generate hundreds of multivariate ad creatives and localized copy variations in Hindi, Hinglish, Marathi, and Kannada. Continuous automated A/B testing on Meta and Google Ads APIs.
            </p>
<div class="grid grid-cols-2 gap-4 mt-6">
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-primary font-bold">65%</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Reduction in Creative Production Cost</p>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-secondary font-bold">8+</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Indian Languages Supported Natively</p>
</div>
</div>
</div>
<div class="lg:col-span-6 bg-surface-container-lowest p-6 rounded-xl font-code text-code space-y-3">
<div class="text-on-surface-variant">// Marketing Swarm State</div>
<div class="text-primary">&gt; input_brief: Festive Season Sale Campaign</div>
<div class="text-on-surface">&gt; generate: 40 localized copy variants across tier-2 Indian geographies</div>
<div class="text-secondary">&gt; safety_guardrail: Brand voice integrity validated. Zero trademark conflicts</div>
<div class="text-secondary-fixed">&gt; status: Auto-published to Meta Ad Manager sandbox</div>
</div>
</div>
<!-- Customer Support Content -->
<div class="func-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" id="func-support">
<div class="lg:col-span-6">
<span class="font-label-md text-label-md text-secondary-fixed tracking-widest uppercase">Function Matrix</span>
<h3 class="font-headline-lg text-headline-sm sm:text-headline-md text-on-surface mt-2">24/7 Omnichannel Vernacular Support Co-pilots</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed">
              Empower your customers to query order statuses, refund calculations, and troubleshooting tips directly over WhatsApp and voice notes. Smart ticket deflection resolves 70%+ inquiries without human agents.
            </p>
<div class="grid grid-cols-2 gap-4 mt-6">
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-secondary font-bold">78%</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">First-Contact Resolution Rate</p>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-primary font-bold">&lt; 30s</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Average WhatsApp Resolution Time</p>
</div>
</div>
</div>
<div class="lg:col-span-6 bg-surface-container-lowest p-6 rounded-xl font-code text-code space-y-3">
<div class="text-on-surface-variant">// WhatsApp Support Live Webhook</div>
<div class="text-secondary">&gt; inbound_audio: 14s voice note in Hinglish</div>
<div class="text-on-surface">&gt; whisper_transcribe: "Bhaiya mera parcel Indiranagar kab tak aayega?"</div>
<div class="text-primary-fixed-dim">&gt; erp_lookup: Order #IN-8890 is Out for Delivery (Rider: Ramesh)</div>
<div class="text-secondary">&gt; reply_sent: Audio + WhatsApp text notification sent back in 1.2s</div>
</div>
</div>
<!-- Finance Content -->
<div class="func-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" id="func-finance">
<div class="lg:col-span-6">
<span class="font-label-md text-label-md text-tertiary tracking-widest uppercase">Function Matrix</span>
<h3 class="font-headline-lg text-headline-sm sm:text-headline-md text-on-surface mt-2">Zero-Error Financial Reconciliation &amp; Anomaly Detection</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed">
              Parse disparate vendor invoices, match purchase orders with Indian GST e-invoices, detect suspicious vendor duplicate billings, and generate automated real-time cash flow runway forecasts.
            </p>
<div class="grid grid-cols-2 gap-4 mt-6">
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-tertiary font-bold">99.9%</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">GST &amp; Line-Item Data Accuracy</p>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-secondary font-bold">12 Days</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Saved Each Month on Month-End Close</p>
</div>
</div>
</div>
<div class="lg:col-span-6 bg-surface-container-lowest p-6 rounded-xl font-code text-code space-y-3">
<div class="text-on-surface-variant">// Finance Agent Processing Spec</div>
<div class="text-tertiary">&gt; file_stream: 120 PDF vendor bills received at ap@company.in</div>
<div class="text-on-surface">&gt; ocr_agent: Extracted GSTIN, HSN codes, IGST/CGST breakdown</div>
<div class="text-error">&gt; anomaly_flag: Invoice #4489 duplicate detected (Match ID: #4120)</div>
<div class="text-secondary">&gt; tally_sync: 119 verified entries pushed to Tally Prime API</div>
</div>
</div>
<!-- Operations Content -->
<div class="func-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-center" id="func-operations">
<div class="lg:col-span-6">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Function Matrix</span>
<h3 class="font-headline-lg text-headline-sm sm:text-headline-md text-on-surface mt-2">Supply Chain Forecasting &amp; Regulatory Contract Auditing</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-4 leading-relaxed">
              Monitor inventory drift across Indian fulfilment dark stores, predict replenishment triggers before stockouts hit, and automatically highlight high-risk clauses in vendor agreements.
            </p>
<div class="grid grid-cols-2 gap-4 mt-6">
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-secondary font-bold">28%</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Reduction in Inventory Holding Costs</p>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-high">
<span class="font-display text-headline-sm text-primary font-bold">90%</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Faster Vendor NDA &amp; SLA Review</p>
</div>
</div>
</div>
<div class="lg:col-span-6 bg-surface-container-lowest p-6 rounded-xl font-code text-code space-y-3">
<div class="text-on-surface-variant">// Supply Chain Watchdog Stream</div>
<div class="text-secondary">&gt; inventory_status: Bengaluru Hub SKU #9901 below buffer threshold</div>
<div class="text-on-surface">&gt; forecast_module: Weather delay projected on Mumbai-Blr corridor (+36h)</div>
<div class="text-secondary-fixed">&gt; auto_reorder: Purchase order triggered to secondary Hosur supplier</div>
<div class="text-on-surface-variant">&gt; status: Fulfilled autonomously without warehouse stoppage</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 08: INDUSTRY SOLUTIONS (SPECIALIZED DOMAIN BLUEPRINTS) -->
<section class="w-full py-20 lg:py-28 bg-surface" id="industries">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-16">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Targeted Blueprints</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          Domain-Trained AI Solutions for Key Indian Sectors
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          Configured specifically for regional regulations, local languages, compliance mandates, and operational realities.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- 1. Healthcare -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined">health_and_safety</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Healthcare &amp; HealthTech</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              ABDM (Ayushman Bharat Digital Mission) compliant patient intake, prescription OCR, diagnostic report summarization, and clinical scheduling assistants.
            </p>
</div>
<div class="mt-6 pt-4 border-t-0 flex items-center justify-between">
<span class="font-code text-code text-on-surface-variant">HIPAA / ABDM Ready</span>
<span class="material-symbols-outlined text-secondary text-sm">verified</span>
</div>
</div>
<!-- 2. E-Commerce & Retail -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary mb-4">
<span class="material-symbols-outlined">shopping_bag</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">E-Commerce &amp; Quick Commerce</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Vernacular voice search, catalog auto-tagging with multimodal LLMs, dynamic inventory pricing, and automated WhatsApp cart abandonment workflows.
            </p>
</div>
<div class="mt-6 pt-4 border-t-0 flex items-center justify-between">
<span class="font-code text-code text-on-surface-variant">ONDC / Shopify Ready</span>
<span class="material-symbols-outlined text-primary text-sm">verified</span>
</div>
</div>
<!-- 3. Education & EdTech -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-secondary-fixed mb-4">
<span class="material-symbols-outlined">school</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Education &amp; EdTech</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Personalized 1:1 vernacular tutoring bots, automated assignment grading, syllabus question generators, and dynamic concept quiz engines.
            </p>
</div>
<div class="mt-6 pt-4 border-t-0 flex items-center justify-between">
<span class="font-code text-code text-on-surface-variant">CBSE / State Board Aligned</span>
<span class="material-symbols-outlined text-secondary-fixed text-sm">verified</span>
</div>
</div>
<!-- 4. Real Estate & PropTech -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-tertiary mb-4">
<span class="material-symbols-outlined">domain</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Real Estate &amp; PropTech</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              WhatsApp bot for site-visit scheduling, micro-market pricing estimates, automated tenant background verification, and lease agreement extraction.
            </p>
</div>
<div class="mt-6 pt-4 border-t-0 flex items-center justify-between">
<span class="font-code text-code text-on-surface-variant">RERA Compliant Data</span>
<span class="material-symbols-outlined text-tertiary text-sm">verified</span>
</div>
</div>
<!-- 5. Manufacturing & Logistics -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary-fixed-dim mb-4">
<span class="material-symbols-outlined">local_shipping</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Manufacturing &amp; Logistics</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Predictive machine maintenance, route optimization across tier-2/3 Indian highways, computer vision automated defect quality check, and e-way bill OCR.
            </p>
</div>
<div class="mt-6 pt-4 border-t-0 flex items-center justify-between">
<span class="font-code text-code text-on-surface-variant">IoT &amp; Vision Ready</span>
<span class="material-symbols-outlined text-primary-fixed-dim text-sm">verified</span>
</div>
</div>
<!-- 6. Legal & Professional Services -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-secondary mb-4">
<span class="material-symbols-outlined">gavel</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Legal &amp; Professional Services</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Commercial lease summarization, regulatory compliance audits (DPDP &amp; SEBI), smart due-diligence data rooms, and case-law semantic search.
            </p>
</div>
<div class="mt-6 pt-4 border-t-0 flex items-center justify-between">
<span class="font-code text-code text-on-surface-variant">Zero-Data Retention</span>
<span class="material-symbols-outlined text-secondary text-sm">verified</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 09: FEATURED PROJECTS & PORTFOLIO CASE STUDIES -->
<section class="w-full py-20 bg-surface-container-lowest" id="projects">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
<div>
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Verified Outcomes</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
            Proven Business Impact: Case Studies
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-4 md:mt-0 max-w-md">
          Explore how Indian high-growth tech ventures leverage our engineering to slash cycle times and unlock real bottom-line returns.
        </p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Case Study 1 -->
<div class="rounded-2xl bg-surface-container overflow-hidden flex flex-col shadow-sm">
<div class="h-48 w-full bg-surface-container-high relative overflow-hidden flex items-center justify-center">
<div class="absolute inset-0 bg-gradient-to-t from-surface-container to-transparent z-10"></div>
<img class="w-full h-full object-cover" data-alt="A modern hyper-automated fulfillment warehouse with digital telemetry overlays, showing glowing blue logistics vectors and tracking displays, Bangalore tech hub aesthetic, cinematic dark contrast" src="{{ asset('images/assets/img_035e18f719.png') }}"/>
<div class="absolute top-4 left-4 z-20 px-3 py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur font-label-md text-label-md text-secondary">
              QuickCommerce Logistics
            </div>
</div>
<div class="p-6 flex flex-col flex-1 justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">10,000+ Daily Order Dispatch Bot</h3>
<div class="mt-4 space-y-3">
<div>
<span class="font-label-md text-label-md text-error uppercase tracking-wider block">The Challenge</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Manual driver dispatch created peak-hour delays and 2,500 daily phone calls between hub managers and riders in Mumbai &amp; Bengaluru.</p>
</div>
<div>
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider block">The Solution</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">LangGraph autonomous dispatch agent paired with a low-latency WhatsApp driver bot for automated batch assignments and turn-by-turn route alerts.</p>
</div>
</div>
</div>
<div class="mt-6 pt-4 bg-surface-container-low p-4 rounded-xl">
<span class="font-code text-code text-on-surface-variant block mb-1">Delivered Metrics</span>
<div class="flex items-center justify-between">
<div>
<div class="font-display text-headline-sm text-secondary font-bold">42%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Faster Dispatch</div>
</div>
<div>
<div class="font-display text-headline-sm text-on-surface font-bold">-68%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Manual Calls</div>
</div>
</div>
</div>
</div>
</div>
<!-- Case Study 2 -->
<div class="rounded-2xl bg-surface-container overflow-hidden flex flex-col shadow-sm">
<div class="h-48 w-full bg-surface-container-high relative overflow-hidden flex items-center justify-center">
<div class="absolute inset-0 bg-gradient-to-t from-surface-container to-transparent z-10"></div>
<img class="w-full h-full object-cover" data-alt="Fintech digital underwriting workspace with sleek holographic financial analytics, glowing purple graphs, modern Indian fintech office vibe, dark mode ultra high definition" src="{{ asset('images/assets/img_d4f9fffd46.png') }}"/>
<div class="absolute top-4 left-4 z-20 px-3 py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur font-label-md text-label-md text-primary">
              FinTech &amp; NBFC
            </div>
</div>
<div class="p-6 flex flex-col flex-1 justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Loan Underwriting &amp; Bank Statement OCR</h3>
<div class="mt-4 space-y-3">
<div>
<span class="font-label-md text-label-md text-error uppercase tracking-wider block">The Challenge</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">72-hour turnaround time for manual bank statement analysis and income verification for MSME uncollateralized credit lines.</p>
</div>
<div>
<span class="font-label-md text-label-md text-primary uppercase tracking-wider block">The Solution</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Hybrid Claude 3.5 Sonnet extraction pipeline with local Tesseract OCR fallback and automated creditworthiness scoring agent.</p>
</div>
</div>
</div>
<div class="mt-6 pt-4 bg-surface-container-low p-4 rounded-xl">
<span class="font-code text-code text-on-surface-variant block mb-1">Delivered Metrics</span>
<div class="flex items-center justify-between">
<div>
<div class="font-display text-headline-sm text-primary font-bold">4 Min</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Cycle Time (vs 72h)</div>
</div>
<div>
<div class="font-display text-headline-sm text-on-surface font-bold">99.4%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Audit Precision</div>
</div>
</div>
</div>
</div>
</div>
<!-- Case Study 3 -->
<div class="rounded-2xl bg-surface-container overflow-hidden flex flex-col shadow-sm">
<div class="h-48 w-full bg-surface-container-high relative overflow-hidden flex items-center justify-center">
<div class="absolute inset-0 bg-gradient-to-t from-surface-container to-transparent z-10"></div>
<img class="w-full h-full object-cover" data-alt="Sophisticated software engineer monitoring multiple SaaS AI copilot dashboards, vibrant violet ambient lighting, futuristic clean setup, Cyber City Gurgaon background" src="{{ asset('images/assets/img_02668013fe.png') }}"/>
<div class="absolute top-4 left-4 z-20 px-3 py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur font-label-md text-label-md text-secondary-fixed">
              B2B SaaS Founder
            </div>
</div>
<div class="p-6 flex flex-col flex-1 justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Context-Aware In-App AI Copilot</h3>
<div class="mt-4 space-y-3">
<div>
<span class="font-label-md text-label-md text-error uppercase tracking-wider block">The Challenge</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">High user drop-off during onboarding for an analytics SaaS platform due to steep configuration learning curves.</p>
</div>
<div>
<span class="font-label-md text-label-md text-secondary-fixed uppercase tracking-wider block">The Solution</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Embedded contextual AI assistant fine-tuned on application docs and schema that guides users with step-by-step auto-clicks and query builders.</p>
</div>
</div>
</div>
<div class="mt-6 pt-4 bg-surface-container-low p-4 rounded-xl">
<span class="font-code text-code text-on-surface-variant block mb-1">Delivered Metrics</span>
<div class="flex items-center justify-between">
<div>
<div class="font-display text-headline-sm text-secondary-fixed font-bold">3.4x</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">User Activation</div>
</div>
<div>
<div class="font-display text-headline-sm text-on-surface font-bold">-54%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Time to First Value</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 10: WHY CHOOSE US -->
<section class="w-full py-20 lg:py-28 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-16">
<span class="font-label-lg text-label-lg text-primary tracking-widest uppercase">The Agency Advantage</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          Why Forward-Thinking Indian Companies Choose Us
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          We are not a run-of-the-mill outsourcing shop. We are senior AI architects and systems engineers committed to your competitive moat.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Pillar 1 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-start">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-secondary mb-6">
<span class="material-symbols-outlined text-2xl">code_blocks</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">100% Custom Architecture</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
            Zero cookie-cutter wrappers or no-code lock-in. We build clean, extensible Python and TypeScript codebases that your internal teams can own, audit, and scale.
          </p>
</div>
<!-- Pillar 2 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-start">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary mb-6">
<span class="material-symbols-outlined text-2xl">shield</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Data Sovereignty &amp; Privacy</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
            Your proprietary datasets never train public foundation models. We deploy within your private enterprise VPCs (AWS Mumbai / Azure Central) adhering to Indian DPDP requirements.
          </p>
</div>
<!-- Pillar 3 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-start">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-secondary-fixed mb-6">
<span class="material-symbols-outlined text-2xl">speed</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Rapid MVP to Production Scale</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
            Agile, high-velocity engineering sprints. We put functional, user-tested AI solutions in your hands in weeks, helping you validate fast and conserve runway.
          </p>
</div>
<!-- Pillar 4 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-start">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-tertiary mb-6">
<span class="material-symbols-outlined text-2xl">trending_up</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Business-First Unit Economics</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
            We relentlessly optimize token caching, context window compression, and model routing to ensure your AI features boast healthy, profitable unit margins.
          </p>
</div>
<!-- Pillar 5 (Span 2 for desktop balance) -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm md:col-span-2 flex flex-col justify-start">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-secondary mb-6">
<span class="material-symbols-outlined text-2xl">support_agent</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Post-Launch SLA &amp; Continuous Drift Monitoring</h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-3 leading-relaxed">
            Production AI models degrade over time without supervision. We provide end-to-end telemetry, automated hallucination detection, prompt evaluation pipelines, and scheduled periodic re-tuning so your system stays pristine.
          </p>
</div>
</div>
</div>
</section>
<!-- SECTION 11: 6-STEP DEVELOPMENT METHODOLOGY -->
<section class="w-full py-20 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-16">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">The Delivery Engine</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          From Vision to Production: Our Proven 6-Step Framework
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          A structured engineering discipline that eliminates guesswork, controls scope creep, and ensures reliable outcomes.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
<!-- Step 1 -->
<div class="p-5 rounded-2xl bg-surface-container flex flex-col justify-between">
<div>
<span class="font-display text-headline-md text-secondary font-bold">01</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-2">Discover</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              3-day deep dive to audit your workflows, analyze data readiness, calculate ROI targets, and define success metrics.
            </p>
</div>
<span class="mt-4 font-code text-code text-secondary">Week 1</span>
</div>
<!-- Step 2 -->
<div class="p-5 rounded-2xl bg-surface-container flex flex-col justify-between">
<div>
<span class="font-display text-headline-md text-primary font-bold">02</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-2">Strategize</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Model selection matrix (open vs closed), cloud infra sizing, prompt schema architecture, and security design.
            </p>
</div>
<span class="mt-4 font-code text-code text-primary">Week 1.5</span>
</div>
<!-- Step 3 -->
<div class="p-5 rounded-2xl bg-surface-container flex flex-col justify-between">
<div>
<span class="font-display text-headline-md text-secondary-fixed font-bold">03</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-2">Prototype</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Rapid Proof of Concept (POC) delivered in 10 days to benchmark accuracy, latency, and business logic feasibility.
            </p>
</div>
<span class="mt-4 font-code text-code text-secondary-fixed">Week 2</span>
</div>
<!-- Step 4 -->
<div class="p-5 rounded-2xl bg-surface-container flex flex-col justify-between">
<div>
<span class="font-display text-headline-md text-tertiary font-bold">04</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-2">Develop</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Full-stack production development, agent state machines, vector database indexing, and API integrations.
            </p>
</div>
<span class="mt-4 font-code text-code text-tertiary">Weeks 3–4</span>
</div>
<!-- Step 5 -->
<div class="p-5 rounded-2xl bg-surface-container flex flex-col justify-between">
<div>
<span class="font-display text-headline-md text-primary-fixed-dim font-bold">05</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-2">Deploy</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Private VPC deployment, staging stress tests, load balancing, Redis caching layers, and automated telemetry alerts.
            </p>
</div>
<span class="mt-4 font-code text-code text-primary-fixed-dim">Week 5</span>
</div>
<!-- Step 6 -->
<div class="p-5 rounded-2xl bg-surface-container flex flex-col justify-between">
<div>
<span class="font-display text-headline-md text-secondary font-bold">06</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-2">Optimize</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
              Continuous drift observation, RLHF from live end-user feedback, and routine token cost minimization sprints.
            </p>
</div>
<span class="mt-4 font-code text-code text-secondary">Ongoing</span>
</div>
</div>
</div>
</section>
<!-- SECTION 12: TECH STACK MATRIX -->
<section class="w-full py-20 lg:py-28 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-16">
<span class="font-label-lg text-label-lg text-primary tracking-widest uppercase">Infrastructure</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          Modern, Scalable Enterprise AI Tech Stack
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          We use industry-standard libraries and cloud-native services that ensure horizontal scalability and zero vendor lock-in.
        </p>
</div>
<div class="space-y-6">
<!-- Category 1 -->
<div class="p-6 rounded-2xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
<div class="lg:w-1/4">
<h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">smart_toy</span>
              LLMs &amp; Foundations
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Multi-modal &amp; reasoning engines</p>
</div>
<div class="lg:w-3/4 flex flex-wrap gap-2">
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">OpenAI GPT-4o</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Claude 3.5 Sonnet</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Meta LLaMA 3.1 (8B/70B/405B)</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Mistral Large &amp; Codestral</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Google Gemini 1.5 Pro</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">DeepSeek V2.5</span>
</div>
</div>
<!-- Category 2 -->
<div class="p-6 rounded-2xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
<div class="lg:w-1/4">
<h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-primary">hub</span>
              Agent Frameworks
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Stateful reasoning &amp; tools</p>
</div>
<div class="lg:w-3/4 flex flex-wrap gap-2">
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">LangGraph</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">CrewAI Enterprise</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">LlamaIndex (Advanced RAG)</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Microsoft AutoGen</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Semantic Kernel</span>
</div>
</div>
<!-- Category 3 -->
<div class="p-6 rounded-2xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
<div class="lg:w-1/4">
<h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-secondary-fixed">database</span>
              Vector Databases
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">High dimensional similarity search</p>
</div>
<div class="lg:w-3/4 flex flex-wrap gap-2">
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Pinecone Serverless</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Qdrant Self-Hosted</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">pgvector (PostgreSQL)</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Weaviate</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Milvus Enterprise</span>
</div>
</div>
<!-- Category 4 -->
<div class="p-6 rounded-2xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
<div class="lg:w-1/4">
<h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-tertiary">cloud</span>
              Cloud &amp; GPU Infra
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Indian compute zones &amp; clusters</p>
</div>
<div class="lg:w-3/4 flex flex-wrap gap-2">
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">AWS SageMaker &amp; Bedrock</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Azure AI Studio</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">GCP Vertex AI</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">RunPod Serverless</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Docker &amp; K8s</span>
</div>
</div>
<!-- Category 5 -->
<div class="p-6 rounded-2xl bg-surface-container-low flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
<div class="lg:w-1/4">
<h3 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-primary-fixed-dim">integration_instructions</span>
              Full-Stack &amp; Logic
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Enterprise web &amp; event brokers</p>
</div>
<div class="lg:w-3/4 flex flex-wrap gap-2">
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Python (FastAPI / Celery)</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">TypeScript / Next.js 14</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">n8n Enterprise Automation</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Redis Cache &amp; PubSub</span>
<span class="px-3.5 py-1.5 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">Razorpay Webhooks</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 13: DEDICATED STARTUP SOLUTIONS -->
<section class="w-full py-20 bg-gradient-to-b from-surface-container-lowest via-surface-container-low to-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="p-8 sm:p-12 rounded-3xl bg-surface-container relative overflow-hidden shadow-xl">
<div class="max-w-3xl relative z-10">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary/15 text-secondary font-label-md text-label-md mb-6">
<span class="material-symbols-outlined text-base">bolt</span> Dedicated Founder Fast-Track
          </div>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface">
            Fast-Track AI Solutions for Indian Founders &amp; Startups
          </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-4 leading-relaxed">
            Building in the Indian startup ecosystem requires extreme velocity, investor-grade architecture, and strict burn-rate discipline. We act as your specialized technical co-founder team.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-8">
<div class="p-4 rounded-xl bg-surface-container-lowest/80 backdrop-blur">
<span class="material-symbols-outlined text-secondary text-2xl mb-2">timer</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">3-Week MVP</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">From idea to live clickable pilot in 21 calendar days.</p>
</div>
<div class="p-4 rounded-xl bg-surface-container-lowest/80 backdrop-blur">
<span class="material-symbols-outlined text-primary text-2xl mb-2">payments</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">SaaS Engine</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Pre-built auth, billing &amp; token throttle modules.</p>
</div>
<div class="p-4 rounded-xl bg-surface-container-lowest/80 backdrop-blur">
<span class="material-symbols-outlined text-secondary-fixed text-2xl mb-2">supervisor_account</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Fractional CAIO</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Senior leadership for vendor audits and pitch calls.</p>
</div>
</div>
<div class="mt-8 flex flex-col sm:flex-row items-center gap-4">
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-space-xl py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary transition-all shadow-lg" href="#consultation" data-open-modal="consultation">
<span>Apply for 3-Week MVP Sprint</span>
<span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
<span class="font-body-sm text-body-sm text-on-surface-variant">Only 3 founder slots open each month.</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 14: TESTIMONIALS & TRUST -->
<section class="w-full py-20 lg:py-28 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center max-w-3xl mx-auto mb-16">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Verified Endorsements</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          What Founders and Business Leaders Say
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          Real feedback from visionary Indian operators who scaled operational margins with our AI engineering teams.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Testimonial 1 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-secondary mb-4">
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic leading-relaxed">
              "AI Consultant Agency took our manual verification queue in Bengaluru from 3 days down to 4 minutes flat. Their team knows both Indian regulatory nuances and cutting-edge agent pipelines inside out."
            </p>
</div>
<div class="mt-8 pt-4 flex items-center gap-3">
<div class="w-11 h-11 rounded-full bg-primary-container text-on-primary-container font-display font-bold flex items-center justify-center">
              AK
            </div>
<div>
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Anand Kulkarni</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">CTO, QuickPay FinTech (Mumbai)</div>
</div>
</div>
</div>
<!-- Testimonial 2 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-secondary mb-4">
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic leading-relaxed">
              "We were skeptical about deploying WhatsApp bots due to Hindi-English translation accuracy. The agency’s fine-tuned model solved it effortlessly. Our customer satisfaction shot up to 94%."
            </p>
</div>
<div class="mt-8 pt-4 flex items-center gap-3">
<div class="w-11 h-11 rounded-full bg-secondary text-on-secondary font-display font-bold flex items-center justify-center">
              PS
            </div>
<div>
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Pooja Sharma</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">VP Operations, BharatRetail (Delhi-NCR)</div>
</div>
</div>
</div>
<!-- Testimonial 3 -->
<div class="p-8 rounded-2xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-secondary mb-4">
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
<span class="material-symbols-outlined text-base">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic leading-relaxed">
              "In 3 weeks, they delivered a full multi-tenant SaaS MVP that helped us raise our $1.5M Seed round. Clean code, comprehensive documentation, and zero cloud billing surprises."
            </p>
</div>
<div class="mt-8 pt-4 flex items-center gap-3">
<div class="w-11 h-11 rounded-full bg-secondary-fixed text-on-secondary-fixed font-display font-bold flex items-center justify-center">
              VR
            </div>
<div>
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Vikram Roy</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Founder &amp; CEO, OptiRoute AI (Hyderabad)</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 15: LATEST AI INSIGHTS & RESOURCES -->
<section class="w-full py-20 bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
<div>
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Engineering Knowledge</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
            Actionable Insights on Enterprise AI &amp; Automation
          </h2>
</div>
<a class="font-label-lg text-label-lg text-secondary hover:underline mt-4 md:mt-0 flex items-center gap-1" href="#consultation" data-open-modal="consultation">
          Explore All Technical Deep-Dives <span class="material-symbols-outlined text-sm">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Article 1 -->
<div class="rounded-2xl bg-surface-container overflow-hidden flex flex-col group hover:bg-surface-container-high transition-colors shadow-sm">
<div class="h-44 w-full bg-surface-container-highest overflow-hidden relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Indian software engineering workspace with multiple glowing screens analyzing token usage metrics and operational cost curves, dark minimal neon styling" src="{{ asset('images/assets/img_17e1b0a3bd.png') }}"/>
</div>
<div class="p-6 flex flex-col flex-1 justify-between">
<div>
<div class="flex items-center gap-2 mb-2 font-code text-code text-secondary">
<span>Playbook</span> • <span>6 min read</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                How Indian SMBs Are Slashing Operational Costs with AI Agents in 2025
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                A tactical breakdown of multi-agent architectures replacing repetitive administrative workloads across Indian enterprises.
              </p>
</div>
<span class="font-label-md text-label-md text-secondary mt-6 flex items-center gap-1">
              Read Analysis <span class="material-symbols-outlined text-sm">arrow_forward</span>
</span>
</div>
</div>
<!-- Article 2 -->
<div class="rounded-2xl bg-surface-container overflow-hidden flex flex-col group hover:bg-surface-container-high transition-colors shadow-sm">
<div class="h-44 w-full bg-surface-container-highest overflow-hidden relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Futuristic startup blueprint diagram with glowing purple and cyan nodes depicting rapid software prototyping, high quality dark mode UI architecture" src="{{ asset('images/assets/img_e77114369d.png') }}"/>
</div>
<div class="p-6 flex flex-col flex-1 justify-between">
<div>
<div class="flex items-center gap-2 mb-2 font-code text-code text-primary">
<span>Founder Guide</span> • <span>8 min read</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                The Complete Guide to Building Production-Ready AI MVPs on a Budget
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                Why 90% of prototype wrappers fail to scale, and how to architect clean vector search pipelines without breaking seed funding.
              </p>
</div>
<span class="font-label-md text-label-md text-primary mt-6 flex items-center gap-1">
              Read Analysis <span class="material-symbols-outlined text-sm">arrow_forward</span>
</span>
</div>
</div>
<!-- Article 3 -->
<div class="rounded-2xl bg-surface-container overflow-hidden flex flex-col group hover:bg-surface-container-high transition-colors shadow-sm">
<div class="h-44 w-full bg-surface-container-highest overflow-hidden relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="WhatsApp conversational interface with multilingual neural translation streams, clean Indian tech UI concept with glowing cyan accents" src="{{ asset('images/assets/img_0b7b29db9f.png') }}"/>
</div>
<div class="p-6 flex flex-col flex-1 justify-between">
<div>
<div class="flex items-center gap-2 mb-2 font-code text-code text-secondary-fixed">
<span>Architecture</span> • <span>5 min read</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                WhatsApp AI Chatbots: Architecture, Compliance, and Vernacular Support
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                Handling audio messages, Hinglish idioms, Indian phone number privacy, and webhook auto-reconnection at scale.
              </p>
</div>
<span class="font-label-md text-label-md text-secondary-fixed mt-6 flex items-center gap-1">
              Read Analysis <span class="material-symbols-outlined text-sm">arrow_forward</span>
</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 16: FAQ ACCORDION -->
<section class="w-full py-20 lg:py-28 bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="text-left lg:text-center mb-16">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Clear Answers</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
          Frequently Asked Questions About AI Development
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-3">
          Everything founders and corporate technology leads need to know before initiating an AI project.
        </p>
</div>
<div class="space-y-4" id="faq-accordion">
<!-- FAQ 1 -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm">
<button class="w-full flex items-center justify-between text-left font-headline-sm text-headline-sm text-on-surface" onclick="toggleFaq(this)" type="button">
<span>How much does custom AI software development cost in India?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="faq-content hidden pt-4 text-on-surface-variant font-body-md text-body-md leading-relaxed">
            Costs vary based on complexity, data scale, and deployment requirements. A targeted 3-week AI MVP typically ranges between ₹2.5 Lakh to ₹6 Lakh ($3,000 - $7,000), while complex enterprise multi-agent workflows, on-premise model fine-tuning, and full-scale SaaS platforms range from ₹8 Lakh to ₹25+ Lakh. We provide transparent, fixed-scope proposals with zero hidden licensing surprises.
          </div>
</div>
<!-- FAQ 2 -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm">
<button class="w-full flex items-center justify-between text-left font-headline-sm text-headline-sm text-on-surface" onclick="toggleFaq(this)" type="button">
<span>How long does it take to build an AI MVP?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="faq-content hidden pt-4 text-on-surface-variant font-body-md text-body-md leading-relaxed">
            Our specialized startup sprint delivers a fully functioning, interactive proof-of-concept in just 10 to 14 days, followed by production hardening, authentication, and payment integration completed within 3 to 4 weeks.
          </div>
</div>
<!-- FAQ 3 -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm">
<button class="w-full flex items-center justify-between text-left font-headline-sm text-headline-sm text-on-surface" onclick="toggleFaq(this)" type="button">
<span>How do you guarantee the security and privacy of our proprietary business data?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="faq-content hidden pt-4 text-on-surface-variant font-body-md text-body-md leading-relaxed">
            We adhere strictly to enterprise data isolation principles. We execute mutual Non-Disclosure Agreements (NDAs) before discovery. All pipelines are configured with Zero Data Retention policies—public foundation model APIs are explicitly configured not to train on your prompts, and open weights models are hosted in your private VPC (AWS Mumbai/Azure India) under DPDP compliance.
          </div>
</div>
<!-- FAQ 4 -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm">
<button class="w-full flex items-center justify-between text-left font-headline-sm text-headline-sm text-on-surface" onclick="toggleFaq(this)" type="button">
<span>What is the difference between an AI chatbot and an autonomous AI agent?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="faq-content hidden pt-4 text-on-surface-variant font-body-md text-body-md leading-relaxed">
            A traditional chatbot simply answers user questions based on a fixed script or knowledge base search. An autonomous AI agent, however, can plan multi-step tasks, call external APIs, query live databases, make conditional decisions, self-correct errors, and execute workflows without manual human intervention.
          </div>
</div>
<!-- FAQ 5 -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm">
<button class="w-full flex items-center justify-between text-left font-headline-sm text-headline-sm text-on-surface" onclick="toggleFaq(this)" type="button">
<span>Can you integrate custom AI into our existing legacy software or ERP?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="faq-content hidden pt-4 text-on-surface-variant font-body-md text-body-md leading-relaxed">
            Yes. We regularly integrate AI intelligence into legacy databases, SAP, Tally Prime, Zoho CRM, Salesforce, custom SQL architectures, and bespoke internal portals via secured REST/GraphQL microservices or automated headless browser RPA agents.
          </div>
</div>
<!-- FAQ 6 -->
<div class="p-6 rounded-2xl bg-surface-container-low shadow-sm">
<button class="w-full flex items-center justify-between text-left font-headline-sm text-headline-sm text-on-surface" onclick="toggleFaq(this)" type="button">
<span>What kind of ongoing maintenance and model updates do you provide?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="faq-content hidden pt-4 text-on-surface-variant font-body-md text-body-md leading-relaxed">
            We provide structured monthly SLA packages covering real-time telemetry monitoring, automated prompt evaluation, token budget throttling, vector database re-indexing, hallucination prevention updates, and zero-downtime upgrades when newer foundation models release.
          </div>
</div>
</div>
</div>
</section>
<!-- SECTION 17: CONSULTATION & PROJECT ENQUIRY (HIGH-CONVERTING) -->
<section class="w-full py-20 lg:py-28 bg-surface-container-lowest relative overflow-hidden" id="consultation">
<!-- Ambient Gradient Aura -->
<div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-primary-container/15 rounded-full blur-[140px] pointer-events-none -z-10"></div>
<div class="absolute top-0 left-0 w-[400px] h-[400px] bg-secondary/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
<!-- Left: Value Prop & Direct Access Info -->
<div class="lg:col-span-5">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Start Building</span>
<h2 class="font-headline-lg text-headline-lg-mobile sm:text-headline-lg text-on-surface mt-2">
            Let’s Build Your AI Competitive Advantage
          </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-4 leading-relaxed">
            Share your project scope or business bottleneck. Receive an actionable architecture proposal and preliminary cost estimate within 24 hours.
          </p>
<!-- Direct Benefits Bullet Points -->
<div class="mt-8 space-y-4">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-xl mt-0.5">verified_user</span>
<div>
<h3 class="font-label-lg text-label-lg text-on-surface">30-Min Confidential Strategy Call</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Speak directly with senior AI systems architects, not commission-based sales reps.</p>
</div>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary text-xl mt-0.5">lock</span>
<div>
<h3 class="font-label-lg text-label-lg text-on-surface">Mutual NDA Before Discussion</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">We ensure your IP, workflow processes, and ideas are strictly protected by law.</p>
</div>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary-fixed text-xl mt-0.5">analytics</span>
<div>
<h3 class="font-label-lg text-label-lg text-on-surface">Feasibility &amp; ROI Analysis</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Clear evaluation of models, hosting options, and predicted month-over-month savings.</p>
</div>
</div>
</div>
<!-- Direct Advisory Hubs -->
<div class="mt-10 p-5 rounded-2xl bg-surface-container">
<span class="font-code text-code text-on-surface-variant uppercase tracking-wider block mb-3">Enterprise Hubs Across India</span>
<div class="space-y-2 text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> <strong>Bengaluru:</strong> 100ft Rd, Indiranagar</div>
<div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary"></span> <strong>Mumbai:</strong> BKC Cyber City</div>
<div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed"></span> <strong>Delhi-NCR:</strong> Golf Course Ext. Rd, Gurugram</div>
</div>
<div class="mt-4 pt-3 flex items-center justify-between text-body-sm">
<span class="text-on-surface">Hotline: 9:00 AM – 8:00 PM IST</span>
<span class="text-secondary font-code">hello@ai-consultant.agency</span>
</div>
</div>
</div>
<!-- Right: Consultation Form -->
<div class="lg:col-span-7">
<div class="p-8 sm:p-10 rounded-3xl bg-surface-container shadow-2xl relative">
<h3 class="font-headline-md text-headline-md text-on-surface">Schedule Discovery Session</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Fill out the brief below and our principal architect will reach out.</p>
<form class="mt-8 space-y-5" onsubmit="handleFormSubmit(event)" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Full Name *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm placeholder:text-outline-variant focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" placeholder="e.g. Vikram Sharma" required="" type="text"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Business Email *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm placeholder:text-outline-variant focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" placeholder="vikram@company.com" required="" type="email"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Company / Startup Name *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm placeholder:text-outline-variant focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" placeholder="e.g. FinScale Technologies" required="" type="text"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Phone / WhatsApp Number *</label>
<input class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm placeholder:text-outline-variant focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" placeholder="+91 98765 43210" required="" type="tel"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Primary Service Interest *</label>
<select class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary shadow-inner">
<option value="agent-swarms">AI Agent &amp; Multi-Agent Swarms</option>
<option value="custom-ai">Custom AI Enterprise Software</option>
<option value="workflow-automation">Workflow &amp; RPA Automation</option>
<option value="startup-mvp">3-Week Startup AI MVP</option>
<option value="chatbot">Vernacular WhatsApp Chatbots</option>
<option value="consulting">Strategic AI Advisory &amp; CAIO</option>
</select>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Timeline &amp; Budget Range</label>
<select class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary shadow-inner">
<option value="under-5l">₹2.5L – ₹5L (Rapid MVP / POC)</option>
<option value="5l-15l">₹5L – ₹15L (Production Workflow)</option>
<option value="15l-30l">₹15L – ₹30L (Enterprise Scale)</option>
<option value="30l-plus">₹30L+ (Custom LLM / Fine-Tuning)</option>
</select>
</div>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Brief Project Description / Bottleneck *</label>
<textarea class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm placeholder:text-outline-variant focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" placeholder="Describe your workflow challenges, existing systems (e.g. Postgres, Zoho, Shopify), and target outcomes..." required="" rows="4"></textarea>
</div>
<!-- NDA Requirement Checkbox -->
<div class="flex items-center gap-3 pt-2">
<input class="w-4 h-4 rounded bg-surface-container-high border-outline text-primary-container focus:ring-primary" id="nda" type="checkbox"/>
<label class="font-body-sm text-body-sm text-on-surface cursor-pointer select-none" for="nda">
                  Require Mutual NDA prior to project discussion
                </label>
</div>
<div class="pt-2">
<button class="w-full py-4 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary shadow-xl shadow-primary-container/30 transition-all flex items-center justify-center gap-2" type="submit">
<span>Schedule Free AI Consultation</span>
<span class="material-symbols-outlined text-base">send</span>
</button>
</div>
<div class="hidden p-3 rounded bg-secondary/15 text-secondary font-body-sm text-body-sm text-center" id="form-feedback">
                ✓ Thank you. Your inquiry has been routed to our Lead Solutions Architect. We will contact you within 24 hours.
              </div>
<div class="flex items-center justify-center gap-2 pt-2 text-outline font-body-sm text-[12px]">
<span class="material-symbols-outlined text-sm">lock</span>
                Your information is 100% confidential. No spam, ever.
              </div>
</form>
</div>
</div>
</div>
</div>
</section>
<!-- INLINE INTERACTIVE SCRIPTS -->

</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/home.js') }}"></script>
@endpush
