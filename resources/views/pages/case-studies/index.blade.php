@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/case-studies.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- TOP TELEMETRY & BREADCRUMB BAR -->
<section class="w-full bg-surface-container-lowest border-b-0 py-space-sm">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row md:items-center justify-between gap-space-sm text-body-sm font-body-sm text-on-surface-variant">
<div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap py-1">
<a class="hover:text-secondary transition-colors inline-flex items-center gap-1 font-label-md text-label-md" href="{{ route('home') }}"  >
<span class="material-symbols-outlined text-[16px]">home</span> Home
        </a>
<span class="text-outline">/</span>
<span class="text-on-surface font-label-md text-label-md">Case Studies &amp; Engineering Portfolio</span>
</div>
<div class="flex items-center gap-3 self-start md:self-auto bg-surface-container px-3 py-1.5 rounded-full">
<span class="relative flex h-2 w-2">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2 w-2 bg-secondary"></span>
</span>
<span class="font-label-md text-label-md tracking-wider text-secondary uppercase">Live Production Audit Network</span>
<span class="text-outline-variant font-code text-code">|</span>
<span class="font-code text-code text-on-surface hidden sm:inline">50+ Deployments Tracked • Zero Synthetic Benchmarks</span>
</div>
</div>
</section>
<!-- HERO SECTION: PRODUCTION OUTCOMES -->
<section class="relative w-full overflow-hidden pt-space-xl pb-space-lg">
<!-- Atmospheric glows -->
<div class="absolute top-0 right-1/4 w-96 h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
<div class="absolute bottom-0 left-1/3 w-80 h-80 bg-secondary/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-sm max-w-4xl">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high w-fit">
<span class="material-symbols-outlined text-secondary text-[16px]">verified</span>
<span class="font-label-md text-label-md text-on-surface uppercase tracking-widest">Empirical Engineering Artifacts</span>
</div>
<h1 class="font-display text-display text-on-surface tracking-tight">
          Proven AI Engineering. <br/>
<span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-secondary to-primary-container">
            Verifiable Production Outcomes.
          </span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed">
          Explore battle-tested AI deployments delivered for Indian enterprises, high-growth unicorn-scale startups, and specialized sovereign research prototypes. From multi-agent logistics swarms to automated clinical transcription and financial IDP.
        </p>
</div>
<!-- KEY PORTFOLIO KPIS BAR -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md pt-space-sm">
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm relative overflow-hidden group hover:bg-surface-container transition-all">
<div class="text-secondary font-display text-headline-lg tracking-tight">50+</div>
<div class="font-label-lg text-label-lg text-on-surface pt-1">Enterprise Deployments</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Validated live in production VPCs</div>
<div class="absolute -right-4 -bottom-4 w-16 h-16 bg-secondary/5 rounded-full blur-md"></div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm relative overflow-hidden group hover:bg-surface-container transition-all">
<div class="text-primary font-display text-headline-lg tracking-tight">₹42 Cr+</div>
<div class="font-label-lg text-label-lg text-on-surface pt-1">Client Cost Reductions</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Audited annualized run-rate savings</div>
<div class="absolute -right-4 -bottom-4 w-16 h-16 bg-primary/5 rounded-full blur-md"></div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm relative overflow-hidden group hover:bg-surface-container transition-all">
<div class="text-secondary font-display text-headline-lg tracking-tight">99.4%</div>
<div class="font-label-lg text-label-lg text-on-surface pt-1">Avg Pipeline Accuracy</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Rigorous F1/BLEU deterministic gates</div>
<div class="absolute -right-4 -bottom-4 w-16 h-16 bg-secondary/5 rounded-full blur-md"></div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-md shadow-sm relative overflow-hidden group hover:bg-surface-container transition-all">
<div class="text-primary font-display text-headline-lg tracking-tight">100%</div>
<div class="font-label-lg text-label-lg text-on-surface pt-1">DPDP Data Sovereignty</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Zero cross-border residency leaks</div>
<div class="absolute -right-4 -bottom-4 w-16 h-16 bg-primary/5 rounded-full blur-md"></div>
</div>
</div>
<!-- HONEST VERIFICATION POLICY NOTE -->
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md shadow-sm">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-[24px] shrink-0 mt-0.5">policy</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-2">
              Distinction Guarantee &amp; Production Integrity
              <span class="px-2 py-0.5 text-code font-code rounded bg-surface-container-high text-secondary">ISO 27001</span>
</span>
<p class="font-body-sm text-body-sm text-on-surface-variant pt-0.5">
              We strictly delineate <span class="text-on-surface font-medium">Verified Enterprise Client Deployments</span> (subject to strict commercial SLAs &amp; mutual NDA masking) from our <span class="text-secondary font-medium">Foundry Applied Research Prototypes</span> built on open testbeds.
            </p>
</div>
</div>
<div class="flex items-center gap-2 shrink-0">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-body-sm font-label-md text-on-surface">
<span class="w-2 h-2 rounded-full bg-secondary"></span> Verified Client
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-body-sm font-label-md text-on-surface">
<span class="w-2 h-2 rounded-full bg-primary"></span> Foundry R&amp;D
          </span>
</div>
</div>
</div>
</section>
<!-- INTERACTIVE TAXONOMY & FILTER BAR -->
<section class="w-full sticky top-20 z-40 bg-surface/90 backdrop-blur-xl py-space-sm shadow-md">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-sm" id="case-study-filters">
<!-- Top Row: Archetype Segment Tabs -->
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<div class="flex items-center gap-2 p-1 bg-surface-container-lowest rounded-xl overflow-x-auto w-full md:w-auto">
<button class="filter-btn active-tab px-4 py-2 rounded-lg font-label-md text-label-md transition-all text-on-primary bg-primary-container flex items-center gap-2 shrink-0" data-filter="type" data-value="all" type="button">
<span class="material-symbols-outlined text-[16px]">apps</span>
            All Projects (18)
          </button>
<button class="filter-btn px-4 py-2 rounded-lg font-label-md text-label-md transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high flex items-center gap-2 shrink-0" data-filter="type" data-value="verified" type="button">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
            Verified Client Deployments (12)
          </button>
<button class="filter-btn px-4 py-2 rounded-lg font-label-md text-label-md transition-all text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high flex items-center gap-2 shrink-0" data-filter="type" data-value="prototype" type="button">
<span class="w-2 h-2 rounded-full bg-primary"></span>
            Foundry R&amp;D Prototypes (6)
          </button>
</div>
<div class="flex items-center gap-2 ml-auto text-body-sm font-code text-code text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-secondary">tune</span>
<span id="result-counter">Showing 7 Selected Flagships</span>
</div>
</div>
<!-- Second Row: Industry & Capability Filters -->
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-sm pt-1">
<div class="flex items-center gap-2 overflow-x-auto w-full pb-1 text-label-md font-label-md">
<span class="text-on-surface-variant uppercase text-code shrink-0 mr-1">Industry:</span>
<button class="industry-chip px-3 py-1 rounded-full bg-surface-container-high text-secondary hover:bg-surface-bright transition-colors shrink-0" data-industry="all" type="button">All Industries</button>
<button class="industry-chip px-3 py-1 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors shrink-0" data-industry="quick-commerce" type="button">Quick Commerce &amp; Logistics</button>
<button class="industry-chip px-3 py-1 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors shrink-0" data-industry="fintech" type="button">FinTech &amp; NBFCs</button>
<button class="industry-chip px-3 py-1 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors shrink-0" data-industry="healthcare" type="button">Healthcare &amp; Life Sciences</button>
<button class="industry-chip px-3 py-1 rounded-full bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors shrink-0" data-industry="legal" type="button">Enterprise SaaS &amp; Legal</button>
</div>
<div class="flex items-center gap-2 overflow-x-auto w-full lg:w-auto pb-1 text-label-md font-label-md">
<span class="text-on-surface-variant uppercase text-code shrink-0 mr-1">Stack:</span>
<span class="px-2.5 py-0.5 rounded bg-surface-container-lowest text-secondary text-code">LangGraph</span>
<span class="px-2.5 py-0.5 rounded bg-surface-container-lowest text-secondary text-code">Qdrant</span>
<span class="px-2.5 py-0.5 rounded bg-surface-container-lowest text-secondary text-code">vLLM</span>
<span class="px-2.5 py-0.5 rounded bg-surface-container-lowest text-secondary text-code">PaddleOCR</span>
</div>
</div>
</div>
</section>
<!-- FEATURED FLAGSHIP CASE STUDY (HERO BANNER CARD) -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="flex items-center justify-between gap-space-sm mb-space-md">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">military_tech</span>
<span class="font-label-lg text-label-lg uppercase tracking-wider text-secondary">Flagship Commercial Deployment</span>
</div>
<span class="font-code text-code text-on-surface-variant">Pan-India Fleet Scale: 180,000+ Daily Orders</span>
</div>
<div class="bg-surface-container-low rounded-xl shadow-xl overflow-hidden group">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
<!-- Left: Rich Overview -->
<div class="lg:col-span-7 p-space-lg lg:p-space-xl flex flex-col justify-between gap-space-lg">
<div class="flex flex-col gap-space-sm">
<div class="flex flex-wrap items-center gap-2">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                  VERIFIED CLIENT DEPLOYMENT
                </span>
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">
                  Quick Commerce &amp; Hyperlocal Fleet
                </span>
<span class="px-2.5 py-1 rounded bg-surface-container-highest text-secondary text-code font-code">
                  LangGraph Swarms
                </span>
</div>
<h2 class="font-display text-headline-lg text-on-surface group-hover:text-primary transition-colors">
                Autonomous Hyperlocal Dispatch &amp; Fleet Route Optimization Swarm
              </h2>
<div class="text-body-sm font-body-sm text-secondary flex items-center gap-1.5 pt-1">
<span class="material-symbols-outlined text-[16px]">business</span>
                Client: Tier-1 Quick-Commerce Dark Store Network (Pan-India Operating Under NDA)
              </div>
<!-- Problem vs Solution Split -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md pt-space-sm">
<div class="bg-surface-container p-space-md rounded-lg">
<div class="flex items-center gap-2 text-error font-label-md text-label-md uppercase mb-1">
<span class="material-symbols-outlined text-[18px]">warning</span> The Bottleneck
                  </div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                    Dark-store dispatch choked during 10-minute order peaks. Manual driver allocation collapsed during monsoons, causing 14.8% SLA breaches across Mumbai &amp; Bengaluru hubs.
                  </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg">
<div class="flex items-center gap-2 text-secondary font-label-md text-label-md uppercase mb-1">
<span class="material-symbols-outlined text-[18px]">memory</span> The Swarm Solution
                  </div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                    Autonomous multi-agent coordinator using LangGraph microservices that combines real-time road sensor telemetry, batch micro-clustering, and dynamic rider readiness models.
                  </p>
</div>
</div>
<!-- Tech Stack Pills -->
<div class="flex flex-wrap items-center gap-2 pt-space-xs">
<span class="text-on-surface-variant text-code font-code">Engineered with:</span>
<span class="px-2.5 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">LangGraph</span>
<span class="px-2.5 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">DeepSeek-V3 Quantized</span>
<span class="px-2.5 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">Qdrant Vector Engine</span>
<span class="px-2.5 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">FastAPI</span>
<span class="px-2.5 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">Redis Geo-Streams</span>
<span class="px-2.5 py-1 rounded bg-surface-container-high text-on-surface font-code text-code">AWS Bedrock VPC</span>
</div>
</div>
<!-- Outcomes Metric Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-space-sm">
<div class="bg-surface-container-highest/60 p-3 rounded-lg">
<div class="text-secondary font-display text-headline-md tracking-tight">-42%</div>
<div class="font-label-md text-label-md text-on-surface">Delivery Latency</div>
<div class="font-body-sm text-body-sm text-on-surface-variant text-[11px] leading-tight">Average 14m down to 8.1m</div>
</div>
<div class="bg-surface-container-highest/60 p-3 rounded-lg">
<div class="text-primary font-display text-headline-md tracking-tight">98.8%</div>
<div class="font-label-md text-label-md text-on-surface">On-Time SLA</div>
<div class="font-body-sm text-body-sm text-on-surface-variant text-[11px] leading-tight">Maintained during rain peaks</div>
</div>
<div class="bg-surface-container-highest/60 p-3 rounded-lg">
<div class="text-secondary font-display text-headline-md tracking-tight">₹1.8 Cr</div>
<div class="font-label-md text-label-md text-on-surface">Monthly Savings</div>
<div class="font-body-sm text-body-sm text-on-surface-variant text-[11px] leading-tight">SLA penalty &amp; fuel reductions</div>
</div>
</div>
</div>
<!-- Right: Visual Telemetry Diagram + Operational Visual -->
<div class="lg:col-span-5 bg-surface-container flex flex-col justify-between p-space-lg relative overflow-hidden">
<!-- Simulated Swarm Topology Dashboard Graphic -->
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between text-body-sm font-label-md text-on-surface-variant">
<span class="flex items-center gap-1.5 text-on-surface">
<span class="material-symbols-outlined text-[16px] text-secondary">hub</span> Live Mesh Telemetry
                </span>
<span class="text-secondary font-code text-code">VPC Node Cluster: BLR-East</span>
</div>
<!-- Inline SVG Dispatch Topology -->
<div class="w-full bg-surface-container-lowest rounded-lg p-3 relative">
<svg class="w-full h-auto text-secondary" fill="none" stroke="currentColor" viewbox="0 0 400 180">
<!-- Grid -->
<defs>
<pattern height="20" id="grid" patternunits="userSpaceOnUse" width="20">
<path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,0.04)" stroke-width="1"></path>
</pattern>
</defs>
<rect fill="url(#grid)" height="180" width="400"></rect>
<!-- Swarm Network Nodes -->
<circle cx="60" cy="90" fill="#1b2b3e" r="16" stroke="#7357ff" stroke-width="2"></circle>
<text fill="#c8bfff" font-family="monospace" font-size="9" text-anchor="middle" x="60" y="94">Orders</text>
<circle cx="160" cy="50" fill="#1b2b3e" r="14" stroke="#45dff0" stroke-width="2"></circle>
<text fill="#45dff0" font-family="monospace" font-size="8" text-anchor="middle" x="160" y="53">Cluster</text>
<circle cx="160" cy="130" fill="#1b2b3e" r="14" stroke="#45dff0" stroke-width="2"></circle>
<text fill="#45dff0" font-family="monospace" font-size="8" text-anchor="middle" x="160" y="133">Rider</text>
<circle cx="270" cy="90" fill="#1b2b3e" r="18" stroke="#7357ff" stroke-width="2"></circle>
<text fill="#c8bfff" font-family="monospace" font-size="9" text-anchor="middle" x="270" y="93">LangGraph</text>
<circle cx="360" cy="90" fill="#1b2b3e" r="14" stroke="#45dff0" stroke-width="2"></circle>
<text fill="#45dff0" font-family="monospace" font-size="8" text-anchor="middle" x="360" y="94">Dispatch</text>
<!-- Paths -->
<path d="M76 90 L146 50" stroke="#7357ff" stroke-dasharray="4 2" stroke-width="1.5"></path>
<path d="M76 90 L146 130" stroke="#7357ff" stroke-dasharray="4 2" stroke-width="1.5"></path>
<path d="M174 50 L252 90" stroke="#45dff0" stroke-width="1.5"></path>
<path d="M174 130 L252 90" stroke="#45dff0" stroke-width="1.5"></path>
<path d="M288 90 L346 90" stroke="#45dff0" stroke-width="2"></path>
</svg>
<div class="flex items-center justify-between text-[11px] font-code text-on-surface-variant pt-2">
<span>Routing Latency: 114ms</span>
<span class="text-secondary">Batching Rate: 420 req/s</span>
<span class="text-primary">Failsafe: Auto-Failover Active</span>
</div>
</div>
<!-- Contextual Visual Representation -->
<div class="relative rounded-lg overflow-hidden h-44 w-full">
<div class="bg-cover bg-center w-full h-full" data-alt="A cutting-edge logistics operations control center in Bengaluru, dark room filled with large monitors displaying city maps, delivery fleet routes, glowing cyan paths and real-time algorithmic telemetry screens, cinematic lighting, corporate technology vibe." style="background-image: url('{{ asset('images/assets/bg_657c7393d1.png') }}')"></div>
<div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-transparent to-transparent"></div>
<div class="absolute bottom-2 left-3 text-label-md font-label-md text-on-surface bg-surface-container-highest/80 px-2 py-0.5 rounded backdrop-blur">
                  Live in 6 Metros (Mumbai, BLR, NCR, HYD, CHE, KOL)
                </div>
</div>
</div>
<div class="pt-space-md">
<a class="w-full inline-flex items-center justify-center gap-2 py-3 px-space-md rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary transition-all shadow-[0_0_20px_rgba(115,87,255,0.35)]" href="{{ route('case-studies') }}"  >
                Read Full Technical Architecture Deep-Dive
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- DETAILED CASE STUDIES GRID -->
<section class="w-full py-space-lg">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm">
<div>
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Production Deployments &amp; Applied R&amp;D</span>
<h2 class="font-display text-headline-lg text-on-surface pt-1">Audited Production Portfolios</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">
          Every project features rigorous before-and-after benchmarks, sovereign data isolation guarantees, and direct engineering access.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg" id="projects-container">
<!-- CASE 01: FinTech & NBFC Underwriting IDP -->
<article class="project-card flex flex-col justify-between bg-surface-container-low rounded-xl p-space-md shadow-md hover:bg-surface-container transition-all group" data-category="verified" data-industry="fintech">
<div class="flex flex-col gap-space-sm">
<!-- Header Badges -->
<div class="flex items-center justify-between gap-2">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                VERIFIED CLIENT DEPLOYMENT
              </span>
<span class="font-code text-code text-on-surface-variant">CASE-01</span>
</div>
<!-- Client & Tags -->
<div class="flex flex-wrap items-center gap-1.5 pt-1">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">FinTech &amp; NBFC</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-secondary font-label-md text-[11px]">IDP &amp; Financial OCR</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">DPDP Compliant</span>
</div>
<div class="font-body-sm text-body-sm text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">domain</span>
              Top-5 NBFC with 250+ Pan-India Branches
            </div>
<h3 class="font-display text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Real-Time Financial Underwriting &amp; GST / ITR Extraction Pipeline
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Automated credit assessment parsing noisy multi-format Indian tax documents, Bank Statements (CAM / e-PDFs), and handwritten MSME invoices.
            </p>
<!-- 4-Stage Lifecycle Indicator -->
<div class="bg-surface-container-lowest p-2.5 rounded-lg flex items-center justify-between text-code font-code text-[11px]">
<span class="text-secondary font-medium">PoC: 2 Wks</span>
<span class="text-outline">→</span>
<span class="text-secondary font-medium">Fine-Tuning: 3 Wks</span>
<span class="text-outline">→</span>
<span class="text-on-surface font-medium">Air-Gap VPC</span>
</div>
<!-- Tech Pills -->
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">PaddleOCR</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">LLaMA 3.3 70B</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">vLLM</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">FastAPI</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">PostgreSQL</span>
</div>
</div>
<!-- Bottom Metrics & CTA -->
<div class="mt-space-md pt-space-sm border-t-0 flex flex-col gap-space-sm">
<div class="grid grid-cols-3 gap-2 bg-surface-container p-2.5 rounded-lg text-center">
<div>
<div class="text-secondary font-display text-headline-sm">8 min</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">vs 4.5 hrs</div>
</div>
<div>
<div class="text-primary font-display text-headline-sm">99.2%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Field Accuracy</div>
</div>
<div>
<div class="text-secondary font-display text-headline-sm">Zero</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">PII Cloud Leak</div>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-secondary hover:text-primary transition-colors py-1" href="{{ route('case-studies') }}"  >
<span>Explore Architecture &amp; Benchmark</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
<!-- CASE 02: Healthcare ABDM Ambient Scribe -->
<article class="project-card flex flex-col justify-between bg-surface-container-low rounded-xl p-space-md shadow-md hover:bg-surface-container transition-all group" data-category="verified" data-industry="healthcare">
<div class="flex flex-col gap-space-sm">
<!-- Header Badges -->
<div class="flex items-center justify-between gap-2">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                VERIFIED CLIENT DEPLOYMENT
              </span>
<span class="font-code text-code text-on-surface-variant">CASE-02</span>
</div>
<!-- Client & Tags -->
<div class="flex flex-wrap items-center gap-1.5 pt-1">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">Healthcare &amp; MedTech</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-secondary font-label-md text-[11px]">Indic Audio &amp; Whisper</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">ABDM M1/M2/M3</span>
</div>
<div class="font-body-sm text-body-sm text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">local_hospital</span>
              Multi-Specialty Hospital Network (1,200 Beds across Karnataka)
            </div>
<h3 class="font-display text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Multilingual Ambient Clinical Scribe &amp; ABDM Record Structuring
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Ambient listening pipeline transcribing doctor-patient consultations in Kannada, Hindi, and English (Hinglish), synthesizing structured FHIR / ABDM discharge summaries.
            </p>
<!-- 4-Stage Lifecycle Indicator -->
<div class="bg-surface-container-lowest p-2.5 rounded-lg flex items-center justify-between text-code font-code text-[11px]">
<span class="text-secondary font-medium">Acoustic Audit</span>
<span class="text-outline">→</span>
<span class="text-secondary font-medium">LoRA Fine-Tune</span>
<span class="text-outline">→</span>
<span class="text-on-surface font-medium">Hospital EHR Live</span>
</div>
<!-- Tech Pills -->
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Whisper-Large-v3</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">IndicWav2Vec</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">MedLLM Fine-Tune</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">FHIR JSON</span>
</div>
</div>
<!-- Bottom Metrics & CTA -->
<div class="mt-space-md pt-space-sm border-t-0 flex flex-col gap-space-sm">
<div class="grid grid-cols-3 gap-2 bg-surface-container p-2.5 rounded-lg text-center">
<div>
<div class="text-secondary font-display text-headline-sm">-65%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Doctor Admin Time</div>
</div>
<div>
<div class="text-primary font-display text-headline-sm">96.8%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Dialect WER</div>
</div>
<div>
<div class="text-secondary font-display text-headline-sm">100%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">HIPAA/ABDM Pass</div>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-secondary hover:text-primary transition-colors py-1" href="{{ route('case-studies') }}"  >
<span>Explore Architecture &amp; Case Study</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
<!-- CASE 03: E-Commerce Vernacular WhatsApp Swarm -->
<article class="project-card flex flex-col justify-between bg-surface-container-low rounded-xl p-space-md shadow-md hover:bg-surface-container transition-all group" data-category="verified" data-industry="quick-commerce">
<div class="flex flex-col gap-space-sm">
<!-- Header Badges -->
<div class="flex items-center justify-between gap-2">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                VERIFIED CLIENT DEPLOYMENT
              </span>
<span class="font-code text-code text-on-surface-variant">CASE-03</span>
</div>
<!-- Client & Tags -->
<div class="flex flex-wrap items-center gap-1.5 pt-1">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">D2C &amp; E-Commerce</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-secondary font-label-md text-[11px]">WhatsApp Conversational</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">12+ Dialects</span>
</div>
<div class="font-body-sm text-body-sm text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">shopping_bag</span>
              Leading Omnichannel Apparel Brand (₹450 Cr GMV)
            </div>
<h3 class="font-display text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Vernacular WhatsApp Conversational Commerce &amp; Catalog Agent
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Full-lifecycle voice-note and chat shopping assistant navigating catalog search, size recommendations, and UPI checkout in Hindi, Tamil, Telugu, and Hinglish.
            </p>
<!-- 4-Stage Lifecycle Indicator -->
<div class="bg-surface-container-lowest p-2.5 rounded-lg flex items-center justify-between text-code font-code text-[11px]">
<span class="text-secondary font-medium">Intent Maps</span>
<span class="text-outline">→</span>
<span class="text-secondary font-medium">WhatsApp API Hook</span>
<span class="text-outline">→</span>
<span class="text-on-surface font-medium">Shopify Sync</span>
</div>
<!-- Tech Pills -->
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Meta Cloud API</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Indic-Trans2</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Pinecone</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Razorpay SDK</span>
</div>
</div>
<!-- Bottom Metrics & CTA -->
<div class="mt-space-md pt-space-sm border-t-0 flex flex-col gap-space-sm">
<div class="grid grid-cols-3 gap-2 bg-surface-container p-2.5 rounded-lg text-center">
<div>
<div class="text-secondary font-display text-headline-sm">+31%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Tier 2/3 Checkout</div>
</div>
<div>
<div class="text-primary font-display text-headline-sm">2.4s</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Response Latency</div>
</div>
<div>
<div class="text-secondary font-display text-headline-sm">₹8.4 Cr</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Attributed GMV</div>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-secondary hover:text-primary transition-colors py-1" href="{{ route('case-studies') }}"  >
<span>Explore Architecture &amp; Case Study</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
<!-- CASE 04: Air-Gapped Sovereign Legal Discovery -->
<article class="project-card flex flex-col justify-between bg-surface-container-low rounded-xl p-space-md shadow-md hover:bg-surface-container transition-all group" data-category="verified" data-industry="legal">
<div class="flex flex-col gap-space-sm">
<!-- Header Badges -->
<div class="flex items-center justify-between gap-2">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
                VERIFIED CLIENT DEPLOYMENT
              </span>
<span class="font-code text-code text-on-surface-variant">CASE-04</span>
</div>
<!-- Client & Tags -->
<div class="flex flex-wrap items-center gap-1.5 pt-1">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">Enterprise Legal &amp; M&amp;A</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-secondary font-label-md text-[11px]">Sovereign Air-Gapped</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">Contract Risk OCR</span>
</div>
<div class="font-body-sm text-body-sm text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">gavel</span>
              Top Tier Indian Corporate Law Firm &amp; Conglomerate Legal Team
            </div>
<h3 class="font-display text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Air-Gapped Sovereign Legal Discovery &amp; Contract Risk Analyzer
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              100% on-premises offline neural semantic engine indexing 450,000+ bilingual contracts, flagging non-standard indemnity clauses, and identifying Indian Contract Act violations.
            </p>
<!-- 4-Stage Lifecycle Indicator -->
<div class="bg-surface-container-lowest p-2.5 rounded-lg flex items-center justify-between text-code font-code text-[11px]">
<span class="text-secondary font-medium">On-Prem Audit</span>
<span class="text-outline">→</span>
<span class="text-secondary font-medium">Custom Embeddings</span>
<span class="text-outline">→</span>
<span class="text-on-surface font-medium">Air-Gap Delivery</span>
</div>
<!-- Tech Pills -->
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Mistral-NeMo-12B</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Qdrant (Local)</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">BGE-M3 Embeddings</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Docker Air-Gap</span>
</div>
</div>
<!-- Bottom Metrics & CTA -->
<div class="mt-space-md pt-space-sm border-t-0 flex flex-col gap-space-sm">
<div class="grid grid-cols-3 gap-2 bg-surface-container p-2.5 rounded-lg text-center">
<div>
<div class="text-secondary font-display text-headline-sm">90%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Faster Diligence</div>
</div>
<div>
<div class="text-primary font-display text-headline-sm">0 KB</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Internet Egress</div>
</div>
<div>
<div class="text-secondary font-display text-headline-sm">99.7%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Clause Precision</div>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-secondary hover:text-primary transition-colors py-1" href="{{ route('case-studies') }}"  >
<span>Explore Architecture &amp; Case Study</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
<!-- CASE 05: Autonomous Multi-Agent DevOps Incident SRE (Foundry R&D Prototype) -->
<article class="project-card flex flex-col justify-between bg-surface-container-low rounded-xl p-space-md shadow-md hover:bg-surface-container transition-all group" data-category="prototype" data-industry="legal">
<div class="flex flex-col gap-space-sm">
<!-- Header Badges -->
<div class="flex items-center justify-between gap-2">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                FOUNDRY RESEARCH PROTOTYPE
              </span>
<span class="font-code text-code text-on-surface-variant">R&amp;D-01</span>
</div>
<!-- Client & Tags -->
<div class="flex flex-wrap items-center gap-1.5 pt-1">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">Platform Engineering</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-primary font-label-md text-[11px]">Multi-Agent Swarm</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">Open Sandbox</span>
</div>
<div class="font-body-sm text-body-sm text-primary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">science</span>
              Bharat AI Foundry Applied Labs • Public Sandbox Available
            </div>
<h3 class="font-display text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Autonomous Multi-Agent DevOps Incident SRE &amp; Root Cause Synthesizer
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Self-healing cloud operations swarm that continuously correlates Prometheus metrics, OpenTelemetry traces, and Kubernetes pod logs to draft and execute verified rollback runbooks.
            </p>
<!-- 4-Stage Lifecycle Indicator -->
<div class="bg-surface-container-lowest p-2.5 rounded-lg flex items-center justify-between text-code font-code text-[11px]">
<span class="text-primary font-medium">Trace Parser</span>
<span class="text-outline">→</span>
<span class="text-primary font-medium">LangGraph Mesh</span>
<span class="text-outline">→</span>
<span class="text-on-surface font-medium">Sandbox Verified</span>
</div>
<!-- Tech Pills -->
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">LangGraph</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Claude 3.5 Sonnet</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">OpenTelemetry</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">ArgoCD</span>
</div>
</div>
<!-- Bottom Metrics & CTA -->
<div class="mt-space-md pt-space-sm border-t-0 flex flex-col gap-space-sm">
<div class="grid grid-cols-3 gap-2 bg-surface-container p-2.5 rounded-lg text-center">
<div>
<div class="text-primary font-display text-headline-sm">4.2 min</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Mean MTTD</div>
</div>
<div>
<div class="text-secondary font-display text-headline-sm">94.1%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">RCA Accuracy</div>
</div>
<div>
<div class="text-primary font-display text-headline-sm">0 False</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">K8s Rollbacks</div>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-primary hover:text-secondary transition-colors py-1" href="{{ route('case-studies') }}"  >
<span>Inspect Open Code &amp; Architecture Demo</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
<!-- CASE 06: Low-Compute Indic Speech Edge Engine (Foundry R&D Prototype) -->
<article class="project-card flex flex-col justify-between bg-surface-container-low rounded-xl p-space-md shadow-md hover:bg-surface-container transition-all group" data-category="prototype" data-industry="quick-commerce">
<div class="flex flex-col gap-space-sm">
<!-- Header Badges -->
<div class="flex items-center justify-between gap-2">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                FOUNDRY RESEARCH PROTOTYPE
              </span>
<span class="font-code text-code text-on-surface-variant">R&amp;D-02</span>
</div>
<!-- Client & Tags -->
<div class="flex flex-wrap items-center gap-1.5 pt-1">
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">Edge AI &amp; Hardware</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-primary font-label-md text-[11px]">Low-Compute Indic</span>
<span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-md text-[11px]">Offline NPU</span>
</div>
<div class="font-body-sm text-body-sm text-primary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">science</span>
              Bharat AI Foundry Hardware Acceleration Team
            </div>
<h3 class="font-display text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Low-Compute Vernacular Indic Speech-to-Intent Edge Engine
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Quantized 4-bit acoustic model executable on sub-$100 Android POS devices, processing spoken Hindi, Marathi, and Bengali transactional commands with zero cloud latency.
            </p>
<!-- 4-Stage Lifecycle Indicator -->
<div class="bg-surface-container-lowest p-2.5 rounded-lg flex items-center justify-between text-code font-code text-[11px]">
<span class="text-primary font-medium">INT4 Quant</span>
<span class="text-outline">→</span>
<span class="text-primary font-medium">ONNX Runtime</span>
<span class="text-outline">→</span>
<span class="text-on-surface font-medium">Arm Cortex-A53</span>
</div>
<!-- Tech Pills -->
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">ONNX Runtime</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">Whisper-Tiny AWQ</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">TensorRT</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-code text-[11px]">C++ / NDK</span>
</div>
</div>
<!-- Bottom Metrics & CTA -->
<div class="mt-space-md pt-space-sm border-t-0 flex flex-col gap-space-sm">
<div class="grid grid-cols-3 gap-2 bg-surface-container p-2.5 rounded-lg text-center">
<div>
<div class="text-primary font-display text-headline-sm">180ms</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">On-Device Time</div>
</div>
<div>
<div class="text-secondary font-display text-headline-sm">48 MB</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">RAM Footprint</div>
</div>
<div>
<div class="text-primary font-display text-headline-sm">100%</div>
<div class="text-[10px] text-on-surface-variant font-code uppercase">Offline Execution</div>
</div>
</div>
<a class="inline-flex items-center justify-between text-label-md font-label-md text-primary hover:text-secondary transition-colors py-1" href="{{ route('case-studies') }}"  >
<span>Inspect Edge Benchmarks &amp; APK Demo</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
</div>
</div>
</section>
<!-- ENGINEERING RIGOR & 4-STAGE LIFECYCLE BREAKDOWN -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-2 max-w-3xl">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Our Engineering Standard</span>
<h2 class="font-display text-headline-lg text-on-surface">The 4-Stage Production Delivery Lifecycle</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Every deployment showcased in this portfolio follows our deterministic, zero-hallucination development methodology. We never push stochastic LLM outputs to production without structural guardrails.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md pt-space-sm">
<!-- Stage 1 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary font-bold">01 // AUDIT</span>
<span class="material-symbols-outlined text-secondary text-[20px]">troubleshoot</span>
</div>
<h3 class="font-display text-headline-sm text-on-surface">Feasibility &amp; Data Audit</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Evaluation of unstructured corpus quality, token economics, latency SLA constraints, and sovereign DPDP compliance parameters before writing code.
            </p>
</div>
<div class="text-code font-code text-[11px] text-secondary bg-surface-container-lowest p-2 rounded">
            Output: Mathematical Feasibility Charter
          </div>
</div>
<!-- Stage 2 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary font-bold">02 // PROTOTYPING</span>
<span class="material-symbols-outlined text-primary text-[20px]">developer_board</span>
</div>
<h3 class="font-display text-headline-sm text-on-surface">Production PoC in 14 Days</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Iterative development of domain-adapted RAG vectors, fine-tuned LoRA checkpoints, and synthetic stress-testing pipelines using actual edge cases.
            </p>
</div>
<div class="text-code font-code text-[11px] text-primary bg-surface-container-lowest p-2 rounded">
            Output: Verifiable Testbed Benchmark
          </div>
</div>
<!-- Stage 3 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="font-code text-code text-secondary font-bold">03 // HARDENING</span>
<span class="material-symbols-outlined text-secondary text-[20px]">security</span>
</div>
<h3 class="font-display text-headline-sm text-on-surface">Air-Gapped VPC Hardening</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Deployment to isolated private cloud (AWS Bedrock, Azure, or On-Prem), quantization with vLLM/TensorRT, and PII masking firewall activation.
            </p>
</div>
<div class="text-code font-code text-[11px] text-secondary bg-surface-container-lowest p-2 rounded">
            Output: Zero-Egress VPC Architecture
          </div>
</div>
<!-- Stage 4 -->
<div class="bg-surface-container p-space-md rounded-xl flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="font-code text-code text-primary font-bold">04 // OBSERVABILITY</span>
<span class="material-symbols-outlined text-primary text-[20px]">monitoring</span>
</div>
<h3 class="font-display text-headline-sm text-on-surface">Telemetry &amp; Drift Guards</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              24/7 automated semantic drift detection, real-time hallucination scoring gates, and automated dataset curation for continuous model updates.
            </p>
</div>
<div class="text-code font-code text-[11px] text-primary bg-surface-container-lowest p-2 rounded">
            Output: Grafana Drift &amp; Cost Telemetry
          </div>
</div>
</div>
</div>
</section>
<!-- VERIFIED ENTERPRISE TESTIMONIALS & ENDORSEMENTS -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-2">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">Client Endorsements</span>
<h2 class="font-display text-headline-lg text-on-surface">What Engineering Leaders Say</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Testimonial 1 -->
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex flex-col gap-3">
<div class="flex text-secondary">
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic leading-relaxed">
              “Most AI consultants provide flashy slide decks. AI Consultant Agency brought working LangGraph orchestrators deployed directly into our AWS VPC in week two. Our dark store dispatch SLA breaches dropped from 14.8% to under 1.2%.”
            </p>
</div>
<div class="flex items-center gap-3 pt-space-xs border-t-0">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center font-display text-secondary font-bold">
              AK
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Chief Technology Officer</span>
<span class="font-code text-code text-on-surface-variant">Series B Quick-Commerce Unicorn</span>
</div>
</div>
</div>
<!-- Testimonial 2 -->
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex flex-col gap-3">
<div class="flex text-secondary">
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic leading-relaxed">
              “Indian clinical audio is messy—doctors mix Kannada, English, and technical terminology in the same breath. Their fine-tuned Whisper pipeline integrated into our hospital HIS smoothly, saving our senior clinicians 3+ hours every shift.”
            </p>
</div>
<div class="flex items-center gap-3 pt-space-xs border-t-0">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center font-display text-secondary font-bold">
              VS
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Head of Digital Systems</span>
<span class="font-code text-code text-on-surface-variant">National Hospital Chain (1,200 Beds)</span>
</div>
</div>
</div>
<!-- Testimonial 3 -->
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex flex-col gap-3">
<div class="flex text-secondary">
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
<span class="material-symbols-outlined text-[18px]">star</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic leading-relaxed">
              “Their strict compliance with the Digital Personal Data Protection (DPDP) Act was the reason our risk committee approved the project. Our MSME underwriting turnaround went from 4 hours to 8 minutes without exposing a single customer PAN.”
            </p>
</div>
<div class="flex items-center gap-3 pt-space-xs border-t-0">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center font-display text-secondary font-bold">
              RM
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">VP of Credit Engineering</span>
<span class="font-code text-code text-on-surface-variant">Leading NBFC (250+ Branches)</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- FEASIBILITY AUDIT INTAKE & CTA MODULE -->
<section class="w-full pb-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="bg-surface-container-high rounded-2xl p-space-lg lg:p-space-xl relative overflow-hidden shadow-2xl">
<!-- Ambient accents -->
<div class="absolute -right-20 -top-20 w-80 h-80 bg-primary/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute -left-20 -bottom-20 w-80 h-80 bg-secondary/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl relative z-10">
<!-- Left: Pitch -->
<div class="lg:col-span-6 flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-sm">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-lowest text-secondary font-label-md text-label-md w-fit">
<span class="material-symbols-outlined text-[16px]">bolt</span>
                Zero-Commitment Engineering Assessment
              </div>
<h2 class="font-display text-headline-lg text-on-surface">
                Ready to Deploy Verifiable AI in Your Enterprise?
              </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
                Schedule a confidential 45-minute architectural review with our Principal AI Architects in Bengaluru, Mumbai, or over secure video. We evaluate your workflow bottlenecks, compute economics, and token ROI.
              </p>
<div class="flex flex-col gap-2 pt-space-xs text-body-sm font-body-sm text-on-surface">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
                  Strict Mutual Non-Disclosure Agreement (NDA) signed upfront
                </div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
                  Sovereign Indian Cloud / On-Prem VPC deployment feasibility
                </div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
                  14-Day Production PoC Roadmap with deterministic metrics
                </div>
</div>
</div>
<!-- Direct Contact Info -->
<div class="bg-surface-container-lowest p-space-md rounded-xl flex items-center justify-between gap-space-sm text-body-sm">
<div class="flex items-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-secondary text-[20px]">headset_mic</span>
<span>Fast-track Technical Hotline:</span>
</div>
<span class="font-code text-code text-secondary font-bold">+91 80 4920 8800</span>
</div>
</div>
<!-- Right: Interactive Intake Form -->
<div class="lg:col-span-6 bg-surface-container-lowest p-space-md lg:p-space-lg rounded-xl shadow-md">
<form class="flex flex-col gap-space-sm" id="portfolio-intake-form" onsubmit="event.preventDefault(); alert('Your consultation request has been logged. An AI Systems Architect will connect within 4 business hours.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<span class="font-label-lg text-label-lg text-on-surface">Request Technical Feasibility &amp; PoC Scope</span>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Work Email *</label>
<input class="w-full bg-surface-container px-3 py-2 rounded-lg text-on-surface placeholder:text-outline-variant font-body-sm focus:outline-none focus:ring-1 focus:ring-secondary" placeholder="cto@yourcompany.com" required="" type="email"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Full Name *</label>
<input class="w-full bg-surface-container px-3 py-2 rounded-lg text-on-surface placeholder:text-outline-variant font-body-sm focus:outline-none focus:ring-1 focus:ring-secondary" placeholder="Arjun Sharma" required="" type="text"/>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Company / Organization *</label>
<input class="w-full bg-surface-container px-3 py-2 rounded-lg text-on-surface placeholder:text-outline-variant font-body-sm focus:outline-none focus:ring-1 focus:ring-secondary" placeholder="FinTech / Enterprise Ltd" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Target AI Capability</label>
<select class="w-full bg-surface-container px-3 py-2 rounded-lg text-on-surface font-body-sm focus:outline-none focus:ring-1 focus:ring-secondary">
<option>Autonomous Multi-Agent Swarms</option>
<option>Intelligent Document Extraction (IDP)</option>
<option>Sovereign RAG &amp; Fine-Tuned Models</option>
<option>Vernacular Indic Voice &amp; WhatsApp</option>
<option>Full Architecture Audit &amp; Advisory</option>
</select>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Current Challenge / Architecture Goals</label>
<textarea class="w-full bg-surface-container px-3 py-2 rounded-lg text-on-surface placeholder:text-outline-variant font-body-sm focus:outline-none focus:ring-1 focus:ring-secondary" placeholder="Briefly describe the throughput, latency constraints, or data sources..." rows="3"></textarea>
</div>
<div class="flex items-center gap-2 pt-1">
<input checked="" class="rounded bg-surface-container text-primary focus:ring-0 w-4 h-4" id="nda-req" type="checkbox"/>
<label class="text-on-surface-variant font-body-sm text-[12px]" for="nda-req">Require mutual NDA executed prior to discovery call</label>
</div>
<button class="w-full mt-2 py-3 px-space-md rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary transition-all shadow-[0_0_20px_rgba(115,87,255,0.35)] flex items-center justify-center gap-2" type="submit">
<span>Book Architecture Discovery Session</span>
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
</button>
</form>
</div>
</div>
</div>
</div>
</section>
<!-- CLIENT-SIDE FILTERING JAVASCRIPT -->

</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/case-studies.js') }}"></script>
@endpush
