@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/insights.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- Live Intel Ticker & Breadcrumb Bar -->
<section class="w-full bg-surface-container-lowest py-space-sm">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-space-sm text-body-sm font-body-sm text-on-surface-variant">
<!-- Breadcrumb -->
<nav class="flex items-center gap-space-xs text-on-surface-variant">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-medium">Insights &amp; Applied Research</span>
</nav>
<!-- Live Intel Ticker -->
<div class="flex flex-wrap items-center gap-space-md">
<div class="flex items-center gap-space-xs bg-surface-container-high px-space-sm py-0.5 rounded-full text-label-md font-label-md">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
<span class="text-secondary uppercase">Applied AI Dispatch</span>
<span class="text-outline">•</span>
<span class="text-on-surface">Issue #48 Active</span>
</div>
<div class="hidden lg:flex items-center gap-space-xs text-label-md font-label-md text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-primary">schedule</span>
<span>Updated Weekly by Principal Architects • Bengaluru &amp; Mumbai</span>
</div>
<div class="hidden sm:flex items-center gap-space-xs text-label-md font-label-md text-secondary">
<span class="material-symbols-outlined text-[14px]">verified</span>
<span>ISO 27001 &amp; DPDP Act Reference Series</span>
</div>
</div>
</div>
</section>
<!-- Hero Header & Strategic Search Hub -->
<section class="w-full bg-surface-container-low py-space-xl relative overflow-hidden">
<div class="absolute -top-32 -right-32 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-1/2 -left-24 w-80 h-80 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin relative z-10 flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-4xl">
<div class="inline-flex items-center gap-space-xs w-fit px-space-sm py-1 rounded-full bg-surface-container-high text-secondary text-label-md font-label-md uppercase tracking-wider">
<span class="material-symbols-outlined text-[15px]">terminal</span>
<span>ENGINEERING PAPERS, BLUEPRINTS &amp; PLAYBOOKS</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          Real-World AI Engineering. Hardened in Indian Production.
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Deep technical dissections, sovereign architecture blueprints, unit economic playbooks, and regulatory frameworks curated by practicing AI architects for enterprise CTOs and founders.
        </p>
</div>
<!-- Search Console -->
<div class="flex flex-col gap-space-sm bg-surface-container p-space-md rounded-xl shadow-xl">
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-outline text-[22px]">search</span>
<input class="w-full bg-surface-container-lowest text-on-surface pl-12 pr-28 py-space-sm rounded-lg font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container" id="insightsSearch" placeholder="Search 120+ technical papers, guides, benchmarks..." type="text"/>
<div class="absolute right-space-md flex items-center gap-1 px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">
<span>Cmd</span>
<span>+</span>
<span>K</span>
</div>
</div>
<!-- Quick Tags -->
<div class="flex flex-wrap items-center gap-space-xs pt-space-xs">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mr-space-xs">Fast Queries:</span>
<button class="px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface text-label-md font-label-md hover:bg-primary-container/20 hover:text-primary transition-all">LangGraph</button>
<button class="px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface text-label-md font-label-md hover:bg-primary-container/20 hover:text-primary transition-all">vLLM</button>
<button class="px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface text-label-md font-label-md hover:bg-secondary-container/20 hover:text-secondary transition-all">DPDP Compliance</button>
<button class="px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface text-label-md font-label-md hover:bg-primary-container/20 hover:text-primary transition-all">Sovereign RAG</button>
<button class="px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface text-label-md font-label-md hover:bg-primary-container/20 hover:text-primary transition-all">Indic LLMs</button>
<button class="px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface text-label-md font-label-md hover:bg-primary-container/20 hover:text-primary transition-all">Quantization</button>
</div>
</div>
<!-- Category Filter Pills -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-space-xs scrollbar-none">
<button class="px-space-md py-2 rounded-lg bg-primary-container text-on-primary-container font-label-md text-label-md whitespace-nowrap shadow-sm">
          All Insights (42)
        </button>
<button class="px-space-md py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-md text-label-md whitespace-nowrap transition-colors">
          Architecture Blueprints (14)
        </button>
<button class="px-space-md py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-md text-label-md whitespace-nowrap transition-colors">
          Unit Economics &amp; Infra (9)
        </button>
<button class="px-space-md py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-md text-label-md whitespace-nowrap transition-colors">
          Sovereign DPDP &amp; Security (7)
        </button>
<button class="px-space-md py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-md text-label-md whitespace-nowrap transition-colors">
          Indic Vernacular &amp; Voice (6)
        </button>
<button class="px-space-md py-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high font-label-md text-label-md whitespace-nowrap transition-colors">
          Founder &amp; CTO Playbooks (6)
        </button>
</div>
</div>
</section>
<!-- Flagship Featured Article Hero -->
<section class="w-full py-space-xl bg-background">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="bg-surface-container rounded-xl overflow-hidden shadow-2xl grid grid-cols-1 lg:grid-cols-12 gap-0">
<!-- Content Column -->
<div class="lg:col-span-7 p-space-lg lg:p-space-xl flex flex-col justify-between gap-space-lg">
<div class="flex flex-col gap-space-sm">
<div class="flex flex-wrap items-center gap-space-sm text-label-md font-label-md">
<span class="px-space-sm py-1 rounded bg-secondary-container/20 text-secondary font-semibold uppercase tracking-wider">
                FLAGSHIP ARCHITECTURE ESSAY
              </span>
<span class="text-outline">•</span>
<span class="text-on-surface-variant">14 MIN READ</span>
<span class="text-outline">•</span>
<span class="text-primary font-medium">AWS Mumbai VPC Edition</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
              Why 80% of Enterprise RAG Systems Fail in Production—And How We Built Deterministic 99.4% Accuracy for Indian Banking
            </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
              An exhaustive analysis of vector drift, multi-page messy OCR hallucinations, and context dilution across 65,000+ monthly financial documents. Discover our dual-stage reranking and hybrid sparse-dense architecture deployed inside air-gapped AWS Mumbai VPCs.
            </p>
</div>
<!-- Metadata & Actions -->
<div class="flex flex-col gap-space-md pt-space-sm">
<div class="flex items-center gap-space-md">
<img class="w-12 h-12 rounded-full object-cover bg-surface-container-highest" data-alt="Editorial portrait of Vikramaditya Sharma, Principal AI Architect, wearing dark minimalist tech attire in front of subtle engineering monitors with dark navy and cyan terminal reflections" src="{{ asset('images/assets/img_c9897647cb.png') }}"/>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Vikramaditya Sharma</span>
<span class="font-body-sm text-body-sm text-outline">Principal AI Architect • Published Feb 24, 2025</span>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded bg-surface-container-high text-outline text-label-md font-label-md">FinTech</span>
<span class="px-space-sm py-0.5 rounded bg-surface-container-high text-outline text-label-md font-label-md">RAG Architecture</span>
<span class="px-space-sm py-0.5 rounded bg-surface-container-high text-outline text-label-md font-label-md">vLLM</span>
<span class="px-space-sm py-0.5 rounded bg-surface-container-high text-outline text-label-md font-label-md">FastAPI</span>
</div>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center gap-space-xs bg-primary-container text-on-primary-container px-space-lg py-2.5 rounded-lg font-label-lg text-label-lg hover:shadow-[0_0_20px_rgba(115,87,255,0.4)] transition-all" href="#">
<span>Read Architecture Deep-Dive</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<button class="inline-flex items-center gap-space-xs bg-surface-container-high text-on-surface hover:text-secondary px-space-md py-2.5 rounded-lg font-label-lg text-label-lg transition-colors">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>Download 28-Page Whitepaper (PDF)</span>
</button>
</div>
</div>
</div>
<!-- Architectural Visual Interactive Side -->
<div class="lg:col-span-5 bg-surface-container-low p-space-lg flex flex-col justify-between relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
              Sovereign Pipeline Topology
            </span>
<span class="px-space-xs py-0.5 rounded bg-secondary-container/20 text-secondary font-code text-code">
              v3.2 Production
            </span>
</div>
<!-- Architectural Diagram Snippet -->
<div class="flex flex-col gap-space-sm my-space-md">
<!-- Node 1 -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-high rounded-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">description</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">1. Document Ingestion</span>
<span class="font-code text-code text-outline">OCR PDF &amp; Cheque Scan</span>
</div>
</div>
<span class="font-code text-code text-secondary">LayoutLMv3</span>
</div>
<!-- Flow Arrow -->
<div class="flex justify-center text-outline">
<span class="material-symbols-outlined text-[18px]">arrow_downward</span>
</div>
<!-- Node 2 -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-high rounded-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">hub</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">2. Hybrid Vector Search</span>
<span class="font-code text-code text-outline">BM25 + Qdrant Dense HNSW</span>
</div>
</div>
<span class="font-code text-code text-primary">Top-50 Rerank</span>
</div>
<!-- Flow Arrow -->
<div class="flex justify-center text-outline">
<span class="material-symbols-outlined text-[18px]">arrow_downward</span>
</div>
<!-- Node 3 -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-high rounded-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">task_alt</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">3. Deterministic Validation</span>
<span class="font-code text-code text-outline">Strict Pydantic JSON Guardrails</span>
</div>
</div>
<span class="font-code text-code text-secondary">Zero-Hallucination</span>
</div>
</div>
<!-- Benchmark KPI Card -->
<div class="p-space-md bg-surface-container-highest rounded-lg flex items-center justify-between shadow-sm">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant uppercase">RBI Audit Compliant</span>
<span class="font-headline-md text-headline-md text-secondary font-bold tracking-tight">99.4% F1</span>
<span class="font-body-sm text-body-sm text-outline">Precision Verified on N=65,000 cases</span>
</div>
<div class="flex flex-col items-end">
<span class="font-code text-code text-on-surface">Latency P99: 412ms</span>
<span class="font-code text-code text-primary">Air-Gapped: Enabled</span>
<span class="font-code text-code text-secondary">Token Cost: -48%</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Latest Articles Grid -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">Applied Engineering</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Latest Production Dispatches</h2>
</div>
<a class="font-label-lg text-label-lg text-secondary hover:text-primary transition-colors flex items-center gap-space-xs" href="#">
<span>View Archive (42 Papers)</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<!-- Article Card 1 -->
<article class="flex flex-col justify-between bg-surface-container p-space-md rounded-xl shadow-lg hover:shadow-xl hover:translate-y-[-2px] transition-all">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between text-label-md font-label-md">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-primary uppercase">
                Unit Economics &amp; Infra
              </span>
<span class="text-outline">8 min read</span>
</div>
<div class="h-44 w-full rounded-lg overflow-hidden relative">
<img class="w-full h-full object-cover" data-alt="Technical visualization of GPU server blade infrastructure with glowing cyan data buses and violet neural activations, dark datacenter server rack perspective" src="{{ asset('images/assets/img_1dfc191c0a.png') }}"/>
<div class="absolute bottom-2 left-2 px-space-xs py-0.5 bg-surface-container-lowest/80 rounded font-code text-code text-secondary">
                AWS L4 • vLLM Quant
              </div>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface tracking-tight line-clamp-2">
              Slashing Cloud GPU Costs by 64%: Quantizing LLaMA 3.3 70B with AWQ &amp; vLLM on AWS L4 Instances
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Detailed hardware profiling, token throughput metrics, and serverless fallbacks that cut per-token inference overhead from ₹0.42 to ₹0.15 across production consumer workloads.
            </p>
</div>
<div class="flex items-center justify-between pt-space-md mt-space-sm bg-surface-container">
<div class="flex items-center gap-space-xs">
<img class="w-8 h-8 rounded-full object-cover bg-surface-container-high" data-alt="Portrait of Arjun Mehta, Staff Infrastructure Engineer, with eyeglasses in a modern engineering workstation setting with violet ambient lights" src="{{ asset('images/assets/img_cd19b37abc.png') }}"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Arjun Mehta</span>
<span class="font-code text-code text-outline">Feb 20, 2025</span>
</div>
</div>
<a class="text-secondary hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-[20px]">arrow_outward</span>
</a>
</div>
</article>
<!-- Article Card 2 -->
<article class="flex flex-col justify-between bg-surface-container p-space-md rounded-xl shadow-lg hover:shadow-xl hover:translate-y-[-2px] transition-all">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between text-label-md font-label-md">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-secondary uppercase">
                Sovereign DPDP &amp; Security
              </span>
<span class="text-outline">11 min read</span>
</div>
<div class="h-44 w-full rounded-lg overflow-hidden relative">
<img class="w-full h-full object-cover" data-alt="Abstract cyber security visualization representing encrypted data packets and Indian sovereign regulatory compliance locks with electric violet and emerald glows" src="{{ asset('images/assets/img_52d2fd5ff2.png') }}"/>
<div class="absolute bottom-2 left-2 px-space-xs py-0.5 bg-surface-container-lowest/80 rounded font-code text-code text-primary">
                CERT-In &amp; DPDP 2023
              </div>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface tracking-tight line-clamp-2">
              Engineering for India's DPDP Act: Building Zero-Retention Sovereign AI Pipelines
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Cryptographic data isolation, PII sanitization in Indian vernacular languages, and on-premises audit trails required to satisfy CERT-In and DPDP regulatory mandates for enterprise fin-services.
            </p>
</div>
<div class="flex items-center justify-between pt-space-md mt-space-sm bg-surface-container">
<div class="flex items-center gap-space-xs">
<img class="w-8 h-8 rounded-full object-cover bg-surface-container-high" data-alt="Portrait of Dr. Priyadarshini Iyer, Lead Data Scientist, smiling in an advanced AI laboratory environment with dark blue and violet monitors" src="{{ asset('images/assets/img_8c326ec535.png') }}"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Dr. Priyadarshini Iyer</span>
<span class="font-code text-code text-outline">Feb 15, 2025</span>
</div>
</div>
<a class="text-secondary hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-[20px]">arrow_outward</span>
</a>
</div>
</article>
<!-- Article Card 3 -->
<article class="flex flex-col justify-between bg-surface-container p-space-md rounded-xl shadow-lg hover:shadow-xl hover:translate-y-[-2px] transition-all">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between text-label-md font-label-md">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-tertiary uppercase">
                Architecture Blueprints
              </span>
<span class="text-outline">10 min read</span>
</div>
<div class="h-44 w-full rounded-lg overflow-hidden relative">
<img class="w-full h-full object-cover" data-alt="Complex autonomous swarm agent network graph diagram glowing in deep cyan and indigo showing multi-node distribution pathways" src="{{ asset('images/assets/img_cd051e50fc.png') }}"/>
<div class="absolute bottom-2 left-2 px-space-xs py-0.5 bg-surface-container-lowest/80 rounded font-code text-code text-secondary">
                LangGraph State Machine
              </div>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface tracking-tight line-clamp-2">
              Multi-Agent Swarm Orchestration with LangGraph: Lessons from 10-Minute Dark Store Dispatch
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
              Managing stateful agent collaboration, human-in-the-loop override gates, and sub-100ms routing decisions under heavy monsoon order spikes across 400 Indian micro-fulfillment centers.
            </p>
</div>
<div class="flex items-center justify-between pt-space-md mt-space-sm bg-surface-container">
<div class="flex items-center gap-space-xs">
<img class="w-8 h-8 rounded-full object-cover bg-surface-container-high" data-alt="Portrait of Rohan Deshmukh, Head of Autonomous Systems, energetic technologist in dark studio setting with soft cyan backlighting" src="{{ asset('images/assets/img_856effcad6.png') }}"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Rohan Deshmukh</span>
<span class="font-code text-code text-outline">Feb 10, 2025</span>
</div>
</div>
<a class="text-secondary hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-[20px]">arrow_outward</span>
</a>
</div>
</article>
</div>
</div>
</section>
<!-- Popular Guides & Foundational Toolkits -->
<section class="w-full py-space-xl bg-background">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-primary uppercase tracking-wider">Executive Artifacts</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Foundational Toolkits &amp; Frameworks</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          Comprehensive analytical spreadsheets, architectural scorecards, and deployment checklists used by leading enterprise boards to de-risk AI investments.
        </p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
<!-- Toolkit 1 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between gap-space-md shadow-xl relative overflow-hidden">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-xs py-0.5 rounded bg-primary-container text-on-primary-container font-label-md text-label-md">
                Spreadsheet Model &amp; Playbook
              </span>
<span class="font-code text-code text-secondary">Updated for 2025 Pricing</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface tracking-tight">
              The Indian Founder's AI Unit Economics Calculator &amp; Playbook
            </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              Exhaustive breakdown of closed-source API pricing traps (OpenAI/Anthropic) vs. sovereign self-hosted open weights (vLLM on Yotta/AWS India). Covers reserved GPU sizing, memory bandwidth constraints, KV cache limits, and token budget modeling sheet for high-throughput apps.
            </p>
<div class="p-space-sm bg-surface-container-high rounded-lg flex flex-col gap-space-xs">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface font-medium">Includes Deliverables:</span>
<span class="text-secondary font-code text-code">v2.4 Edition</span>
</div>
<ul class="text-body-sm font-body-sm text-outline flex flex-col gap-1">
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
<span>Financial modeling workbook (Excel + Notion Template)</span>
</li>
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
<span>AWS Mumbai vs. Azure Central India GPU spot vs. on-demand comparator</span>
</li>
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
<span>Break-even inflection curves from 1M to 100M tokens/day</span>
</li>
</ul>
</div>
</div>
<div class="flex items-center justify-between pt-space-xs">
<span class="font-label-md text-label-md text-outline">8,400+ Founders Downloaded</span>
<button class="inline-flex items-center gap-space-xs bg-primary-container text-on-primary-container px-space-md py-2.5 rounded-lg font-label-lg text-label-lg hover:shadow-[0_0_20px_rgba(115,87,255,0.4)] transition-all">
<span class="material-symbols-outlined text-[18px]">table_chart</span>
<span>Get Calculator Model</span>
</button>
</div>
</div>
<!-- Toolkit 2 -->
<div class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between gap-space-md shadow-xl relative overflow-hidden">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-xs py-0.5 rounded bg-secondary-container/20 text-secondary font-label-md text-label-md">
                Decision Matrix Tool
              </span>
<span class="font-code text-code text-primary">CIO Advisory Tier</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface tracking-tight">
              Enterprise AI Vendor Evaluation &amp; Build vs. Buy Scorecard
            </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
              A 45-point quantitative checklist engineered for enterprise CTOs and board members evaluating external AI solution providers. Surface wrapper SaaS risks, data lock-in liabilities, SLA penalty loopholes, and sovereign deployment guarantees before signing MSAs.
            </p>
<div class="p-space-sm bg-surface-container-high rounded-lg flex flex-col gap-space-xs">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface font-medium">Evaluation Dimensions:</span>
<span class="text-primary font-code text-code">45 Strict Criteria</span>
</div>
<ul class="text-body-sm font-body-sm text-outline flex flex-col gap-1">
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">check_circle</span>
<span>Data lineage, retention terms, and weights provenance scoring</span>
</li>
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">check_circle</span>
<span>On-premise containerization and air-gapped export capability</span>
</li>
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">check_circle</span>
<span>Deterministic validation latency and P99 latency guarantees</span>
</li>
</ul>
</div>
</div>
<div class="flex items-center justify-between pt-space-xs">
<span class="font-label-md text-label-md text-outline">Used across 12 Enterprise RFPs</span>
<button class="inline-flex items-center gap-space-xs bg-surface-container-high text-on-surface hover:text-secondary px-space-md py-2.5 rounded-lg font-label-lg text-label-lg transition-colors">
<span class="material-symbols-outlined text-[18px]">assignment_turned_in</span>
<span>Access Scorecard &amp; PDF</span>
</button>
</div>
</div>
</div>
</div>
</section>
<!-- India AI Industry Pulse & Regulatory News -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">Policy &amp; Sovereign Shifts</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">India AI Industry Pulse</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          Weekly analysis of government subsidies, RBI digital banking guidelines, and India AI Mission compute allocations with tactical impact for tech leadership.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- News Card 1 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-secondary font-code text-code uppercase">
                India AI Mission
              </span>
<span class="font-code text-code text-outline">Feb 22, 2025</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">
              India AI Mission releases compute tender guidelines: What it means for startups applying for subsidized GPU clusters.
            </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              MeitY clarifies eligibility caps, cloud empanelment requirements, and sovereign dataset IP rights. Here is how seed-to-growth startups can secure up to ₹50L in compute credits.
            </p>
</div>
<div class="pt-space-sm border-t-0 flex items-center justify-between">
<span class="font-label-md text-label-md text-primary">Policy Breakdown</span>
<span class="material-symbols-outlined text-outline text-[18px]">north_east</span>
</div>
</div>
<!-- News Card 2 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-primary font-code text-code uppercase">
                RBI Regulatory
              </span>
<span class="font-code text-code text-outline">Feb 18, 2025</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">
              RBI issues updated digital lending framework requiring verifiable model auditability for automated underwriting engines.
            </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Black-box LLM decision chains banned for loan rejection rationale. We outline the SHAP/LIME explainability pipelines necessary to keep your automated credit stack fully compliant.
            </p>
</div>
<div class="pt-space-sm border-t-0 flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary">Compliance Impact</span>
<span class="material-symbols-outlined text-outline text-[18px]">north_east</span>
</div>
</div>
<!-- News Card 3 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-tertiary font-code text-code uppercase">
                Vernacular Benchmarks
              </span>
<span class="font-code text-code text-outline">Feb 14, 2025</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">
              Bhashini and Indian Open Weights: Benchmarking Indic-LLaMA and Marathi/Tamil voice models in commercial production.
            </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              In-depth latency, BLEU, and WER benchmarks testing recent open weights on real-world Tier-2 and Tier-3 telephony datasets across Hindi, Tamil, Telugu, and Marathi dialects.
            </p>
</div>
<div class="pt-space-sm border-t-0 flex items-center justify-between">
<span class="font-label-md text-label-md text-primary">Benchmark Data</span>
<span class="material-symbols-outlined text-outline text-[18px]">north_east</span>
</div>
</div>
</div>
</div>
</section>
<!-- Startup Resources & Engineering Toolkits (Open Source / GitHub Repos) -->
<section class="w-full py-space-xl bg-background">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">Production Starters</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Open Engineering Repositories</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Production-grade boilerplates and micro-libraries battle-tested across client deployments.
          </p>
</div>
<div class="flex items-center gap-space-xs font-label-md text-label-md text-outline">
<span class="material-symbols-outlined text-[16px] text-secondary">code</span>
<span>MIT Licensed • GitHub Hosted</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Repo 1 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary">github.com/aiconsultant-in</span>
<div class="flex items-center gap-1 text-label-md font-label-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-amber-400">star</span>
<span>1.4k</span>
</div>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">
              FastAPI Production Boilerplate with vLLM
            </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Zero-overhead ASGI wrapper optimized for streaming token responses, dynamic batching metrics via Prometheus, and graceful fallback to quantized AWQ instances.
            </p>
<div class="flex flex-wrap gap-1">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">Python 3.11</span>
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">vLLM 0.6</span>
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">Docker</span>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-primary hover:text-secondary transition-colors" href="#">
<span>Clone Scaffold Repository</span>
<span class="material-symbols-outlined text-[18px]">terminal</span>
</a>
</div>
<!-- Repo 2 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary">github.com/aiconsultant-in</span>
<div class="flex items-center gap-1 text-label-md font-label-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-amber-400">star</span>
<span>2.8k</span>
</div>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">
              DPDP PII Redaction Pipeline for Indian IDs
            </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Lightweight spaCy &amp; Regex hybrid module detecting Aadhaar (Verhoeff checksum), PAN, Driving License, Voter ID, and IFSC codes with zero external API calls.
            </p>
<div class="flex flex-wrap gap-1">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">spaCy</span>
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">Regex</span>
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">Sub-5ms</span>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-primary hover:text-secondary transition-colors" href="#">
<span>Clone Scaffold Repository</span>
<span class="material-symbols-outlined text-[18px]">terminal</span>
</a>
</div>
<!-- Repo 3 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-md">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary">github.com/aiconsultant-in</span>
<div class="flex items-center gap-1 text-label-md font-label-md text-on-surface">
<span class="material-symbols-outlined text-[16px] text-amber-400">star</span>
<span>1.9k</span>
</div>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">
              LangGraph Multi-Tenant Agent Scaffold
            </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Production ready state-machine scaffold incorporating checkpoint persistence with Redis, human feedback loops, and token budgeting limits per workspace.
            </p>
<div class="flex flex-wrap gap-1">
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">LangGraph</span>
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">Redis</span>
<span class="px-space-xs py-0.5 rounded bg-surface-container-high text-outline font-code text-code">PostgreSQL</span>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-primary hover:text-secondary transition-colors" href="#">
<span>Clone Scaffold Repository</span>
<span class="material-symbols-outlined text-[18px]">terminal</span>
</a>
</div>
</div>
</div>
</section>
<!-- Weekly Technical Dispatch / Newsletter Subscription Hub -->
<section class="w-full py-space-xl bg-surface-container-low relative overflow-hidden">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin bg-surface-container p-space-lg lg:p-space-xl rounded-xl shadow-2xl relative">
<div class="absolute -right-20 -bottom-20 w-64 h-64 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="flex flex-col md:flex-row items-center justify-between gap-space-xl relative z-10">
<div class="flex flex-col gap-space-sm max-w-xl">
<div class="inline-flex items-center gap-space-xs w-fit px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary text-label-md font-label-md">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
<span>THE SOVEREIGN AI DISPATCH</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
            Read by 14,500+ Indian CTOs, AI Leads &amp; Founders
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Join enterprise engineering leadership receiving our fortnightly no-fluff technical blueprints, benchmark teardowns, and sovereign unit economic models straight from our Bengaluru and Mumbai labs.
          </p>
<div class="flex items-center gap-space-md text-label-md font-label-md text-outline pt-space-xs">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
<span>Zero Spam</span>
</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">tune</span>
<span>Unsubscribe Anytime</span>
</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">shield</span>
<span>No Third-Party Promos</span>
</span>
</div>
</div>
<!-- Subscription Form -->
<div class="w-full md:w-auto flex-1 max-w-md bg-surface-container-lowest p-space-md rounded-lg flex flex-col gap-space-sm">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface font-medium" for="newsletterEmail">Work Email Address</label>
<input class="w-full bg-surface-container text-on-surface px-space-md py-space-sm rounded-lg font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container" id="newsletterEmail" placeholder="cto@enterprise.com" type="email"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface font-medium" for="newsletterRole">Primary Focus</label>
<select class="w-full bg-surface-container text-on-surface px-space-md py-space-sm rounded-lg font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary-container" id="newsletterRole">
<option value="enterprise">Enterprise CTO / Head of Engineering</option>
<option value="founder">AI SaaS / Tech Founder</option>
<option value="architect">Principal AI / ML Architect</option>
<option value="investor">Venture Capital / Tech Investor</option>
</select>
</div>
<button class="w-full bg-primary-container text-on-primary-container py-3 rounded-lg font-label-lg text-label-lg hover:shadow-[0_0_20px_rgba(115,87,255,0.4)] transition-all flex items-center justify-center gap-space-xs mt-space-xs" onclick="document.getElementById('subscribeSuccess').classList.remove('hidden')" type="button">
<span class="material-symbols-outlined text-[18px]">send</span>
<span>Subscribe to Technical Dispatch</span>
</button>
<div class="hidden p-space-sm bg-surface-container-high rounded text-secondary font-label-md text-label-md text-center" id="subscribeSuccess">
            ✓ Registered. Check your inbox for Issue #48 and your welcome architecture kit.
          </div>
</div>
</div>
</div>
</section>
<!-- Interactive Search / Filter Client-Side Script -->

</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/insights.js') }}"></script>
@endpush
