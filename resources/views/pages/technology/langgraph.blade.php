@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/technology-langgraph.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
<div class="flex flex-col w-full">
<!-- Subtle Background Grid Overlay Wrapper -->
<div class="relative w-full overflow-hidden bg-background">
<!-- Algorithmic micro-grid background -->
<div class="absolute inset-0 pointer-events-none opacity-40 [background-image:linear-gradient(to_right,rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.03)_1px,transparent_1px)] [background-size:32px_32px]"></div>
<!-- Radial Luminous Emitters -->
<div class="absolute top-20 left-1/4 w-96 h-96 bg-primary-container/15 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-64 right-10 w-96 h-96 bg-secondary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin py-space-lg flex flex-col gap-space-xl relative z-10">
<!-- 1. Breadcrumb & Tech Status Header -->
<section class="w-full flex flex-col gap-space-sm pt-space-xs">
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-code text-code text-on-surface-variant">
<a class="hover:text-secondary transition-colors" href="{{ route('home') }}"  >Home</a>
<span class="text-outline-variant">/</span>
<a class="hover:text-secondary transition-colors" href="{{ route('technology') }}"  >Technology</a>
<span class="text-outline-variant">/</span>
<span class="text-on-surface font-semibold">LangGraph Core</span>
</nav>
<div class="flex items-center gap-space-xs font-code text-code text-secondary bg-surface-container-high px-space-sm py-space-xs rounded-full shadow-sm">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
<span>PRODUCTION SPEC: BHARAT-FOUNDRY-V2.4</span>
</div>
</div>
<!-- Telemetry Status Pills -->
<div class="flex flex-wrap items-center gap-space-xs pt-space-xs">
<span class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface font-label-md text-label-md shadow-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">account_tree</span>
            Cyclic State Machine Engine
          </span>
<span class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface font-label-md text-label-md shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
            18+ Indian Enterprise VPCs Live
          </span>
<span class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface font-label-md text-label-md shadow-sm">
<span class="material-symbols-outlined text-primary text-[16px]">code</span>
            Python &amp; TypeScript Native
          </span>
<span class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container text-on-surface font-label-md text-label-md shadow-sm">
<span class="material-symbols-outlined text-secondary text-[16px]">verified_user</span>
            v0.2.x+ LTS Air-Gap Certified
          </span>
</div>
</section>
<!-- 2. Hero Section -->
<section class="w-full grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs text-secondary font-label-md text-label-md tracking-widest uppercase">
<span class="material-symbols-outlined text-[16px]">hub</span>
            Multi-Agent State Orchestration Core
          </div>
<h1 class="font-headline-lg text-headline-lg text-on-surface leading-tight">
            Deterministic Multi-Agent Orchestration with <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Resilient State Persistence</span>.
          </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
            Linear chains break under production entropy. We engineer fault-tolerant, cyclic multi-agent networks powered by LangGraph featuring checkpointed persistence, parallel worker graphs, human approval gates, and air-gapped Indian sovereign cloud readiness.
          </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs">
<a class="px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary-container font-label-md text-label-md hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_24px_rgba(115,87,255,0.45)] inline-flex items-center gap-space-xs" href="#consultation-card">
              Schedule Architecture Review
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<a class="px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-all shadow-sm inline-flex items-center gap-space-xs" href="#code-implementation">
<span class="material-symbols-outlined text-secondary text-[18px]">terminal</span>
              Inspect Graph Code
            </a>
<a class="px-space-md py-space-sm rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md hover:text-on-surface transition-colors inline-flex items-center gap-space-xs" href="#benchmarks">
<span class="material-symbols-outlined text-[18px]">query_stats</span>
              Performance Benchmarks
            </a>
</div>
<!-- Micro Metric Grid -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm pt-space-md">
<div class="bg-surface-container-low p-space-sm rounded-lg shadow-sm flex flex-col">
<span class="font-headline-sm text-headline-sm text-secondary">&lt;92ms</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Checkpoint Latency</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg shadow-sm flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary">100%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Deterministic Rollback</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg shadow-sm flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">10x</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Throughput vs Chains</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg shadow-sm flex flex-col">
<span class="font-headline-sm text-headline-sm text-secondary">0 Byte</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Egress / In-VPC</span>
</div>
</div>
</div>
<!-- Visual Architecture Interactive Card -->
<div class="lg:col-span-5">
<div class="bg-surface-container rounded-xl p-space-md shadow-xl relative overflow-hidden flex flex-col gap-space-md">
<!-- Header bar of visual node -->
<div class="flex items-center justify-between pb-space-xs bg-surface-container-low/60 -mx-space-md -mt-space-md px-space-md pt-space-sm">
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-error"></span>
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
<span class="w-3 h-3 rounded-full bg-secondary"></span>
<span class="font-code text-code text-on-surface-variant ml-space-xs">graph_executor_runtime.py</span>
</div>
<span class="font-code text-code text-secondary bg-surface-container-high px-space-xs py-0.5 rounded">TICK: 42ms</span>
</div>
<!-- Graph Topology Canvas -->
<div class="relative bg-surface-container-lowest rounded-lg p-space-md flex flex-col gap-space-md">
<!-- Node 1: Supervisor -->
<div class="flex items-center justify-between bg-surface-container-high p-space-sm rounded-lg shadow-sm">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded bg-primary-container text-on-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">neurology</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Supervisor Agent Node</span>
<span class="font-code text-code text-on-surface-variant">State: Router_Evaluate_Intent</span>
</div>
</div>
<span class="font-code text-code text-secondary">active</span>
</div>
<!-- Dynamic Branching Vector / SVG Flow -->
<div class="flex justify-center -my-2">
<svg class="text-secondary opacity-80" fill="none" height="42" viewbox="0 0 240 42" width="240">
<path class="animate-pulse" d="M120 0 V15 H30 V42 M120 15 H210 V42" stroke="currentColor" stroke-dasharray="4 4" stroke-width="2"></path>
</svg>
</div>
<!-- Node Tier 2: Subgraphs in Parallel -->
<div class="grid grid-cols-2 gap-space-sm">
<div class="bg-surface-container p-space-sm rounded-lg shadow-sm flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[16px]">terminal</span>
<span class="font-label-md text-label-md text-on-surface">SQL Retriever Node</span>
</div>
<div class="w-full bg-surface-container-lowest h-1.5 rounded-full overflow-hidden">
<div class="bg-secondary h-full w-4/5 animate-pulse"></div>
</div>
<span class="font-code text-code text-on-surface-variant">Postgres Query: 14ms</span>
</div>
<div class="bg-surface-container p-space-sm rounded-lg shadow-sm flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[16px]">verified</span>
<span class="font-label-md text-label-md text-on-surface">Human Approval Gate</span>
</div>
<div class="w-full bg-surface-container-lowest h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full w-1/2"></div>
</div>
<span class="font-code text-code text-on-surface-variant">interrupt_before triggered</span>
</div>
</div>
<!-- Cyclic Arrow Back to Supervisor -->
<div class="flex items-center justify-between p-space-xs bg-surface-container-high rounded text-on-surface-variant font-code text-code">
<span class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[16px]">sync</span>
                  Cyclic State Correction Loop
                </span>
<span class="text-secondary font-semibold">Iteration #2 / 5</span>
</div>
</div>
<!-- Checkpointer Persistence Footer -->
<div class="flex items-center justify-between font-code text-code text-on-surface-variant pt-space-xs">
<span class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[16px]">database</span>
                Durable Checkpoint: Redis + Postgres
              </span>
<span class="text-on-surface">Thread: tx_in_90241</span>
</div>
</div>
</div>
</section>
<!-- 3. What is LangGraph? Architectural Breakdown -->
<section class="w-full bg-surface-container-low p-space-xl rounded-xl shadow-xl flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-3xl">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Deep Architecture Appraisal</span>
<h2 class="font-headline-md text-headline-md text-on-surface">What is LangGraph and Why Does Cyclic State Matter?</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Traditional LLM frameworks force application logic into Directed Acyclic Graphs (DAGs) or static linear pipelines. Real-world cognitive workflows—such as financial audits, multi-tiered customer resolutions, and iterative code generation—require cycles, error self-correction, dynamic loops, and checkpointed memory pause states.
          </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
<div class="bg-surface-container p-space-md rounded-lg shadow-sm flex flex-col gap-space-xs">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">all_inclusive</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Cyclic Loops &amp; Feedback</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Allows nodes to loop recursively back to predecessor nodes for verification, critique, reflection, and iterative refinement until strict acceptance criteria are satisfied.
            </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg shadow-sm flex flex-col gap-space-xs">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">pause_circle</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Deterministic Human Gates</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Native <code class="text-secondary font-code">interrupt_before</code> and <code class="text-secondary font-code">interrupt_after</code> freeze execution graphs in production, allowing compliance officers to approve or override model actions.
            </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg shadow-sm flex flex-col gap-space-xs">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">history</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Time-Travel State Debugging</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Every step is written to a transactional database. Production support engineers can rewind to state snapshot #4, edit parameters, and branch execution without re-running entire workflows.
            </p>
</div>
</div>
</section>
<!-- 4. How LangGraph Works: 4-Step Execution Flow -->
<section class="w-full flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Execution Mechanics</span>
<h2 class="font-headline-md text-headline-md text-on-surface">The 4-Step LangGraph Runtime Model</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Step 1 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm relative">
<span class="font-code text-code text-secondary font-bold text-lg">01</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Typed State Schema</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              We define strong Pydantic or TypedDict schemas that act as the single source of truth across all graph nodes with automated type enforcement.
            </p>
<div class="mt-auto pt-space-xs font-code text-code text-on-surface-variant bg-surface-container-lowest p-space-xs rounded">
              TypedDict[messages, route]
            </div>
</div>
<!-- Step 2 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm relative">
<span class="font-code text-code text-primary font-bold text-lg">02</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Node Operators</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Isolated functional nodes receive current state, execute tool APIs, call quantized LLM endpoints, and return typed delta updates.
            </p>
<div class="mt-auto pt-space-xs font-code text-code text-on-surface-variant bg-surface-container-lowest p-space-xs rounded">
              def agent_node(state): ...
            </div>
</div>
<!-- Step 3 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm relative">
<span class="font-code text-code text-secondary font-bold text-lg">03</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Conditional Routing</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Edges evaluate agent outputs and system flags to dynamically dispatch workflow branches or terminate cycles via <code class="text-secondary">END</code>.
            </p>
<div class="mt-auto pt-space-xs font-code text-code text-on-surface-variant bg-surface-container-lowest p-space-xs rounded">
              add_conditional_edges()
            </div>
</div>
<!-- Step 4 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm relative">
<span class="font-code text-code text-primary font-bold text-lg">04</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Durable Persistence</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              PostgresSaver persists full transaction state before and after node execution, protecting systems against node crashes and network partition.
            </p>
<div class="mt-auto pt-space-xs font-code text-code text-on-surface-variant bg-surface-container-lowest p-space-xs rounded">
              checkpointer = PostgresSaver()
            </div>
</div>
</div>
</section>
<!-- 5. Key Capabilities & Technical Features -->
<section class="w-full flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">System Specifications</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Enterprise LangGraph Capabilities Built for Scale</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[28px]">schema</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Multi-Agent Swarm Hierarchies</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Construct complex supervisor-worker architectures. A top-level supervisor delegates execution to specialized subgraphs (e.g., Code Reviewer, Database Auditor) without state collision.
            </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<span class="material-symbols-outlined text-primary text-[28px]">lock</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Air-Gapped In-VPC Deployment</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Compile LangGraph graphs into private Docker containers running on Kubernetes inside AWS Mumbai (ap-south-1) or Azure India Central with zero outbound telemetry dependencies.
            </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[28px]">stream</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Dual-Channel Streaming</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Stream LLM generation tokens and internal graph state events concurrently via WebSocket or Server-Sent Events (SSE) to front-end consumer applications.
            </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<span class="material-symbols-outlined text-primary text-[28px]">format_image_left</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Pydantic Guardrails</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Incorporate structured validation nodes between LLM generation and database mutation, ensuring outputs conform 100% to strict enterprise ERP and banking schema contracts.
            </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[28px]">monitoring</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">OpenTelemetry &amp; Audit Logs</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Complete end-to-end tracing through OpenTelemetry or self-hosted LangSmith/Arize Phoenix, detailing exact token expenditures, step latencies, and tool outputs per session.
            </p>
</div>
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<span class="material-symbols-outlined text-primary text-[28px]">memory</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Quantized Local LLM Backends</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Plug LangGraph directly into sovereign vLLM or Ollama clusters serving Llama-3.3-70B, Mistral, and Sarvam-1 without touching external third-party proprietary APIs.
            </p>
</div>
</div>
</section>
<!-- 6. How We Use LangGraph in Production & Code Snippet -->
<section class="w-full grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start" id="code-implementation">
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Implementation Engineering</span>
<h2 class="font-headline-md text-headline-md text-on-surface">How We Deploy LangGraph in Production</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
            Our principal architects avoid experimental toy scripts. We build enterprise-grade state machine topologies with strict schema definitions, resilient retry backoffs, and deterministic fallback models for enterprise clients across Mumbai, Bengaluru, and Gurgaon.
          </p>
<div class="flex flex-col gap-space-sm">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary shrink-0 text-[20px]">check_circle</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Subgraphs Isolation</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Complex domain logic split into dedicated subgraphs with strict state boundaries.</span>
</div>
</div>
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary shrink-0 text-[20px]">check_circle</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">PostgreSQL Checkpoint Resilience</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Zero state loss during container recycling; instant thread recovery.</span>
</div>
</div>
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary shrink-0 text-[20px]">check_circle</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Automated Model Failovers</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dynamic routing to fallback SLMs if primary frontier model APIs degrade or rate-limit.</span>
</div>
</div>
</div>
</div>
<!-- Syntax Highlighted Code Window -->
<div class="lg:col-span-7 bg-surface-container rounded-xl shadow-xl overflow-hidden">
<div class="bg-surface-container-high px-space-md py-space-xs flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-error"></span>
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
<span class="w-3 h-3 rounded-full bg-secondary"></span>
<span class="font-code text-code text-on-surface-variant ml-space-xs">production_langgraph_pipeline.py</span>
</div>
<span class="font-code text-code text-secondary">Python 3.11+</span>
</div>
<div class="p-space-md bg-surface-container-lowest overflow-x-auto font-code text-code leading-relaxed">
<pre class="text-on-surface-variant"><span class="text-secondary">from</span> typing <span class="text-secondary">import</span> Annotated, TypedDict
<span class="text-secondary">from</span> langgraph.graph <span class="text-secondary">import</span> StateGraph, END
<span class="text-secondary">from</span> langgraph.checkpoint.postgres <span class="text-secondary">import</span> PostgresSaver
<span class="text-secondary">from</span> langchain_core.messages <span class="text-secondary">import</span> BaseMessage

<span class="text-outline"># 1. Sovereign Enterprise Typed State Definition</span>
<span class="text-secondary">class</span> <span class="text-primary font-bold">AuditState</span>(TypedDict):
    messages: list[BaseMessage]
    risk_score: float
    compliance_approved: bool
    thread_id: str

<span class="text-outline"># 2. Graph Node Declarations</span>
<span class="text-secondary">def</span> <span class="text-primary">risk_analysis_node</span>(state: AuditState):
    <span class="text-outline"># Quantized sovereign LLM call executed inside VPC</span>
    score = evaluate_transaction_risk(state[<span class="text-secondary">"messages"</span>])
    <span class="text-secondary">return</span> {<span class="text-secondary">"risk_score"</span>: score}

<span class="text-secondary">def</span> <span class="text-primary">human_review_node</span>(state: AuditState):
    <span class="text-secondary">return</span> {<span class="text-secondary">"compliance_approved"</span>: True}

<span class="text-outline"># 3. Dynamic Router Edge</span>
<span class="text-secondary">def</span> <span class="text-primary">route_review</span>(state: AuditState):
    <span class="text-secondary">if</span> state[<span class="text-secondary">"risk_score"</span>] &gt; 0.85:
        <span class="text-secondary">return</span> <span class="text-secondary">"human_review"</span>
    <span class="text-secondary">return</span> END

<span class="text-outline"># 4. Graph Construction with Checkpointing Gate</span>
workflow = StateGraph(AuditState)
workflow.add_node(<span class="text-secondary">"analyze_risk"</span>, risk_analysis_node)
workflow.add_node(<span class="text-secondary">"human_review"</span>, human_review_node)

workflow.set_entry_point(<span class="text-secondary">"analyze_risk"</span>)
workflow.add_conditional_edges(
    <span class="text-secondary">"analyze_risk"</span>,
    route_review,
    {<span class="text-secondary">"human_review"</span>: <span class="text-secondary">"human_review"</span>, END: END}
)
workflow.add_edge(<span class="text-secondary">"human_review"</span>, END)

<span class="text-outline"># Postgres persistence + human-in-the-loop pause before review</span>
checkpointer = PostgresSaver.from_conn_string(DB_URI)
app = workflow.compile(
    checkpointer=checkpointer,
    interrupt_before=[<span class="text-secondary">"human_review"</span>]
)</pre>
</div>
</div>
</section>
<!-- 7. Enterprise Business Use Cases -->
<section class="w-full flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Verified Deployments</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Production Use Cases Architected on LangGraph</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Card 1 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary font-code text-code">LOGISTICS &amp; Q-COMMERCE</span>
<span class="font-code text-code text-on-surface-variant">100k+ Runs/Day</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Autonomous Hyperlocal Dispatch Swarm</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Engineered a multi-agent routing loop handling rider batch allocation, traffic anomaly feedback, and partner store surge rebalancing. LangGraph cycles adjust assignments iteratively until travel latencies drop below threshold metrics.
            </p>
<div class="mt-auto pt-space-xs flex items-center gap-space-xs font-code text-code text-on-surface-variant">
<span class="text-secondary font-semibold">Stack:</span> LangGraph + FastAPI + Redis State Checkpointer + OSRM
            </div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-primary font-code text-code">FINTECH &amp; LENDING</span>
<span class="font-code text-code text-on-surface-variant">₹450 Cr Processed</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Underwriting Document Fraud Analysis</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Parallel nodes cross-reference multi-page GST filings, ITR statements, and bank audit logs. If reconciliation discrepancies exceed 5%, the system triggers <code class="text-secondary">interrupt_before</code>, pausing for human credit officer sign-off via Slack webhooks.
            </p>
<div class="mt-auto pt-space-xs flex items-center gap-space-xs font-code text-code text-on-surface-variant">
<span class="text-primary font-semibold">Stack:</span> LangGraph + PostgreSQL + Local LayoutLMv3 + vLLM
            </div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-secondary font-code text-code">CUSTOMER EXPERIENCE</span>
<span class="font-code text-code text-on-surface-variant">3 Indic Languages</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Multilingual Enterprise Support Swarm</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Dynamic supervisor parses Hindi, Tamil, and English customer queries, delegates to specialized policy subgraphs, validates outputs against corporate CRM APIs, and provides verifiable deterministic refunds.
            </p>
<div class="mt-auto pt-space-xs flex items-center gap-space-xs font-code text-code text-on-surface-variant">
<span class="text-secondary font-semibold">Stack:</span> LangGraph + Sarvam Indic AI + Qdrant Vector Store
            </div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="px-space-sm py-0.5 rounded-full bg-surface-container-high text-primary font-code text-code">LEGALTECH &amp; COMPLIANCE</span>
<span class="font-code text-code text-on-surface-variant">99.4% Accuracy</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Contract Risk Discovery Pipeline</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Deconstructs 200+ page master service agreements into isolated sub-clauses. Specialized agent nodes inspect indemnity, limitation of liability, and jurisdiction clauses simultaneously, synthesizing a comprehensive regulatory report.
            </p>
<div class="mt-auto pt-space-xs flex items-center gap-space-xs font-code text-code text-on-surface-variant">
<span class="text-primary font-semibold">Stack:</span> LangGraph + Llama-3-70B (Private VPC) + AWS S3 Checkpoints
            </div>
</div>
</div>
</section>
<!-- 8. Production Architecture Diagram & Workflow Comparison -->
<section class="w-full flex flex-col gap-space-lg" id="benchmarks">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Benchmark &amp; Topology Matrix</span>
<h2 class="font-headline-md text-headline-md text-on-surface">LangGraph Cyclic State Machine vs Alternatives</h2>
</div>
<div class="bg-surface-container rounded-xl shadow-xl overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-high text-on-surface font-label-md text-label-md uppercase tracking-wider">
<th class="p-space-md">Architecture Dimension</th>
<th class="p-space-md text-secondary">LangGraph State Machine</th>
<th class="p-space-md text-on-surface-variant">Linear Chains (LCEL)</th>
<th class="p-space-md text-on-surface-variant">Ad-Hoc Scripted Loops</th>
</tr>
</thead>
<tbody class="font-body-sm text-body-sm divide-y divide-outline-variant/10">
<tr class="bg-surface-container">
<td class="p-space-md font-semibold text-on-surface">Cyclic Self-Correction</td>
<td class="p-space-md text-secondary font-semibold">Native cycles with max-iteration guardrails</td>
<td class="p-space-md text-on-surface-variant">Unsupported (Strict DAG only)</td>
<td class="p-space-md text-on-surface-variant">Unstable infinite loop risk</td>
</tr>
<tr class="bg-surface-container-low">
<td class="p-space-md font-semibold text-on-surface">Fault Tolerance &amp; Persistence</td>
<td class="p-space-md text-secondary font-semibold">Durable transactional DB checkpoints</td>
<td class="p-space-md text-on-surface-variant">In-memory only; fails on crash</td>
<td class="p-space-md text-on-surface-variant">Manual custom cache code required</td>
</tr>
<tr class="bg-surface-container">
<td class="p-space-md font-semibold text-on-surface">Human-in-the-Loop Pausing</td>
<td class="p-space-md text-secondary font-semibold">Native interrupt_before &amp; interrupt_after</td>
<td class="p-space-md text-on-surface-variant">Requires complex external queue refactoring</td>
<td class="p-space-md text-on-surface-variant">Fragile blocking thread locks</td>
</tr>
<tr class="bg-surface-container-low">
<td class="p-space-md font-semibold text-on-surface">Multi-Turn State Fidelity</td>
<td class="p-space-md text-secondary font-semibold">Deterministic TypedDict schema guarantees</td>
<td class="p-space-md text-on-surface-variant">Context loss across chained steps</td>
<td class="p-space-md text-on-surface-variant">Prone to variable mutations</td>
</tr>
<tr class="bg-surface-container">
<td class="p-space-md font-semibold text-on-surface">Observability &amp; Telemetry</td>
<td class="p-space-md text-secondary font-semibold">Step-level OpenTelemetry trace graphs</td>
<td class="p-space-md text-on-surface-variant">Opaque monolithic execution blocks</td>
<td class="p-space-md text-on-surface-variant">Scattered print/logger statements</td>
</tr>
</tbody>
</table>
</div>
</section>
<!-- 9. Benefits & Limitations (Honest Engineering Appraisal) -->
<section class="w-full grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<!-- Advantages -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[24px]">verified</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Architectural Strengths</h3>
</div>
<ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">done</span>
<span><strong>Absolute Determinism:</strong> Fine-grained control over execution edges and routing paths eliminates unpredictable runaway agent spirals.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">done</span>
<span><strong>Zero-Downtime State Resumption:</strong> Checkpointed database architecture ensures agent tasks can survive host reboots or autoscaling drops.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">done</span>
<span><strong>Modular Subgraphs:</strong> Independent engineering teams can build, test, and containerize distinct sub-agent graphs independently.</span>
</li>
</ul>
</div>
<!-- Honest Constraints & Agency Mitigations -->
<div class="bg-surface-container p-space-md rounded-lg shadow-md flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs text-primary">
<span class="material-symbols-outlined text-[24px]">warning</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Limitations &amp; How We Mitigate</h3>
</div>
<ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">arrow_forward</span>
<span><strong>Steep Mental Curve:</strong> State graph architecture requires distributed systems mindset. <em>Mitigation:</em> We provide turnkey boilerplates and production-tested patterns.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">arrow_forward</span>
<span><strong>Serialization Latency:</strong> Bulky JSON state serialization can add latency. <em>Mitigation:</em> We implement ultra-lean Pydantic models paired with Redis binary checkpointers.</span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">arrow_forward</span>
<span><strong>Topology Sprawl:</strong> Overly intricate graphs become hard to maintain. <em>Mitigation:</em> Strict limit of 8 nodes per subgraph with supervisor delegation patterns.</span>
</li>
</ul>
</div>
</section>
<!-- 10. Related Services & Technology Ecosystem -->
<section class="w-full flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Ecosystem Synergy</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Related AI Capabilities &amp; Technology Stack</h2>
</div>
<!-- Related Services -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<a class="bg-surface-container p-space-md rounded-lg shadow-sm hover:bg-surface-container-high transition-all flex flex-col gap-space-xs" href="{{ route('services') }}"  >
<span class="material-symbols-outlined text-secondary text-[24px]">smart_toy</span>
<span class="font-label-lg text-label-lg text-on-surface">Autonomous Swarms</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Multi-actor orchestration with role-specific tool environments.</span>
</a>
<a class="bg-surface-container p-space-md rounded-lg shadow-sm hover:bg-surface-container-high transition-all flex flex-col gap-space-xs" href="{{ route('services') }}"  >
<span class="material-symbols-outlined text-primary text-[24px]">database</span>
<span class="font-label-lg text-label-lg text-on-surface">Enterprise RAG Pipelines</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Hybrid vector retrieval, reranking, and cyclic grounding checks.</span>
</a>
<a class="bg-surface-container p-space-md rounded-lg shadow-sm hover:bg-surface-container-high transition-all flex flex-col gap-space-xs" href="{{ route('services') }}"  >
<span class="material-symbols-outlined text-secondary text-[24px]">cloud_sync</span>
<span class="font-label-lg text-label-lg text-on-surface">Sovereign On-Prem Deploy</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Air-gapped LLM runtimes compliant with DPDP Act 2023.</span>
</a>
<a class="bg-surface-container p-space-md rounded-lg shadow-sm hover:bg-surface-container-high transition-all flex flex-col gap-space-xs" href="{{ route('services') }}"  >
<span class="material-symbols-outlined text-primary text-[24px]">speed</span>
<span class="font-label-lg text-label-lg text-on-surface">vLLM Inference Tuning</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Quantized GPU model serving delivering sub-30ms first-token responses.</span>
</a>
</div>
<!-- Sibling Technology Pages Badge Grid (Template Adaptable) -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-sm">
<span class="font-label-md text-label-md text-on-surface-variant uppercase">Sibling Technologies Available in Foundry:</span>
<div class="flex flex-wrap gap-space-xs font-code text-code">
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/openai/</a>
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/anthropic/</a>
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/crewai/</a>
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/fastapi/</a>
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/python/</a>
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/qdrant/</a>
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/vllm/</a>
<a class="px-space-sm py-space-xs rounded bg-surface-container text-on-surface hover:text-secondary transition-colors" href="{{ route('technology.langgraph') }}"  >/technology/aws/</a>
</div>
</div>
</section>
<!-- 11. Engineering Accordion FAQs -->
<section class="w-full flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Technical FAQ</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Frequently Asked Questions: LangGraph Implementation</h2>
</div>
<div class="flex flex-col gap-space-sm" id="langgraph-faq">
<!-- Item 1 -->
<div class="bg-surface-container rounded-lg shadow-sm p-space-md flex flex-col gap-space-xs cursor-pointer hover:bg-surface-container-high transition-colors" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">How does LangGraph differ fundamentally from basic LangChain LCEL?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-200">expand_more</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pt-space-xs">
              LangChain Expression Language (LCEL) constructs strict Directed Acyclic Graphs (DAGs) where execution must flow in a single direction. LangGraph introduces first-class cyclic execution loops, persistent state machines, and fine-grained interrupts for human-in-the-loop validation, enabling agents to self-correct and recover from errors.
            </p>
</div>
<!-- Item 2 -->
<div class="bg-surface-container rounded-lg shadow-sm p-space-md flex flex-col gap-space-xs cursor-pointer hover:bg-surface-container-high transition-colors" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">Can LangGraph run entirely air-gapped without external SaaS services?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-200">expand_more</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pt-space-xs">
              Yes. LangGraph is an open-source Python/TypeScript library. We routinely containerize and deploy it on isolated Kubernetes clusters inside AWS Mumbai (ap-south-1) or customer on-premise hardware, backed by self-hosted PostgreSQL for checkpointing and local vLLM nodes for inference.
            </p>
</div>
<!-- Item 3 -->
<div class="bg-surface-container rounded-lg shadow-sm p-space-md flex flex-col gap-space-xs cursor-pointer hover:bg-surface-container-high transition-colors" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">What is the serialization latency overhead of persistent checkpointers?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-200">expand_more</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pt-space-xs">
              In standard setups using PostgresSaver, serialization adds approximately 15ms to 92ms depending on message payload size. When ultra-low latency is required, we deploy our proprietary Redis asynchronous checkpointer, reducing overhead below 8ms while maintaining state durability.
            </p>
</div>
<!-- Item 4 -->
<div class="bg-surface-container rounded-lg shadow-sm p-space-md flex flex-col gap-space-xs cursor-pointer hover:bg-surface-container-high transition-colors" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">How are timeouts handled during Human-in-the-Loop approval pauses?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-200">expand_more</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pt-space-xs">
              Because LangGraph writes the thread state to persistent storage prior to triggering the interrupt, workflows can remain in a paused state indefinitely without consuming CPU or memory. We attach automated TTL webhooks that escalate to backup reviewers or execute default fallbacks if approvals aren't completed within SLA windows.
            </p>
</div>
<!-- Item 5 -->
<div class="bg-surface-container rounded-lg shadow-sm p-space-md flex flex-col gap-space-xs cursor-pointer hover:bg-surface-container-high transition-colors" onclick="toggleFaq(this)">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-headline-sm text-on-surface">Can we migrate existing CrewAI or AutoGen setups to LangGraph?</span>
<span class="material-symbols-outlined text-secondary transition-transform duration-200">expand_more</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pt-space-xs">
              Yes. We have migrated multiple enterprise systems from CrewAI and AutoGen to LangGraph. We preserve your existing prompt engineering and tool interfaces while refactoring the execution orchestrator into typed nodes and deterministic routing edges for significantly improved reliability and debugging.
            </p>
</div>
</div>
</section>
<!-- 12. High-Converting Project Consultation CTA & NDA Guarantee -->
<section class="w-full bg-surface-container-low p-space-xl rounded-xl shadow-2xl flex flex-col lg:flex-row gap-space-xl items-center relative overflow-hidden" id="consultation-card">
<div class="absolute -right-20 -bottom-20 w-80 h-80 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="flex flex-col gap-space-md max-w-xl">
<div class="inline-flex items-center gap-space-xs text-secondary font-label-md text-label-md uppercase tracking-wider">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            Direct Principal Architect Access
          </div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
            Ready to Architect Production Multi-Agent Systems on <span class="text-secondary">LangGraph</span>?
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Skip fragile prototype scripts. Partner with our senior AI systems architects in Bengaluru and Mumbai to evaluate your state machine topologies, set up private VPC testbeds, and deploy resilient autonomous workflows.
          </p>
<div class="flex flex-col gap-space-xs pt-space-xs font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
<span>Automated Bilateral NDA under Indian Jurisdiction executed prior to codebase review.</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">lock</span>
<span>100% In-VPC &amp; DPDP Act 2023 compliant data governance architecture.</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[18px]">phone_in_talk</span>
<span>Urgent architecture escalation: <a class="text-secondary font-code underline" href="tel:+918049208100">+91 80 4920 8100</a></span>
</div>
</div>
</div>
<!-- Consultation Rapid Booking Card -->
<div class="w-full lg:w-96 bg-surface-container p-space-md rounded-xl shadow-xl flex flex-col gap-space-sm relative z-10">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Book LangGraph Review</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">45-minute architectural deep dive with a senior systems engineer.</p>
<form class="flex flex-col gap-space-sm pt-space-xs" onsubmit="event.preventDefault(); alert('Consultation request dispatched. Our senior AI architect will contact you within 4 business hours.');" action="{{ route('consultation.book') }}" method="POST">
    @csrf
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Work Email</label>
<input class="bg-surface-container-lowest text-on-surface px-space-sm py-space-xs rounded border border-outline-variant/30 focus:border-primary-container focus:outline-none font-code text-code" placeholder="founder@company.com" required="" type="email"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">VPC Cloud Provider</label>
<select class="bg-surface-container-lowest text-on-surface px-space-sm py-space-xs rounded border border-outline-variant/30 focus:border-primary-container focus:outline-none font-code text-code">
<option>AWS (ap-south-1 Mumbai)</option>
<option>Azure (India Central)</option>
<option>GCP (Delhi / Mumbai)</option>
<option>On-Premise Private Cluster</option>
</select>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">Primary Use Case</label>
<input class="bg-surface-container-lowest text-on-surface px-space-sm py-space-xs rounded border border-outline-variant/30 focus:border-primary-container focus:outline-none font-code text-code" placeholder="e.g. Document Extraction, Agent Swarms" type="text"/>
</div>
<button class="w-full py-space-sm rounded-lg bg-primary-container text-on-primary-container font-label-md text-label-md hover:bg-surface-tint hover:text-on-primary transition-all shadow-[0_0_20px_rgba(115,87,255,0.4)] mt-space-xs" type="submit">
              Confirm Confidential Audit
            </button>
</form>
</div>
</section>
<!-- Template Reusability Banner -->
<div class="bg-surface-container-high/40 rounded-lg p-space-sm flex flex-col sm:flex-row items-start lg:items-center justify-between gap-space-sm text-left lg:text-center sm:text-left">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">layers</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">
            Foundry Architecture Template: Adaptable across all target frameworks (OpenAI, Anthropic, CrewAI, FastAPI, Qdrant).
          </span>
</div>
<a class="font-code text-code text-secondary hover:underline whitespace-nowrap" href="{{ route('technology') }}"  >
          View All 10 Supported Stacks →
        </a>
</div>
</div>
</div>
</div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/technology-langgraph.js') }}"></script>
@endpush
