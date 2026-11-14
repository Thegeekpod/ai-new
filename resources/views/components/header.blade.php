@props(['active' => ''])

<header class="fixed top-0 left-0 w-full z-50">
    <!-- Top Announcement Bar -->
    <div class="bg-surface-container-lowest/90 backdrop-blur-md px-gutter-mobile sm:px-gutter lg:px-margin py-space-xs border-b border-surface-container/40">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-space-sm">
            <div class="flex items-center gap-space-sm overflow-hidden text-ellipsis whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-secondary font-label-md text-label-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                    ⚡ India AI Mission Ready
                </span>
                <span class="font-body-sm text-body-sm text-on-surface-variant truncate hidden sm:inline">
                    Empowering Indian Startups, SMBs & Enterprises with Custom AI & Automation.
                </span>
            </div>
            <a href="#consultation" data-open-modal="consultation" class="shrink-0 inline-flex items-center gap-1 font-label-md text-label-md text-secondary hover:text-primary transition-colors">
                <span>Schedule a 30-Min Discovery Session</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <div class="bg-surface/85 backdrop-blur-xl border-b border-surface-container/50 shadow-[0_1px_8px_rgba(0,0,0,0.3)]">
        <div class="max-w-7xl mx-auto h-20 px-gutter-mobile sm:px-gutter lg:px-margin flex items-center justify-between gap-space-md">
            
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <div class="w-10 h-10 rounded-xl bg-surface-container-high flex items-center justify-center text-secondary group-hover:scale-105 group-hover:text-primary transition-all shadow-[0_0_12px_rgba(69,223,240,0.2)]">
                    <span class="material-symbols-outlined text-[24px]">neurology</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-display text-headline-sm text-on-surface tracking-tight leading-none group-hover:text-white transition-colors">AI Consultant</span>
                    <span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Agency India</span>
                </div>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="hidden xl:flex items-center gap-6">
                <!-- Services with dropdown -->
                <div class="relative group py-2">
                    <a href="{{ route('services') }}" class="font-label-lg text-label-lg flex items-center gap-1 transition-colors {{ $active === 'services' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span>Services</span>
                        <span class="material-symbols-outlined text-[18px] group-hover:rotate-180 transition-transform">expand_more</span>
                    </a>
                    <div class="absolute top-full left-0 hidden group-hover:block w-72 bg-surface-container-low border border-surface-container-high rounded-xl shadow-2xl p-2 z-50 backdrop-blur-lg">
                        <a href="{{ route('services') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Services Overview</div>
                            <div class="text-xs text-on-surface-variant">Complete suite of enterprise AI services</div>
                        </a>
                        <a href="{{ route('services.strategy') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">AI Strategy Consulting</div>
                            <div class="text-xs text-on-surface-variant">Roadmapping, ROI audit & architecture</div>
                        </a>
                        <a href="{{ route('technology.langgraph') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Agentic Multi-Agent Systems</div>
                            <div class="text-xs text-on-surface-variant">Stateful workflows & LangGraph engines</div>
                        </a>
                    </div>
                </div>

                <!-- Solutions with dropdown -->
                <div class="relative group py-2">
                    <a href="{{ route('solutions') }}" class="font-label-lg text-label-lg flex items-center gap-1 transition-colors {{ $active === 'solutions' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span>Solutions</span>
                        <span class="material-symbols-outlined text-[18px] group-hover:rotate-180 transition-transform">expand_more</span>
                    </a>
                    <div class="absolute top-full left-0 hidden group-hover:block w-72 bg-surface-container-low border border-surface-container-high rounded-xl shadow-2xl p-2 z-50 backdrop-blur-lg">
                        <a href="{{ route('solutions') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Solutions Overview</div>
                            <div class="text-xs text-on-surface-variant">Turnkey production-ready AI solutions</div>
                        </a>
                        <a href="{{ route('solutions.customer-support') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">AI Customer Support</div>
                            <div class="text-xs text-on-surface-variant">Omnichannel multilingual support engine</div>
                        </a>
                        <a href="{{ route('solutions') }}#document-processing" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Intelligent Document AI (IDP)</div>
                            <div class="text-xs text-on-surface-variant">Automated invoice & KYC processing</div>
                        </a>
                        <a href="{{ route('solutions') }}#process-automation" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Business Process Automation</div>
                            <div class="text-xs text-on-surface-variant">Autonomous back-office agent pipelines</div>
                        </a>
                    </div>
                </div>

                <!-- Industries with dropdown -->
                <div class="relative group py-2">
                    <a href="{{ route('industries') }}" class="font-label-lg text-label-lg flex items-center gap-1 transition-colors {{ $active === 'industries' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span>Industries</span>
                        <span class="material-symbols-outlined text-[18px] group-hover:rotate-180 transition-transform">expand_more</span>
                    </a>
                    <div class="absolute top-full left-0 hidden group-hover:block w-72 bg-surface-container-low border border-surface-container-high rounded-xl shadow-2xl p-2 z-50 backdrop-blur-lg">
                        <a href="{{ route('industries') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Industries Overview</div>
                            <div class="text-xs text-on-surface-variant">Vertical-tailored sovereign AI solutions</div>
                        </a>
                        <a href="{{ route('industries.healthcare') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Healthcare & Life Sciences</div>
                            <div class="text-xs text-on-surface-variant">Clinical NLP, triage & EMR workflows</div>
                        </a>
                        <a href="{{ route('industries.ecommerce') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">E-Commerce & Retail</div>
                            <div class="text-xs text-on-surface-variant">Dynamic pricing, search & cataloging</div>
                        </a>
                        <a href="{{ route('case-studies.underwriting') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">BFSI & Fintech Underwriting</div>
                            <div class="text-xs text-on-surface-variant">Autonomous credit appraisal engines</div>
                        </a>
                    </div>
                </div>

                <!-- Work / Case Studies -->
                <div class="relative group py-2">
                    <a href="{{ route('case-studies') }}" class="font-label-lg text-label-lg flex items-center gap-1 transition-colors {{ $active === 'case-studies' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span>Work</span>
                        <span class="material-symbols-outlined text-[18px] group-hover:rotate-180 transition-transform">expand_more</span>
                    </a>
                    <div class="absolute top-full left-0 hidden group-hover:block w-72 bg-surface-container-low border border-surface-container-high rounded-xl shadow-2xl p-2 z-50 backdrop-blur-lg">
                        <a href="{{ route('case-studies') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">All Case Studies</div>
                            <div class="text-xs text-on-surface-variant">Enterprise deployment metrics & proof</div>
                        </a>
                        <a href="{{ route('case-studies.underwriting') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Autonomous Underwriting</div>
                            <div class="text-xs text-on-surface-variant">82% turnaround reduction for MSME loans</div>
                        </a>
                    </div>
                </div>

                <!-- Tech Stack -->
                <div class="relative group py-2">
                    <a href="{{ route('technology') }}" class="font-label-lg text-label-lg flex items-center gap-1 transition-colors {{ $active === 'technology' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span>Tech Stack</span>
                        <span class="material-symbols-outlined text-[18px] group-hover:rotate-180 transition-transform">expand_more</span>
                    </a>
                    <div class="absolute top-full left-0 hidden group-hover:block w-72 bg-surface-container-low border border-surface-container-high rounded-xl shadow-2xl p-2 z-50 backdrop-blur-lg">
                        <a href="{{ route('technology') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Technology Architecture</div>
                            <div class="text-xs text-on-surface-variant">vLLM, DeepSeek, Qdrant, Triton stack</div>
                        </a>
                        <a href="{{ route('technology.langgraph') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">LangGraph Multi-Agent Engine</div>
                            <div class="text-xs text-on-surface-variant">State machines & cyclic execution graphs</div>
                        </a>
                    </div>
                </div>

                <!-- Insights -->
                <div class="relative group py-2">
                    <a href="{{ route('insights') }}" class="font-label-lg text-label-lg flex items-center gap-1 transition-colors {{ $active === 'insights' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span>Insights</span>
                        <span class="material-symbols-outlined text-[18px] group-hover:rotate-180 transition-transform">expand_more</span>
                    </a>
                    <div class="absolute top-full left-0 hidden group-hover:block w-72 bg-surface-container-low border border-surface-container-high rounded-xl shadow-2xl p-2 z-50 backdrop-blur-lg">
                        <a href="{{ route('insights') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Insights & Research Hub</div>
                            <div class="text-xs text-on-surface-variant">Technical papers, whitepapers & analysis</div>
                        </a>
                        <a href="{{ route('insights.rag-systems-fail') }}" class="block px-3 py-2 rounded-lg text-sm text-on-surface hover:bg-surface-container-high hover:text-secondary transition-colors">
                            <div class="font-semibold">Why 80% RAG Systems Fail</div>
                            <div class="text-xs text-on-surface-variant">Production retrieval engineering guide</div>
                        </a>
                    </div>
                </div>

                <!-- About Us -->
                <a href="{{ route('about') }}" class="font-label-lg text-label-lg transition-colors {{ $active === 'about' ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                    About
                </a>
            </nav>

            <!-- Action Cluster -->
            <div class="flex items-center gap-space-md shrink-0">
                <a href="#consultation" data-open-modal="consultation" class="hidden md:inline-flex items-center justify-center px-space-lg py-2.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary shadow-[0_0_20px_rgba(115,87,255,0.35)] transition-all">
                    Book a Free AI Consultation
                </a>
                
                <a href="{{ route('contact') }}" title="Direct Contact" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" aria-label="Toggle Mobile Menu" class="xl:hidden p-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" type="button">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobile-drawer" class="fixed inset-0 z-50 hidden">
    <!-- Backdrop -->
    <div id="drawer-backdrop" class="fixed inset-0 bg-black/70 backdrop-blur-sm backdrop-fade-in"></div>

    <!-- Panel -->
    <div class="fixed top-0 right-0 h-full w-full max-w-sm bg-surface-container-lowest border-l border-surface-container-high p-6 overflow-y-auto drawer-slide-in flex flex-col justify-between">
        <div>
            <!-- Top bar -->
            <div class="flex items-center justify-between pb-6 border-b border-surface-container">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
                        <span class="material-symbols-outlined text-[20px]">neurology</span>
                    </div>
                    <span class="font-display text-lg font-bold text-on-surface">AI Consultant Agency</span>
                </div>
                <button id="close-drawer-btn" class="p-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- Links -->
            <nav class="mt-6 flex flex-col space-y-1">
                <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-lg text-base font-semibold {{ $active === 'home' ? 'text-primary bg-surface-container' : 'text-on-surface hover:bg-surface-container' }}">
                    Home
                </a>
                <div class="pt-2 pb-1 text-xs font-bold text-secondary tracking-wider uppercase px-3">Services & Expertise</div>
                <a href="{{ route('services') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'services' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Services Overview
                </a>
                <a href="{{ route('services.strategy') }}" class="px-3 py-2 rounded-lg text-sm text-on-surface-variant hover:text-on-surface">
                    AI Strategy Consulting
                </a>
                <a href="{{ route('technology.langgraph') }}" class="px-3 py-2 rounded-lg text-sm text-on-surface-variant hover:text-on-surface">
                    LangGraph Multi-Agent Architecture
                </a>

                <div class="pt-3 pb-1 text-xs font-bold text-secondary tracking-wider uppercase px-3">Turnkey Solutions</div>
                <a href="{{ route('solutions') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'solutions' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Solutions Overview
                </a>
                <a href="{{ route('solutions.customer-support') }}" class="px-3 py-2 rounded-lg text-sm text-on-surface-variant hover:text-on-surface">
                    AI Customer Support Engine
                </a>

                <div class="pt-3 pb-1 text-xs font-bold text-secondary tracking-wider uppercase px-3">Industries</div>
                <a href="{{ route('industries') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'industries' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Industries Overview
                </a>
                <a href="{{ route('industries.healthcare') }}" class="px-3 py-2 rounded-lg text-sm text-on-surface-variant hover:text-on-surface">
                    Healthcare & Life Sciences
                </a>
                <a href="{{ route('industries.ecommerce') }}" class="px-3 py-2 rounded-lg text-sm text-on-surface-variant hover:text-on-surface">
                    E-Commerce & Retail
                </a>

                <div class="pt-3 pb-1 text-xs font-bold text-secondary tracking-wider uppercase px-3">Case Studies & Tech</div>
                <a href="{{ route('case-studies') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'case-studies' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Case Studies Portfolio
                </a>
                <a href="{{ route('case-studies.underwriting') }}" class="px-3 py-2 rounded-lg text-sm text-on-surface-variant hover:text-on-surface">
                    Autonomous Financial Underwriting
                </a>
                <a href="{{ route('technology') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'technology' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Technology Stack
                </a>

                <div class="pt-3 pb-1 text-xs font-bold text-secondary tracking-wider uppercase px-3">Company & Insights</div>
                <a href="{{ route('insights') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'insights' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Insights & Articles
                </a>
                <a href="{{ route('insights.rag-systems-fail') }}" class="px-3 py-2 rounded-lg text-sm text-on-surface-variant hover:text-on-surface">
                    Why 80% RAG Systems Fail
                </a>
                <a href="{{ route('about') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'about' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    About Us
                </a>
                <a href="{{ route('contact') }}" class="px-3 py-2 rounded-lg text-sm {{ $active === 'contact' ? 'text-primary' : 'text-on-surface-variant hover:text-on-surface' }}">
                    Contact Us
                </a>
            </nav>
        </div>

        <div class="pt-6 mt-6 border-t border-surface-container">
            <a href="#consultation" data-open-modal="consultation" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-primary-container text-on-primary-container font-semibold shadow-lg hover:bg-primary hover:text-on-primary transition-all">
                <span>Book a Consultation</span>
                <span class="material-symbols-outlined text-[18px]">calendar_today</span>
            </a>
            <div class="mt-4 text-center">
                <a href="tel:+918049208100" class="text-xs text-on-surface-variant hover:text-secondary inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">call</span>
                    <span>+91 80 4920 8100</span>
                </a>
            </div>
        </div>
    </div>
</div>

