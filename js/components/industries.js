const INDUSTRY_DATA = [
  {
    key: 'healthcare',
    num: '01 · Healthcare',
    stack: 'Voice AI · RAG · HIPAA-Ready APIs',
    title: 'Healthcare AI Operations',
    desc: 'Streamline patient enquiries, automate appointment scheduling, and reduce administrative load across clinics and care teams.',
    points: [
      '24/7 patient triage and enquiry handling',
      'Automated appointment booking and reminders',
      'Digital intake forms and EHR/CRM synchronization',
    ],
    ctaLabel: 'Discuss Healthcare AI',
  },
  {
    key: 'real-estate',
    num: '02 · Real Estate',
    stack: 'AI Agents · WhatsApp · n8n',
    title: 'Real Estate Lead Intelligence',
    desc: 'Qualify property buyers around the clock, answer listing questions instantly, and automate site visit scheduling.',
    points: [
      'Instant WhatsApp & web lead qualification',
      'Automated property matching by budget & location',
      'Site visit booking and CRM follow-up sequences',
    ],
    ctaLabel: 'Discuss Real Estate AI',
  },
  {
    key: 'ecommerce',
    num: '03 · E-commerce',
    stack: 'RAG Knowledge · Storefront API · Chat',
    title: 'E-commerce Support & Discovery',
    desc: 'Deliver instant order tracking, policy answers, and guided product discovery to convert more shoppers without extra support overhead.',
    points: [
      'Automated order status and return handling',
      'AI shopping assistant trained on your catalog',
      'Seamless escalation to human support with context',
    ],
    ctaLabel: 'Discuss E-commerce AI',
  },
  {
    key: 'education',
    num: '04 · Education',
    stack: 'Multimodal AI · Knowledge Base · Web',
    title: 'Education & Admissions AI',
    desc: 'Support prospective students, automate admissions FAQs, and provide tailored learning assistance at scale.',
    points: [
      '24/7 admissions and course eligibility guidance',
      'Automated counselor call scheduling',
      'Curriculum-grounded AI study assistants',
    ],
    ctaLabel: 'Discuss Education AI',
  },
  {
    key: 'manufacturing',
    num: '05 · Manufacturing',
    stack: 'Python · Document AI · ERP Sync',
    title: 'Manufacturing Process Intelligence',
    desc: 'Automate vendor document processing, production reporting, and operational visibility across plants and supply chains.',
    points: [
      'Automated invoice & purchase order extraction',
      'Daily shift and operational summary reporting',
      'ERP integration and exception alerts',
    ],
    ctaLabel: 'Discuss Manufacturing AI',
  },
  {
    key: 'professional-services',
    num: '06 · Professional Services',
    stack: 'Anthropic Claude · pgvector · Webhooks',
    title: 'Professional Services Automation',
    desc: 'Accelerate document review, client onboarding, and appointment workflows for consulting, legal, and financial firms.',
    points: [
      'AI-assisted contract & document summarization',
      'Automated client onboarding and task routing',
      'Smart scheduling and client communication',
    ],
    ctaLabel: 'Discuss Services AI',
  },
];

export function initIndustries() {
  const layout = document.querySelector('.industries-layout');
  const spotlight = document.getElementById('industry-spotlight');
  const cards = document.querySelectorAll('.industry-card');
  const eyebrowEl = document.getElementById('globe-panel-eyebrow');
  const stackEl = document.getElementById('globe-panel-stack');
  const titleEl = document.getElementById('ind-spot-title');
  const descEl = document.getElementById('ind-spot-desc');
  const listEl = document.getElementById('ind-spot-list');
  const ctaEl = document.getElementById('ind-spot-cta');
  const progressFill = document.getElementById('ind-spot-progress-fill');

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let currentIndex = 0;
  let progressTween = null;

  const placeSpotlight = (idx, preserveScroll = false) => {
    if (!layout || !spotlight) return;
    if (window.innerWidth < 1024) {
      const targetCard = cards[idx];
      if (targetCard && targetCard.nextElementSibling !== spotlight) {
        const prevTop = preserveScroll ? targetCard.getBoundingClientRect().top : 0;
        targetCard.after(spotlight);
        if (preserveScroll) {
          const nextTop = targetCard.getBoundingClientRect().top;
          const delta = nextTop - prevTop;
          if (window.__lenis) {
            window.__lenis.scrollTo(window.scrollY + delta, { immediate: true });
          } else {
            window.scrollBy({ top: delta, behavior: 'instant' });
          }
        }
      }
    } else if (spotlight.parentElement !== layout) {
      layout.prepend(spotlight);
    }
  };

  const startAutoCycle = () => {
    if (reducedMotion || !window.gsap || !progressFill || window.innerWidth < 1024) return;
    progressTween?.kill();
    progressTween = window.gsap.fromTo(
      progressFill,
      { width: '0%' },
      {
        width: '100%',
        duration: 4.2,
        ease: 'none',
        onComplete: () => {
          selectIndustry((currentIndex + 1) % INDUSTRY_DATA.length, true);
        },
      }
    );
  };

  const selectIndustry = (idx, restartCycle = true, preserveScroll = false) => {
    const info = INDUSTRY_DATA[idx];
    if (!info) return;
    currentIndex = idx;
    placeSpotlight(idx, preserveScroll);

    cards.forEach((c, i) => c.classList.toggle('is-active', i === idx));
    if (eyebrowEl) {
      eyebrowEl.innerHTML = `<span class="eyebrow-dot pulse-dot"></span>${info.num}`;
    }
    if (stackEl) stackEl.textContent = info.stack;
    if (titleEl) titleEl.textContent = info.title;
    if (descEl) descEl.textContent = info.desc;

    if (listEl) {
      listEl.innerHTML = info.points
        .map(
          (pt) =>
            `<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg><span>${pt}</span></li>`
        )
        .join('');
    }

    if (ctaEl) {
      ctaEl.dataset.projectContext = info.title;
      ctaEl.innerHTML = `${info.ctaLabel} <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>`;
    }

    if (window.gsap && !reducedMotion) {
      window.gsap.fromTo(
        [titleEl, descEl],
        { y: 12, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.42, stagger: 0.06, ease: 'power2.out' }
      );
      window.gsap.fromTo(
        '#ind-spot-list li',
        { x: -14, opacity: 0 },
        { x: 0, opacity: 1, duration: 0.38, stagger: 0.08, delay: 0.08, ease: 'power2.out' }
      );
    }

    if (restartCycle) startAutoCycle();
  };

  cards.forEach((card, idx) => {
    card.addEventListener('click', () => selectIndustry(idx, true, true));
  });

  placeSpotlight(0);
  window.addEventListener('resize', () => placeSpotlight(currentIndex), { passive: true });

  // Pause auto-cycle while hovering the Industries layout
  layout?.addEventListener('mouseenter', () => progressTween?.pause());
  layout?.addEventListener('mouseleave', () => progressTween?.resume());

  document.querySelectorAll('[data-industry-jump]').forEach((link) => {
    link.addEventListener('click', () => {
      const key = link.dataset.industryJump;
      const idx = INDUSTRY_DATA.findIndex((item) => item.key === key);
      if (idx >= 0) selectIndustry(idx, true);
    });
  });

  // Start auto-cycle once visible
  if (!reducedMotion && layout) {
    const obs = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          startAutoCycle();
        } else {
          progressTween?.pause();
        }
      },
      { threshold: 0.2 }
    );
    obs.observe(layout);
  }
}
