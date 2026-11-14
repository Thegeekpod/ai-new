<!-- Consultation Booking Modal -->
<div id="consultation-modal" class="fixed inset-0 z-50 hidden">
    <!-- Backdrop -->
    <div id="modal-backdrop" class="fixed inset-0 bg-black/80 backdrop-blur-md backdrop-fade-in"></div>

    <!-- Modal Dialog -->
    <div class="fixed inset-0 z-10 flex items-center justify-center p-4 sm:p-6 overflow-y-auto">
        <div class="relative w-full max-w-xl bg-surface-container-low border border-surface-container-high rounded-2xl shadow-2xl p-6 sm:p-8 overflow-hidden drawer-slide-in">
            
            <!-- Close Button -->
            <button class="close-modal-btn absolute top-5 right-5 p-2 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" type="button" aria-label="Close dialog">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>

            <!-- Modal Header -->
            <div class="flex items-center gap-2 mb-2">
                <span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
                <span class="font-label-md text-label-md text-secondary tracking-widest uppercase">Direct Architect Access</span>
            </div>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-on-surface tracking-tight">
                Schedule a 30-Min AI Discovery Session
            </h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                Connect with our Principal AI Architects to evaluate technical feasibility, estimate compute costs, and structure an MVP roadmap.
            </p>

            <!-- Success State (hidden by default) -->
            <div id="consultation-success" class="hidden mt-6 p-6 rounded-xl bg-surface-container border border-secondary/30 text-center">
                <div class="w-12 h-12 mx-auto rounded-full bg-secondary/10 text-secondary flex items-center justify-center mb-3">
                    <span class="material-symbols-outlined text-[28px]">check_circle</span>
                </div>
                <h3 class="font-display text-lg font-bold text-on-surface">Discovery Session Requested!</h3>
                <p class="success-msg font-body-sm text-body-sm text-on-surface-variant mt-2">
                    Thank you! Our engineering team will review your project parameters and reach out within 4 business hours.
                </p>
                <button type="button" class="close-modal-btn mt-5 inline-flex items-center justify-center px-6 py-2.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary transition-colors">
                    Done
                </button>
            </div>

            <!-- Booking Form -->
            <form id="consultation-form" action="{{ route('consultation.book') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="modal_name">Your Name *</label>
                        <input id="modal_name" name="name" type="text" required placeholder="e.g. Vikram Sharma" class="w-full px-3.5 py-2.5 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="modal_email">Work Email *</label>
                        <input id="modal_email" name="email" type="email" required placeholder="vikram@enterprise.com" class="w-full px-3.5 py-2.5 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="modal_phone">Phone / WhatsApp</label>
                        <input id="modal_phone" name="phone" type="tel" placeholder="+91 98765 43210" class="w-full px-3.5 py-2.5 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="modal_company">Company / Startup</label>
                        <input id="modal_company" name="company" type="text" placeholder="e.g. FinTech Labs India" class="w-full px-3.5 py-2.5 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"/>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="modal_project_type">Primary Area of Interest</label>
                    <select id="modal_project_type" name="project_type" class="w-full px-3.5 py-2.5 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                        <option value="Enterprise RAG & Knowledge Systems">Enterprise RAG &amp; Knowledge Systems</option>
                        <option value="Autonomous Agentic Workflows (LangGraph)">Autonomous Agentic Workflows (LangGraph)</option>
                        <option value="Custom Model Fine-Tuning (DeepSeek/Llama)">Custom Model Fine-Tuning (DeepSeek/Llama)</option>
                        <option value="AI Customer Support & Voice AI">AI Customer Support &amp; Voice AI</option>
                        <option value="Document Processing & OCR (IDP)">Document Processing &amp; OCR (IDP)</option>
                        <option value="End-to-End Enterprise AI Strategy">End-to-End Enterprise AI Strategy</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1" for="modal_notes">Project Overview & Objectives</label>
                    <textarea id="modal_notes" name="notes" rows="3" placeholder="Briefly describe what bottlenecks or models you are targeting..." class="w-full px-3.5 py-2.5 rounded-lg bg-surface-container-lowest border border-surface-container-high text-on-surface placeholder:text-on-surface-variant/40 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <span class="text-xs text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px] text-secondary">verified_user</span>
                        <span>100% NDA &amp; DPDP Compliant</span>
                    </span>
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg hover:bg-primary hover:text-on-primary shadow-xl shadow-primary-container/25 transition-all">
                        <span>Confirm Session</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

