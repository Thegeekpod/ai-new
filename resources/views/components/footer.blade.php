<footer class="w-full bg-surface-container-lowest text-on-surface-variant pt-space-xl pb-space-lg border-t border-surface-container/50">
    <div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-space-xl pb-space-xl">
            
            <!-- Brand & Mission Column -->
            <div class="lg:col-span-1 flex flex-col gap-space-md">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[20px]">neurology</span>
                    </div>
                    <span class="font-display text-headline-sm text-on-surface tracking-tight group-hover:text-white transition-colors">AI Consultant</span>
                </a>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    India's premier enterprise AI engineering agency. Architecting sovereign, production-grade LLM workflows, LangGraph agent swarms, and RAG pipelines for ambitious enterprises.
                </p>
                <div class="flex items-center gap-3 pt-space-xs">
                    <a href="https://github.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-secondary hover:bg-surface-container-high transition-colors" title="Source Code & Repositories">
                        <span class="material-symbols-outlined text-[18px]">code</span>
                    </a>
                    <a href="{{ route('insights') }}" class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-secondary hover:bg-surface-container-high transition-colors" title="Research & Dispatches">
                        <span class="material-symbols-outlined text-[18px]">podcasts</span>
                    </a>
                    <a href="{{ route('contact') }}" class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-secondary hover:bg-surface-container-high transition-colors" title="Share & Inquire">
                        <span class="material-symbols-outlined text-[18px]">share</span>
                    </a>
                </div>
            </div>

            <!-- Column 1: AI Services -->
            <div class="flex flex-col gap-space-sm">
                <span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Core AI Services</span>
                <div class="flex flex-col gap-2 pt-1 font-body-sm text-body-sm">
                    <a href="{{ route('services') }}" class="hover:text-on-surface transition-colors">Generative AI &amp; Custom LLMs</a>
                    <a href="{{ route('technology.langgraph') }}" class="hover:text-on-surface transition-colors">Agentic Automation Workflows</a>
                    <a href="{{ route('services.strategy') }}" class="hover:text-on-surface transition-colors">Enterprise AI Strategy &amp; Audit</a>
                    <a href="{{ route('insights.rag-systems-fail') }}" class="hover:text-on-surface transition-colors">Production Enterprise RAG</a>
                    <a href="{{ route('services') }}#computer-vision" class="hover:text-on-surface transition-colors">Computer Vision Systems</a>
                    <a href="{{ route('technology') }}" class="hover:text-on-surface transition-colors">AI Cloud &amp; Sovereign GPU Infra</a>
                </div>
            </div>

            <!-- Column 2: Industry Verticals -->
            <div class="flex flex-col gap-space-sm">
                <span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Industry Verticals</span>
                <div class="flex flex-col gap-2 pt-1 font-body-sm text-body-sm">
                    <a href="{{ route('case-studies.underwriting') }}" class="hover:text-on-surface transition-colors">Fintech &amp; NBFC Underwriting</a>
                    <a href="{{ route('industries.healthcare') }}" class="hover:text-on-surface transition-colors">Healthcare &amp; Life Sciences</a>
                    <a href="{{ route('industries.ecommerce') }}" class="hover:text-on-surface transition-colors">Quick Commerce &amp; Retail</a>
                    <a href="{{ route('industries') }}#logistics" class="hover:text-on-surface transition-colors">Logistics &amp; Supply Chain</a>
                    <a href="{{ route('solutions') }}" class="hover:text-on-surface transition-colors">SaaS Founders AI Studio</a>
                    <a href="{{ route('services.strategy') }}" class="hover:text-on-surface transition-colors">Enterprise Legacy Modernization</a>
                </div>
            </div>

            <!-- Column 3: Resources & Playbooks -->
            <div class="flex flex-col gap-space-sm">
                <span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Resources &amp; Proof</span>
                <div class="flex flex-col gap-2 pt-1 font-body-sm text-body-sm">
                    <a href="{{ route('insights') }}" class="hover:text-on-surface transition-colors">AI Playbook for Enterprise Leaders</a>
                    <a href="{{ route('home') }}#roi-calculator" class="hover:text-on-surface transition-colors">ROI Calculator &amp; Estimates</a>
                    <a href="{{ route('case-studies') }}" class="hover:text-on-surface transition-colors">Case Studies &amp; Benchmarks</a>
                    <a href="{{ route('technology') }}" class="hover:text-on-surface transition-colors">Open-Source Model Benchmarks</a>
                    <a href="{{ route('home') }}#faq" class="hover:text-on-surface transition-colors">Enterprise AI Client FAQs</a>
                    <a href="{{ route('about') }}#team" class="hover:text-on-surface transition-colors">Leadership &amp; Advisory Board</a>
                </div>
            </div>

            <!-- Column 4: Contact & Operations -->
            <div class="flex flex-col gap-space-sm">
                <span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Direct Engagement</span>
                <div class="flex flex-col gap-3 pt-1 font-body-sm text-body-sm">
                    <div>
                        <div class="text-xs text-on-surface-variant/70">Principal Advisory Hotline</div>
                        <a href="tel:+918049208100" class="text-on-surface font-semibold hover:text-secondary transition-colors">+91 80 4920 8100</a>
                    </div>
                    <div>
                        <div class="text-xs text-on-surface-variant/70">Enterprise Enquiries</div>
                        <a href="mailto:hello@ai-consultant.agency" class="text-on-surface font-semibold hover:text-secondary transition-colors">hello@ai-consultant.agency</a>
                    </div>
                    <div>
                        <div class="text-xs text-on-surface-variant/70">Bengaluru Headquarters</div>
                        <p class="text-xs text-on-surface-variant mt-0.5">Indiranagar 100ft Road, Bengaluru, Karnataka 560038</p>
                    </div>
                    <div class="pt-2">
                        <a href="#consultation" data-open-modal="consultation" class="inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary hover:text-secondary transition-colors">
                            <span>Book Architecture Session</span>
                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom Divider & Legal -->
        <div class="pt-space-md border-t border-surface-container flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-on-surface-variant">
            <div>
                &copy; {{ date('Y') }} Bharat AI Foundry (AI Consultant Agency India). All rights reserved. Sovereign AI Infrastructure.
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('privacy') }}" class="hover:text-on-surface transition-colors">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="hover:text-on-surface transition-colors">Terms of Engagement</a>
                <a href="{{ route('security') }}" class="hover:text-on-surface transition-colors">Data Security Policy</a>
            </div>
        </div>
    </div>
</footer>

