@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/industry-healthcare.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- System Status Notification Bar -->
<section class="w-full bg-surface-container-lowest py-space-sm border-none">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-wrap items-center justify-between gap-space-sm font-label-md text-label-md text-on-surface-variant">
<div class="flex items-center gap-space-sm">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container text-secondary">
<span class="w-1.5 h-1.5 rounded-full bg-secondary shadow-[0_0_8px_rgba(69,223,240,0.8)]"></span>
          ABDM M1, M2, M3 Compliant
        </span>
<span class="hidden md:inline text-outline-variant">|</span>
<span class="hidden md:inline">HIPAA &amp; DPDP Act Verified Architecture</span>
<span class="hidden lg:inline text-outline-variant">|</span>
<span class="hidden lg:inline">Bangalore &amp; Hyderabad Bio-IT Delivery Hubs</span>
</div>
<div class="flex items-center gap-space-xs font-code text-code text-primary">
<span class="material-symbols-outlined text-[14px]">terminal</span>
<span>IND-HLTH-01: Sovereign Clinical AI Systems</span>
</div>
</div>
</section>
<!-- Hero Section -->
<section class="w-full relative overflow-hidden py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<!-- Left Content Column -->
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs w-fit px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">biotech</span>
<span>HEALTHCARE &amp; LIFE SCIENCES AI ENGINEERING</span>
</div>
<h1 class="font-display text-display text-on-surface leading-tight">
          AI Solutions for the <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Healthcare &amp; Life Sciences</span> Industry.
        </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
          Empower hospitals, diagnostic networks, clinical research organizations (CROs), and digital health startups with high-precision AI. From automated ABDM-linked EHR summarization and medical document extraction to diagnostic copilots and clinical trial matching—built with zero-data-retention sovereignty and strict DPDP compliance.
        </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-sm">
<a class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-md rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-[0_0_24px_rgba(115,87,255,0.4)] hover:bg-inverse-primary transition-all" href="#consultation-booking">
<span>Book a Healthcare AI Consultation</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<a class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-md rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high hover:text-secondary transition-all" href="#solutions-catalog">
<span>Explore Clinical Architectures</span>
<span class="material-symbols-outlined text-[18px]">schema</span>
</a>
</div>
<!-- Metric Strip -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-md pt-space-lg">
<div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low shadow-sm">
<span class="font-display text-display text-secondary leading-none">99.4%</span>
<span class="font-label-md text-label-md text-on-surface-variant mt-1">Clinical Parsing Accuracy</span>
</div>
<div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low shadow-sm">
<span class="font-display text-display text-primary leading-none">78%</span>
<span class="font-label-md text-label-md text-on-surface-variant mt-1">Doc Time Saved</span>
</div>
<div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low shadow-sm">
<span class="font-display text-display text-on-surface leading-none">100%</span>
<span class="font-label-md text-label-md text-on-surface-variant mt-1">ABDM Sovereignty</span>
</div>
<div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low shadow-sm">
<span class="font-display text-display text-secondary leading-none">&lt;45s</span>
<span class="font-label-md text-label-md text-on-surface-variant mt-1">SOAP Synthesis</span>
</div>
</div>
</div>
<!-- Right Interactive Pipeline Visual -->
<div class="lg:col-span-5 flex flex-col gap-space-sm p-space-md rounded-xl bg-surface-container-low shadow-xl">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-xs">
<span class="w-2.5 h-2.5 rounded-full bg-secondary shadow-[0_0_8px_rgba(69,223,240,0.8)]"></span>
<span class="font-label-lg text-label-lg text-on-surface">Clinical Telemetry Engine</span>
</div>
<span class="font-code text-code text-on-surface-variant">NODE: BLR-HEALTH-01</span>
</div>
<div class="space-y-space-sm">
<!-- Stage 1 -->
<div class="p-space-sm rounded-lg bg-surface-container flex flex-col gap-1 transition-all hover:bg-surface-container-high">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary">STAGE 01: MULTIMODAL INGESTION</span>
<span class="font-code text-code text-on-surface-variant">LIVE</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">DICOM, HL7/FHIR, Doctor handwritten prescription OCR, audio transcripts</p>
<div class="w-full bg-surface-container-lowest h-1.5 rounded-full overflow-hidden mt-1">
<div class="bg-secondary h-full w-[94%]"></div>
</div>
</div>
<!-- Stage 2 -->
<div class="p-space-sm rounded-lg bg-surface-container flex flex-col gap-1 transition-all hover:bg-surface-container-high">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary">STAGE 02: PII/PHI REDACTION</span>
<span class="font-code text-code text-secondary">ZERO LEAKAGE</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">Local sovereign de-identification conforming strictly to DPDP &amp; HIPAA standard</p>
<div class="w-full bg-surface-container-lowest h-1.5 rounded-full overflow-hidden mt-1">
<div class="bg-primary h-full w-[100%]"></div>
</div>
</div>
<!-- Stage 3 -->
<div class="p-space-sm rounded-lg bg-surface-container flex flex-col gap-1 transition-all hover:bg-surface-container-high">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary">STAGE 03: CLINICAL LLM &amp; VISION CORE</span>
<span class="font-code text-code text-on-surface-variant">BioMistral + ViT</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">Diagnostic screening, anomaly triage &amp; structured symptom synthesis</p>
<div class="w-full bg-surface-container-lowest h-1.5 rounded-full overflow-hidden mt-1">
<div class="bg-secondary h-full w-[88%]"></div>
</div>
</div>
<!-- Stage 4 -->
<div class="p-space-sm rounded-lg bg-surface-container flex flex-col gap-1 transition-all hover:bg-surface-container-high">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary">STAGE 04: ABDM &amp; EHR INTEGRATION</span>
<span class="font-code text-code text-primary">M1-M3 SYNC</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">ABHA ID auto-linking, SNOMED-CT / ICD-10 medical coding, doctor-in-loop signoff</p>
<div class="w-full bg-surface-container-lowest h-1.5 rounded-full overflow-hidden mt-1">
<div class="bg-primary h-full w-[96%]"></div>
</div>
</div>
</div>
<div class="grid grid-cols-3 gap-space-xs pt-space-xs text-center font-code text-code">
<div class="p-2 rounded bg-surface-container text-on-surface">
<span class="block text-secondary">VERIFIED</span>
<span class="text-[11px] text-on-surface-variant">Zero PHI Retention</span>
</div>
<div class="p-2 rounded bg-surface-container text-on-surface">
<span class="block text-primary">124ms</span>
<span class="text-[11px] text-on-surface-variant">ABHA Gateway Latency</span>
</div>
<div class="p-2 rounded bg-surface-container text-on-surface">
<span class="block text-secondary">ACTIVE</span>
<span class="text-[11px] text-on-surface-variant">Hallucination Lock</span>
</div>
</div>
</div>
</div>
</section>
<!-- Problem / Operational Challenges Section -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">CRITICAL BOTTLENECK ANALYSIS</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Operational Challenges in Indian &amp; Global Healthcare</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Healthcare delivery is under unprecedented strain. Our specialized AI systems replace manual friction with deterministic machine intelligence.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<!-- Challenge 1 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-md hover:bg-surface-container-high transition-all">
<div class="flex items-center gap-space-sm text-error">
<span class="material-symbols-outlined text-[24px]">psychology_alt</span>
<span class="font-label-lg text-label-lg uppercase">Burnout &amp; Documentation Overhead</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">4+ Hours Daily Wasted on Manual EMR Entry</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Doctors spend over 40% of consultation time typing into rigid EMR forms instead of focusing on direct patient diagnosis, leading to clinical fatigue and elevated error rates.
          </p>
<div class="mt-auto p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">verified</span>
<span class="font-body-sm text-body-sm text-on-surface"><strong class="text-secondary font-semibold">AI Solution:</strong> Ambient vernacular scribe captures natural consultation speech, outputting structured SOAP notes in under 45 seconds.</span>
</div>
</div>
<!-- Challenge 2 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-md hover:bg-surface-container-high transition-all">
<div class="flex items-center gap-space-sm text-error">
<span class="material-symbols-outlined text-[24px]">dataset</span>
<span class="font-label-lg text-label-lg uppercase">Fragmented Records &amp; ABDM Gap</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Unstructured Physical &amp; Digital Silos</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Handwritten prescriptions, unindexed PDF lab tests, and non-interoperable hospital legacy databases hinder ABHA compliance and cross-facility health data exchange.
          </p>
<div class="mt-auto p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">verified</span>
<span class="font-body-sm text-body-sm text-on-surface"><strong class="text-secondary font-semibold">AI Solution:</strong> Unified FHIR/HL7 ingestion engine with custom Indian handwritten OCR and automatic ICD-10 and SNOMED-CT semantic tagging.</span>
</div>
</div>
<!-- Challenge 3 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-md hover:bg-surface-container-high transition-all">
<div class="flex items-center gap-space-sm text-error">
<span class="material-symbols-outlined text-[24px]">clinical_notes</span>
<span class="font-label-lg text-label-lg uppercase">Clinical Trial Screening Delays</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Lengthy Recruitment &amp; Protocol Deviations</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            CROs lose up to 6 months screening hospital cohorts for phase II/III trials due to manual evaluation of multi-page lab parameters and complex genomic criteria.
          </p>
<div class="mt-auto p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">verified</span>
<span class="font-body-sm text-body-sm text-on-surface"><strong class="text-secondary font-semibold">AI Solution:</strong> Automated protocol intelligence parsing EHR data lakes against trial inclusion/exclusion flags with auditable confidence scores.</span>
</div>
</div>
<!-- Challenge 4 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col gap-space-sm shadow-md hover:bg-surface-container-high transition-all">
<div class="flex items-center gap-space-sm text-error">
<span class="material-symbols-outlined text-[24px]">radiology</span>
<span class="font-label-lg text-label-lg uppercase">Subspecialist Radiology Shortage</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">24-48 Hour Diagnostic Imaging Backlogs</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Tier-2 and Tier-3 healthcare networks struggle with severe radiologist shortages, causing life-critical delays in emergency triage for CT scans and chest radiographs.
          </p>
<div class="mt-auto p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">verified</span>
<span class="font-body-sm text-body-sm text-on-surface"><strong class="text-secondary font-semibold">AI Solution:</strong> Edge-deployed Vision AI for chest X-ray and CT triage that highlights anomalies with heatmaps within 30 seconds of scan completion.</span>
</div>
</div>
</div>
</div>
</section>
<!-- Solutions Catalog Grid -->
<section class="w-full py-space-xl bg-surface" id="solutions-catalog">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-lg text-label-lg text-primary uppercase tracking-widest">DEPLOYMENT CAPABILITIES</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Specialized Healthcare &amp; Life Sciences AI Systems</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Modular, clinical-grade intelligent agents engineered for private hospital infrastructure and regulated environments.</p>
</div>
<div class="flex items-center gap-space-xs">
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-md text-label-md">FHIR R4 Ready</span>
<span class="px-3 py-1 rounded-full bg-surface-container text-secondary font-label-md text-label-md">ABHA Milestones 1-3</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
<!-- Solution 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-md hover:shadow-xl transition-all">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">mic</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous Clinical Scribe &amp; SOAP Synthesis</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Ambient clinical speech capture supporting English, Hindi, Tamil, Telugu, and code-mixed medical dialogue. Transcribes doctor-patient consultations into structured EHR records instantly.
          </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 mt-auto">
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">Whisper Fine-tuned</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">SOAP Automation</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">Hinglish Native</span>
</div>
</div>
<!-- Solution 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-md hover:shadow-xl transition-all">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">document_scanner</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Handwritten Medical OCR &amp; Lab IDP</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Proprietary computer vision model trained on over 500,000 Indian handwritten prescriptions and multi-page lab pathology tables. Extracts drug names, dosages, and test values with 99.2% accuracy.
          </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 mt-auto">
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">PaddleOCR Rx</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">TPA Pre-Auth</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">99.2% Accuracy</span>
</div>
</div>
<!-- Solution 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-md hover:shadow-xl transition-all">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">view_in_ar</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Diagnostic Imaging &amp; Radiology Copilot</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            DICOM-integrated anomaly detection for Chest X-Ray (pneumonia, TB, cardiomegaly), head CT hemorrhage alerts, and fundus photography for diabetic retinopathy with Grad-CAM heatmaps.
          </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 mt-auto">
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">MONAI Core</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">DICOM Router</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">Grad-CAM Heatmaps</span>
</div>
</div>
<!-- Solution 4 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-md hover:shadow-xl transition-all">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">clinical_notes</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Clinical Trial Patient Matching &amp; Protocol Intelligence</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Vectorized cohort search across historical clinical registries and genomic biomarkers. Cuts trial recruitment lead time by 60% while ensuring strict de-identification.
          </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 mt-auto">
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">Protocol RAG</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">Cohort ID</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">GCP/AWS On-Prem</span>
</div>
</div>
<!-- Solution 5 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-md hover:shadow-xl transition-all">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">forum</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Vernacular Patient Care Navigation Agents</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            WhatsApp &amp; Voice-enabled multi-lingual AI agents for symptom checking, OPD appointment triage, post-discharge medication adherence, and lab preparation guidance in 10+ languages.
          </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 mt-auto">
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">WhatsApp API</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">10+ Vernaculars</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">Bhashini Engine</span>
</div>
</div>
<!-- Solution 6 -->
<div class="p-space-lg rounded-xl bg-surface-container-low flex flex-col gap-space-sm shadow-md hover:shadow-xl transition-all">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">lock</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">ABDM Gateway &amp; Sovereign Data Lake</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Plug-and-play middleware bridging legacy hospital information systems (HIS) with India's Ayushman Bharat Digital Mission. Handles automated consent management, ABHA creation, and private RAG.
          </p>
<div class="pt-space-xs flex flex-wrap gap-1.5 mt-auto">
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">NHA Sandboxed</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">Consent Flow</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-[12px] text-on-surface font-code">DPDP Air-Gapped</span>
</div>
</div>
</div>
</div>
</section>
<!-- Interactive Workflow Section -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs text-left lg:text-center max-w-3xl mx-auto">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">END-TO-END PIPELINE</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">From Raw Patient Interaction to Sovereign ABDM Health Record</h2>
<p class="font-body-md text-body-md text-on-surface-variant">A zero-data-leakage pipeline ensuring deterministic verification at every step of the clinical workflow.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-5 gap-space-md">
<!-- Step 1 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs relative">
<span class="font-code text-code text-secondary font-bold">STEP 01</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Multimodal Capture</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Encrypted streaming consultation audio or raw mobile scan of physical prescription &amp; lab results.</p>
</div>
<!-- Step 2 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs relative">
<span class="font-code text-code text-primary font-bold">STEP 02</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">PII Redaction &amp; NER</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sovereign model scrubs patient names, contact numbers, and masks identifiers while retaining clinical entities.</p>
</div>
<!-- Step 3 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs relative">
<span class="font-code text-code text-secondary font-bold">STEP 03</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Knowledge Graph Cross-Check</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Cross-checks parsed symptoms against SNOMED-CT, PubMed guidelines, and drug-drug contraindication graphs.</p>
</div>
<!-- Step 4 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs relative">
<span class="font-code text-code text-primary font-bold">STEP 04</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Doctor Verification (DITL)</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Practitioner reviews synthesized SOAP note and digital prescription; applies 1-click edit or biometric signature.</p>
</div>
<!-- Step 5 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs relative">
<span class="font-code text-code text-secondary font-bold">STEP 05</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">ABDM Push &amp; Pharmacy</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Digitally signed record linked to patient's ABHA ID; FHIR payload pushed to locker and automated WhatsApp dispatch.</p>
</div>
</div>
</div>
</section>
<!-- Production Impact & Case Studies -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-lg text-label-lg text-primary uppercase tracking-widest">VERIFIED PRODUCTION IMPACT</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Real-World Clinical Deployments</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Quantifiable time saved, diagnostic throughput accelerated, and clinical accuracy preserved in Tier-1 hospital environments.</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg">
<!-- Case 1 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col gap-space-md shadow-md">
<div class="flex items-center justify-between">
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">Hospital Chain • 1,200 Beds</span>
<span class="font-code text-code text-on-surface-variant">BLR &amp; HYD</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Ambient Clinical Scribe Deployment</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Multi-specialty outpatient departments across cardiology, internal medicine, and pediatrics.</p>
</div>
<div class="grid grid-cols-2 gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest">
<div>
<span class="font-display text-headline-lg text-primary leading-none block">74%</span>
<span class="font-label-md text-label-md text-on-surface-variant">Charting Time Cut</span>
</div>
<div>
<span class="font-display text-headline-lg text-secondary leading-none block">+22%</span>
<span class="font-label-md text-label-md text-on-surface-variant">OPD Patient Volume</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface">
            Eliminated doctor documentation complaints completely, saving physicians an average of 2.1 hours daily while creating instantaneous FHIR-compliant health summaries for ABHA lockers.
          </p>
</div>
<!-- Case 2 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col gap-space-md shadow-md">
<div class="flex items-center justify-between">
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-md text-label-md">Diagnostic Network • 250+ Labs</span>
<span class="font-code text-code text-on-surface-variant">PAN-INDIA</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Automated Report Verification &amp; OCR</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">High-throughput central testing labs handling biochemistry, hematology, and histopathology.</p>
</div>
<div class="grid grid-cols-2 gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest">
<div>
<span class="font-display text-headline-lg text-secondary leading-none block">8 min</span>
<span class="font-label-md text-label-md text-on-surface-variant">Turnaround (was 4h)</span>
</div>
<div>
<span class="font-display text-headline-lg text-primary leading-none block">90%</span>
<span class="font-label-md text-label-md text-on-surface-variant">Entry Errors Dropped</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface">
            Automated transcription of legacy handwritten doctor requisitions and instrument printouts, seamlessly integrating diagnostic flags directly into the patient's WhatsApp delivery portal.
          </p>
</div>
<!-- Case 3 -->
<div class="p-space-lg rounded-xl bg-surface-container flex flex-col gap-space-md shadow-md">
<div class="flex items-center justify-between">
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">Global CRO • Phase III Trials</span>
<span class="font-code text-code text-on-surface-variant">MUMBAI &amp; DEL</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Clinical Trial Protocol Cohort Matcher</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Multi-site oncology trial requiring 18 strict genomic biomarker and prior therapy inclusion filters.</p>
</div>
<div class="grid grid-cols-2 gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest">
<div>
<span class="font-display text-headline-lg text-primary leading-none block">45,000+</span>
<span class="font-label-md text-label-md text-on-surface-variant">EHRs Screened in 48h</span>
</div>
<div>
<span class="font-display text-headline-lg text-secondary leading-none block">4.5 mo</span>
<span class="font-label-md text-label-md text-on-surface-variant">Enrolment Accelerated</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface">
            Deployed air-gapped sovereign vector search within hospital firewalls to identify 320 eligible candidates with zero patient personally identifiable information exposed to public clouds.
          </p>
</div>
</div>
</div>
</section>
<!-- Visual Proof: AI Diagnostics Showcase -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-2 gap-space-xl items-center">
<div class="relative rounded-xl overflow-hidden shadow-2xl bg-surface-container h-80 sm:h-96">
<img class="w-full h-full object-cover" data-alt="Dark clinical medical UI displaying a high-resolution chest radiograph with glowing cyan Grad-CAM heatmaps highlighting pulmonary consolidation. Violet status widgets show confidence metrics and ICD-10 suggestions in a modern medical software dashboard." src="{{ asset('images/assets/img_17efa0aab4.png') }}"/>
<div class="absolute bottom-3 left-3 right-3 p-space-sm rounded-lg bg-surface-container-highest/90 backdrop-blur-md flex items-center justify-between text-on-surface">
<div class="flex items-center gap-space-xs">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-md text-label-md">DICOM Visual Inference: Consolidation Detected (98.2%)</span>
</div>
<span class="font-code text-code text-secondary">ICD-10: J18.9</span>
</div>
</div>
<div class="flex flex-col gap-space-md">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">CLINICAL EXCELLENCE</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Deterministic Guardrails &amp; Diagnostic Heatmaps</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          We engineer diagnostic copilots to empower clinicians, not replace them. Our vision models overlay explainable attention heatmaps directly on standard DICOM viewers, pinpointing abnormalities in bone density, pulmonary infiltrates, and retinal lesions.
        </p>
<ul class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface">
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
            Explainable Grad-CAM and saliency visualizers for radiologist audit
          </li>
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
            Automatic flagging of urgent cases (e.g., tension pneumothorax &lt;30s)
          </li>
<li class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
            Seamless integration with existing hospital PACS and DICOM routers
          </li>
</ul>
</div>
</div>
</section>
<!-- Security, Privacy & Compliance (Sovereign Promise) -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">SOVEREIGN HEALTH ARCHITECTURE</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">The Clinical Data Sovereignty Promise</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Health data carries the highest sensitivity. Our deployment frameworks ensure zero data retention on third-party cloud LLMs and complete regulatory alignment.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary mb-1">
<span class="material-symbols-outlined text-[24px]">verified_user</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">ABDM Certified</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Full compliance with NHA guidelines for Milestone 1 (ABHA Creation), Milestone 2 (HIP linkage), and Milestone 3 (HIU data consumption).
          </p>
</div>
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary mb-1">
<span class="material-symbols-outlined text-[24px]">shield</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">DPDP Act &amp; HIPAA</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Zero PHI data retention. All clinical inference executes inside air-gapped on-premise servers or dedicated hospital VPCs located within India.
          </p>
</div>
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary mb-1">
<span class="material-symbols-outlined text-[24px]">stethoscope</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Doctor-in-the-Loop</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Deterministic safety guardrails guarantee that AI never executes final autonomous treatment prescriptions or uncontrolled clinical decisions.
          </p>
</div>
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary mb-1">
<span class="material-symbols-outlined text-[24px]">history_edu</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Cryptographic Logs</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Immutable prompt, inference, and clinician-correction trails adhering strictly to ISO 27799 (Health Informatics) and ISO 27001 standards.
          </p>
</div>
</div>
</div>
</section>
<!-- Recommended Healthcare Tech Stack -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-lg text-label-lg text-primary uppercase tracking-widest">TECHNICAL STACK</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Engineered for Clinical Robustness</h2>
<p class="font-body-md text-body-md text-on-surface-variant">We build with state-of-the-art open clinical weights, healthcare communication protocols, and high-performance privacy infrastructure.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
<!-- Tech Group 1 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-secondary">CLINICAL LLMs &amp; REASONING</span>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">BioMistral 7B</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Med-LLaMA 3</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">DeepSeek-R1 (Airgapped)</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">LoRA Clinical Adapters</span>
</div>
</div>
<!-- Tech Group 2 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-primary">MEDICAL VISION &amp; OCR</span>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">MONAI Framework</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">TorchVision 3D</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">PaddleOCR Handwrite</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">YOLOv10-Medical</span>
</div>
</div>
<!-- Tech Group 3 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-secondary">HEALTH PROTOCOLS &amp; TAXONOMY</span>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">HL7 FHIR R4</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">DICOM Standard</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">SNOMED-CT</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">ICD-10-CM / LOINC</span>
</div>
</div>
<!-- Tech Group 4 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-primary">VECTOR STORES &amp; PRIVACY</span>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Qdrant (On-Premise)</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Milvus Distributed</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">HashiCorp Vault</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">KMS Field Encryption</span>
</div>
</div>
<!-- Tech Group 5 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-secondary">SOVEREIGN HARDWARE &amp; CLOUD</span>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">NVIDIA H100 / A100 Clusters</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">AWS Bedrock VPC India</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Azure Health Data Services</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Air-Gapped Private Pods</span>
</div>
</div>
<!-- Tech Group 6 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-primary">VERNACULAR AUDIO ENGINE</span>
<div class="flex flex-wrap gap-2">
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">AI4Bharat IndicWhisper</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Bhashini Speech APIs</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Real-time Stream VAD</span>
<span class="px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-body-sm text-body-sm">Acoustic Noise Reduction</span>
</div>
</div>
</div>
</div>
</section>
<!-- Related Service Pathways -->
<section class="w-full py-space-xl bg-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">EXPLORE ADJACENT SERVICES</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Complementary AI Engineering Solutions</h2>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<a class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all group" href="{{ route('technology.langgraph') }}"  >
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px] group-hover:scale-110 transition-transform">smart_toy</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Agentic Workflows</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Vernacular patient navigation, post-op check-ins, and multi-step hospital triage agents.</p>
</div>
<span class="font-label-md text-label-md text-secondary flex items-center gap-1">Learn More <span class="material-symbols-outlined text-[14px]">arrow_forward</span></span>
</a>
<a class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all group" data-path="ai-automation-rpa" href="#">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px] group-hover:scale-110 transition-transform">bolt</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">AI Claims Automation</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Instant insurance pre-authorization and cash-free TPA dispute reconciliation pipelines.</p>
</div>
<span class="font-label-md text-label-md text-primary flex items-center gap-1">Learn More <span class="material-symbols-outlined text-[14px]">arrow_forward</span></span>
</a>
<a class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all group" href="{{ route('insights.rag-systems-fail') }}"  >
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[24px] group-hover:scale-110 transition-transform">library_books</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Clinical RAG Systems</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Searchable institutional protocol libraries, medical formularies, and drug guideline databases.</p>
</div>
<span class="font-label-md text-label-md text-secondary flex items-center gap-1">Learn More <span class="material-symbols-outlined text-[14px]">arrow_forward</span></span>
</a>
<a class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between gap-space-md hover:bg-surface-container transition-all group" data-path="sovereign-ai-infrastructure" href="#">
<div class="flex flex-col gap-space-xs">
<span class="material-symbols-outlined text-primary text-[24px] group-hover:scale-110 transition-transform">dns</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Sovereign On-Prem LLMs</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Air-gapped compute deployment within hospital data centers to ensure complete data residency.</p>
</div>
<span class="font-label-md text-label-md text-primary flex items-center gap-1">Learn More <span class="material-symbols-outlined text-[14px]">arrow_forward</span></span>
</a>
</div>
</div>
</section>
<!-- Comprehensive Healthcare SEO FAQ Accordion -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs text-left lg:text-center">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">KNOWLEDGE BASE</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Frequently Asked Questions</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Everything hospital CIOs, clinical directors, and health tech founders need to know.</p>
</div>
<div class="flex flex-col gap-space-sm" id="healthcare-faq-list">
<!-- FAQ 1 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs">
<button class="flex items-center justify-between w-full text-left font-headline-sm text-headline-sm text-on-surface focus:outline-none" onclick="toggleFaq(this)">
<span>How do your healthcare AI models comply with India's DPDP Act and ABDM requirements?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="text-on-surface-variant font-body-md text-body-md pt-2">
            Our systems conform to ABDM Milestones 1, 2, and 3 certified specifications. We implement automated ABHA ID verification, cryptographically logged patient consent flows, and zero-data retention policies. All patient health information (PHI) is processed in-memory or on-premises within the hospital perimeter, ensuring zero cross-border telemetry.
          </div>
</div>
<!-- FAQ 2 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs">
<button class="flex items-center justify-between w-full text-left font-headline-sm text-headline-sm text-on-surface focus:outline-none" onclick="toggleFaq(this)">
<span>Can your AI scribe handle regional Indian accents and multilingual code-switching?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="text-on-surface-variant font-body-md text-body-md pt-2">
            Yes. Our ambient scribe models are trained specifically on Indian medical dialogues featuring heavy code-switching—including Hinglish, Tanglish, and Telugu-English mixtures. The acoustic pre-processor eliminates clinical background noise, air conditioner hums, and medical cart movement.
          </div>
</div>
<!-- FAQ 3 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs">
<button class="flex items-center justify-between w-full text-left font-headline-sm text-headline-sm text-on-surface focus:outline-none" onclick="toggleFaq(this)">
<span>Do our hospital's patient records ever leave our private cloud or on-premise servers?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="text-on-surface-variant font-body-md text-body-md pt-2">
            Never without explicit instruction. We provide completely air-gapped on-premise deployments leveraging NVIDIA GPU workstations (A100/H100) or isolated Indian-region VPC instances (AWS MeitY-empaneled regions or Azure Central India). Model weights run locally without calling third-party consumer APIs.
          </div>
</div>
<!-- FAQ 4 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs">
<button class="flex items-center justify-between w-full text-left font-headline-sm text-headline-sm text-on-surface focus:outline-none" onclick="toggleFaq(this)">
<span>How do you prevent medical hallucinations in clinical diagnostic support?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="text-on-surface-variant font-body-md text-body-md pt-2">
            We enforce deterministic Doctor-in-the-Loop (DITL) constraints. Our models utilize strict Retrieval-Augmented Generation (RAG) anchored to peer-reviewed sources (PubMed, ICMR, NICE guidelines) and apply confidence scoring thresholds. Any ambiguous finding automatically defers to the clinician with an uncertainty annotation.
          </div>
</div>
<!-- FAQ 5 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs">
<button class="flex items-center justify-between w-full text-left font-headline-sm text-headline-sm text-on-surface focus:outline-none" onclick="toggleFaq(this)">
<span>What is the typical deployment timeline for a hospital pilot or diagnostic integration?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="text-on-surface-variant font-body-md text-body-md pt-2">
            A standard pilot for ambient transcription or prescription IDP requires 2 to 3 weeks for PACS/HIS connectivity and baseline calibration. Full production deployment across multiple departments—complete with ABDM gateway certification—typically completes in 6 to 8 weeks.
          </div>
</div>
<!-- FAQ 6 -->
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-xs">
<button class="flex items-center justify-between w-full text-left font-headline-sm text-headline-sm text-on-surface focus:outline-none" onclick="toggleFaq(this)">
<span>Can your solutions integrate with our existing legacy Hospital Information System (HIS / EMR)?</span>
<span class="material-symbols-outlined text-secondary transition-transform">expand_more</span>
</button>
<div class="text-on-surface-variant font-body-md text-body-md pt-2">
            Yes. We provide native adapters for Epic, Cerner, Meditech, Akhil Systems, KareXpert, and custom on-premise SQL-based HIS systems via HL7 v2, FHIR R4, and direct REST APIs.
          </div>
</div>
</div>
</div>
</section>
<!-- Consultation Booking Section -->
<section class="w-full py-space-xl bg-surface" id="consultation-booking">
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- Left Consultation Details -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<span class="font-label-lg text-label-lg text-secondary uppercase tracking-widest">SCHEDULE STRATEGY SESSION</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Accelerate Your Clinical AI Roadmap</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
          Connect directly with our Chief AI Architect and Bio-IT Engineering leads to map out your ABDM compliance, ambient clinical scribe roll-out, or diagnostic automation pipeline.
        </p>
<div class="p-space-md rounded-xl bg-surface-container flex flex-col gap-space-sm mt-space-sm">
<div class="flex items-center gap-space-xs text-on-surface">
<span class="material-symbols-outlined text-secondary text-[20px]">timer</span>
<span class="font-label-lg text-label-lg">4-Hour Technical Response SLA</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface">
<span class="material-symbols-outlined text-primary text-[20px]">encrypted</span>
<span class="font-label-lg text-label-lg">Mutual Non-Disclosure Agreement (NDA)</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface">
<span class="material-symbols-outlined text-secondary text-[20px]">domain</span>
<span class="font-label-lg text-label-lg">Bio-IT Hubs: Bangalore, Hyderabad &amp; Mumbai</span>
</div>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-1">
<span class="font-label-md text-label-md text-on-surface-variant uppercase">DIRECT HEALTHCARE DESK</span>
<span class="font-code text-code text-primary font-bold">healthcare@aiconsultant.in</span>
<span class="font-code text-code text-on-surface">+91 (080) 4192-8080 (Ext: 442)</span>
</div>
</div>
<!-- Right Consultation Form -->
<div class="lg:col-span-7 p-space-lg rounded-xl bg-surface-container shadow-2xl flex flex-col gap-space-md">
<div class="flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Book a Clinical AI Discovery Session</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Enter your hospital or enterprise details below to reserve your confidential session.</p>
</div>
<form class="grid grid-cols-1 sm:grid-cols-2 gap-space-md" onsubmit="event.preventDefault(); alert('Consultation request received. Our Clinical AI Solutions team will connect within 4 hours.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">FULL NAME *</label>
<input class="px-space-sm py-space-sm rounded bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Dr. Rajesh Sharma" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">WORK EMAIL *</label>
<input class="px-space-sm py-space-sm rounded bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="rajesh@apollohospitals.example" required="" type="email"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">ORGANIZATION / HOSPITAL CHAIN *</label>
<input class="px-space-sm py-space-sm rounded bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="e.g. Manipal, Fortis, Thyrocare" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">ROLE / CLINICAL SPECIALTY *</label>
<input class="px-space-sm py-space-sm rounded bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="e.g. CIO, Medical Director, CRO Lead" required="" type="text"/>
</div>
<div class="flex flex-col gap-1 sm:col-span-2">
<label class="font-label-md text-label-md text-on-surface-variant">CURRENT EMR / HIS SYSTEM</label>
<input class="px-space-sm py-space-sm rounded bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="e.g. Epic, KareXpert, Akhil HIS, Custom On-Prem SQL" type="text"/>
</div>
<div class="flex flex-col gap-1 sm:col-span-2">
<label class="font-label-md text-label-md text-on-surface-variant">PROJECT SCOPE / PRIMARY FOCUS</label>
<select class="px-space-sm py-space-sm rounded bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary">
<option value="ambient-scribe">Ambient Clinical Scribe &amp; SOAP Synthesis</option>
<option value="abdm-gateway">ABDM M1-M3 Integration &amp; DPDP Compliance</option>
<option value="handwritten-ocr">Prescription &amp; Pathology Report OCR</option>
<option value="radiology-copilot">Radiology &amp; Medical Vision Copilots</option>
<option value="clinical-trial">Clinical Trial Protocol Matching &amp; RAG</option>
<option value="vernacular-agents">Vernacular WhatsApp Patient Navigation</option>
</select>
</div>
<div class="flex flex-col gap-1 sm:col-span-2">
<label class="font-label-md text-label-md text-on-surface-variant">PROJECT OBJECTIVES &amp; TIMELINE</label>
<textarea class="px-space-sm py-space-sm rounded bg-surface-container-lowest text-on-surface text-body-sm focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Outline your facility bed count, daily OPD volume, and specific compliance requirements..." rows="3"></textarea>
</div>
<div class="sm:col-span-2 flex items-center justify-between pt-space-xs">
<span class="font-code text-[12px] text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-secondary text-[14px]">lock</span>
              Encrypted via 256-Bit SSL • DPDP Protected
            </span>
<button class="px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-[0_0_20px_rgba(115,87,255,0.4)] hover:bg-inverse-primary transition-all" type="submit">
              Schedule Clinical Discovery Session
            </button>
</div>
</form>
</div>
</div>
</section>
<!-- Interactive Script for FAQ Micro-interaction -->

</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/industry-healthcare.js') }}"></script>
@endpush
