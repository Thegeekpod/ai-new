@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/contact.css') }}">
@endpush

@section('content')
<main class="w-full pt-32 bg-surface min-h-[calc(100vh-80px)]">
    <section class="w-full py-12">
        <div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
        
        <!-- Header Breadcrumb & Tag -->
        <div class="flex items-center gap-2 mb-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
                <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                Direct Line to Engineering Leadership
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start mt-6">
            
            <!-- Left Column: Contact Information & Hubs -->
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <h1 class="font-display text-4xl sm:text-5xl font-bold text-on-surface tracking-tight leading-tight">
                        Let’s Discuss Your <span class="bg-gradient-to-r from-primary via-primary-fixed to-secondary bg-clip-text text-transparent">AI Architecture</span>
                    </h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant mt-4 leading-relaxed">
                        Whether you are evaluating on-premise LLMs, replacing fragile chains with LangGraph multi-agent systems, or engineering production RAG pipelines, our principal architects are ready to partner with you.
                    </p>
                </div>

                <!-- Fast Contact Cards -->
                <div class="space-y-4">
                    <div class="p-5 rounded-xl bg-surface-container border border-surface-container-high flex items-start gap-4 card-hover-fx">
                        <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary shrink-0">
                            <span class="material-symbols-outlined text-[22px]">phone_in_talk</span>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-secondary uppercase tracking-wider">Direct Hotline</div>
                            <a href="tel:+918049208100" class="font-display text-lg font-bold text-on-surface hover:text-secondary transition-colors">+91 80 4920 8100</a>
                            <div class="text-xs text-on-surface-variant mt-0.5">Mon–Fri: 9:00 AM – 7:00 PM IST</div>
                        </div>
                    </div>

                    <div class="p-5 rounded-xl bg-surface-container border border-surface-container-high flex items-start gap-4 card-hover-fx">
                        <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary shrink-0">
                            <span class="material-symbols-outlined text-[22px]">mail</span>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-primary uppercase tracking-wider">Enterprise Inquiries</div>
                            <a href="mailto:hello@ai-consultant.agency" class="font-display text-lg font-bold text-on-surface hover:text-primary transition-colors">hello@ai-consultant.agency</a>
                            <div class="text-xs text-on-surface-variant mt-0.5">Guaranteed response within 4 business hours</div>
                        </div>
                    </div>
                </div>

                <!-- Hub Locations -->
                <div class="p-6 rounded-xl bg-surface-container-low border border-surface-container-high/60 space-y-4">
                    <span class="font-label-md text-label-md text-secondary tracking-widest uppercase block">Our Engineering Hubs</span>
                    
                    <div class="border-b border-surface-container pb-3">
                        <div class="text-sm font-bold text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary text-[16px]">location_on</span>
                            <span>Bengaluru (R&amp;D Headquarters)</span>
                        </div>
                        <p class="text-xs text-on-surface-variant mt-1 pl-6">
                            100ft Road, Indiranagar, Bengaluru, Karnataka 560038
                        </p>
                    </div>

                    <div class="border-b border-surface-container pb-3">
                        <div class="text-sm font-bold text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary text-[16px]">location_on</span>
                            <span>Mumbai (Fintech &amp; BFSI Practice)</span>
                        </div>
                        <p class="text-xs text-on-surface-variant mt-1 pl-6">
                            Bandra Kurla Complex (BKC), Mumbai, Maharashtra 400051
                        </p>
                    </div>

                    <div>
                        <div class="text-sm font-bold text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary text-[16px]">location_on</span>
                            <span>Delhi-NCR (Enterprise Modernization)</span>
                        </div>
                        <p class="text-xs text-on-surface-variant mt-1 pl-6">
                            DLF Cyber City, Phase II, Gurugram, Haryana 122002
                        </p>
                    </div>
                </div>

            </div>

            <!-- Right Column: Interactive Consultation & Contact Form -->
            <div class="lg:col-span-7">
                <div class="rounded-2xl bg-surface-container-low border border-surface-container-high p-8 shadow-2xl relative overflow-hidden">
                    
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-secondary/15 border border-secondary text-secondary flex items-center gap-3">
                            <span class="material-symbols-outlined">check_circle</span>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <h2 class="font-display text-2xl font-bold text-on-surface">Send Us a Direct Message</h2>
                    <p class="text-sm text-on-surface-variant mt-1">
                        Fill in your system parameters or technical inquiries. A lead architect will review and reply with an initial technical audit.
                    </p>

                    <form action="{{ route('contact.submit') }}" method="POST" class="mt-6 space-y-5">
                        @csrf
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="contact_name">Full Name *</label>
                                <input id="contact_name" name="name" type="text" required placeholder="e.g. Ananya Rao" class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="contact_email">Corporate Email *</label>
                                <input id="contact_email" name="email" type="email" required placeholder="ananya@company.com" class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="contact_phone">Phone / WhatsApp</label>
                                <input id="contact_phone" name="phone" type="tel" placeholder="+91 98765 43210" class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="contact_company">Organization Name</label>
                                <input id="contact_company" name="company" type="text" placeholder="e.g. Bharat Logistics Ltd." class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="contact_topic">Primary Area of Discussion</label>
                            <select id="contact_topic" name="topic" class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                                <option>Custom LLM Fine-Tuning &amp; Private Cloud Inference</option>
                                <option>Autonomous Multi-Agent LangGraph Workflows</option>
                                <option>Enterprise RAG &amp; Hybrid Vector Architectures</option>
                                <option>AI Customer Support &amp; Voice Agents</option>
                                <option>Intelligent Document Processing (IDP)</option>
                                <option>AI Readiness &amp; ROI Architecture Audit</option>
                                <option>Partnership &amp; Co-Development</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="contact_message">Project Requirements / System Context *</label>
                            <textarea id="contact_message" name="message" rows="4" required placeholder="Tell us about your current stack, data volume, SLA goals, or deployment constraints (e.g., On-Premise, AWS Bedrock, GCP Vertex)..." class="w-full px-4 py-3 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"></textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                            <span class="text-xs text-on-surface-variant flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px] text-secondary">verified_user</span>
                                <span>Strict DPDP Act 2023 compliance &amp; mutual NDA guaranteed</span>
                            </span>
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-xl shadow-primary-container/25 hover:bg-primary hover:text-on-primary transition-all">
                                <span>Submit Inquiry</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>

    </div>
    </section>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/pages/contact.js') }}"></script>
@endpush

