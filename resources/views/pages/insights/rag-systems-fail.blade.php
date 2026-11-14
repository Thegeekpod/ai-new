@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/article.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- Reading Progress Bar (Fixed beneath Shell Header) -->
<div class="sticky top-[120px] left-0 w-full z-40 bg-surface-container-lowest/80 backdrop-blur-md">
<div class="h-1 bg-gradient-to-r from-primary-container via-primary to-secondary w-0 transition-all duration-150 ease-out" id="scroll-progress"></div>
</div>
<!-- Breadcrumb & Article Hero Area -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<!-- Breadcrumb Bar -->
<nav class="flex flex-wrap items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" href="{{ route('insights') }}"  >Insights</a>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<span class="text-tertiary">Architecture Blueprints</span>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<span class="text-secondary truncate max-w-xs md:max-w-md">Why 80% of Enterprise RAG Systems Fail</span>
</nav>
<!-- Category Pill & Review Status -->
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<div class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md tracking-wider uppercase">
<span class="w-1.5 h-1.5 rounded-full bg-secondary shadow-[0_0_8px_#45dff0]"></span>
          Architecture Blueprints • Enterprise FinTech
        </div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container text-tertiary font-label-md text-label-md">
<span class="material-symbols-outlined text-[15px] text-primary">verified</span>
          Peer-Reviewed Engineering Memo
        </div>
</div>
<!-- Main Headline & Subtitle -->
<div class="flex flex-col gap-space-md max-w-5xl">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
          Why 80% of Enterprise RAG Systems Fail in Production—And How We Built Deterministic 99.4% Accuracy for Indian Banking
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
          A practitioner’s teardown of context fragmentation, Indian scanned document noise, vector hallucinations, and the hybrid reranking architecture we deployed inside air-gapped AWS Mumbai VPCs.
        </p>
</div>
<!-- Author Card & Social Actions Split -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg pt-space-md bg-surface-container-low p-space-lg rounded-xl">
<!-- Author Profile -->
<div class="flex items-center gap-space-md">
<div class="relative w-14 h-14 rounded-full overflow-hidden flex-shrink-0 bg-surface-container-high shadow-md">
<img class="w-full h-full object-cover" data-alt="Portrait of Vikramaditya Sharma, high tech AI architect wearing minimalist dark turtleneck with subtle architectural blue and purple backlighting, professional and sharp focus" src="{{ asset('images/assets/img_ae12bd189e.png') }}"/>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold">Vikramaditya Sharma</span>
<span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
</div>
<span class="font-label-md text-label-md text-primary font-medium">Principal AI Architect, AI Consultant Agency</span>
<span class="font-body-sm text-body-sm text-outline pt-0.5 line-clamp-1">Former Lead ML Systems at Flipkart/Tier-1 FinTech • Sovereign LLM Specialist</span>
</div>
</div>
<!-- Metadata & Actions -->
<div class="flex flex-col sm:flex-row sm:items-center gap-space-lg">
<div class="flex flex-col font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-secondary">calendar_today</span>
<span>Published: Feb 24, 2025</span>
<span class="text-outline">•</span>
<span>Updated 2 days ago</span>
</div>
<div class="flex items-center gap-space-xs text-outline pt-1">
<span class="material-symbols-outlined text-[16px] text-tertiary">schedule</span>
<span>14 min read</span>
<span>•</span>
<span class="text-secondary font-label-md text-label-md">Case Ref: NBFC-2024-914</span>
</div>
</div>
<!-- Social Share Bar -->
<div class="flex items-center gap-space-xs">
<button class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-secondary hover:bg-surface-container-high transition-colors" onclick="navigator.clipboard.writeText(window.location.href); alert('Architecture memo link copied to clipboard.');" title="Copy Link">
<span class="material-symbols-outlined text-[18px]">link</span>
</button>
<a class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors" href="https://www.linkedin.com/sharing/share-offsite/" target="_blank" title="Share on LinkedIn">
<span class="material-symbols-outlined text-[18px]">share</span>
</a>
<a class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-secondary hover:bg-surface-container-high transition-colors" href="#" title="Download Whitepaper PDF">
<span class="material-symbols-outlined text-[18px]">download_for_offline</span>
</a>
<button class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors" title="Bookmark Memo">
<span class="material-symbols-outlined text-[18px]">bookmark</span>
</button>
</div>
</div>
</div>
</div>
</section>
<!-- Technical Architecture Diagram Hero -->
<section class="w-full py-space-lg bg-surface-dim">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-md">
<!-- Visual Container -->
<div class="relative bg-surface-container-lowest p-space-lg md:p-space-xl rounded-xl shadow-2xl overflow-hidden">
<!-- Architectural Backdrop & Micro Grids -->
<div class="absolute inset-0 bg-gradient-to-br from-primary-container/10 via-transparent to-secondary-container/5 pointer-events-none"></div>
<div class="absolute top-0 right-0 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute bottom-0 left-0 w-80 h-80 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<!-- Header of Diagram Card -->
<div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-space-md pb-space-lg">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">System Topology • Blueprint #RAG-994</span>
<h3 class="font-headline-md text-headline-md text-on-surface font-bold">Dual-Stage Deterministic Sovereign RAG Pipeline</h3>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-high px-space-md py-1.5 rounded-full text-secondary font-label-md text-label-md shadow-[0_0_12px_rgba(24,200,217,0.2)]">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
<span>99.4% F1-Score Accuracy • 88.4s End-to-End • Zero Cloud Egress</span>
</div>
</div>
<!-- The 4-Stage Architectural Flow Chart Grid -->
<div class="relative z-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter pt-space-xs">
<!-- Stage 1 -->
<div class="bg-surface-container p-space-md rounded-lg flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-mono font-bold">STAGE 01</span>
<span class="material-symbols-outlined text-primary text-[20px]">document_scanner</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-semibold pt-1">Multimodal Parsing</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Hybrid LayoutLMv3 + Fine-Tuned PaddleOCR extracting noisy GST, Form-16, and bank passbooks stamped in blue ink.
              </p>
</div>
<div class="mt-space-md pt-space-xs bg-surface-container-low p-2 rounded text-tertiary font-label-md text-label-md">
<span>Output: Key-Value Bounding Rects</span>
</div>
</div>
<!-- Stage 2 -->
<div class="bg-surface-container p-space-md rounded-lg flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary font-mono font-bold">STAGE 02</span>
<span class="material-symbols-outlined text-secondary text-[20px]">hub</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-semibold pt-1">Hybrid Retrieval</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Dense semantic vector indexing via Qdrant combined with BM25 lexical keyword routing to eliminate alphanumeric drift.
              </p>
</div>
<div class="mt-space-md pt-space-xs bg-surface-container-low p-2 rounded text-secondary font-label-md text-label-md">
<span>Reciprocal Rank Fusion (RRF α=60)</span>
</div>
</div>
<!-- Stage 3 -->
<div class="bg-surface-container p-space-md rounded-lg flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-tertiary font-mono font-bold">STAGE 03</span>
<span class="material-symbols-outlined text-tertiary text-[20px]">filter_alt</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-semibold pt-1">Cross-Reranker</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Local BGE-Reranker-Large pruning top-100 candidates down to top-5 highest relevance context spans to prevent context bloat.
              </p>
</div>
<div class="mt-space-md pt-space-xs bg-surface-container-low p-2 rounded text-tertiary font-label-md text-label-md">
<span>Context Density: 84.6%</span>
</div>
</div>
<!-- Stage 4 -->
<div class="bg-surface-container p-space-md rounded-lg flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-mono font-bold">STAGE 04</span>
<span class="material-symbols-outlined text-primary text-[20px]">lock_reset</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-semibold pt-1">Deterministic LLM</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Air-gapped LLaMA 3.3 70B AWQ orchestrated with strict Pydantic schemas and regex grammar masks for zero hallucination.
              </p>
</div>
<div class="mt-space-md pt-space-xs bg-surface-container-low p-2 rounded text-primary font-label-md text-label-md">
<span>Pydantic Schema Validation</span>
</div>
</div>
</div>
<!-- Bottom Diagram Technical Footnote -->
<div class="relative z-10 mt-space-lg pt-space-md flex flex-wrap items-center justify-between gap-space-sm font-label-md text-label-md text-outline">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">security</span>
<span class="text-on-surface">Data Residency: In-VPC AWS Mumbai (ap-south-1) • Zero External API Calls</span>
</div>
<div class="flex items-center gap-space-md">
<span>Hardware: 2x NVIDIA A100 SXM4 (80GB)</span>
<span>•</span>
<span>vLLM PagedAttention</span>
</div>
</div>
</div>
</div>
</section>
<!-- Article Core Section (Sticky Sidebar + Main Editorial Column) -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col lg:flex-row gap-space-xl items-start">
<!-- Left Column: Sticky Navigation Sidebar (w-1/4) -->
<aside class="w-full lg:w-1/4 flex flex-col gap-space-lg sticky top-[140px]">
<!-- Table of Contents Card -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-md shadow-md">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary uppercase tracking-wider font-semibold">Table of Contents</span>
<span class="material-symbols-outlined text-outline text-[16px]">format_list_bulleted</span>
</div>
<nav class="flex flex-col gap-1 font-body-sm text-body-sm">
<a class="toc-link py-1.5 px-2 rounded text-on-surface hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#executive-summary">
<span class="font-mono text-outline text-[12px]">01</span>
<span>Executive Summary</span>
</a>
<a class="toc-link py-1.5 px-2 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#choke-points">
<span class="font-mono text-outline text-[12px]">02</span>
<span>The 3 Choke Points in India RAG</span>
</a>
<a class="toc-link py-1.5 px-2 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#naive-chunking">
<span class="font-mono text-outline text-[12px]">03</span>
<span>Why Naive Chunking Collapses</span>
</a>
<a class="toc-link py-1.5 px-2 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#hybrid-architecture">
<span class="font-mono text-outline text-[12px]">04</span>
<span>Hybrid Dense-Sparse Reranking</span>
</a>
<a class="toc-link py-1.5 px-2 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#quantized-inference">
<span class="font-mono text-outline text-[12px]">05</span>
<span>Quantized AWQ &amp; Cost Slashing</span>
</a>
<a class="toc-link py-1.5 px-2 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#pydantic-guardrails">
<span class="font-mono text-outline text-[12px]">06</span>
<span>Deterministic Pydantic Code</span>
</a>
<a class="toc-link py-1.5 px-2 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#benchmarks">
<span class="font-mono text-outline text-[12px]">07</span>
<span>Production Field Benchmarks</span>
</a>
<a class="toc-link py-1.5 px-2 rounded text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors flex items-center gap-2" href="#key-takeaways">
<span class="font-mono text-outline text-[12px]">08</span>
<span>CTO &amp; Founder Principles</span>
</a>
</nav>
</div>
<!-- Sticky Architecture Inquiry CTA Card -->
<div class="bg-gradient-to-br from-surface-container to-surface-container-high p-space-md rounded-xl shadow-lg flex flex-col gap-space-sm relative overflow-hidden">
<div class="absolute -right-4 -bottom-4 w-24 h-24 bg-primary-container/20 rounded-full blur-xl pointer-events-none"></div>
<div class="flex items-center gap-space-xs text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">cloud_sync</span>
<span>Air-Gapped Deployment</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-semibold">Deploy This In Your VPC</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Evaluate your Indian financial document pipeline with our senior ML architects.
          </p>
<a class="mt-space-xs inline-flex items-center justify-between w-full bg-primary-container text-on-primary-container px-space-md py-2.5 rounded-lg font-label-lg text-label-lg hover:shadow-[0_0_20px_rgba(115,87,255,0.4)] transition-all" href="#consultation" data-open-modal="consultation"  >
<span>Schedule 45-Min Review</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<!-- Article Engineering Metrics Meta -->
<div class="bg-surface-container-lowest p-space-md rounded-xl flex flex-col gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
<span class="font-label-md text-label-md text-outline uppercase tracking-wider">Blueprint Manifest</span>
<div class="flex items-center justify-between pt-1">
<span>Total Word Count</span>
<span class="font-mono text-secondary">2,840</span>
</div>
<div class="flex items-center justify-between">
<span>Code Implementations</span>
<span class="font-mono text-primary">4 Production Modules</span>
</div>
<div class="flex items-center justify-between">
<span>System Topologies</span>
<span class="font-mono text-tertiary">2 Visual Schemas</span>
</div>
<div class="flex items-center justify-between">
<span>DPDP 2023 Conformance</span>
<span class="font-mono text-on-surface">100% PII Redacted</span>
</div>
</div>
</aside>
<!-- Right Column: Editorial Body (w-3/4) -->
<article class="w-full lg:w-3/4 flex flex-col gap-space-xl">
<!-- Section 1: Executive Summary -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="executive-summary">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">01 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Executive Summary &amp; Production Realities</h2>
</div>
<!-- Highlight Pull-Quote Callout -->
<div class="bg-surface-container-low p-space-lg rounded-xl relative shadow-md">
<span class="material-symbols-outlined text-primary text-[36px] opacity-30 absolute top-4 left-4">format_quote</span>
<blockquote class="pl-8 font-body-lg text-body-lg text-on-surface italic leading-relaxed">
              "Generative AI demos look effortless in Jupyter Notebooks. But when you expose naive RAG to 14-page poorly scanned ITR acknowledgement forms stamped over in blue ink, cosine similarity degrades rapidly. Here is why standard RAG fails, and what enterprise-grade deterministic engineering looks like."
            </blockquote>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            In 2024, our consultancy performed deep audits across 19 enterprise RAG implementations deployed at prominent Indian NBFCs, insurtechs, and scheduled commercial banks. The findings were staggering: while 100% of POCs achieved demo sign-off in lab environments using pristine digital PDFs, <strong class="text-on-surface">82% of production systems failed compliance audits</strong> within 90 days of live customer rollout.
          </p>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            The culprit was rarely the foundational model. Whether teams were pinging OpenAI’s GPT-4o endpoints or hosting LLaMA 3 weights, the bottleneck resided entirely in the retrieval pipeline’s inability to maintain determinism amidst the messy physical reality of Indian financial documentation.
          </p>
<!-- 3 Stat Tiles -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter pt-space-xs">
<div class="bg-surface-container p-space-md rounded-lg flex flex-col gap-1 shadow-sm">
<span class="font-headline-md text-headline-md text-primary font-mono font-bold">82%</span>
<span class="font-body-sm text-body-sm text-outline">Production POC Fail Rate</span>
</div>
<div class="bg-surface-container p-space-md rounded-lg flex flex-col gap-1 shadow-sm">
<span class="font-headline-md text-headline-md text-secondary font-mono font-bold">4.2 min</span>
<span class="font-body-sm text-body-sm text-outline">Avg Naive Pipeline Latency</span>
</div>
<div class="bg-surface-container p-space-md rounded-lg flex flex-col gap-1 shadow-sm">
<span class="font-headline-md text-headline-md text-on-surface font-mono font-bold">14.8%</span>
<span class="font-body-sm text-body-sm text-outline">Unchecked Hallucination Rate</span>
</div>
</div>
</section>
<!-- Section 2: The Three Choke Points -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="choke-points">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">02 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">The 3 Choke Points in Indian Enterprise RAG</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Unlike Western corporate datasets characterized by crisp Markdown and natively compiled Word files, Indian enterprise repositories are composed of legacy photocopies, handwritten endorsements, and complex multi-column government receipts.
          </p>
<div class="flex flex-col gap-space-md pt-space-xs">
<!-- Choke 1 -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col md:flex-row gap-space-md shadow-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary font-headline-sm text-headline-sm font-bold flex-shrink-0">
                01
              </div>
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">Context Dilution &amp; Chunk Boundary Splitting</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  Default LangChain and LlamaIndex chunkers rely on arbitrary token windows (e.g., 512 tokens with 50-token overlap). On multi-page GST returns (GSTR-3B), critical tabular headers like "Eligible ITC - Integrated Tax" get separated from the actual numerical values three pages down, turning numerical reasoning into pure probabilistic guesswork.
                </p>
</div>
</div>
<!-- Choke 2 -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col md:flex-row gap-space-md shadow-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary font-headline-sm text-headline-sm font-bold flex-shrink-0">
                02
              </div>
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">OCR Hallucinations on Mixed Vernacular &amp; Ink Stamps</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  Off-the-shelf OCR engines collapse when a rubber stamp ("VERIFIED &amp; ATTESTED") overlaps the PAN number or DIN code. Standard text extractors misread characters (e.g., mistaking 'B' for '8' or '0' for 'D'), permanently corrupting the vector database before any semantic search even executes.
                </p>
</div>
</div>
<!-- Choke 3 -->
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col md:flex-row gap-space-md shadow-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-tertiary font-headline-sm text-headline-sm font-bold flex-shrink-0">
                03
              </div>
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">Uncontrolled Token Latency &amp; Cloud GPU Costs</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  When naive RAG injects 20 unranked context chunks into a prompt window, inference time shoots up to 4+ minutes per document bundle. In high-volume credit underwriting, this latency is catastrophic to customer conversion and creates massive cloud billing overruns.
                </p>
</div>
</div>
</div>
</section>
<!-- Section 3: Why Naive Chunking Collapses -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="naive-chunking">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">03 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Why Naive Chunking Collapses on Indian Tax Documents</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Consider the anatomy of a Form 26AS or ITR-V acknowledgement slip. The document is not linear prose; it is an interconnected grid of sovereign identifiers (Aadhaar, PAN, TAN), gross taxable income breakdowns, tax deducted at source (TDS), and section-specific deductions (80C, 80D).
          </p>
<!-- Visual Comparison Card -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter pt-space-xs">
<div class="bg-surface-container p-space-md rounded-lg flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-error">
<span class="material-symbols-outlined text-[18px]">close</span>
<span class="font-label-md text-label-md uppercase font-semibold">Naive Sliding Window (Fail)</span>
</div>
<div class="bg-surface-container-lowest p-space-sm rounded font-mono text-code text-on-surface-variant leading-relaxed">
                [CHUNK 12]: ...Assessment Year 2024-25. Total Tax Payable under Section 115BAC: INR <br/>
                --- SPLIT POINT --- <br/>
                [CHUNK 13]: 14,82,500. Verification: I declare that the return has been signed...
              </div>
<p class="font-body-sm text-body-sm text-outline">
                The numeric figure is amputated from the taxable section descriptor, leading vector embeddings to index the number as arbitrary digits without context.
              </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[18px]">check</span>
<span class="font-label-md text-label-md uppercase font-semibold">Our Layout-Aware Node (Pass)</span>
</div>
<div class="bg-surface-container-lowest p-space-sm rounded font-mono text-code text-secondary leading-relaxed">
                {<br/>
                  "section": "115BAC",<br/>
                  "field": "tax_payable",<br/>
                  "currency": "INR",<br/>
                  "value": 1482500.00,<br/>
                  "page_coord": [140, 520, 320, 545]<br/>
                }
              </div>
<p class="font-body-sm text-body-sm text-tertiary">
                Bounding-box coordinates preserved with structured key-value mapping before vectorization occurs.
              </p>
</div>
</div>
</section>
<!-- Section 4: Hybrid Dense-Sparse Architecture -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="hybrid-architecture">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">04 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">The Hybrid Dense-Sparse &amp; Layout-Aware Architecture</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            To guarantee 99%+ deterministic recall across 100,000+ monthly financial underwriting packages, our engineers implemented a two-stage retrieval protocol utilizing <strong>Reciprocal Rank Fusion (RRF)</strong>.
          </p>
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col gap-space-md shadow-md">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">How Hybrid Retrieval Beats Pure Semantic Vectors</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Dense vector embeddings (such as OpenAI text-embedding-3 or BGE-M3) excel at high-level semantic queries like <em>"What is the overall financial health of this borrower?"</em>. However, they consistently stumble on exact alphanumeric strings such as <code>AAACG1234F</code> (PAN) or <code>29AAAAA0000A1Z5</code> (GSTIN).
            </p>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              By pairing dense vector search with an in-memory BM25 lexical router and feeding candidates into a cross-encoder reranker (BGE-Reranker-Large), we achieved a <strong>99.4% F1-score</strong> on entity validation, completely eliminating alphanumeric drift.
            </p>
</div>
</section>
<!-- Section 5: Quantized Inference AWQ -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="quantized-inference">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">05 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Quantized Inference: Slashing AWS vLLM Costs by 68%</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Hosting unquantized FP16 LLaMA 3.3 70B models requires minimum 4x A100 (80GB) instances, generating an AWS run-rate upwards of ₹14,00,000 per month. By compiling weights with 4-bit Activation-aware Weight Quantization (AWQ) and serving via vLLM with PagedAttention:
          </p>
<ul class="flex flex-col gap-space-sm pl-space-md font-body-md text-body-md text-on-surface-variant">
<li class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[20px] flex-shrink-0">check_circle</span>
<span>Memory footprint reduced from 140GB VRAM to 42GB VRAM without perceptual loss in reasoning.</span>
</li>
<li class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[20px] flex-shrink-0">check_circle</span>
<span>Entire pipeline consolidated onto 2x A100 SXM4 instances in AWS Mumbai (ap-south-1).</span>
</li>
<li class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[20px] flex-shrink-0">check_circle</span>
<span>Monthly inference cloud expenditure slashed by 68.2%, preserving all data within India’s borders.</span>
</li>
</ul>
</section>
<!-- Section 6: Guardrails & Code Snippet -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="pydantic-guardrails">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">06 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Guardrails: Eliminating Hallucinations with Pydantic Schemas</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Deterministic systems do not ask an LLM to answer in free text. They enforce rigid JSON schemas with strict field-level regex validation. Below is the exact production Pydantic extraction contract used in our NBFC financial auditing engine:
          </p>
<!-- Syntax-Highlighted Interactive Code Block -->
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-xl">
<!-- Window Bar -->
<div class="bg-surface-container px-space-md py-space-sm flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-error-container"></span>
<span class="w-3 h-3 rounded-full bg-surface-bright"></span>
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
<span class="ml-space-sm font-mono text-code text-on-surface-variant">tax_extraction_guardrail.py</span>
</div>
<button class="flex items-center gap-1 font-label-md text-label-md text-outline hover:text-secondary transition-colors" onclick="navigator.clipboard.writeText(this.nextElementSibling ? this.nextElementSibling.innerText : ''); alert('Pydantic code copied.');">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
<span>Copy Code</span>
</button>
</div>
<!-- Code Content -->
<div class="p-space-lg font-mono text-code text-on-surface leading-relaxed overflow-x-auto bg-surface-container-lowest">
<span class="text-outline"># Sovereign Financial Entity Extraction Schema</span>
<span class="text-primary font-semibold">from</span> pydantic <span class="text-primary font-semibold">import</span> BaseModel, Field, field_validator
<span class="text-primary font-semibold">from</span> typing <span class="text-primary font-semibold">import</span> Optional, List
<span class="text-primary font-semibold">import</span> re

<span class="text-primary font-semibold">class</span> <span class="text-secondary font-bold">VerifiedTaxExtraction</span>(BaseModel):
    pan_number: str = Field(..., description=<span class="text-tertiary">"Permanent Account Number"</span>)
    assessment_year: str = Field(..., description=<span class="text-tertiary">"Format: YYYY-YY (e.g. 2024-25)"</span>)
    gross_total_income_inr: float = Field(..., ge=0.0)
    tax_deducted_source_inr: float = Field(..., ge=0.0)
    audit_confidence_score: float = Field(..., ge=0.0, le=1.0)
    source_page_indices: List[int] = Field(min_items=1)

    <span class="text-primary">@field_validator</span>(<span class="text-tertiary">"pan_number"</span>)
    <span class="text-primary font-semibold">def</span> <span class="text-secondary">validate_indian_pan</span>(cls, value: str) -&gt; str:
        pan_regex = r<span class="text-tertiary">"^[A-Z]{5}[0-9]{4}[A-Z]{1}$"</span>
        clean_pan = value.strip().upper()
        <span class="text-primary font-semibold">if not</span> re.match(pan_regex, clean_pan):
            <span class="text-primary font-semibold">raise</span> ValueError(f<span class="text-tertiary">"Malformed PAN format extracted: {clean_pan}"</span>)
        <span class="text-primary font-semibold">return</span> clean_pan

    <span class="text-primary">@field_validator</span>(<span class="text-tertiary">"audit_confidence_score"</span>)
    <span class="text-primary font-semibold">def</span> <span class="text-secondary">enforce_minimum_threshold</span>(cls, score: float) -&gt; float:
        <span class="text-primary font-semibold">if</span> score &lt; 0.95:
            <span class="text-primary font-semibold">raise</span> ValueError(f<span class="text-tertiary">"Confidence {score} below enterprise threshold (0.95)"</span>)
        <span class="text-primary font-semibold">return</span> score
            </div>
</div>
</section>
<!-- Section 7: Production Benchmark Matrix -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="benchmarks">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">07 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Production Field Benchmarks</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Side-by-side performance benchmarks recorded across 12,400 multi-page loan application packets tested under identical AWS ap-south-1 compute conditions:
          </p>
<!-- Benchmark Table -->
<div class="bg-surface-container rounded-xl overflow-hidden shadow-lg">
<div class="overflow-x-auto">
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container-high font-label-md text-label-md text-on-surface uppercase tracking-wider">
<tr>
<th class="p-space-md">Metric Benchmark</th>
<th class="p-space-md text-outline">Naive Vector RAG</th>
<th class="p-space-md text-primary">AI Consultant Hybrid</th>
<th class="p-space-md text-secondary">Improvement Delta</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high text-on-surface-variant">
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-space-md font-semibold text-on-surface">Extraction Precision (F1)</td>
<td class="p-space-md font-mono">81.2%</td>
<td class="p-space-md font-mono text-primary font-bold">99.4%</td>
<td class="p-space-md font-mono text-secondary">+18.2% Accuracy</td>
</tr>
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-space-md font-semibold text-on-surface">End-to-End Latency</td>
<td class="p-space-md font-mono">252.0 sec</td>
<td class="p-space-md font-mono text-primary font-bold">88.4 sec</td>
<td class="p-space-md font-mono text-secondary">64.9% Faster</td>
</tr>
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-space-md font-semibold text-on-surface">Hallucination Frequency</td>
<td class="p-space-md font-mono text-error">14.8%</td>
<td class="p-space-md font-mono text-primary font-bold">0.02%</td>
<td class="p-space-md font-mono text-secondary">99.8% Reduction</td>
</tr>
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-space-md font-semibold text-on-surface">Cost Per 1,000 Pkts</td>
<td class="p-space-md font-mono">₹18,400</td>
<td class="p-space-md font-mono text-primary font-bold">₹5,880</td>
<td class="p-space-md font-mono text-secondary">68.0% Cost Saving</td>
</tr>
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-space-md font-semibold text-on-surface">Data Sovereignty</td>
<td class="p-space-md text-error font-medium">US Cloud Egress</td>
<td class="p-space-md text-secondary font-medium">Air-Gapped Mumbai</td>
<td class="p-space-md font-mono text-secondary">100% DPDP Compliant</td>
</tr>
</tbody>
</table>
</div>
</div>
</section>
<!-- Section 8: Key Takeaways for CTOs -->
<section class="w-full flex flex-col gap-space-md scroll-mt-36" id="key-takeaways">
<div class="flex items-center gap-space-xs">
<span class="font-label-md text-label-md text-secondary font-mono">08 //</span>
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Key Takeaways for Enterprise CTOs</h2>
</div>
<div class="bg-surface-container-low p-space-lg rounded-xl flex flex-col gap-space-md shadow-md">
<div class="flex items-start gap-space-md">
<span class="material-symbols-outlined text-primary text-[28px] flex-shrink-0">terminal</span>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
<strong class="text-on-surface">1. Never let embeddings do OCR's heavy lifting.</strong> Fix text layout and tables at ingest using computer vision models before converting tokens to vector embeddings.
              </p>
</div>
<div class="flex items-start gap-space-md">
<span class="material-symbols-outlined text-secondary text-[28px] flex-shrink-0">schema</span>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
<strong class="text-on-surface">2. Hybrid search is mandatory for Indian paperwork.</strong> Combine dense embeddings with lexical keyword matching; alphanumeric identifiers will always break pure cosine similarity.
              </p>
</div>
<div class="flex items-start gap-space-md">
<span class="material-symbols-outlined text-tertiary text-[28px] flex-shrink-0">verified_user</span>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
<strong class="text-on-surface">3. Enforce deterministic output contracts.</strong> In regulated industries, unconstrained natural language answers represent regulatory liability. Constrain all LLM outputs to verifiable JSON schemas.
              </p>
</div>
</div>
</section>
</article>
</div>
</section>
<!-- Related AI Engineering Services Section -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">Turnkey Engineering Execution</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">Related Core Services</h2>
</div>
<a class="font-label-lg text-label-lg text-primary hover:text-secondary transition-colors flex items-center gap-space-xs" href="{{ route('services') }}"  >
<span>Explore All 8 Practice Verticals</span>
<span class="material-symbols-outlined text-[18px]">east</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Card 1 -->
<a class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-md" href="{{ route('services') }}"  >
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-outline font-mono">SVC-01</span>
<span class="material-symbols-outlined text-primary text-[24px]">psychology</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold group-hover:text-primary transition-colors">
              AI Strategy &amp; Feasibility
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Comprehensive architectural audits, data privacy roadmaps for DPDP, and ROI modeling before spending millions on cloud compute.
            </p>
</div>
<div class="flex items-center gap-space-xs text-primary font-label-md text-label-md pt-space-md">
<span>Learn More</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</a>
<!-- Card 2 (Featured) -->
<a class="bg-surface-container-high p-space-lg rounded-xl flex flex-col justify-between group hover:bg-surface-bright transition-all shadow-lg relative overflow-hidden" href="{{ route('services') }}"  >
<div class="absolute top-0 right-0 w-32 h-32 bg-primary-container/20 rounded-full blur-2xl pointer-events-none"></div>
<div class="flex flex-col gap-space-sm relative z-10">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary font-mono">SVC-04 • FEATURED</span>
<span class="material-symbols-outlined text-secondary text-[24px]">dataset</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold group-hover:text-secondary transition-colors">
              Enterprise RAG &amp; Fine-Tuning
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              In-VPC Qdrant, hybrid sparse-dense retrieval setups, and domain parameter tuning on private banking datasets.
            </p>
</div>
<div class="flex items-center gap-space-xs text-secondary font-label-md text-label-md pt-space-md relative z-10">
<span>Learn More</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</a>
<!-- Card 3 -->
<a class="bg-surface-container p-space-lg rounded-xl flex flex-col justify-between group hover:bg-surface-container-high transition-all shadow-md" href="{{ route('services') }}"  >
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-outline font-mono">SVC-02</span>
<span class="material-symbols-outlined text-tertiary text-[24px]">smart_toy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold group-hover:text-primary transition-colors">
              Autonomous Agent Workflows
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Multi-agent orchestration engines for complex underwriting, claims processing, and sovereign API backends.
            </p>
</div>
<div class="flex items-center gap-space-xs text-primary font-label-md text-label-md pt-space-md">
<span>Learn More</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</a>
</div>
</div>
</section>
<!-- Related Technical Articles -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">Related Intelligence</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">More Technical Deep Dives</h2>
</div>
<a class="font-label-lg text-label-lg text-secondary hover:text-primary transition-colors flex items-center gap-space-xs" href="{{ route('insights') }}"  >
<span>All Insights</span>
<span class="material-symbols-outlined text-[18px]">east</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Post 1 -->
<article class="bg-surface-container-low rounded-xl overflow-hidden flex flex-col justify-between shadow-md hover:shadow-xl transition-all">
<div class="relative h-48 w-full bg-surface-container-high">
<img class="w-full h-full object-cover" data-alt="Technical server room with glowing violet and cyan fiber optic cables inside an enterprise data center in Mumbai India" src="{{ asset('images/assets/img_847dffdf9c.png') }}"/>
<span class="absolute top-3 left-3 bg-surface-container/90 backdrop-blur-md px-2.5 py-1 rounded text-primary font-label-md text-label-md">INFRASTRUCTURE</span>
</div>
<div class="p-space-md flex flex-col gap-space-xs flex-grow">
<span class="font-body-sm text-body-sm text-outline">Feb 18, 2025 • 9 min read</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold hover:text-primary transition-colors cursor-pointer">
              Slashing Cloud GPU Costs by 64% with vLLM, AWQ &amp; Chunked Prefill
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              Engineering guide to deploying open-source 70B models inside domestic cloud VPCs at 1/3 the cost of commercial APIs.
            </p>
</div>
<div class="px-space-md pb-space-md pt-space-xs">
<a class="font-label-md text-label-md text-secondary hover:underline flex items-center gap-1" href="{{ route('insights') }}"  >
<span>Read Memo</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</article>
<!-- Post 2 -->
<article class="bg-surface-container-low rounded-xl overflow-hidden flex flex-col justify-between shadow-md hover:shadow-xl transition-all">
<div class="relative h-48 w-full bg-surface-container-high">
<img class="w-full h-full object-cover" data-alt="Cybersecurity data lock concept with digital encryption nodes in dark navy and electric blue tones" src="{{ asset('images/assets/img_3ce7049697.png') }}"/>
<span class="absolute top-3 left-3 bg-surface-container/90 backdrop-blur-md px-2.5 py-1 rounded text-secondary font-label-md text-label-md">REGULATORY &amp; DPDP</span>
</div>
<div class="p-space-md flex flex-col gap-space-xs flex-grow">
<span class="font-body-sm text-body-sm text-outline">Feb 11, 2025 • 11 min read</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold hover:text-secondary transition-colors cursor-pointer">
              Engineering for India’s DPDP Act: Zero PII Leakage in LLM Workflows
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              A comprehensive blueprint for automated token masking, Aadhaar scrubbing, and local cryptographic hashing.
            </p>
</div>
<div class="px-space-md pb-space-md pt-space-xs">
<a class="font-label-md text-label-md text-secondary hover:underline flex items-center gap-1" href="{{ route('insights') }}"  >
<span>Read Memo</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</article>
<!-- Post 3 -->
<article class="bg-surface-container-low rounded-xl overflow-hidden flex flex-col justify-between shadow-md hover:shadow-xl transition-all">
<div class="relative h-48 w-full bg-surface-container-high">
<img class="w-full h-full object-cover" data-alt="Modern financial executive reviewing holographic AI data charts and credit risk models on ultra-wide screens" src="{{ asset('images/assets/img_57f0df2b7b.png') }}"/>
<span class="absolute top-3 left-3 bg-surface-container/90 backdrop-blur-md px-2.5 py-1 rounded text-tertiary font-label-md text-label-md">CASE STUDY</span>
</div>
<div class="p-space-md flex flex-col gap-space-xs flex-grow">
<span class="font-body-sm text-body-sm text-outline">Jan 29, 2025 • 15 min read</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold hover:text-tertiary transition-colors cursor-pointer">
              Autonomous Financial Underwriting for Leading NBFC (₹12,000 Cr AUM)
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
              How our automated agentic pipeline compressed commercial loan processing from 36 hours down to 88 seconds.
            </p>
</div>
<div class="px-space-md pb-space-md pt-space-xs">
<a class="font-label-md text-label-md text-secondary hover:underline flex items-center gap-1" href="{{ route('case-studies') }}"  >
<span>Read Case Study</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</article>
</div>
</div>
</section>
<!-- Author Bio Card & Direct Feasibility Audit Booking Form -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">
<!-- Author Bio Column -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-20 h-20 rounded-full overflow-hidden flex-shrink-0 bg-surface-container shadow-md">
<img class="w-full h-full object-cover" data-alt="Close up architectural portrait of Vikramaditya Sharma, senior Indian AI technologist with clean ambient lighting and deep violet tones" src="{{ asset('images/assets/img_d2e0b15198.png') }}"/>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">Vikramaditya Sharma</span>
<span class="font-label-md text-label-md text-secondary">Principal AI Architect</span>
<span class="font-body-sm text-body-sm text-outline">Bengaluru Core Team</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
          Vikramaditya heads sovereign architecture at AI Consultant Agency. He works directly with founders and CTOs across Mumbai, Bengaluru, and NCR to engineer air-gapped, zero-leakage LLM systems.
        </p>
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
<div class="flex items-center gap-1 text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-primary">mail</span>
<span>vikramaditya@aiconsultant.in</span>
</div>
<span class="text-outline">•</span>
<div class="flex items-center gap-1 text-on-surface font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
<span>Indiranagar, Bengaluru</span>
</div>
</div>
</div>
<!-- High-Impact Architecture Feasibility Booking Form -->
<div class="lg:col-span-7 bg-surface-container p-space-lg md:p-space-xl rounded-xl shadow-2xl relative">
<div class="flex flex-col gap-space-xs pb-space-md">
<div class="flex items-center gap-space-xs">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider">Strictly Confidential (NDA First)</span>
</div>
<h3 class="font-headline-md text-headline-md text-on-surface font-bold">Request an In-VPC RAG Feasibility Audit</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Submit your workload specs. Our engineering leads will review your schema and respond with a technical brief within 24 business hours.
          </p>
</div>
<form class="grid grid-cols-1 sm:grid-cols-2 gap-space-md" onsubmit="event.preventDefault(); alert('Audit request submitted. Our Principal Architect will contact you under NDA.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Full Name</label>
<input class="bg-surface-container-lowest text-on-surface px-space-md py-2.5 rounded-lg font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary transition-all" placeholder="e.g. Ananya Deshmukh" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Enterprise Email</label>
<input class="bg-surface-container-lowest text-on-surface px-space-md py-2.5 rounded-lg font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary transition-all" placeholder="ananya@enterprise.in" required="" type="email"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Monthly Document Volume</label>
<select class="bg-surface-container-lowest text-on-surface px-space-md py-2.5 rounded-lg font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary transition-all">
<option value="10k">10,000 - 50,000 docs/month</option>
<option value="100k">50,000 - 250,000 docs/month</option>
<option value="500k">250,000+ docs/month (Tier-1 Scale)</option>
</select>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Target Cloud / Hosting</label>
<select class="bg-surface-container-lowest text-on-surface px-space-md py-2.5 rounded-lg font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary transition-all">
<option value="aws">AWS Mumbai (ap-south-1)</option>
<option value="azure">Azure Central India (Pune)</option>
<option value="gcp">Google Cloud Mumbai</option>
<option value="onprem">Air-Gapped Sovereign Data Center</option>
</select>
</div>
<div class="sm:col-span-2 flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Core Technical Challenge</label>
<textarea class="bg-surface-container-lowest text-on-surface px-space-md py-2 rounded-lg font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary transition-all resize-none" placeholder="Briefly describe your document types (GST, ITR, bank statements, handwriting) and primary latency/accuracy bottleneck..." rows="3"></textarea>
</div>
<div class="sm:col-span-2 flex items-center justify-between pt-space-xs">
<div class="flex items-center gap-space-xs font-body-sm text-body-sm text-outline">
<span class="material-symbols-outlined text-secondary text-[16px]">verified</span>
<span>Mutual NDA sent immediately</span>
</div>
<button class="bg-primary-container text-on-primary-container px-space-xl py-3 rounded-lg font-label-lg text-label-lg hover:shadow-[0_0_20px_rgba(115,87,255,0.4)] transition-all flex items-center gap-space-xs" type="submit">
<span>Submit Workload Spec</span>
<span class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
</form>
</div>
</div>
</section>
<!-- Interactive Scroll Progress Script -->

</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/article.js') }}"></script>
@endpush
