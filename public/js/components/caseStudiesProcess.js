const DEMO_PROJECTS = [
  {
    badge: 'DEMO PROJECT 01 · Illustrative Concept',
    title: 'Real Estate AI Lead Assistant',
    challenge:
      'High volume of inbound property enquiries across web forms and WhatsApp leading to delayed agent follow-ups.',
    solution:
      'An AI assistant that qualifies buyer budget, preferred location, and timeline, schedules site visits, and syncs structured leads into the CRM.',
    tags: ['OpenAI', 'WhatsApp Business API', 'n8n', 'PostgreSQL'],
    mockLabel: 'DEMO WORKFLOW · LEAD QUALIFICATION',
    steps: [
      { title: 'Enquiry Captured', desc: 'WhatsApp / Web lead received' },
      { title: 'AI Lead Qualification', desc: 'Budget, location & timeline parsed' },
      { title: 'CRM & Site Visit Synced', desc: 'Calendar slot & CRM record updated' },
    ],
  },
  {
    badge: 'DEMO PROJECT 02 · Illustrative Concept',
    title: 'E-commerce Customer Support Automation',
    challenge:
      'Support teams overwhelmed by repetitive order status, return policy, and product compatibility questions.',
    solution:
      'A RAG-powered support assistant connected to order management APIs that answers policy questions and escalates complex tickets with full context.',
    tags: ['Anthropic Claude', 'LangChain', 'pgvector', 'Next.js'],
    mockLabel: 'DEMO WORKFLOW · SUPPORT RAG',
    steps: [
      { title: 'Customer Query', desc: 'Order status or policy question asked' },
      { title: 'RAG + Order API Lookup', desc: 'Store docs & live order status checked' },
      { title: 'Verified Resolution', desc: 'Instant reply or clean agent handoff' },
    ],
  },
  {
    badge: 'DEMO PROJECT 03 · Illustrative Concept',
    title: 'Automated Invoice Processing System',
    challenge:
      'Finance teams manually reading PDF vendor invoices, checking line items, and entering figures into accounting tools.',
    solution:
      'A multimodal document pipeline that extracts vendor fields, validates totals against purchase orders, and queues exceptions for human approval.',
    tags: ['Google Gemini', 'Python FastAPI', 'Supabase', 'Webhooks'],
    mockLabel: 'DEMO WORKFLOW · DOCUMENT AI',
    steps: [
      { title: 'Invoice Ingested', desc: 'PDF / Email vendor invoice received' },
      { title: 'Multimodal Extraction', desc: 'Line items, GST/tax & PO validated' },
      { title: 'ERP & Approval Sync', desc: 'Accounting entry & exception alert sent' },
    ],
  },
];

const PROCESS_STAGES = [
  {
    eyebrow: 'Stage 01 · Discover',
    duration: 'Phase 1 · Blueprinting',
    title: 'Workflow Audit & Opportunity Mapping',
    desc: 'We analyze your daily operations, customer touchpoints, and existing software stack to pinpoint where AI delivers immediate, practical value.',
    deliverables: [
      'Current workflow & bottleneck audit',
      'Data readiness & integration assessment',
      'Prioritized AI implementation roadmap',
    ],
  },
  {
    eyebrow: 'Stage 02 · Design',
    duration: 'Phase 2 · Architecture',
    title: 'System & Prompt Architecture',
    desc: 'We design the model selection, RAG knowledge structure, API integrations, guardrails, and user experience tailored to your business.',
    deliverables: [
      'AI agent & data pipeline architecture',
      'Security, privacy & fallback guardrails',
      'Interactive UI / conversation flow specs',
    ],
  },
  {
    eyebrow: 'Stage 03 · Develop',
    duration: 'Phase 3 · Engineering',
    title: 'Custom Build & Integration',
    desc: 'We engineer your AI agents, automation workflows, and custom interfaces, connecting cleanly with your CRM, ERP, WhatsApp, or internal tools.',
    deliverables: [
      'Custom AI workflows & agent logic',
      'API, webhook & database integrations',
      'Automated evaluation & edge-case testing',
    ],
  },
  {
    eyebrow: 'Stage 04 · Deploy',
    duration: 'Phase 4 · Launch',
    title: 'Production Rollout & Training',
    desc: 'We deploy into your live environment with controlled rollout, monitoring dashboards, and hands-on training for your operations team.',
    deliverables: [
      'Cloud deployment & live monitoring setup',
      'Team onboarding & operational playbooks',
      'Full technical handover documentation',
    ],
  },
  {
    eyebrow: 'Stage 05 · Optimize',
    duration: 'Phase 5 · Growth',
    title: 'Continuous Tuning & Scaling',
    desc: 'We monitor real-world usage, refine prompts and retrieval accuracy, and expand automation to new departments as your business grows.',
    deliverables: [
      'Accuracy & latency performance reviews',
      'Prompt, model & knowledge base updates',
      'Ongoing feature expansion & support',
    ],
  },
];

export function initCaseStudiesAndProcess() {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Case Studies Tabbed Showcase
  const tabBtns = document.querySelectorAll('[data-case-tab]');
  const badgeEl = document.getElementById('cs-badge');
  const titleEl = document.getElementById('cs-title');
  const challengeEl = document.getElementById('cs-challenge');
  const solutionEl = document.getElementById('cs-solution');
  const tagsEl = document.getElementById('cs-tags');
  const ctaEl = document.getElementById('cs-cta');
  const mockLabelEl = document.getElementById('cs-mock-label');

  tabBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = Number(btn.dataset.caseTab || 0);
      const data = DEMO_PROJECTS[idx];
      if (!data) return;

      tabBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', String(active));
      });

      if (badgeEl) badgeEl.textContent = data.badge;
      if (titleEl) titleEl.textContent = data.title;
      if (challengeEl) challengeEl.textContent = data.challenge;
      if (solutionEl) solutionEl.textContent = data.solution;
      if (mockLabelEl) mockLabelEl.textContent = data.mockLabel;
      if (ctaEl) ctaEl.dataset.projectContext = data.title;
      if (tagsEl) {
        tagsEl.innerHTML = data.tags.map((t) => `<span class="case-tech-tag">${t}</span>`).join('');
      }

      data.steps.forEach((s, i) => {
        const t = document.getElementById(`cs-step-${i}-title`);
        const d = document.getElementById(`cs-step-${i}-desc`);
        if (t) t.textContent = s.title;
        if (d) d.textContent = s.desc;
      });

      if (window.gsap && !reducedMotion) {
        window.gsap.fromTo(
          '#case-showcase > *',
          { y: 12, opacity: 0.5 },
          { y: 0, opacity: 1, duration: 0.36, stagger: 0.05, ease: 'power2.out' }
        );
      }
    });
  });

  // 2. Implementation Process Interactive Vertical Stepper
  const processSplit = document.querySelector('.process-split');
  const processDetailPanel = document.getElementById('process-detail-panel');
  const railBtns = document.querySelectorAll('[data-process-step]');
  const fillEl = document.getElementById('process-progress-fill');
  const pEyebrow = document.getElementById('proc-eyebrow');
  const pDuration = document.getElementById('proc-duration');
  const pTitle = document.getElementById('proc-title');
  const pDesc = document.getElementById('proc-desc');
  const pDeliv = document.getElementById('proc-deliverables');

  let currentProcessIdx = 0;

  const placeProcessDetail = (idx, preserveScroll = false) => {
    if (!processSplit || !processDetailPanel) return;
    if (window.innerWidth < 1024) {
      const targetBtn = railBtns[idx];
      if (targetBtn && targetBtn.nextElementSibling !== processDetailPanel) {
        const prevTop = preserveScroll ? targetBtn.getBoundingClientRect().top : 0;
        targetBtn.after(processDetailPanel);
        if (preserveScroll) {
          const nextTop = targetBtn.getBoundingClientRect().top;
          const delta = nextTop - prevTop;
          if (window.__lenis) {
            window.__lenis.scrollTo(window.scrollY + delta, { immediate: true });
          } else {
            window.scrollBy({ top: delta, behavior: 'instant' });
          }
        }
      }
    } else if (processDetailPanel.parentElement !== processSplit) {
      processSplit.appendChild(processDetailPanel);
    }
  };

  const setProcessStage = (idx, preserveScroll = false) => {
    const safeIdx = Math.max(0, Math.min(railBtns.length - 1, idx));
    const alreadyActive = safeIdx === currentProcessIdx && railBtns[safeIdx]?.classList.contains('is-active');
    currentProcessIdx = safeIdx;
    placeProcessDetail(safeIdx, preserveScroll);
    if (alreadyActive) return;

    const stage = PROCESS_STAGES[safeIdx];
    if (!stage) return;

    railBtns.forEach((b, i) => {
      const active = i === safeIdx;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-selected', String(active));
    });

    if (fillEl) {
      fillEl.style.height = `${((safeIdx + 1) / PROCESS_STAGES.length) * 100}%`;
    }
    if (pEyebrow) pEyebrow.textContent = stage.eyebrow;
    if (pDuration) pDuration.textContent = stage.duration;
    if (pTitle) pTitle.textContent = stage.title;
    if (pDesc) pDesc.textContent = stage.desc;
    if (pDeliv) {
      pDeliv.innerHTML = stage.deliverables
        .map(
          (item) =>
            `<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg><span>${item}</span></li>`
        )
        .join('');
    }

    if (window.gsap && !reducedMotion) {
      window.gsap.fromTo(
        '#process-detail-panel > *',
        { y: 10, opacity: 0.6 },
        { y: 0, opacity: 1, duration: 0.3, stagger: 0.04, ease: 'power2.out' }
      );
    }
  };

  railBtns.forEach((btn, idx) => {
    btn.addEventListener('click', () => setProcessStage(idx, true));
  });

  placeProcessDetail(0);
  window.addEventListener('resize', () => placeProcessDetail(currentProcessIdx), { passive: true });

  // Smooth scroll-driven stage activation matched to .process-sticky-frame exact screenshot position
  const pinTrack = document.getElementById('process-pin-track');
  const stickyFrame = document.getElementById('process-sticky-frame');
  if (!reducedMotion && railBtns.length && pinTrack && stickyFrame) {
    const updateProcessFromScroll = () => {
      if (window.innerWidth < 1024) return;
      const rect = pinTrack.getBoundingClientRect();
      const stickyOffset = parseFloat(getComputedStyle(stickyFrame).top) || -84;
      const scrollable = Math.max(1, pinTrack.offsetHeight - stickyFrame.offsetHeight);
      const raw = (stickyOffset - rect.top) / scrollable;
      const progress = Math.max(0, Math.min(0.999, raw));
      const nextIdx = Math.floor(progress * railBtns.length);
      setProcessStage(nextIdx);
    };

    window.addEventListener('scroll', updateProcessFromScroll, { passive: true });
    updateProcessFromScroll();
  }
}
