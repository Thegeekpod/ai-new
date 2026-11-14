@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/industry-ecommerce.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- Operational SLA & Protocol Bar -->
<section class="w-full bg-surface-container-lowest py-2.5">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col xl:flex-row items-start xl:items-center justify-between gap-space-sm text-body-sm">
<div class="flex flex-wrap items-center gap-space-xs text-on-surface-variant font-code text-code">
<span class="hover:text-primary transition-colors cursor-pointer">Home</span>
<span class="text-outline-variant">/</span>
<span class="hover:text-primary transition-colors cursor-pointer">Industries</span>
<span class="text-outline-variant">/</span>
<span class="text-secondary font-medium">E-Commerce &amp; Retail AI Solutions</span>
</div>
<div class="flex flex-wrap items-center gap-space-md font-code text-[11px] text-tertiary">
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-surface-container">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
<span>Vertical Blueprint: <strong class="text-on-surface">v2.8</strong></span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-surface-container">
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
<span>Festive Surge Ready: <strong class="text-on-surface">15,000+ QPS</strong></span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-surface-container">
<span class="material-symbols-outlined text-[14px] text-secondary">chat</span>
<span>WhatsApp Cloud API Native</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-surface-container">
<span class="material-symbols-outlined text-[14px] text-primary">verified_user</span>
<span>DPDP Act 2023 Air-Gapped (ap-south-1)</span>
</div>
</div>
</div>
</section>
<!-- Hero Section -->
<section class="relative w-full py-space-xl overflow-hidden bg-surface">
<div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-primary-container/10 blur-[100px] pointer-events-none"></div>
<div class="absolute top-1/2 -right-32 w-[30rem] h-[30rem] rounded-full bg-secondary/10 blur-[120px] pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center relative z-10">
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container-high w-fit shadow-sm">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Sovereign Agentic Commerce Engine</span>
</div>
<h1 class="font-display text-display text-on-surface tracking-tight leading-none">
          Autonomous <span class="text-transparent bg-clip-text bg-gradient-to-r from-secondary to-primary">Vernacular AI</span> for High-Scale Indian E-Commerce &amp; D2C Brands.
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
          Supercharge conversions, eliminate tier-1 support backlog, and crush RTO rates. We deploy sovereign multi-agent swarms over WhatsApp and Web that speak Hindi, Hinglish, Tamil, Telugu, and English — natively integrated with Shopify, WooCommerce, Unicommerce, and Shiprocket.
        </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="px-space-lg py-3 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg uppercase tracking-wider shadow-xl shadow-primary-container/20 hover:bg-inverse-primary transition-all flex items-center gap-2" href="#consultation-card">
<span>Schedule E-Commerce Feasibility Call</span>
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
</a>
<a class="px-space-lg py-3 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg uppercase tracking-wider hover:bg-surface-bright transition-all flex items-center gap-2" href="#architecture-topology">
<span>Inspect Architecture Blueprint</span>
<span class="material-symbols-outlined text-[18px]">south</span>
</a>
</div>
<div class="flex items-center gap-space-md pt-space-sm font-code text-code text-tertiary">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-secondary">cloud_done</span> AWS ap-south-1 Native</span>
<span class="text-outline-variant">•</span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">speed</span> Sub-Second Latency</span>
<span class="text-outline-variant">•</span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-secondary">lock</span> Zero Vendor Data Leak</span>
</div>
</div>
<!-- Hero Visual: Realtime Operational Telemetry -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="bg-surface-container rounded-xl p-space-lg shadow-xl relative overflow-hidden">
<div class="flex items-center justify-between pb-space-sm mb-space-sm border-b border-surface-container-highest">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md uppercase tracking-wider text-on-surface">Live Telemetry • Mumbai Node</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-lowest px-2 py-0.5 rounded">STATUS: OPTIMAL</span>
</div>
<div class="grid grid-cols-2 gap-space-md">
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col">
<div class="flex items-center justify-between text-tertiary mb-1">
<span class="font-label-md text-label-md">VERNACULAR LATENCY</span>
<span class="material-symbols-outlined text-[18px] text-secondary">bolt</span>
</div>
<span class="font-display text-headline-lg text-on-surface">&lt;380ms</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Token-to-audio streaming</span>
</div>
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col">
<div class="flex items-center justify-between text-tertiary mb-1">
<span class="font-label-md text-label-md">RTO REDUCTION</span>
<span class="material-symbols-outlined text-[18px] text-primary">trending_down</span>
</div>
<span class="font-display text-headline-lg text-secondary">42%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Via automated NDR flows</span>
</div>
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col">
<div class="flex items-center justify-between text-tertiary mb-1">
<span class="font-label-md text-label-md">FESTIVE CONCURRENCY</span>
<span class="material-symbols-outlined text-[18px] text-secondary">network_check</span>
</div>
<span class="font-display text-headline-lg text-on-surface">15,000+</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Concurrent active sessions</span>
</div>
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col">
<div class="flex items-center justify-between text-tertiary mb-1">
<span class="font-label-md text-label-md">IN-VPC RESIDENCY</span>
<span class="material-symbols-outlined text-[18px] text-primary">security</span>
</div>
<span class="font-display text-headline-lg text-primary">100%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1">Air-gapped ap-south-1</span>
</div>
</div>
<!-- Micro Terminal Output -->
<div class="mt-space-md p-space-sm bg-surface-container-lowest rounded-lg font-code text-code text-tertiary flex flex-col gap-1">
<div class="flex items-center justify-between text-[11px] text-on-surface-variant">
<span>AGENT TRACE LOG [WHATSAPP-RETAIL-ENGINE]</span>
<span class="text-secondary">ACTIVE</span>
</div>
<p class="text-on-surface text-[12px] truncate">&gt; [INGRESS] Dialect detected: Indic-Hinglish (confidence: 0.984)</p>
<p class="text-secondary text-[12px] truncate">&gt; [NDR-RESOLVER] Order #IN-89421 rescheduling slot • COD converted to UPI</p>
<p class="text-tertiary text-[12px] truncate">&gt; [WMS-SYNC] Shiprocket AWB 881293 updated in 122ms</p>
</div>
</div>
</div>
</div>
</section>
<!-- Industry Landscape & The High-Impact AI Opportunity -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Market Context • India E-Commerce Paradigm</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Deterministic Neural Engineering vs. Generic Chatbots</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Indian retail operates on thin margins stressed by massive Cash on Delivery (COD) percentages, return-to-origin logistical attrition, and rapid Tier-2/3/4 mobile internet penetration. Off-the-shelf LLM wrappers fail because they lack deterministic validation, contextual dialect processing, and bidirectional warehouse integration.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col gap-space-sm shadow-md">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">translate</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Tier 2/3/4 Vernacular Pivot</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Over 68% of new online shoppers in India interact via voice notes and mixed vernacular script (Hinglish, Tanglish). Standard rule-based bots drop off at code-switching junctions. Our Indic-tuned LLMs infer colloquial purchase intent natively.
          </p>
<div class="mt-auto pt-space-xs text-code font-code text-secondary text-code">IndicLID v2 • 99.1% Script Agnostic</div>
</div>
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col gap-space-sm shadow-md">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">local_shipping</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">The 30%+ RTO Tax</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Failed first-attempt deliveries cost Indian D2C brands upwards of $3.2 billion annually. Generic bots merely notify; our autonomous NDR agent contacts the buyer via WhatsApp within 4 minutes of a courier fail event to rectify incomplete street addresses or trigger instant UPI discounts.
          </p>
<div class="mt-auto pt-space-xs text-code font-code text-primary text-code">Automated Telephony • Razorpay UPI Hook</div>
</div>
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col gap-space-sm shadow-md">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">crisis_alert</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Diwali Scale Volatility</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            During major shopping events like Diwali and Great Republic Day, customer queries spike 14x over a 72-hour window. Hiring temp BPO staff creates training bottlenecks and poor sentiment. Multi-agent swarms autoscale dynamically to resolve 82% of WISMO requests without human touches.
          </p>
<div class="mt-auto pt-space-xs text-code font-code text-secondary text-code">Autoscaling Kubernetes Pods • Redis Caching</div>
</div>
</div>
</div>
</section>
<!-- 4 Major Operational Challenges in Indian E-Commerce We Solve -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary">Direct Interventions</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Engineered to Neutralize Indian Retail Bottlenecks</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Challenge 1 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary bg-surface-container-high px-2 py-0.5 rounded">CHALLENGE 01</span>
<span class="material-symbols-outlined text-secondary text-[24px]">record_voice_over</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Vernacular Code-Switching &amp; Hinglish Drop-Off</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Indian shoppers mix Romanized Hindi, regional phrasing, and English nouns within a single sentence (“Bhaiya XL size kurta blue color mein cod milega kya?”). Traditional keyword rule trees fail, causing cart abandonment rates exceeding 65% in Tier-2/3 geographies.
            </p>
</div>
<div class="mt-space-md p-space-md bg-surface-container-lowest rounded-lg">
<div class="font-label-md text-label-md text-secondary uppercase mb-1">Bharat Foundry Solution</div>
<p class="font-body-sm text-body-sm text-on-surface">
              Sarvam IndicLID + Fine-tuned LLaMA-3.3 70B pipeline with Pydantic intent enforcement. Classifies regional phonetics, identifies SKU intent deterministically, and presents multi-variant carousels in real time.
            </p>
</div>
</div>
<!-- Challenge 2 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary bg-surface-container-high px-2 py-0.5 rounded">CHALLENGE 02</span>
<span class="material-symbols-outlined text-primary text-[24px]">cancel</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">High Return-to-Origin (RTO) &amp; Fake Orders</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Unverified COD orders result in buyers rejecting packages at doorstep, unreachable phone numbers, or fraudulent competitor cart lockups. Courier reverse logistics costs obliterate D2C margins.
            </p>
</div>
<div class="mt-space-md p-space-md bg-surface-container-lowest rounded-lg">
<div class="font-label-md text-label-md text-primary uppercase mb-1">Bharat Foundry Solution</div>
<p class="font-body-sm text-body-sm text-on-surface">
              Neural Address Intelligence &amp; Autonomous NDR Bot. Cross-references pin code delivery reliability score, validates WhatsApp live location sharing, and offers instant 5% UPI discounts to convert COD into pre-paid.
            </p>
</div>
</div>
<!-- Challenge 3 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary bg-surface-container-high px-2 py-0.5 rounded">CHALLENGE 03</span>
<span class="material-symbols-outlined text-secondary text-[24px]">groups</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Festive Season Support Queue Implosion</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Diwali, Navratri, and flash sales trigger multi-hour ticket wait times on Freshdesk/Zendesk. 70% of messages are repetitive WISMO (“Where Is My Order?”) or modification requests that drown human agents.
            </p>
</div>
<div class="mt-space-md p-space-md bg-surface-container-lowest rounded-lg">
<div class="font-label-md text-label-md text-secondary uppercase mb-1">Bharat Foundry Solution</div>
<p class="font-body-sm text-body-sm text-on-surface">
              Zero-Wait Agentic WISMO Mesh. Directly polls WMS and 3PL courier APIs, outputs dynamic map tracking pins inside WhatsApp chat, and executes one-tap cancellations and refunds instantly.
            </p>
</div>
</div>
<!-- Challenge 4 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary bg-surface-container-high px-2 py-0.5 rounded">CHALLENGE 04</span>
<span class="material-symbols-outlined text-primary text-[24px]">hub</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface">Fragmented Inventory &amp; Courier Silos</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Customer support tools, Shopify storefronts, Unicommerce WMS, and multi-courier aggregators (Shiprocket, Delhivery, Bluedart) operate in decoupled databases, resulting in stock discrepancies and customer misinformation.
            </p>
</div>
<div class="mt-space-md p-space-md bg-surface-container-lowest rounded-lg">
<div class="font-label-md text-label-md text-primary uppercase mb-1">Bharat Foundry Solution</div>
<p class="font-body-sm text-body-sm text-on-surface">
              Unified LangGraph Agent Middleware. Bridges ERP, WMS, and courier webhooks into a coherent event-driven knowledge graph with sub-50ms cache verification via sovereign Redis infrastructure.
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- Core AI Solutions Designed for E-Commerce & Retail (6 Pillars) -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Modular Architecture</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">6 Core Autonomous Retail Capabilities</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Production-hardened micro-agents designed for rapid integration into existing tech stacks, maintaining full DPDP Act compliance and enterprise SLAs.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
<!-- Solution 1 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md group hover:bg-surface-container-high transition-all">
<div class="flex flex-col gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high group-hover:bg-primary-container flex items-center justify-center text-secondary group-hover:text-on-primary-container transition-colors">
<span class="material-symbols-outlined text-[22px]">smart_toy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Conversational WhatsApp Commerce</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              End-to-end shopping journeys via WhatsApp. Voice note queries in 10+ Indian languages converted to text, real-time catalog search via Qdrant, variant recommendations, and one-tap WhatsApp native pay.
            </p>
</div>
<div class="pt-space-md flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Whisper Indic</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">WhatsApp Payments</span>
</div>
</div>
<!-- Solution 2 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md group hover:bg-surface-container-high transition-all">
<div class="flex flex-col gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high group-hover:bg-secondary-container flex items-center justify-center text-primary group-hover:text-on-secondary-container transition-colors">
<span class="material-symbols-outlined text-[22px]">published_with_changes</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous NDR &amp; RTO Engine</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              When Delhivery or Shiprocket flags “Customer Unavailable” or “Wrong Address”, the agent immediately triggers an interactive WhatsApp dialogue to collect landmarks, reschedule times, or switch COD to prepaid.
            </p>
</div>
<div class="pt-space-md flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Shiprocket Webhook</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">42% Recovery Rate</span>
</div>
</div>
<!-- Solution 3 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md group hover:bg-surface-container-high transition-all">
<div class="flex flex-col gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high group-hover:bg-primary-container flex items-center justify-center text-secondary group-hover:text-on-primary-container transition-colors">
<span class="material-symbols-outlined text-[22px]">analytics</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Festive Demand Forecasting</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Neural time-series models factoring regional calendar festivals, micro-influencer virality, and warehouse logistics choke points to prevent stockouts and eliminate over-ordering of slow-moving inventory.
            </p>
</div>
<div class="pt-space-md flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Prophet + Chronos</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Multi-Node ERP Sync</span>
</div>
</div>
<!-- Solution 4 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md group hover:bg-surface-container-high transition-all">
<div class="flex flex-col gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high group-hover:bg-secondary-container flex items-center justify-center text-primary group-hover:text-on-secondary-container transition-colors">
<span class="material-symbols-outlined text-[22px]">image_search</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Multimodal Visual Search</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Allows shoppers to upload Instagram screenshots or outfit photos to discover visually identical or complementary products in your catalog, powered by high-dimensional vector embeddings with multi-tagging.
            </p>
</div>
<div class="pt-space-md flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">CLIP-Indic Vision</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Qdrant Vector DB</span>
</div>
</div>
<!-- Solution 5 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md group hover:bg-surface-container-high transition-all">
<div class="flex flex-col gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high group-hover:bg-primary-container flex items-center justify-center text-secondary group-hover:text-on-primary-container transition-colors">
<span class="material-symbols-outlined text-[22px]">support_agent</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI Support Swarm + Escalation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Full-lifecycle support solving WISMO, order amendments, return approvals, and refund status in under 15 seconds. High-frustration sentiments automatically transfer to human tier-2 agents with real-time intent summaries.
            </p>
</div>
<div class="pt-space-md flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">LangGraph Swarm</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Freshdesk / Kustomer API</span>
</div>
</div>
<!-- Solution 6 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md group hover:bg-surface-container-high transition-all">
<div class="flex flex-col gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high group-hover:bg-secondary-container flex items-center justify-center text-primary group-hover:text-on-secondary-container transition-colors">
<span class="material-symbols-outlined text-[22px]">security</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Fraud &amp; Promo Abuse Guard</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Graph neural algorithms detecting coupon farming rings, synthetic review bot farms, and serial COD returners across multiple phone numbers and disguised delivery addresses.
            </p>
</div>
<div class="pt-space-md flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Graph Neural Net</span>
<span class="px-2 py-0.5 rounded bg-surface-container-lowest text-tertiary font-code text-[11px]">Device Fingerprinting</span>
</div>
</div>
</div>
</div>
</section>
<!-- Interactive Workflow Architecture Diagram -->
<section class="w-full py-space-xl bg-surface" id="architecture-topology">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-2">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">System Blueprint</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">E-Commerce Vernacular Commerce &amp; NDR Resolution Engine Topology</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          Deterministic execution mesh showing end-to-end data pipelines from consumer channel ingress to warehouse sync — hosted entirely inside Sovereign Indian VPC.
        </p>
</div>
<!-- Diagram Canvas -->
<div class="bg-surface-container p-space-lg rounded-xl shadow-xl flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-sm border-b border-surface-container-highest">
<div class="flex items-center gap-2 font-code text-code text-on-surface">
<span class="material-symbols-outlined text-[18px] text-secondary">account_tree</span>
<span>PIPELINE SPECIFICATION: AGENT-MESH-ECOMM-v2.8</span>
</div>
<span class="font-code text-[11px] text-tertiary bg-surface-container-lowest px-2.5 py-1 rounded">AIR-GAPPED AWS MUMBAI</span>
</div>
<!-- 5-Stage Visual Workflow Grid -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-space-md relative">
<!-- Step 1: Ingress -->
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col justify-between gap-space-sm">
<div class="flex flex-col gap-2">
<span class="font-code text-code text-secondary font-bold">01 // INGRESS</span>
<div class="font-headline-sm text-headline-sm text-on-surface">Channel Entry</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Shopper triggers voice note, WhatsApp ping, or web widget session.</p>
</div>
<div class="flex flex-col gap-1.5 font-code text-[12px] text-on-surface bg-surface-container-lowest p-2 rounded">
<span class="text-secondary">• Meta Cloud API</span>
<span class="text-tertiary">• Storefront SDK</span>
<span class="text-on-surface-variant">• IVR Voice Streams</span>
</div>
</div>
<!-- Step 2: Guardrails -->
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col justify-between gap-space-sm">
<div class="flex flex-col gap-2">
<span class="font-code text-code text-primary font-bold">02 // PRIVACY &amp; GUARD</span>
<div class="font-headline-sm text-headline-sm text-on-surface">DPDP Redaction</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Phone &amp; PII tokenized; Pydantic checks prevent hallucinated pricing.</p>
</div>
<div class="flex flex-col gap-1.5 font-code text-[12px] text-on-surface bg-surface-container-lowest p-2 rounded">
<span class="text-primary">• In-VPC Tokenizer</span>
<span class="text-tertiary">• IndicLID Dialect ID</span>
<span class="text-on-surface-variant">• Prompt Armor v3</span>
</div>
</div>
<!-- Step 3: Multi-Agent Orchestrator -->
<div class="bg-surface-container-high p-space-md rounded-lg flex flex-col justify-between gap-space-sm shadow-md">
<div class="flex flex-col gap-2">
<span class="font-code text-code text-secondary font-bold">03 // ORCHESTRATION</span>
<div class="font-headline-sm text-headline-sm text-on-surface">LangGraph Swarm</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dynamic intent routing to specialized micro-agents.</p>
</div>
<div class="flex flex-col gap-1.5 font-code text-[12px] text-on-surface bg-surface-container-lowest p-2 rounded">
<span class="text-secondary">• Catalog Query Agent</span>
<span class="text-secondary">• NDR Reschedule Agent</span>
<span class="text-primary">• WISMO Tracking Agent</span>
<span class="text-tertiary">• Payment Link Agent</span>
</div>
</div>
<!-- Step 4: Enterprise Connectors -->
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col justify-between gap-space-sm">
<div class="flex flex-col gap-2">
<span class="font-code text-code text-primary font-bold">04 // CONNECTORS</span>
<div class="font-headline-sm text-headline-sm text-on-surface">Live Backend Hook</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sub-50ms verified transactional state changes.</p>
</div>
<div class="flex flex-col gap-1.5 font-code text-[12px] text-on-surface bg-surface-container-lowest p-2 rounded">
<span class="text-on-surface">• Shopify / Woo REST</span>
<span class="text-on-surface">• Unicommerce WMS</span>
<span class="text-primary">• Shiprocket / Bluedart</span>
<span class="text-tertiary">• Razorpay Payment Gateway</span>
</div>
</div>
<!-- Step 5: Egress -->
<div class="bg-surface-container-low p-space-md rounded-lg flex flex-col justify-between gap-space-sm">
<div class="flex flex-col gap-2">
<span class="font-code text-code text-secondary font-bold">05 // EGRESS</span>
<div class="font-headline-sm text-headline-sm text-on-surface">Instant Delivery</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Colloquial reply with WhatsApp buttons or live voice synthesis.</p>
</div>
<div class="flex flex-col gap-1.5 font-code text-[12px] text-on-surface bg-surface-container-lowest p-2 rounded">
<span class="text-secondary">• &lt;380ms TTFT Latency</span>
<span class="text-tertiary">• WhatsApp Action Pills</span>
<span class="text-on-surface-variant">• Live Map Tracking Link</span>
</div>
</div>
</div>
<!-- Terminal Verification Panel -->
<div class="bg-surface-container-lowest p-space-md rounded-lg flex flex-col gap-2 font-code text-code">
<div class="flex items-center justify-between text-on-surface-variant text-[11px]">
<span>LIVE INTERACTIVE SIMULATION // SAMPLE NDR RESOLUTION</span>
<span class="text-secondary">BENCHMARK: 342ms</span>
</div>
<div class="text-tertiary text-[12px]">
<span class="text-primary">[DELHIVERY_WEBHOOK]:</span> NDR triggered for AWB#77189012 (Reason code: "Door Locked / Customer Contact Unreachable")<br/>
<span class="text-secondary">[AGENT_NDR]:</span> WhatsApp dispatched in Hindi (Latin/Devanagari): "Namaste Rohit ji, aapka parcel deliver nahi ho paya. Kya hum kal shaam 4 baje bhejein ya live address confirm karenge?"<br/>
<span class="text-on-surface">[USER_INGRESS]:</span> Voice note received (8.2s, Gujarati accent Hindi) → Transcribed via IndicWhisper: "Haan kal shaam ko de do, landmark opposite Jain Mandir hai"<br/>
<span class="text-secondary">[ERP_PATCH]:</span> Delhivery re-attempt scheduled for 2025-10-24 16:00:00 • Address enriched with landmark • Status: SUCCESS
          </div>
</div>
</div>
</div>
</section>
<!-- Custom AI Software & Agentic Capabilities for Retailers (3 Columns) -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary">Capabilities Breakdown</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Architected for Every Retail Function</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Empower frontline marketing, mid-tier customer operations, and back-office supply chain with dedicated, deterministic neural workers.
        </p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-md">
<!-- Pillar 1 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col gap-space-md shadow-md">
<div class="flex items-center gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">chat_bubble</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous Shopping Agents</h3>
<span class="font-code text-[11px] text-tertiary">Voice &amp; WhatsApp Chat</span>
</div>
</div>
<ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Multilingual Voice Browsing:</strong> Allows users to speak in Marathi, Hindi, Telugu, or Bengali to query sizes, colors, and styling tips.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Conversational Cross-Sell:</strong> Contextual cart recommendations based on historical basket affinity without sounding pushy.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Native Cart Creation:</strong> Spawns pre-filled checkout URLs or Razorpay UPI intent handles directly in WhatsApp.</span>
</li>
</ul>
</div>
<!-- Pillar 2 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col gap-space-md shadow-md">
<div class="flex items-center gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">inventory_2</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Back-Office Order Bots</h3>
<span class="font-code text-[11px] text-tertiary">Automated ERP &amp; 3PL Sync</span>
</div>
</div>
<ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
<span><strong>Autonomous Address Sanitization:</strong> Normalizes fragmented Indian addresses with missing pin codes using pincode mapping algorithms.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
<span><strong>NDR Resolution Telephony:</strong> Outbound automated conversational IVR for unanswered WhatsApp delivery attempts.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
<span><strong>Auto-Reconciliation:</strong> Matches courier weight slips with warehouse dispatch records to flag courier overcharging.</span>
</li>
</ul>
</div>
<!-- Pillar 3 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col gap-space-md shadow-md">
<div class="flex items-center gap-space-sm">
<div class="h-10 w-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">query_stats</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Predictive Merchandising</h3>
<span class="font-code text-[11px] text-tertiary">Elasticity &amp; Bundle AI</span>
</div>
</div>
<ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Dynamic Margin Pricing:</strong> Adjusts flash discounts dynamically based on courier pin code zone delivery costs.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Dead-Stock Liquidator:</strong> Bundles slow-moving SKUs into high-velocity festive hampers automatically.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0">check_circle</span>
<span><strong>Review Sentiment Ingestion:</strong> Analyzes tens of thousands of customer reviews to alert production teams of sizing defects.</span>
</li>
</ul>
</div>
</div>
</div>
</section>
<!-- Real-World Business Scenarios / Case Deployments -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Demonstrated Impact</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Production Field Case Studies Across India</h2>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-md">
<!-- Case 1 -->
<div class="bg-surface-container rounded-xl overflow-hidden flex flex-col shadow-md">
<div class="p-space-lg flex flex-col gap-space-sm flex-1">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary bg-surface-container-high px-2 py-0.5 rounded">SURAT • D2C ETHNIC WEAR</span>
<span class="font-code text-code text-on-surface-variant">WEDDING SURGE</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">D2C Saree &amp; Lehenga Brand</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              High volume of custom sizing and fabric drape questions in Gujarati and Hindi during wedding seasons caused cart drop-offs.
            </p>
<div class="mt-space-md p-space-md bg-surface-container-lowest rounded-lg flex flex-col gap-1">
<span class="font-label-md text-label-md text-secondary">RESULTS ACHIEVED</span>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Vernacular Conversion:</span> <strong class="text-secondary">+28.4%</strong>
</div>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Sizing Return Requests:</span> <strong class="text-primary">-38%</strong>
</div>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Avg Resolution Time:</span> <strong class="text-on-surface">14 seconds</strong>
</div>
</div>
</div>
</div>
<!-- Case 2 -->
<div class="bg-surface-container rounded-xl overflow-hidden flex flex-col shadow-md">
<div class="p-space-lg flex flex-col gap-space-sm flex-1">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary bg-surface-container-high px-2 py-0.5 rounded">BENGALURU • QUICK COMMERCE</span>
<span class="font-code text-code text-on-surface-variant">10-MIN GROCERY</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Hyperlocal Grocery Platform</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Heavy inbound chat volumes regarding missing items and live delivery rider coordinates during peak 8-10 PM dinner slots.
            </p>
<div class="mt-space-md p-space-md bg-surface-container-lowest rounded-lg flex flex-col gap-1">
<span class="font-label-md text-label-md text-primary">RESULTS ACHIEVED</span>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Autonomous Triage:</span> <strong class="text-secondary">86.2%</strong>
</div>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Human Escalation Cost:</span> <strong class="text-primary">-51%</strong>
</div>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Refund Fraud Prevented:</span> <strong class="text-on-surface">$140k/mo</strong>
</div>
</div>
</div>
</div>
<!-- Case 3 -->
<div class="bg-surface-container rounded-xl overflow-hidden flex flex-col shadow-md">
<div class="p-space-lg flex flex-col gap-space-sm flex-1">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary bg-surface-container-high px-2 py-0.5 rounded">DELHI-NCR • ELECTRONICS</span>
<span class="font-code text-code text-on-surface-variant">AUDIO HARDWARE</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Smart Wearables &amp; Audio</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Inability to verify warranty registration invoices and serial number photos caused a 7-day backlog in RMA approvals.
            </p>
<div class="mt-space-md p-space-md bg-surface-container-lowest rounded-lg flex flex-col gap-1">
<span class="font-label-md text-label-md text-secondary">RESULTS ACHIEVED</span>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Serial OCR Accuracy:</span> <strong class="text-secondary">99.4%</strong>
</div>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Warranty Claims Cleared:</span> <strong class="text-primary">In 40 seconds</strong>
</div>
<div class="flex items-center justify-between font-code text-[12px] text-on-surface">
<span>Customer CSAT Score:</span> <strong class="text-on-surface">4.8 / 5.0</strong>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Technology & Integration Ecosystem Grid -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Deterministic Stack</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Production Models &amp; Certified Integrations</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          Engineered without brittle point-to-point connections. All agents connect through standardized OpenAPI webhooks and enterprise event buses.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Tech Stack Col 1 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-secondary uppercase">Vernacular AI Models</span>
<div class="flex flex-col gap-2 font-code text-code text-on-surface">
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Sarvam IndicLID</span>
<span class="text-secondary text-[11px]">Dialect ID</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>LLaMA 3.3 70B (AWQ)</span>
<span class="text-primary text-[11px]">Inference</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Whisper v3 Indic</span>
<span class="text-tertiary text-[11px]">Voice ASR</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Qdrant Enterprise</span>
<span class="text-secondary text-[11px]">Vector RAG</span>
</div>
</div>
</div>
<!-- Tech Stack Col 2 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-primary uppercase">E-Commerce Platforms</span>
<div class="flex flex-col gap-2 font-code text-code text-on-surface">
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Shopify Plus GraphQL</span>
<span class="text-secondary text-[11px]">Sync Hook</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>WooCommerce REST</span>
<span class="text-tertiary text-[11px]">Native</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Magento 2 Enterprise</span>
<span class="text-primary text-[11px]">Direct</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Custom Headless API</span>
<span class="text-on-surface text-[11px]">Next/Nuxt</span>
</div>
</div>
</div>
<!-- Tech Stack Col 3 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-secondary uppercase">Logistics &amp; WMS</span>
<div class="flex flex-col gap-2 font-code text-code text-on-surface">
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Shiprocket Unified API</span>
<span class="text-secondary text-[11px]">NDR Push</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Delhivery Direct Hub</span>
<span class="text-tertiary text-[11px]">AWB Status</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Unicommerce WMS</span>
<span class="text-primary text-[11px]">Inventory</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Bluedart Apex Webhook</span>
<span class="text-on-surface text-[11px]">Tracking</span>
</div>
</div>
</div>
<!-- Tech Stack Col 4 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-primary uppercase">Payment &amp; CRM</span>
<div class="flex flex-col gap-2 font-code text-code text-on-surface">
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Razorpay UPI Links</span>
<span class="text-secondary text-[11px]">One-Click</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>WhatsApp Cloud API</span>
<span class="text-primary text-[11px]">Official Tier</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Freshdesk / Kustomer</span>
<span class="text-tertiary text-[11px]">Escalation</span>
</div>
<div class="bg-surface-container-low p-2 rounded flex items-center justify-between">
<span>Zoho Books / ERP</span>
<span class="text-on-surface text-[11px]">Invoicing</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Security, Privacy & DPDP Act 2023 Compliance Panel -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin bg-surface-container p-space-lg lg:p-space-xl rounded-xl shadow-xl flex flex-col gap-space-lg">
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md pb-space-md border-b border-surface-container-highest">
<div class="flex flex-col gap-1">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Sovereign Data Governance</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">DPDP Act 2023 &amp; Air-Gapped Indian VPC Compliance</h2>
</div>
<div class="flex items-center gap-space-xs px-3 py-1.5 rounded-lg bg-surface-container-low text-secondary font-code text-code">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span>Zero Off-Shore Transmission Protocol</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-2 text-on-surface font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-secondary">token</span>
<span>PII Tokenization</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Customer phone numbers, residential street addresses, and payment details are irreversibly tokenized inside client AWS Mumbai VPC before reaching any LLM inference context.
          </p>
</div>
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-2 text-on-surface font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-primary">history_toggle_off</span>
<span>Zero Data Retention</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Inference instances run on self-hosted vLLM containers without remote logging. No consumer conversations are used to train foundational public models.
          </p>
</div>
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-2 text-on-surface font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-secondary">gavel</span>
<span>Consent Logs &amp; Audit Trail</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Immutable, cryptographically signed customer opt-in and WhatsApp template marketing consent logs stored in client-owned Amazon S3 buckets for regulatory review.
          </p>
</div>
</div>
</div>
</section>
<!-- 4-Stage Implementation Methodology -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md uppercase tracking-wider text-primary">Deployment Roadmap</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">4-Week Production Readiness Sprint</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          From product catalog sync to live autonomous WhatsApp conversations in exactly 28 business days.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Week 1 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="font-code text-code text-secondary">WEEK 01</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Taxonomy &amp; Ingestion</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Bulk ingestion of product catalogs, sizing charts, FAQ knowledge, and SKU attributes into high-dimensional Qdrant vector space.
            </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
            Deliverable: Catalog Embeddings Tested
          </div>
</div>
<!-- Week 2 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="font-code text-code text-primary">WEEK 02</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Vernacular Tuning</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Fine-tuning dialect intents, Romanized script tokenizers, and Meta Cloud API green-tick WhatsApp Business account pairing.
            </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
            Deliverable: WhatsApp Interactive Shell
          </div>
</div>
<!-- Week 3 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="font-code text-code text-secondary">WEEK 03</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Courier &amp; ERP Hooks</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Deploying webhook orchestrators between Shiprocket, Delhivery, Shopify, and payment gateways within client AWS VPC.
            </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
            Deliverable: Bidirectional WMS Sync
          </div>
</div>
<!-- Week 4 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="font-code text-code text-primary">WEEK 04</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Shadow Mode &amp; Go-Live</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Executing shadow inference against real incoming customer traffic to validate sentiment guardrails, followed by 100% autonomous switchover.
            </p>
</div>
<div class="mt-space-md pt-space-xs font-code text-[11px] text-tertiary">
            Deliverable: Full Traffic Scale Cutover
          </div>
</div>
</div>
</div>
</section>
<!-- Related Solutions Navigation Grid -->
<section class="w-full py-space-lg bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">Complementary Architectural Blueprints</span>
<a class="text-secondary hover:text-secondary-fixed text-code font-code transition-colors flex items-center gap-1" href="{{ route('solutions') }}"  >
<span>Explore All Solutions</span> →
        </a>
</div>
<div class="grid grid-cols-1 md:grid-cols-4 gap-space-md">
<a class="bg-surface-container p-space-md rounded-lg hover:bg-surface-container-high transition-all flex flex-col gap-1" href="{{ route('solutions') }}"  >
<span class="font-label-md text-label-md text-secondary uppercase">Enterprise AI</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Customer Support Swarms</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Autonomous multi-tier resolution across Zendesk &amp; Freshdesk.</p>
</a>
<a class="bg-surface-container p-space-md rounded-lg hover:bg-surface-container-high transition-all flex flex-col gap-1" href="{{ route('solutions') }}"  >
<span class="font-label-md text-label-md text-primary uppercase">Revenue Growth</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Sales &amp; Lead Generation</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Dialect-native outbound qualification and calendar booking.</p>
</a>
<a class="bg-surface-container p-space-md rounded-lg hover:bg-surface-container-high transition-all flex flex-col gap-1" href="{{ route('solutions') }}"  >
<span class="font-label-md text-label-md text-secondary uppercase">Automation</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Document Intelligence</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Automated GST invoice OCR and vendor payment processing.</p>
</a>
<a class="bg-surface-container p-space-md rounded-lg hover:bg-surface-container-high transition-all flex flex-col gap-1" href="{{ route('technology') }}"  >
<span class="font-label-md text-label-md text-primary uppercase">Infrastructure</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Sovereign Tech Stack</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Air-gapped compute, Indic models, and private vector clusters.</p>
</a>
</div>
</div>
</section>
<!-- Industry-Specific FAQ Accordion -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col lg:flex-row gap-space-xl">
<div class="lg:w-1/3 flex flex-col gap-space-sm">
<span class="font-label-md text-label-md uppercase tracking-wider text-secondary">Technical Clarifications</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Frequently Asked Architecture Questions</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Detailed answers on WhatsApp rate limits, logistics webhooks, and multilingual dialect processing for technical decision makers.
        </p>
<div class="mt-space-md p-space-md bg-surface-container rounded-lg flex flex-col gap-2">
<span class="font-label-md text-label-md text-on-surface font-bold">Have a specific warehouse setup?</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Our senior solution architects can review your custom ERP endpoints in a 30-minute feasibility audit.</p>
<a class="text-secondary font-code text-code hover:underline pt-1 inline-flex items-center gap-1" href="#consultation-card">
<span>Speak with a Lead Engineer</span> →
          </a>
</div>
</div>
<div class="lg:w-2/3 flex flex-col gap-space-sm">
<!-- FAQ 1 -->
<details class="bg-surface-container p-space-md rounded-xl group transition-all" open="">
<summary class="flex items-center justify-between cursor-pointer list-none">
<span class="font-headline-sm text-headline-sm text-on-surface">How does the WhatsApp Cloud API handle official green-tick verification and high rate limits?</span>
<span class="material-symbols-outlined text-secondary transform group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="pt-space-md font-body-sm text-body-sm text-on-surface-variant">
            We manage the end-to-end Meta Business Verification and Official Business Account (OBA green tick) application. Our infrastructure integrates directly with Meta's Tier-4 Cloud API tier, enabling unlimited messaging operations and over 1,000 outgoing marketing/service conversations per second without session throttling.
          </div>
</details>
<!-- FAQ 2 -->
<details class="bg-surface-container p-space-md rounded-xl group transition-all">
<summary class="flex items-center justify-between cursor-pointer list-none">
<span class="font-headline-sm text-headline-sm text-on-surface">What exact conversion rates can we expect when switching COD orders to Prepaid?</span>
<span class="material-symbols-outlined text-secondary transform group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="pt-space-md font-body-sm text-body-sm text-on-surface-variant">
            Across our current client fleet, automated WhatsApp confirmation with a 5% instant UPI incentive converts between 28% and 34% of unconfirmed COD orders into prepaid transactions before dispatch. This immediately eliminates courier RTO risk and improves cash flow velocity.
          </div>
</details>
<!-- FAQ 3 -->
<details class="bg-surface-container p-space-md rounded-xl group transition-all">
<summary class="flex items-center justify-between cursor-pointer list-none">
<span class="font-headline-sm text-headline-sm text-on-surface">How do the agents understand regional voice notes and colloquial code-switching?</span>
<span class="material-symbols-outlined text-secondary transform group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="pt-space-md font-body-sm text-body-sm text-on-surface-variant">
            Incoming voice messages are streamed through our specialized Indic Whisper pipeline optimized for regional Indian accents. Text queries are analyzed by an Indic Language Identification layer (Sarvam IndicLID) that identifies regional mixed scripts (like Hindi words typed in English alphabets) and translates intent deterministically into structured JSON.
          </div>
</details>
<!-- FAQ 4 -->
<details class="bg-surface-container p-space-md rounded-xl group transition-all">
<summary class="flex items-center justify-between cursor-pointer list-none">
<span class="font-headline-sm text-headline-sm text-on-surface">How fast can we integrate Shiprocket, Delhivery, and Bluedart webhooks?</span>
<span class="material-symbols-outlined text-secondary transform group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="pt-space-md font-body-sm text-body-sm text-on-surface-variant">
            We provide pre-built, tested webhook handlers for Shiprocket, Delhivery, Bluedart, and ClickPost. Integration takes less than 3 days. Once authenticated, every NDR event or transit milestone automatically fires an asynchronous event in our LangGraph orchestrator.
          </div>
</details>
<!-- FAQ 5 -->
<details class="bg-surface-container p-space-md rounded-xl group transition-all">
<summary class="flex items-center justify-between cursor-pointer list-none">
<span class="font-headline-sm text-headline-sm text-on-surface">What happens during flash sales if concurrent requests spike to 50,000 QPS?</span>
<span class="material-symbols-outlined text-secondary transform group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="pt-space-md font-body-sm text-body-sm text-on-surface-variant">
            Our inference endpoints are hosted on autoscaling Kubernetes clusters on AWS Mumbai backed by serverless GPU nodes. Caching frequent requests (like WISMO queries and popular catalog items) inside Redis reduces LLM compute load by 64%, sustaining extreme festive traffic without degradation.
          </div>
</details>
</div>
</div>
</section>
<!-- High-Converting Architecture Consultation Intake Card -->
<section class="w-full py-space-xl bg-surface" id="consultation-card">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin bg-surface-container-high rounded-2xl p-space-lg lg:p-space-xl shadow-2xl relative overflow-hidden">
<div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-primary-container/20 blur-[80px] pointer-events-none"></div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl relative z-10">
<!-- Left: Pitch & Guarantees -->
<div class="lg:col-span-5 flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-lowest w-fit">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md uppercase text-secondary">30-Min Architecture Evaluation</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Ready to Scale Your E-Commerce Operations with Autonomous AI?</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
              Speak directly with an enterprise AI solutions engineer. We will review your current tech stack, calculate your estimated RTO savings, and demonstrate a live vernacular WhatsApp agent trained on your actual catalog.
            </p>
</div>
<div class="flex flex-col gap-space-sm bg-surface-container-low p-space-md rounded-xl">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary text-[24px]">verified</span>
<div>
<div class="font-label-md text-label-md text-on-surface">Bilateral NDA Standard</div>
<div class="font-body-sm text-[12px] text-on-surface-variant">Your proprietary customer metrics and catalog data remain 100% confidential.</div>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">support_agent</span>
<div>
<div class="font-label-md text-label-md text-on-surface">Architect Direct Hotline</div>
<div class="font-code text-code text-secondary">+91 80 4920 8100</div>
</div>
</div>
</div>
</div>
<!-- Right: Intake Form -->
<div class="lg:col-span-7 bg-surface-container-lowest p-space-lg rounded-xl flex flex-col gap-space-md shadow-xl">
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container-highest">
<span class="font-label-md text-label-md uppercase tracking-wider text-on-surface">Feasibility Intake Form</span>
<span class="font-code text-[11px] text-tertiary">EST. RESPONSE: &lt; 2 HOURS</span>
</div>
<form class="grid grid-cols-1 md:grid-cols-2 gap-space-md" onsubmit="event.preventDefault(); alert('Consultation request received. A Senior AI Solutions Architect will contact you shortly.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant uppercase">Full Name *</label>
<input class="px-3 py-2.5 rounded-lg bg-surface text-on-surface placeholder:text-outline text-body-sm border-0 focus:outline-none focus:ring-1 focus:ring-primary" placeholder="e.g. Vikram Malhotra" required="" type="text"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant uppercase">Work Email *</label>
<input class="px-3 py-2.5 rounded-lg bg-surface text-on-surface placeholder:text-outline text-body-sm border-0 focus:outline-none focus:ring-1 focus:ring-primary" placeholder="vikram@brand.in" required="" type="email"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant uppercase">Phone / WhatsApp *</label>
<input class="px-3 py-2.5 rounded-lg bg-surface text-on-surface placeholder:text-outline text-body-sm border-0 focus:outline-none focus:ring-1 focus:ring-primary" placeholder="+91 98765 43210" required="" type="tel"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface-variant uppercase">Monthly GMV Volume *</label>
<select class="px-3 py-2.5 rounded-lg bg-surface text-on-surface text-body-sm border-0 focus:outline-none focus:ring-1 focus:ring-primary">
<option value="tier1">&lt; ₹25 Lakhs / month</option>
<option value="tier2">₹25 Lakhs - ₹1 Crore / month</option>
<option value="tier3">₹1 Crore - ₹5 Crores / month</option>
<option value="tier4">₹5 Crores+ / month (Enterprise)</option>
</select>
</div>
<div class="flex flex-col gap-1.5 md:col-span-2">
<label class="font-label-md text-label-md text-on-surface-variant uppercase">Primary E-Commerce Platform &amp; Logistics Partners</label>
<input class="px-3 py-2.5 rounded-lg bg-surface text-on-surface placeholder:text-outline text-body-sm border-0 focus:outline-none focus:ring-1 focus:ring-primary" placeholder="e.g. Shopify Plus + Shiprocket + Unicommerce" type="text"/>
</div>
<div class="flex flex-col gap-1.5 md:col-span-2">
<label class="font-label-md text-label-md text-on-surface-variant uppercase">Core Objective / Major Pain Point</label>
<textarea class="px-3 py-2.5 rounded-lg bg-surface text-on-surface placeholder:text-outline text-body-sm border-0 focus:outline-none focus:ring-1 focus:ring-primary resize-none" placeholder="e.g. Need to reduce 32% RTO rate on COD orders and automate WhatsApp vernacular customer care..." rows="3"></textarea>
</div>
<div class="md:col-span-2 flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<div class="flex items-center gap-2 font-code text-[11px] text-tertiary">
<span class="material-symbols-outlined text-[16px] text-secondary">security</span>
<span>Protected by DPDP Act 2023 Compliant Enclave</span>
</div>
<button class="w-full sm:w-auto px-space-lg py-3 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg uppercase tracking-wider shadow-lg hover:bg-inverse-primary transition-all flex items-center justify-center gap-2" type="submit">
<span>Request Feasibility Audit</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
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
    <script src="{{ asset('js/pages/industry-ecommerce.js') }}"></script>
@endpush
