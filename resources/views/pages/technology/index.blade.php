@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/technology.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- Section 1: Telemetry & Breadcrumb Bar -->
<section class="w-full bg-surface-container-lowest py-space-sm">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="text-outline">/</span>
<span class="text-on-surface">Tech Stack</span>
<span class="text-outline">/</span>
<span class="text-secondary font-code text-code">v4.8-LTS Architecture</span>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface font-label-md text-label-md shadow-sm">
<span class="w-2 h-2 rounded-full bg-secondary shadow-[0_0_8px_rgba(69,223,240,0.8)]"></span>
<span>ISO 27001 &amp; DPDP Act Compliant</span>
</div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface font-label-md text-label-md shadow-sm">
<span class="material-symbols-outlined text-primary text-[14px]">verified</span>
<span>50+ Production Deployments</span>
</div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface font-label-md text-label-md shadow-sm">
<span class="material-symbols-outlined text-secondary text-[14px]">lock_open_right</span>
<span>Zero Vendor Lock-In Guarantee</span>
</div>
</div>
</div>
</section>
<!-- Section 2: Hero Section -->
<section class="relative w-full overflow-hidden bg-background py-space-xl">
<!-- Algorithmic Grid Backdrop & Kinetic Glow Accents -->
<div class="absolute inset-0 bg-[radial-gradient(#1b2b3e_1px,transparent_1px)] [background-size:24px_24px] opacity-25 pointer-events-none"></div>
<div class="absolute top-1/4 right-5 w-96 h-96 rounded-full bg-primary-container/20 blur-[120px] pointer-events-none"></div>
<div class="absolute -bottom-10 left-10 w-80 h-80 rounded-full bg-secondary-container/15 blur-[100px] pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin relative flex flex-col gap-space-xl">
<div class="max-w-4xl flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs self-start px-space-sm py-space-xs rounded-full bg-surface-container-high text-secondary font-label-md text-label-md uppercase tracking-widest shadow-sm">
<span class="material-symbols-outlined text-[15px]">terminal</span>
<span>Production-Hardened Engineering Ecosystem</span>
</div>
<h1 class="font-display text-display text-on-surface tracking-tight">
          Powered by the Right Technologies. <span class="bg-gradient-to-r from-primary via-secondary to-primary-fixed bg-clip-text text-transparent">Built for What's Next.</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">
          We do not believe in one-size-fits-all architectures or superficial API wrappers. Explore our carefully curated, battle-tested stack spanning frontier foundation models, agentic orchestrators, sovereign compute infrastructure, and enterprise data layers engineered for Indian and global scale.
        </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="px-space-lg py-space-md rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_24px_rgba(115,87,255,0.45)] flex items-center gap-space-xs" href="#consultation-intake">
<span>Schedule Stack Feasibility Review</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<a class="px-space-lg py-space-md rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:bg-surface-bright hover:text-secondary transition-all flex items-center gap-space-xs shadow-md" href="#tech-categories">
<span>Explore Technology Categories</span>
<span class="material-symbols-outlined text-[18px]">arrow_downward</span>
</a>
</div>
</div>
<!-- Metrics Quad-Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter pt-space-md">
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container transition-all">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-on-surface-variant uppercase">Sovereignty</span>
<span class="material-symbols-outlined text-secondary text-[20px] group-hover:scale-110 transition-transform">verified_user</span>
</div>
<div class="font-display text-display text-secondary tracking-tight">100%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Client IP &amp; Model Weights Ownership</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container transition-all">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-on-surface-variant uppercase">Interoperability</span>
<span class="material-symbols-outlined text-primary text-[20px] group-hover:scale-110 transition-transform">lock_open</span>
</div>
<div class="font-display text-display text-primary tracking-tight">Zero</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Involuntary Vendor Lock-In</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container transition-all">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-on-surface-variant uppercase">Enterprise SLA</span>
<span class="material-symbols-outlined text-secondary text-[20px] group-hover:scale-110 transition-transform">speed</span>
</div>
<div class="font-display text-display text-secondary tracking-tight">99.4%</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Production SLA Reliability Guaranteed</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container transition-all">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-code text-code text-on-surface-variant uppercase">Inference Speed</span>
<span class="material-symbols-outlined text-primary text-[20px] group-hover:scale-110 transition-transform">bolt</span>
</div>
<div class="font-display text-display text-primary tracking-tight">&lt;120ms</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">Median Agentic Tool Execution Latency</div>
</div>
</div>
</div>
</section>
<!-- Section 3: Technology Ecosystem Introduction & Philosophy Banner -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin rounded-xl bg-surface-container p-space-xl shadow-2xl relative overflow-hidden">
<div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-secondary-container/10 blur-[80px]"></div>
<div class="relative grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">
<div class="lg:col-span-8 flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">psychology</span>
<span class="font-label-lg text-label-lg text-secondary tracking-wider uppercase">Our Architectural Philosophy</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Pragmatic Engineering: Build vs. Buy &amp; Sovereign Token Economics
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Artificial Intelligence without rigorous systems engineering turns into uncontrollable cloud bills and fragile demos. We evaluate every tier on three strict enterprise dimensions: <strong class="text-on-surface">Data Sovereignty</strong> (air-gapped VPCs and compliance with India's DPDP Act), <strong class="text-on-surface">Cost Efficiency</strong> (quantized open-source LLMs running on vLLM to cut inference overhead by up to 65%), and <strong class="text-on-surface">Long-term Portability</strong> (modular abstraction layers that prevent vendor hostage situations).
          </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs font-label-md text-label-md text-on-surface">
<div class="flex items-center gap-space-xs bg-surface-container-high px-space-sm py-space-xs rounded-lg">
<span class="material-symbols-outlined text-secondary text-[16px]">tune</span>
<span>Speculative Decoding &amp; Quantization</span>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-high px-space-sm py-space-xs rounded-lg">
<span class="material-symbols-outlined text-primary text-[16px]">dns</span>
<span>Dedicated Air-Gapped Indian Data Centers</span>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-high px-space-sm py-space-xs rounded-lg">
<span class="material-symbols-outlined text-secondary text-[16px]">savings</span>
<span>-65% Median Token Ingestion Spend</span>
</div>
</div>
</div>
<div class="lg:col-span-4 bg-surface-container-low p-space-md rounded-lg flex flex-col gap-space-xs shadow-inner">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-code text-code text-on-surface-variant">INFRASTRUCTURE STATUS</span>
<span class="flex items-center gap-1 font-label-md text-label-md text-secondary">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
              OPTIMIZED
            </span>
</div>
<div class="flex flex-col gap-2 font-code text-code">
<div class="flex justify-between items-center bg-surface-container-high p-space-xs rounded">
<span class="text-on-surface-variant">vLLM Inference Cluster</span>
<span class="text-secondary font-semibold">Active (AWS ap-south-1)</span>
</div>
<div class="flex justify-between items-center bg-surface-container-high p-space-xs rounded">
<span class="text-on-surface-variant">Hybrid Vector Engine</span>
<span class="text-on-surface">Qdrant Cloud + pgvector</span>
</div>
<div class="flex justify-between items-center bg-surface-container-high p-space-xs rounded">
<span class="text-on-surface-variant">Data Residency</span>
<span class="text-primary font-semibold">100% Indian Territory</span>
</div>
<div class="flex justify-between items-center bg-surface-container-high p-space-xs rounded">
<span class="text-on-surface-variant">Multi-Tenant Isolation</span>
<span class="text-on-surface">Hard VPC Boundary</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 4: Comprehensive Technology Categories Grid -->
<section class="w-full bg-background py-space-xl" id="tech-categories">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div>
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Layered Stack Taxonomy</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-space-xs">
            8 Pillars of Production-Grade AI Architecture
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          Explore the exact toolchain and frameworks our engineering pods deploy into mission-critical client ecosystems.
        </p>
</div>
<!-- Categories Container -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
<!-- Category 1: AI & Machine Learning Foundations -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[24px]">model_training</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 01</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">AI &amp; Machine Learning Foundations</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-secondary font-code text-code">Frontier &amp; OSS</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Frontier proprietary LLMs for multi-step reasoning alongside self-hosted open-weight architectures for total IP control and sovereign local data privacy.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">OpenAI</span>
<span class="font-code text-code text-secondary">GPT-4o / o1</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Embeddings, zero-shot rapid prototyping &amp; complex multi-modal parsing.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Anthropic</span>
<span class="font-code text-code text-primary">Claude 3.5 Sonnet</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Complex reasoning, structured JSON outputs, and high-fidelity tool use.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Google Gemini</span>
<span class="font-code text-code text-secondary">Gemini 1.5 Pro</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Million-token long context windows, native video comprehension &amp; audio parsing.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Hugging Face</span>
<span class="font-code text-code text-primary">PEFT &amp; TGI</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Quantized LLaMA 3, Mistral, and sovereign open-weight enterprise registries.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">PyTorch</span>
<span class="font-code text-code text-secondary">v2.4 Distributed</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Custom LoRA/QLoRA domain fine-tuning and mathematical tensor optimization.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">TensorFlow</span>
<span class="font-code text-code text-primary">TFLite Edge</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Edge micro-deployments, quantized mobile runtime, and high-speed classification.</p>
</div>
</div>
</div>
<!-- Category 2: AI Development & Agentic Frameworks -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[24px]">hub</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 02</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Agentic Frameworks &amp; Orchestration</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-primary font-code text-code">Autonomous Swarms</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Moving beyond simple linear chains to stateful, cyclic graphs with human-in-the-loop checkpoints, deterministic fallback systems, and persistent memory.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">LangGraph</span>
<span class="font-code text-code text-secondary">Cyclic State</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Multi-agent swarms with state machine rollbacks, error checkpoints, and routing.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">LangChain</span>
<span class="font-code text-code text-primary">LCEL Pipelines</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Streaming document retrieval, asynchronous prompt chains, and output parsers.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">LlamaIndex</span>
<span class="font-code text-code text-secondary">Hierarchical RAG</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Hybrid vector-graph indexing, multi-document synthesis &amp; metadata rerankers.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">CrewAI</span>
<span class="font-code text-code text-primary">Multi-Role Swarms</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Role-playing agent pods cooperating to execute complex B2B business operations.</p>
</div>
</div>
</div>
<!-- Category 3: Programming Languages & Runtimes -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[24px]">terminal</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 03</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Languages &amp; Runtimes</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-secondary font-code text-code">Async Core</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Type-safe, concurrent backbones chosen for high throughput token streaming, deterministic data structures, and mathematical computation.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Python 3.11+</div>
<span class="font-code text-code text-secondary">Core ML / vLLM</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tensor pipelines, asyncio LLM streaming, and mathematical modeling.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">TypeScript 5.x</div>
<span class="font-code text-code text-primary">Strict Typings</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Enterprise schemas, SDK development, end-to-end type safety.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">JavaScript</div>
<span class="font-code text-code text-secondary">Node / Bun</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Real-time edge event gateways and responsive browser copilot logic.</p>
</div>
</div>
</div>
<!-- Category 4: Backend & API Technologies -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[24px]">api</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 04</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Backend &amp; API Gateways</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-primary font-code text-code">SSE &amp; WebSockets</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            High-concurrency API architectures handling real-time Server-Sent Events (SSE), queue workers, rate limiters, and strict Pydantic payload verification.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">FastAPI</div>
<span class="font-code text-code text-secondary">ASGI Async</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sub-millisecond serialization, OpenAPI autogen, and Pydantic v2.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Node.js</div>
<span class="font-code text-code text-primary">Event Loop</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Ultra-fast token streaming hubs and asynchronous microservices.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Laravel</div>
<span class="font-code text-code text-secondary">PHP 8.3 Enterprise</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Robust admin panels, Redis queue architecture, and legacy enterprise bridge.</p>
</div>
</div>
</div>
<!-- Category 5: Frontend Technologies -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[24px]">desktop_windows</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 05</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Frontend &amp; Copilot Interfaces</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-secondary font-code text-code">Stream UI</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Zero-latency conversational UIs, dynamic streaming generative cards, and telemetry dashboards engineered for enterprise operators.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Next.js 14+</div>
<span class="font-code text-code text-secondary">React Server Actions</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Edge streaming render, ISR caching, and frictionless copilot canvases.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">React 18+</div>
<span class="font-code text-code text-primary">Concurrent Mode</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Stateful agent graphs, optimistic UI updates, and WebSocket streaming.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Vue.js 3</div>
<span class="font-code text-code text-secondary">Composition API</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Lightweight, high-speed reactive administration portals and control rooms.</p>
</div>
</div>
</div>
<!-- Category 6: Databases & Vector Databases -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[24px]">database</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 06</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Data Layers &amp; Vector Engines</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-primary font-code text-code">Hybrid Storage</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Combining relational ACID persistence with billion-scale approximate nearest neighbor (ANN) vector search and ultra-fast in-memory scratchpads.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">PostgreSQL</span>
<span class="font-code text-code text-secondary">pgvector</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Unified relational transactions with high-speed HNSW semantic indexing.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Qdrant &amp; Weaviate</span>
<span class="font-code text-code text-primary">Sparse-Dense RRF</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dedicated billion-vector clusters with fine-grained metadata payload filtering.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Pinecone</span>
<span class="font-code text-code text-secondary">Serverless</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Zero-ops distributed vector indexing with instant cold-start querying.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Redis &amp; Mongo</span>
<span class="font-code text-code text-primary">Prompt Cache</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Semantic cache layers, transient agent state persistence, and raw JSON docs.</p>
</div>
</div>
</div>
<!-- Category 7: Cloud & Infrastructure -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[24px]">cloud</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 07</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Compute &amp; Cloud Infrastructure</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-secondary font-code text-code">Air-Gapped &amp; GPU</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Orchestrated containerized workloads scaling across NVIDIA H100/A100 and L40S clusters with automated spot instance fallback and VPC isolation.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">AWS</span>
<span class="font-code text-code text-secondary">Bedrock &amp; EC2 G5</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Private VPC air-gapping, IAM role segregation, and scalable cluster nodes.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Google Cloud</span>
<span class="font-code text-code text-primary">Vertex AI &amp; TPUs</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">TPU v5e pods, BigQuery neural links, and multimodal pipelines.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Microsoft Azure</span>
<span class="font-code text-code text-secondary">Azure OpenAI</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dedicated enterprise tenancies, strict HIPAA/DPDP healthcare compliance.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Kubernetes &amp; Docker</span>
<span class="font-code text-code text-primary">K8s GPU Slicing</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Reproducible containerized images, Ray clusters, and horizontal autoscaling.</p>
</div>
</div>
</div>
<!-- Category 8: Automation & Integration -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col gap-space-md transition-all hover:bg-surface-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[24px]">sync_alt</span>
</div>
<div>
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Tier 08</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Automation &amp; Enterprise Connectors</h3>
</div>
</div>
<span class="px-space-xs py-1 rounded bg-surface-container-high text-primary font-code text-code">SaaS &amp; Webhooks</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Bridging autonomous neural models with traditional corporate software suites, legacy ERP databases, and communication backbones.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-space-xs">
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">n8n</div>
<span class="font-code text-code text-secondary">Self-Hosted</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Air-gapped sovereign node orchestration without external leaks.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Make.com</div>
<span class="font-code text-code text-primary">Visual Flows</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Rapid multi-branch scenarios linking CRMs, storage, and AI agents.</p>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high flex flex-col gap-1">
<div class="font-label-lg text-label-lg text-on-surface font-semibold">Zapier Central</div>
<span class="font-code text-code text-secondary">5,000+ Apps</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Turnkey connectors for Salesforce, HubSpot, Slack, and WhatsApp.</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 5: Technology Selection Methodology -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="text-left lg:text-left lg:text-center max-w-3xl mx-auto flex flex-col items-start lg:items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Precision Decision Matrix</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
          How We Choose the Right Technology for Each Project
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          We never select a tech stack based on hype. Our technical architects run every prospective client architecture through a 4-step quantitative evaluation matrix.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter pt-space-md">
<!-- Step 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between relative group hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high text-secondary flex items-center justify-center font-display text-headline-sm font-bold">
              01
            </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
              Data Privacy &amp; Sovereignty Assessment
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              We determine whether your regulatory jurisdiction (DPDP Act, HIPAA, GDPR) allows commercial frontier APIs or necessitates an air-gapped on-premise model running within your sovereign VPC.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container/50 -mx-space-lg -mb-space-lg p-space-md rounded-b-xl">
<span class="font-code text-code text-secondary block font-semibold">OUTPUT ARTIFACT:</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Data Flow &amp; Residency Governance Map</span>
</div>
</div>
<!-- Step 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between relative group hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high text-primary flex items-center justify-center font-display text-headline-sm font-bold">
              02
            </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
              Latency &amp; Token Economics Modeling
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              We simulate projected query volumes to calculate monthly inference expenditures. If scale demands it, we pivot from frontier API billing to quantized vLLM clusters on reserved spot GPUs.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container/50 -mx-space-lg -mb-space-lg p-space-md rounded-b-xl">
<span class="font-code text-code text-primary block font-semibold">OUTPUT ARTIFACT:</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">12-Month Token Burn &amp; Latency Forecast</span>
</div>
</div>
<!-- Step 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between relative group hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high text-secondary flex items-center justify-center font-display text-headline-sm font-bold">
              03
            </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
              Complexity &amp; Scalability Architecture
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              We dissect problem complexity: linear document Q&amp;A requires simple LangChain RAG, whereas multi-department decision flows mandate cyclic LangGraph agent swarms with human checkpoints.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container/50 -mx-space-lg -mb-space-lg p-space-md rounded-b-xl">
<span class="font-code text-code text-secondary block font-semibold">OUTPUT ARTIFACT:</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">State Machine &amp; Agent Graph Blueprint</span>
</div>
</div>
<!-- Step 4 -->
<div class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between relative group hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high text-primary flex items-center justify-center font-display text-headline-sm font-bold">
              04
            </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">
              Integration &amp; Maintainability
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Your AI stack must play nicely with existing infrastructure. We build bi-directional connectors for your SAP, Salesforce, Zoho, Postgres, or proprietary internal microservices without disruption.
            </p>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container/50 -mx-space-lg -mb-space-lg p-space-md rounded-b-xl">
<span class="font-code text-code text-primary block font-semibold">OUTPUT ARTIFACT:</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Adapter Schema &amp; Handover Runbook</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 6: Related AI Services Matrix -->
<section class="w-full bg-background py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div>
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Applied Delivery</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-space-xs">
            Turnkey Services Built on This Stack
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-sm">
          Discover how our core technical disciplines translate into tailored enterprise implementations.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<a class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container hover:shadow-[0_12px_32px_-8px_rgba(115,87,255,0.2)] transition-all" href="{{ route('services') }}"  >
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center group-hover:bg-primary-container group-hover:text-on-primary transition-all">
<span class="material-symbols-outlined text-primary text-[22px] group-hover:text-on-primary transition-colors">groups</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
              Autonomous Multi-Agent Swarms
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              LangGraph &amp; CrewAI swarms capable of conducting multi-step research, cross-department approvals, and complex ERP workflows autonomously.
            </p>
</div>
<div class="pt-space-md flex items-center gap-space-xs text-primary font-label-md text-label-md group-hover:translate-x-1 transition-transform">
<span>Explore Architecture</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</a>
<a class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container hover:shadow-[0_12px_32px_-8px_rgba(69,223,240,0.2)] transition-all" href="{{ route('services') }}"  >
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container/20 flex items-center justify-center group-hover:bg-secondary-container group-hover:text-on-secondary transition-all">
<span class="material-symbols-outlined text-secondary text-[22px] group-hover:text-on-secondary transition-colors">neurology</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
              Enterprise RAG &amp; Fine-Tuning
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Hierarchical vector indexes paired with domain-specific LoRA weights to eliminate hallucinations in mission-critical legal &amp; financial tasks.
            </p>
</div>
<div class="pt-space-md flex items-center gap-space-xs text-secondary font-label-md text-label-md group-hover:translate-x-1 transition-transform">
<span>Explore Architecture</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</a>
<a class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container hover:shadow-[0_12px_32px_-8px_rgba(115,87,255,0.2)] transition-all" href="{{ route('services') }}"  >
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center group-hover:bg-primary-container group-hover:text-on-primary transition-all">
<span class="material-symbols-outlined text-primary text-[22px] group-hover:text-on-primary transition-colors">security</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
              Sovereign On-Prem &amp; VPC Deployments
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Zero-leakage, 100% Indian data localized AI architectures running strictly behind your corporate firewall or dedicated cloud perimeter.
            </p>
</div>
<div class="pt-space-md flex items-center gap-space-xs text-primary font-label-md text-label-md group-hover:translate-x-1 transition-transform">
<span>Explore Architecture</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</a>
<a class="p-space-lg rounded-xl bg-surface-container-low shadow-xl flex flex-col justify-between group hover:bg-surface-container hover:shadow-[0_12px_32px_-8px_rgba(69,223,240,0.2)] transition-all" href="{{ route('services') }}"  >
<div class="flex flex-col gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-container/20 flex items-center justify-center group-hover:bg-secondary-container group-hover:text-on-secondary transition-all">
<span class="material-symbols-outlined text-secondary text-[22px] group-hover:text-on-secondary transition-colors">monetization_on</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors">
              AI Cloud &amp; GPU Cost Optimization
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              In-depth audits of current LLM token burns, caching strategies, and speculative decoding deployments to slash ongoing inference bills.
            </p>
</div>
<div class="pt-space-md flex items-center gap-space-xs text-secondary font-label-md text-label-md group-hover:translate-x-1 transition-transform">
<span>Explore Architecture</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</a>
</div>
</div>
</section>
<!-- Section 7: FAQ Accordion -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="text-left lg:text-center flex flex-col items-start lg:items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-secondary tracking-widest uppercase">Technical Clarifications</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Frequently Asked Questions</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Common architectural questions asked by CTOs, Chief Data Officers, and VP Engineering leads.
        </p>
</div>
<div class="flex flex-col gap-space-sm" id="faq-accordion-group">
<!-- FAQ 1 -->
<div class="faq-item rounded-lg bg-surface-container-low shadow-md overflow-hidden">
<button class="faq-toggle w-full p-space-lg text-left flex items-center justify-between gap-space-md hover:bg-surface-container transition-colors" type="button">
<span class="font-headline-sm text-headline-sm text-on-surface">
              How do you decide between open-source models (like LLaMA/DeepSeek) and proprietary APIs (like OpenAI/Claude)?
            </span>
<span class="material-symbols-outlined text-secondary text-[24px] shrink-0 transition-transform duration-300">expand_more</span>
</button>
<div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-space-lg">
<div class="pb-space-lg font-body-md text-body-md text-on-surface-variant">
              We run a multi-factor trade-off analysis. For rapid prototyping, generalized multi-modal synthesis, and hyper-complex multi-step reasoning, frontier APIs (Claude 3.5 Sonnet, GPT-4o) offer the lowest time-to-market. However, when tasks require strict DPDP Act compliance, air-gapped on-premise security, predictable monthly inference budgets, or high concurrency (&gt;100 requests/sec), open-weight models (LLaMA 3.1 70B/8B, Mistral Large, DeepSeek-Coder) fine-tuned and hosted via vLLM on dedicated GPUs drastically outperform API cost curves.
            </div>
</div>
</div>
<!-- FAQ 2 -->
<div class="faq-item rounded-lg bg-surface-container-low shadow-md overflow-hidden">
<button class="faq-toggle w-full p-space-lg text-left flex items-center justify-between gap-space-md hover:bg-surface-container transition-colors" type="button">
<span class="font-headline-sm text-headline-sm text-on-surface">
              Can you deploy these technologies inside our existing AWS/Azure/GCP private VPC?
            </span>
<span class="material-symbols-outlined text-secondary text-[24px] shrink-0 transition-transform duration-300">expand_more</span>
</button>
<div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-space-lg">
<div class="pb-space-lg font-body-md text-body-md text-on-surface-variant">
              Yes, absolutely. Over 80% of our enterprise clients require full zero-data-retention VPC deployments. We package our orchestrators, vector indexes, and model runtimes as reproducible Docker containers or Helm charts deployed directly into your Kubernetes (EKS/GKE/AKS) cluster. Your enterprise data never traverses public networks or leaves your authenticated perimeter.
            </div>
</div>
</div>
<!-- FAQ 3 -->
<div class="faq-item rounded-lg bg-surface-container-low shadow-md overflow-hidden">
<button class="faq-toggle w-full p-space-lg text-left flex items-center justify-between gap-space-md hover:bg-surface-container transition-colors" type="button">
<span class="font-headline-sm text-headline-sm text-on-surface">
              What happens to our code, intellectual property, and model weights after project completion?
            </span>
<span class="material-symbols-outlined text-secondary text-[24px] shrink-0 transition-transform duration-300">expand_more</span>
</button>
<div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-space-lg">
<div class="pb-space-lg font-body-md text-body-md text-on-surface-variant">
              You retain 100% full ownership of all developed source code, custom adapter weights (LoRA checkpoints), synthetic training datasets, and orchestration graphs. We provide full architectural documentation, CI/CD pipelines, and structured handover training for your internal engineering team.
            </div>
</div>
</div>
<!-- FAQ 4 -->
<div class="faq-item rounded-lg bg-surface-container-low shadow-md overflow-hidden">
<button class="faq-toggle w-full p-space-lg text-left flex items-center justify-between gap-space-md hover:bg-surface-container transition-colors" type="button">
<span class="font-headline-sm text-headline-sm text-on-surface">
              How do you prevent vendor lock-in when choosing third-party AI APIs or vector databases?
            </span>
<span class="material-symbols-outlined text-secondary text-[24px] shrink-0 transition-transform duration-300">expand_more</span>
</button>
<div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-space-lg">
<div class="pb-space-lg font-body-md text-body-md text-on-surface-variant">
              We enforce an abstract Adapter Pattern across all model integrations and vector registries. If you want to switch from Pinecone to self-hosted Qdrant, or from Claude to an on-premise DeepSeek model, only the lower-level connector driver is modified. The core business logic, agentic state machines, and API schemas remain untouched.
            </div>
</div>
</div>
<!-- FAQ 5 -->
<div class="faq-item rounded-lg bg-surface-container-low shadow-md overflow-hidden">
<button class="faq-toggle w-full p-space-lg text-left flex items-center justify-between gap-space-md hover:bg-surface-container transition-colors" type="button">
<span class="font-headline-sm text-headline-sm text-on-surface">
              Can your stack integrate with legacy on-premise ERPs, SQL databases, and internal APIs?
            </span>
<span class="material-symbols-outlined text-secondary text-[24px] shrink-0 transition-transform duration-300">expand_more</span>
</button>
<div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out px-space-lg">
<div class="pb-space-lg font-body-md text-body-md text-on-surface-variant">
              Yes. We have built custom bi-directional connectors for SAP, Salesforce, Oracle DB, Microsoft Dynamics, and proprietary internal REST/gRPC endpoints. Our agentic frameworks translate unstructured business queries into validated SQL queries, OpenAPI tool requests, and asynchronous webhook dispatches with audit logs.
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 8: Consultation Intake Module -->
<section class="w-full bg-background py-space-xl relative overflow-hidden" id="consultation-intake">
<div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] rounded-full bg-primary-container/15 blur-[140px] pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin rounded-xl bg-surface-container p-space-xl shadow-2xl relative">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<!-- Left Column: Context & Hotline -->
<div class="lg:col-span-5 flex flex-col justify-between gap-space-lg">
<div class="flex flex-col gap-space-sm">
<div class="inline-flex items-center gap-space-xs self-start px-space-sm py-space-xs rounded-full bg-surface-container-high text-secondary font-label-md text-label-md uppercase tracking-wider shadow-sm">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span>Engineering Audit Call</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
              Need an Architecture &amp; Stack Review for Your AI Initiative?
            </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
              Schedule a confidential 45-minute technical review with our Principal AI Architects. We will evaluate your latency needs, token economics, and compliance constraints before writing a single line of code.
            </p>
</div>
<div class="flex flex-col gap-space-md bg-surface-container-low p-space-md rounded-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary text-[22px]">phone_in_talk</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Direct Hotline (India HQ)</span>
<a class="font-headline-sm text-headline-sm text-secondary hover:underline" href="tel:+918049208100">+91 80 4920 8100</a>
</div>
</div>
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[22px]">verified</span>
</div>
<div class="flex flex-col font-body-sm text-body-sm text-on-surface-variant">
<span class="text-on-surface font-semibold">Strict Mutual NDA Signed Prior to Call</span>
<span>Protected under Indian Jurisdiction &amp; Global IP Standards</span>
</div>
</div>
</div>
</div>
<!-- Right Column: Intake Form -->
<div class="lg:col-span-7 bg-surface-container-low p-space-lg rounded-xl shadow-xl">
<form class="flex flex-col gap-space-md" id="tech-audit-form" onsubmit="event.preventDefault(); showAuditConfirmation();" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="fullName">Full Name *</label>
<input class="w-full bg-surface-container-lowest px-space-md py-space-sm rounded-lg text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="fullName" placeholder="e.g. Vikramaditya Sharma" required="" type="text"/>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="corpEmail">Corporate Email *</label>
<input class="w-full bg-surface-container-lowest px-space-md py-space-sm rounded-lg text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="corpEmail" placeholder="v.sharma@enterprise.in" required="" type="email"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="primaryInterest">Primary Tech Interest *</label>
<select class="w-full bg-surface-container-lowest px-space-md py-space-sm rounded-lg text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="primaryInterest" required="">
<option disabled="" selected="" value="">Select Primary Architectural Need</option>
<option value="rag">Enterprise RAG &amp; Vector Databases</option>
<option value="agents">LangGraph / Autonomous Agent Swarms</option>
<option value="onprem">Sovereign On-Prem / Local VPC LLM</option>
<option value="finetuning">Domain Model Fine-Tuning (LoRA / vLLM)</option>
<option value="audit">GPU Inference Cost Optimization</option>
</select>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="currentStack">Current Cloud / Database Stack</label>
<input class="w-full bg-surface-container-lowest px-space-md py-space-sm rounded-lg text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="currentStack" placeholder="e.g. AWS EKS, Postgres, FastAPI" type="text"/>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md text-on-surface" for="projectScope">Project Scope &amp; Latency / Compliance Goals</label>
<textarea class="w-full bg-surface-container-lowest p-space-md rounded-lg text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary shadow-inner resize-none" id="projectScope" placeholder="Briefly describe your expected query throughput, data sensitivity, and operational milestones..." rows="3"></textarea>
</div>
<div class="flex items-center gap-space-sm pt-space-xs">
<input checked="" class="w-4 h-4 rounded bg-surface-container text-primary focus:ring-primary" id="ndaCheck" type="checkbox"/>
<label class="font-body-sm text-body-sm text-on-surface-variant" for="ndaCheck">
                Execute automatic standard bilateral NDA covering technical data exchange.
              </label>
</div>
<div class="pt-space-xs flex flex-col sm:flex-row items-center justify-between gap-space-md">
<button class="w-full sm:w-auto px-space-lg py-space-md rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_24px_rgba(115,87,255,0.4)] flex items-center justify-center gap-space-xs whitespace-nowrap" type="submit">
<span>Request Stack Architecture Review</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
<span class="font-code text-code text-on-surface-variant text-center sm:text-right">
                Next Availability: <strong class="text-secondary">Tomorrow, 11:00 AM IST</strong>
</span>
</div>
<div class="hidden p-space-sm rounded-lg bg-surface-container-high text-secondary font-label-md text-label-md text-center" id="form-feedback">
              Request received. A Principal AI Architect will review your stack requirements within 2 hours.
            </div>
</form>
</div>
</div>
</div>
</section>
<!-- Interactive Scripts for FAQ Accordion and Form micro-interactions -->

</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/technology.js') }}"></script>
@endpush
