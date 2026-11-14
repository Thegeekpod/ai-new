@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/case-study-detail.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- Top Breadcrumb & Trust Strip -->
<div class="w-full bg-surface-container-lowest py-space-sm px-gutter-mobile lg:px-margin">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<nav class="flex items-center flex-wrap gap-2 text-on-surface-variant font-label-md text-label-md">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-secondary transition-colors" href="{{ route('case-studies') }}"  >Case Studies</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-secondary transition-colors" href="{{ route('solutions') }}"  >FinTech &amp; NBFC</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary truncate max-w-[200px] md:max-w-none">Real-Time Financial Underwriting</span>
</nav>
<div class="flex items-center flex-wrap gap-space-xs">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-secondary animate-ping"></span>
          VERIFIED CLIENT DEPLOYMENT
        </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container text-tertiary font-label-md text-label-md">
<span class="material-symbols-outlined text-[14px] text-secondary">verified_user</span>
          DPDP Act &amp; RBI Cyber Security Conforming
        </span>
</div>
</div>
</div>
<!-- Hero / Case Study Header -->
<section class="w-full relative overflow-hidden bg-gradient-to-b from-surface-container-lowest via-surface to-surface-container-low py-space-xl">
<!-- Atmospheric Ambient Glows -->
<div class="absolute -top-32 right-1/4 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-1/2 -left-20 w-80 h-80 bg-secondary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin relative z-10 flex flex-col gap-space-lg">
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
<div class="max-w-4xl flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="px-2.5 py-1 rounded bg-primary-container/20 text-primary font-label-md text-label-md uppercase tracking-wider">Enterprise NBFC Architecture</span>
<span class="text-on-surface-variant font-code text-code">// CS-IND-2024-914</span>
</div>
<h1 class="font-display text-headline-lg lg:text-display text-on-surface tracking-tight leading-tight">
            Autonomous Financial Underwriting &amp; Multi-Page Tax Document Extraction at Scale
          </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl">
            Bespoke sovereign AI system orchestrating custom vision-language models, deterministic circular transaction heuristics, and sub-minute credit scoring for an Indian lending powerhouse.
          </p>
</div>
<div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0">
<a class="inline-flex items-center justify-center gap-2 px-space-lg py-3 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-lg hover:bg-primary hover:text-on-primary transition-all" href="#audit-intake">
<span class="material-symbols-outlined text-[18px]">download</span>
            Download Engineering Whitepaper
          </a>
<a class="inline-flex items-center justify-center gap-2 px-space-lg py-3 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:text-secondary hover:bg-surface-bright transition-all" href="#pipeline-architecture">
<span class="material-symbols-outlined text-[18px]">terminal</span>
            Inspect Pipeline Specs
          </a>
</div>
</div>
<!-- Quick Metadata Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md pt-space-md">
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-1">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Client Context</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Leading Pan-India NBFC</span>
<span class="font-body-sm text-body-sm text-tertiary">250+ Branches • ₹3,500 Cr AUM</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-1">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Velocity</span>
<span class="font-headline-sm text-headline-sm text-secondary">4 Weeks</span>
<span class="font-body-sm text-body-sm text-tertiary">Zero-shot benchmark to Production VPC</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-1">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Data Sovereignty</span>
<span class="font-headline-sm text-headline-sm text-primary">AWS Mumbai VPC</span>
<span class="font-body-sm text-body-sm text-tertiary">100% In-Region • Zero Third-Party API Calls</span>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-1">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Compliance Grade</span>
<span class="font-headline-sm text-headline-sm text-on-surface">ISO 27001 / DPDP</span>
<span class="font-body-sm text-body-sm text-tertiary">Fully Cryptographically Logged Traces</span>
</div>
</div>
<!-- Verified KPI Metric Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-sm p-space-md rounded-xl bg-surface-container">
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-lowest">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">DECISION LATENCY</span>
<span class="material-symbols-outlined text-secondary text-[20px]">timer</span>
</div>
<div class="flex items-baseline gap-2">
<span class="font-display text-headline-lg lg:text-display text-secondary tracking-tight">90s</span>
<span class="font-body-sm text-body-sm text-on-surface-variant line-through">48 hrs</span>
</div>
<span class="font-label-md text-label-md text-secondary">99.9% Latency Reduction</span>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-lowest">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">OCR &amp; NER PRECISION</span>
<span class="material-symbols-outlined text-primary text-[20px]">fact_check</span>
</div>
<div class="flex items-baseline gap-2">
<span class="font-display text-headline-lg lg:text-display text-primary tracking-tight">99.4%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">F1-Score</span>
</div>
<span class="font-label-md text-label-md text-primary">On low-res mobile scans</span>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-lowest">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">MONTHLY THROUGHPUT</span>
<span class="material-symbols-outlined text-secondary text-[20px]">stacks</span>
</div>
<div class="flex items-baseline gap-2">
<span class="font-display text-headline-lg lg:text-display text-secondary tracking-tight">65,000+</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">files</span>
</div>
<span class="font-label-md text-label-md text-tertiary">Zero human touch for 88%</span>
</div>
<div class="flex flex-col gap-1 p-space-sm rounded-lg bg-surface-container-lowest">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">OPEX IMPACT</span>
<span class="material-symbols-outlined text-primary text-[20px]">trending_down</span>
</div>
<div class="flex items-baseline gap-2">
<span class="font-display text-headline-lg lg:text-display text-primary tracking-tight">-72%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">direct cost</span>
</div>
<span class="font-label-md text-label-md text-primary">₹4.2 Cr Annual Savings</span>
</div>
</div>
</div>
</section>
<!-- Section 3: The Business Challenge -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="max-w-2xl flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Section 01 // Operational Reality</span>
<h2 class="font-display text-headline-lg text-on-surface tracking-tight">The Bottlenecks of Bharat MSME Underwriting</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Processing business loans across Tier 2 and Tier 3 cities exposed insurmountable data noise, format divergence, and human cognitive exhaustion.
          </p>
</div>
<div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-surface-container-high text-tertiary font-code text-code">
<span class="material-symbols-outlined text-[16px] text-error">warning</span>
          Pre-AI Conversion Loss: 34% Drop-off Rate
        </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Challenge Card 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">document_scanner</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Unstructured &amp; Noisy Ingestion</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Applications arrived with poorly captured camera snapshots of GSTR-3B filings, Passbook photocopies with stamped over-ink, and ITR acknowledgment receipts spanning 40+ diverse PSU and regional rural bank templates.
            </p>
</div>
<div class="p-space-sm rounded bg-surface-container-lowest text-on-surface-variant font-code text-code flex items-center justify-between">
<span>Scan Variety:</span>
<span class="text-secondary">40+ Format Profiles</span>
</div>
</div>
<!-- Challenge Card 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">hourglass_disabled</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">48-Hour Approval Choke Points</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Manual credit assessment required an analyst to cross-reconcile quarterly GST turnover against 180 days of bank debits line-by-line. Fatigue caused false positive declines and prolonged loan approvals to 2-3 business days.
            </p>
</div>
<div class="p-space-sm rounded bg-surface-container-lowest text-on-surface-variant font-code text-code flex items-center justify-between">
<span>Analyst Fatigue:</span>
<span class="text-error">14.8% Human Variance</span>
</div>
</div>
<!-- Challenge Card 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">shield_lock</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Sophisticated PDF Forgery &amp; Tampering</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Brokers frequently leveraged client-side PDF editors to alter net revenues, erase unpaid loan EMIs from bank statements, and manufacture bogus circular GST invoices without matching input tax credit records.
            </p>
</div>
<div class="p-space-sm rounded bg-surface-container-lowest text-on-surface-variant font-code text-code flex items-center justify-between">
<span>Fraud Risk:</span>
<span class="text-secondary">High-Frequency Edit Vector</span>
</div>
</div>
</div>
<!-- Real Context Snapshot Image -->
<div class="relative w-full rounded-xl overflow-hidden bg-surface-container-lowest h-72 lg:h-96">
<div class="w-full h-full bg-cover bg-center" data-alt="A modern enterprise financial operations center in Mumbai, India, showing data analysts and software engineers reviewing multi-screen financial document processing interfaces with subtle blue and violet algorithmic luminescence reflected in glass partitions, architectural corporate workspace atmosphere." style="background-image: url('{{ asset('images/assets/bg_d7e8e827f1.png') }}')"></div>
<div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-surface-container-lowest/50 to-transparent flex items-end p-space-lg">
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md w-full">
<div>
<span class="font-label-md text-label-md text-secondary uppercase">Operational Ground Truth</span>
<p class="font-headline-sm text-headline-sm text-on-surface">Branch loan officers were losing deals to agile fintech apps while manual underwriters vetted raw PDFs.</p>
</div>
<div class="px-space-md py-2 rounded bg-surface-container-high/90 backdrop-blur-md text-on-surface font-code text-code shrink-0">
              Avg. Ticket: ₹12.5 Lakhs MSME Working Capital
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 4: Engineering Architecture (Interactive Stages) -->
<section class="w-full py-space-xl bg-surface-container-lowest relative" id="pipeline-architecture">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Section 02 // Engineering Architecture</span>
<h2 class="font-display text-headline-lg text-on-surface tracking-tight">Four-Stage Sovereign Inference Pipeline</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Built exclusively for single-tenant VPC deployment without leaking sensitive financial telemetry. Each incoming document undergoes rigorous layered verification before scoring.
        </p>
</div>
<!-- Interactive Architectural Pipeline -->
<div class="grid grid-cols-1 lg:grid-cols-4 gap-space-md relative">
<!-- Stage 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md transition-all hover:bg-surface-container">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-label-md">STAGE 01</span>
<span class="material-symbols-outlined text-secondary text-[22px]">fingerprint</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Forensic Tamper Detection</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Deep inspection of PDF internal bytecode, font embedding metadata, bounding box jitter, and EXIF compression anomalies to spot digital modifications before OCR is triggered.
            </p>
</div>
<div class="flex flex-col gap-2 pt-space-xs">
<div class="flex items-center justify-between text-code font-code text-on-surface-variant">
<span>Avg Latency</span>
<span class="text-secondary">420 ms</span>
</div>
<div class="w-full bg-surface-container-highest h-1 rounded-full overflow-hidden">
<div class="bg-secondary h-full w-[15%]"></div>
</div>
<span class="font-code text-code text-tertiary">LibMuPDF + OpenCV Spectral</span>
</div>
</div>
<!-- Stage 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md transition-all hover:bg-surface-container">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-primary font-label-md text-label-md">STAGE 02</span>
<span class="material-symbols-outlined text-primary text-[22px]">auto_read_play</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Multimodal Adaptive OCR</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Dual-layer extraction fusing fine-tuned PaddleOCR (for regional language stamps and low-contrast mobile snaps) with a custom LayoutLMv3 spatial relation transformer.
            </p>
</div>
<div class="flex flex-col gap-2 pt-space-xs">
<div class="flex items-center justify-between text-code font-code text-on-surface-variant">
<span>Avg Latency</span>
<span class="text-primary">1.25 sec</span>
</div>
<div class="w-full bg-surface-container-highest h-1 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[45%]"></div>
</div>
<span class="font-code text-code text-tertiary">LayoutLMv3 (LoRA) + TensorRT</span>
</div>
</div>
<!-- Stage 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md transition-all hover:bg-surface-container">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-secondary font-label-md text-label-md">STAGE 03</span>
<span class="material-symbols-outlined text-secondary text-[22px]">psychology</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Sovereign Entity Synthesis</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Local LLaMA 3.3 70B (AWQ 4-bit) running inside vLLM clusters parses extracted text into structured Pydantic schemas: ITC utilization, quarterly revenue spikes, and hidden bank charges.
            </p>
</div>
<div class="flex flex-col gap-2 pt-space-xs">
<div class="flex items-center justify-between text-code font-code text-on-surface-variant">
<span>Avg Latency</span>
<span class="text-secondary">2.80 sec</span>
</div>
<div class="w-full bg-surface-container-highest h-1 rounded-full overflow-hidden">
<div class="bg-secondary h-full w-[85%]"></div>
</div>
<span class="font-code text-code text-tertiary">vLLM Inference Cluster (AWS L4)</span>
</div>
</div>
<!-- Stage 4 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md transition-all hover:bg-surface-container">
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-2 py-0.5 rounded bg-surface-container-high text-primary font-label-md text-label-md">STAGE 04</span>
<span class="material-symbols-outlined text-primary text-[22px]">gavel</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Deterministic Fraud Scoring</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Cross-validates GST filing numbers with live GSTN sandbox portals, detects circular party invoicing patterns, calculates Abbasi-Altman Z-scores, and generates an auditable CAM report.
            </p>
</div>
<div class="flex flex-col gap-2 pt-space-xs">
<div class="flex items-center justify-between text-code font-code text-on-surface-variant">
<span>Avg Latency</span>
<span class="text-primary">640 ms</span>
</div>
<div class="w-full bg-surface-container-highest h-1 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[25%]"></div>
</div>
<span class="font-code text-code text-tertiary">FastAPI + Redis Rules Engine</span>
</div>
</div>
</div>
<!-- Live Terminal / Audit Trace Demonstration -->
<div class="w-full rounded-xl bg-surface-container-lowest p-space-md shadow-2xl flex flex-col gap-space-sm">
<div class="flex items-center justify-between px-space-sm py-2 bg-surface-container-high rounded-lg">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-error"></span>
<span class="w-3 h-3 rounded-full bg-secondary"></span>
<span class="w-3 h-3 rounded-full bg-primary"></span>
<span class="ml-2 font-code text-code text-on-surface-variant">underwriting-pipeline-daemon --prod --region=ap-south-1</span>
</div>
<div class="flex items-center gap-2 text-code font-code text-secondary">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
<span>PII Redacted: Zero Exposure</span>
</div>
</div>
<div class="p-space-md font-code text-code leading-relaxed text-tertiary flex flex-col gap-1 overflow-x-auto">
<div class="text-on-surface-variant"><span class="text-secondary">[2024-11-14 11:04:12.891]</span> <span class="text-primary">INFO</span> Ingested packet: <span class="text-on-surface">GSTR-3B_FY24_Q3_REDACTED.pdf</span> (CRC32: 0x9AF831B)</div>
<div class="text-on-surface-variant"><span class="text-secondary">[2024-11-14 11:04:13.120]</span> <span class="text-primary">PASS</span> Bytecode Tamper Audit: Font embedding verified. Zero post-export raster overlays detected.</div>
<div class="text-on-surface-variant"><span class="text-secondary">[2024-11-14 11:04:14.390]</span> <span class="text-secondary">EXEC</span> LayoutLMv3 Table Extraction: 48 line items identified; Total Outward Supply: <span class="text-on-surface">₹1,84,32,900.00</span></div>
<div class="text-on-surface-variant"><span class="text-secondary">[2024-11-14 11:04:16.210]</span> <span class="text-primary">LLM</span> LLaMA-3.3-70B: Cross-referencing against HDFC 6-Mo Statement (TxCount: 1,842). Match delta: <span class="text-secondary">0.08% (Acceptable)</span></div>
<div class="text-on-surface-variant"><span class="text-secondary">[2024-11-14 11:04:16.850]</span> <span class="text-primary">SCORE</span> RBI Circular Trade Metric: 0.00 | Net Debt Service Coverage Ratio: <span class="text-on-surface">2.41x</span> | Recommended Credit Cap: <span class="text-secondary">₹45,00,000</span></div>
<div class="text-on-surface"><span class="text-secondary">[2024-11-14 11:04:17.020]</span> <span class="text-secondary">OK</span> CAM JSON generated in 4.129 seconds. Dispatched via mutual-TLS gRPC to Core LOS.</div>
</div>
</div>
</div>
</section>
<!-- Section 5: Phased Engineering Process -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Section 03 // Execution Methodology</span>
<h2 class="font-display text-headline-lg text-on-surface tracking-tight">From Raw Data Audit to Production in 4 Weeks</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          How our AI systems engineering squad navigated messy ground truths, regulatory compliance, and mission-critical bank core dependencies.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Week 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-display text-headline-lg text-surface-container-highest">W1</span>
<span class="px-2.5 py-1 rounded bg-surface-container text-secondary font-label-md text-label-md">DISCOVERY</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Audit &amp; Synthetic Formulation</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Audited 12,000 historical loan folders across 14 state circles. Built a high-entropy synthetic perturbation dataset simulating mobile camera glare, skew angles, and low-ink dot-matrix printouts.
            </p>
</div>
<div class="pt-space-xs border-t-0 flex flex-col gap-1 text-code font-code text-on-surface-variant">
<span class="text-primary">Key Deliverable:</span>
<span>Gold-Standard Evaluation Harness with 2,400 annotated edge cases.</span>
</div>
</div>
<!-- Week 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-display text-headline-lg text-surface-container-highest">W2</span>
<span class="px-2.5 py-1 rounded bg-surface-container text-primary font-label-md text-label-md">FINE-TUNING</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">LoRA Tuning &amp; Quantization</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Fine-tuned LayoutLMv3 on Indian accounting formats. LoRA-quantized LLaMA 3.3 to AWQ 4-bit, configuring custom context window compression for 40-page consolidated bank statements.
            </p>
</div>
<div class="pt-space-xs flex flex-col gap-1 text-code font-code text-on-surface-variant">
<span class="text-primary">Key Deliverable:</span>
<span>vLLM container achieving 128 tokens/sec per NVIDIA L4 GPU instance.</span>
</div>
</div>
<!-- Week 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-display text-headline-lg text-surface-container-highest">W3</span>
<span class="px-2.5 py-1 rounded bg-surface-container text-secondary font-label-md text-label-md">INTEGRATION</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Secure LOS/LMS Hookups</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Architected bi-directional gRPC gateways and encrypted async webhook queues into the client’s legacy FinTech Loan Origination System (FinnOne Neo &amp; custom branch web portals).
            </p>
</div>
<div class="pt-space-xs flex flex-col gap-1 text-code font-code text-on-surface-variant">
<span class="text-primary">Key Deliverable:</span>
<span>Sub-second failover message routing backed by Redis and Celery.</span>
</div>
</div>
<!-- Week 4 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-display text-headline-lg text-surface-container-highest">W4</span>
<span class="px-2.5 py-1 rounded bg-surface-container text-primary font-label-md text-label-md">ROLLOUT</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Shadow Mode &amp; Go-Live</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Executed 7 days of shadow underwriting in parallel with 180 manual credit underwriters. Achieved 99.8% decision convergence before flipping 100% of digital traffic to the autonomous engine.
            </p>
</div>
<div class="pt-space-xs flex flex-col gap-1 text-code font-code text-on-surface-variant">
<span class="text-primary">Key Deliverable:</span>
<span>Zero-downtime production cutover across all 250 pan-India branches.</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 6: Categorized Tech Stack Grid -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Section 04 // Production Stack</span>
<h2 class="font-display text-headline-lg text-on-surface tracking-tight">Sovereign Architecture &amp; Compute Specification</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Strictly compliant enterprise stack designed to minimize inferencing cost per token while fulfilling RBI data-residency mandates.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Models Category -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md">
<div class="flex items-center gap-2 text-secondary">
<span class="material-symbols-outlined text-[22px]">neurology</span>
<span class="font-label-lg text-label-lg uppercase tracking-wider text-on-surface">Models</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">LLaMA 3.3 70B</span>
<span class="font-body-sm text-body-sm text-tertiary">LoRA fine-tuned on Indian Tax Code</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">LayoutLMv3</span>
<span class="font-body-sm text-body-sm text-tertiary">Spatial transformer for tabular data</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">PaddleOCR v4</span>
<span class="font-body-sm text-body-sm text-tertiary">Fine-tuned for Hindi &amp; regional stamps</span>
</div>
</div>
</div>
<!-- Infrastructure Category -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md">
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined text-[22px]">developer_board</span>
<span class="font-label-lg text-label-lg uppercase tracking-wider text-on-surface">Inference Infra</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">vLLM Engine</span>
<span class="font-body-sm text-body-sm text-tertiary">Continuous batching &amp; PagedAttention</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">AWS Mumbai (ap-south-1)</span>
<span class="font-body-sm text-body-sm text-tertiary">Private isolated VPC cluster</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">NVIDIA L4 24GB</span>
<span class="font-body-sm text-body-sm text-tertiary">Auto-scaling inference spot nodes</span>
</div>
</div>
</div>
<!-- Frameworks Category -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md">
<div class="flex items-center gap-2 text-secondary">
<span class="material-symbols-outlined text-[22px]">hub</span>
<span class="font-label-lg text-label-lg uppercase tracking-wider text-on-surface">Frameworks</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">FastAPI Async Core</span>
<span class="font-body-sm text-body-sm text-tertiary">High-throughput microservices</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">Pydantic Guardrails</span>
<span class="font-body-sm text-body-sm text-tertiary">Deterministic output schema validation</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">Celery + Redis</span>
<span class="font-body-sm text-body-sm text-tertiary">Distributed fault-tolerant document queue</span>
</div>
</div>
</div>
<!-- Storage & Vectors -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-md">
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined text-[22px]">database</span>
<span class="font-label-lg text-label-lg uppercase tracking-wider text-on-surface">Storage &amp; Data</span>
</div>
<div class="flex flex-col gap-space-xs">
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">PostgreSQL + pgvector</span>
<span class="font-body-sm text-body-sm text-tertiary">Historical applicant profile similarity</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">Encrypted MinIO S3</span>
<span class="font-body-sm text-body-sm text-tertiary">KMS AES-256 ephemeral document storage</span>
</div>
<div class="p-space-sm rounded bg-surface-container flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">OpenTelemetry</span>
<span class="font-body-sm text-body-sm text-tertiary">Full token-level distributed observability</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 7: Verifiable Project Outcomes & Before/After Matrix -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Section 05 // Impact Verification</span>
<h2 class="font-display text-headline-lg text-on-surface tracking-tight">Before vs. After Enterprise Benchmarks</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Audited production data captured across 180 consecutive operating days post-deployment.
        </p>
</div>
<!-- Comparative Table Matrix -->
<div class="w-full overflow-x-auto rounded-xl bg-surface-container-low">
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="bg-surface-container-highest text-on-surface font-label-md text-label-md uppercase tracking-wider">
<tr>
<th class="p-space-md">Metric Benchmark</th>
<th class="p-space-md">Legacy Human Underwriting</th>
<th class="p-space-md text-secondary">AI Consultant Pipeline</th>
<th class="p-space-md text-primary">Delta Improvement</th>
</tr>
</thead>
<tbody class="divide-y-0 text-on-surface-variant font-code text-code">
<tr class="bg-surface-container-low hover:bg-surface-container transition-colors">
<td class="p-space-md font-body-md text-body-md text-on-surface font-semibold">End-to-End Decision Latency</td>
<td class="p-space-md text-error">48.2 Hours</td>
<td class="p-space-md text-secondary font-bold">88.4 Seconds</td>
<td class="p-space-md text-primary">99.95% Speedup</td>
</tr>
<tr class="bg-surface-container hover:bg-surface-container-high transition-colors">
<td class="p-space-md font-body-md text-body-md text-on-surface font-semibold">Document Data Extraction Accuracy</td>
<td class="p-space-md text-error">85.2% (Human Fatigue)</td>
<td class="p-space-md text-secondary font-bold">99.4% F1-Score</td>
<td class="p-space-md text-primary">+14.2% Absolute Gain</td>
</tr>
<tr class="bg-surface-container-low hover:bg-surface-container transition-colors">
<td class="p-space-md font-body-md text-body-md text-on-surface font-semibold">Peak Monthly Capacity</td>
<td class="p-space-md">8,500 Applications</td>
<td class="p-space-md text-secondary font-bold">65,000+ Files</td>
<td class="p-space-md text-primary">7.6x Scale Expansion</td>
</tr>
<tr class="bg-surface-container hover:bg-surface-container-high transition-colors">
<td class="p-space-md font-body-md text-body-md text-on-surface font-semibold">Cost Per Application File</td>
<td class="p-space-md text-error">₹640 / file</td>
<td class="p-space-md text-secondary font-bold">₹178 / file (inc. GPU)</td>
<td class="p-space-md text-primary">72% Unit Cost Reduction</td>
</tr>
<tr class="bg-surface-container-low hover:bg-surface-container transition-colors">
<td class="p-space-md font-body-md text-body-md text-on-surface font-semibold">Fraud Detection Accuracy</td>
<td class="p-space-md text-error">2.1% Caught Pre-Disbursal</td>
<td class="p-space-md text-secondary font-bold">9.8% Synthetic Rings Flagged</td>
<td class="p-space-md text-primary">₹18.4 Cr NPAs Avoided</td>
</tr>
<tr class="bg-surface-container hover:bg-surface-container-high transition-colors">
<td class="p-space-md font-body-md text-body-md text-on-surface font-semibold">PII Retention Exposure</td>
<td class="p-space-md text-error">Local desktop downloads</td>
<td class="p-space-md text-secondary font-bold">Ephemeral (0-minute store)</td>
<td class="p-space-md text-primary">100% DPDP Compliant</td>
</tr>
</tbody>
</table>
</div>
<!-- Verified Data Architecture Photo -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="relative rounded-xl overflow-hidden bg-surface-container-lowest h-64">
<div class="w-full h-full bg-cover bg-center" data-alt="High density server racks in an Indian data center in Mumbai with glowing purple and cyan LEDs, fiber optic cabling, reflecting enterprise banking grade security and high throughput AI compute clusters." style="background-image: url('{{ asset('images/assets/bg_6ec79779b3.png') }}')"></div>
<div class="absolute inset-0 bg-surface-container-lowest/60 p-space-md flex flex-col justify-end">
<span class="font-label-md text-label-md text-secondary uppercase">Local Private Compute</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Zero external API dependencies for raw loan documents.</span>
</div>
</div>
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md">
<div class="flex items-center gap-2 text-primary font-label-md text-label-md uppercase">
<span class="material-symbols-outlined text-[18px]">verified</span>
            Independent Security Audit Passed
          </div>
<p class="font-body-md text-body-md text-on-surface">
            "The architecture passed third-party Big Four VAPT testing with zero high or medium vulnerability findings. Ephemeral RAM-based decryption guarantees applicant financial privacy under India's Digital Personal Data Protection Act (DPDPA 2023)."
          </p>
<div class="flex items-center justify-between text-code font-code text-on-surface-variant">
<span>Audit Ref: CERT-IN Accredited</span>
<span class="text-secondary">Nov 2024 Audit Pass</span>
</div>
</div>
</div>
</div>
</section>
<!-- Section 8: Stakeholder Endorsement Quote -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
<div class="relative rounded-2xl bg-gradient-to-r from-surface-container-low via-surface-container to-surface-container-low p-space-lg lg:p-space-xl shadow-2xl overflow-hidden">
<div class="absolute -right-16 -bottom-16 w-64 h-64 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="flex flex-col gap-space-lg relative z-10">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[24px]">format_quote</span>
</div>
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Executive Testimonial</span>
</div>
<blockquote class="font-headline-md lg:text-headline-lg font-headline-md text-on-surface leading-snug">
            "AI Consultant Agency did not simply pitch us API wrappers. They deployed an uncompromising sovereign system inside our own AWS Mumbai accounts that out-performed our existing OCR vendors within seven days. Our branch turnarounds dropped from 48 hours to under two minutes, transforming our competitive edge across Tier 2 MSME lending hubs."
          </blockquote>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pt-space-sm">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-full bg-surface-container-highest flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[24px]">person</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">Rajeshwar Sundaram</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Chief Risk Officer (CRO), Apex Bharat Capital</span>
</div>
</div>
<div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-surface-container-high text-tertiary font-code text-code">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
              Verified Enterprise Reference Available Under NDA
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- Section 9: Related Case Studies Carousel -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="max-w-2xl flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Explore More Transformations</span>
<h2 class="font-display text-headline-lg text-on-surface tracking-tight">Enterprise Deployments in Production</h2>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary hover:text-primary transition-colors" href="{{ route('case-studies') }}"  >
          View All Case Studies <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Related Case 1 -->
<a class="group rounded-xl bg-surface-container-low overflow-hidden flex flex-col justify-between hover:bg-surface-container transition-all" href="{{ route('case-studies') }}"  >
<div class="relative h-48 w-full bg-surface-container-highest">
<div class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" data-alt="A modern dark-themed grocery dark-store logistics hub with automated delivery drones, automated sorting conveyor belts, and purple-tinted digital route planning monitors." style="background-image: url('{{ asset('images/assets/bg_6089a1e1b3.png') }}')"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur-md text-secondary font-label-md text-label-md">QUICK COMMERCE</span>
</div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm">
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Sub-10-Minute Dark Store Inventory Forecasting
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Dynamic demand prediction using graph neural nets across 840 urban micro-fulfillment centres in Delhi, Bengaluru &amp; Mumbai.
            </p>
<div class="flex items-center justify-between pt-space-xs font-code text-code text-tertiary">
<span>Wastage Cut: 41%</span>
<span class="text-secondary font-semibold">Read Case →</span>
</div>
</div>
</a>
<!-- Related Case 2 -->
<a class="group rounded-xl bg-surface-container-low overflow-hidden flex flex-col justify-between hover:bg-surface-container transition-all" href="{{ route('case-studies') }}"  >
<div class="relative h-48 w-full bg-surface-container-highest">
<div class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" data-alt="Doctor in clinical consultation room speaking to a patient while an ambient microphone captures audio with audio waveforms rendered on a medical tablet screen in soft violet and cyan lighting." style="background-image: url('{{ asset('images/assets/bg_957d7d28ce.png') }}')"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur-md text-primary font-label-md text-label-md">HEALTHCARE AI</span>
</div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm">
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Multilingual Ambient Scribe for 500+ Hospital OPDs
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Whisper-large tuned on Hinglish, Tamil, and Bengali medical dialogues generating structured EHR summaries with zero doctor input.
            </p>
<div class="flex items-center justify-between pt-space-xs font-code text-code text-tertiary">
<span>Time Saved: 4.2 hrs/day</span>
<span class="text-primary font-semibold">Read Case →</span>
</div>
</div>
</a>
<!-- Related Case 3 -->
<a class="group rounded-xl bg-surface-container-low overflow-hidden flex flex-col justify-between hover:bg-surface-container transition-all" href="{{ route('case-studies') }}"  >
<div class="relative h-48 w-full bg-surface-container-highest">
<div class="w-full h-full bg-cover bg-center group-hover:scale-105 transition-transform duration-500" data-alt="A futuristic retail e-commerce customer support dashboard rendered on multiple curved monitors showing autonomous conversational agent sessions with user satisfaction metrics." style="background-image: url('{{ asset('images/assets/bg_a83045fd57.png') }}')"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/80 backdrop-blur-md text-secondary font-label-md text-label-md">D2C COMMERCE</span>
</div>
</div>
<div class="p-space-lg flex flex-col gap-space-sm">
<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
              Agentic WhatsApp Checkout for 1.8M Shoppers
            </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Bespoke LLM agent negotiating customized bundle deals, issuing UPI auto-debits, and managing complex exchanges end-to-end.
            </p>
<div class="flex items-center justify-between pt-space-xs font-code text-code text-tertiary">
<span>ROAS Boost: +3.2x</span>
<span class="text-secondary font-semibold">Read Case →</span>
</div>
</div>
</a>
</div>
</div>
</section>
<!-- Section 10: Technical Feasibility Audit / Consultation Intake -->
<section class="w-full py-space-xl bg-surface-container-lowest" id="audit-intake">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin rounded-2xl bg-surface-container p-space-lg lg:p-space-xl flex flex-col lg:flex-row gap-space-xl items-start">
<div class="flex-1 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md self-start">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
          CONFIDENTIAL ENGINEERING AUDIT
        </div>
<h2 class="font-display text-headline-lg text-on-surface tracking-tight">
          Ready to Automate Your High-Stakes Document Pipelines?
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Book an NDA-backed 45-minute technical feasibility architecture review with our principal AI engineers in Bengaluru or Mumbai. We evaluate your sample files and calculate exact GPU sizing and turnaround estimates.
        </p>
<div class="flex flex-col gap-3 pt-space-xs">
<div class="flex items-center gap-3 text-body-sm font-body-sm text-on-surface">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
<span>Strict Mutual NDA executed prior to document inspection</span>
</div>
<div class="flex items-center gap-3 text-body-sm font-body-sm text-on-surface">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
<span>Complete sovereign on-prem / VPC cloud feasibility report</span>
</div>
<div class="flex items-center gap-3 text-body-sm font-body-sm text-on-surface">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
<span>Working POC delivered on your edge-case PDFs within 10 days</span>
</div>
</div>
<div class="p-space-md rounded-lg bg-surface-container-low flex items-center gap-space-sm mt-space-sm">
<span class="material-symbols-outlined text-[28px] text-primary">headset_mic</span>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">Direct Advisory Desk</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">+91 (80) 4920-8100 • enterprise@ai-consultant.agency</span>
</div>
</div>
</div>
<!-- Intake Form Panel -->
<div class="w-full lg:w-[480px] rounded-xl bg-surface-container-low p-space-lg flex flex-col gap-space-md shadow-2xl">
<div class="flex flex-col gap-1">
<span class="font-headline-sm text-headline-sm text-on-surface">Request Technical Feasibility Audit</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Response guaranteed within 4 business hours</span>
</div>
<form class="flex flex-col gap-space-sm" onsubmit="event.preventDefault(); document.getElementById('consult-success').classList.remove('hidden'); this.classList.add('hidden');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Full Name *</label>
<input class="w-full px-space-md py-2.5 rounded bg-surface-container-lowest text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-on-surface-variant/50" placeholder="e.g. Vikramaditya Sharma" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Work Email Address *</label>
<input class="w-full px-space-md py-2.5 rounded bg-surface-container-lowest text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-on-surface-variant/50" placeholder="vikram@enterprise-nbfc.in" required="" type="email"/>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Phone (WhatsApp) *</label>
<input class="w-full px-space-md py-2.5 rounded bg-surface-container-lowest text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-on-surface-variant/50" placeholder="+91 98765 43210" required="" type="tel"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Monthly File Volume</label>
<select class="w-full px-space-md py-2.5 rounded bg-surface-container-lowest text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary">
<option>&lt; 10,000 files/mo</option>
<option>10,000 - 50,000 files/mo</option>
<option>50,000 - 250,000 files/mo</option>
<option>&gt; 250,000 files/mo</option>
</select>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Primary Document Types to Process</label>
<input class="w-full px-space-md py-2.5 rounded bg-surface-container-lowest text-on-surface font-body-sm text-body-sm focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-on-surface-variant/50" placeholder="e.g. GST returns, bank statements, ITR, balance sheets" type="text"/>
</div>
<div class="flex items-center gap-2 pt-1">
<input checked="" class="w-4 h-4 rounded bg-surface-container text-primary focus:ring-0" id="nda-checkbox" type="checkbox"/>
<label class="font-body-sm text-body-sm text-on-surface-variant" for="nda-checkbox">Require automated standard Mutual NDA prior to call</label>
</div>
<button class="w-full mt-2 py-3 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary shadow-lg transition-all flex items-center justify-center gap-2" type="submit">
<span>Schedule Engineering Review</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</form>
<div class="hidden p-space-md rounded bg-surface-container flex flex-col gap-space-sm text-center" id="consult-success">
<div class="w-12 h-12 rounded-full bg-secondary/20 text-secondary flex items-center justify-center mx-auto">
<span class="material-symbols-outlined text-[28px]">check</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface">Consultation Request Received</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            A principal architect will review your parameters and send calendar invites along with our standard mutual NDA draft within 4 hours.
          </p>
</div>
</div>
</div>
</section>
</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/case-study-detail.js') }}"></script>
@endpush
