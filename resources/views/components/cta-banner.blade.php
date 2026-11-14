@props([
    'badge' => 'Immediate Onboarding',
    'title' => 'Ready to Build Your AI Advantage?',
    'description' => "Schedule an intensive 30-minute discovery call with our Chief AI Architect. We'll audit your system architecture, evaluate immediate ROI opportunities, and deliver an actionable technical execution plan.",
    'buttonText' => 'Book Discovery Session'
])

<section class="w-full bg-surface-container-lowest py-20 border-t border-surface-container/40">
    <div class="max-w-7xl mx-auto px-gutter-mobile sm:px-gutter lg:px-margin">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left: Pitch & Hub Contacts -->
            <div class="lg:col-span-6 space-y-6">
                <span class="font-label-md text-label-md text-secondary tracking-widest uppercase">{{ $badge }}</span>
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-on-surface tracking-tight leading-tight">
                    {{ $title }}
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    {{ $description }}
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#consultation" data-open-modal="consultation" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg bg-primary-container text-on-primary-container font-label-lg text-label-lg shadow-xl shadow-primary-container/25 hover:bg-primary hover:text-on-primary transition-all">
                        <span>{{ $buttonText }}</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:text-secondary hover:bg-surface-bright transition-all">
                        <span class="material-symbols-outlined text-[18px] text-secondary">mail</span>
                        <span>Contact Engineering</span>
                    </a>
                </div>
            </div>

            <!-- Right: Operational Guarantees -->
            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-6 rounded-xl bg-surface-container border border-surface-container-high/60 card-hover-fx">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary mb-3">
                        <span class="material-symbols-outlined">timer</span>
                    </div>
                    <h3 class="font-display text-lg font-bold text-on-surface">3-Week MVP Sprint</h3>
                    <p class="font-body-sm text-xs text-on-surface-variant mt-2 leading-relaxed">
                        From architecture blueprint to deployed, secure model endpoint in your cloud within 21 calendar days.
                    </p>
                </div>

                <div class="p-6 rounded-xl bg-surface-container border border-surface-container-high/60 card-hover-fx">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary mb-3">
                        <span class="material-symbols-outlined">shield</span>
                    </div>
                    <h3 class="font-display text-lg font-bold text-on-surface">100% Data Sovereignty</h3>
                    <p class="font-body-sm text-xs text-on-surface-variant mt-2 leading-relaxed">
                        Air-gapped VPC or on-premise execution. Zero training on proprietary customer datasets.
                    </p>
                </div>

                <div class="p-6 rounded-xl bg-surface-container border border-surface-container-high/60 card-hover-fx">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary-fixed mb-3">
                        <span class="material-symbols-outlined">trending_up</span>
                    </div>
                    <h3 class="font-display text-lg font-bold text-on-surface">Measurable ROI Guarantee</h3>
                    <p class="font-body-sm text-xs text-on-surface-variant mt-2 leading-relaxed">
                        Deterministic KPIs: 40-70% labor efficiency, sub-second latency, and verified accuracy thresholds.
                    </p>
                </div>

                <div class="p-6 rounded-xl bg-surface-container border border-surface-container-high/60 card-hover-fx">
                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface mb-3">
                        <span class="material-symbols-outlined">engineering</span>
                    </div>
                    <h3 class="font-display text-lg font-bold text-on-surface">Principal Engineers Only</h3>
                    <p class="font-body-sm text-xs text-on-surface-variant mt-2 leading-relaxed">
                        No junior handoffs. Every solution is architected and built by veteran systems engineers.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

