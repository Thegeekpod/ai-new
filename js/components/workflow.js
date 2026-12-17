const WORKFLOW_DETAILS = [
  {
    step: 'Stage 01 · Discover',
    title: 'Audit & Operational Mapping',
    desc: 'We map your current tools, team bottlenecks, data sources, and customer touchpoints so every AI initiative solves a real operational problem.',
  },
  {
    step: 'Stage 02 · Strategize',
    title: 'Architecture & ROI Roadmap',
    desc: 'We identify high-impact AI opportunities, select the right models and integrations, and define a clear phased implementation plan.',
  },
  {
    step: 'Stage 03 · Build',
    title: 'Custom AI Engineering',
    desc: 'We develop custom AI agents, RAG knowledge systems, automation workflows, and APIs with reliability and data security built in.',
  },
  {
    step: 'Stage 04 · Deploy',
    title: 'Production Launch & Integration',
    desc: 'We test edge cases, connect systems into your live environment, and onboard your team with clear operational documentation.',
  },
  {
    step: 'Stage 05 · Optimize',
    title: 'Continuous Monitoring & Refinement',
    desc: 'We track system performance, refine prompts and workflows based on real usage, and expand automation as your business scales.',
  },
];

export function initWorkflow(workflowScene) {
  const container = document.querySelector('.workflow-container');
  const detailCard = document.querySelector('.workflow-detail-card');
  const buttons = document.querySelectorAll('[data-workflow-stage]');
  const stepEl = document.getElementById('wf-detail-step');
  const titleEl = document.getElementById('wf-detail-title');
  const descEl = document.getElementById('wf-detail-desc');

  if (!buttons.length) return () => {};

  let currentIdx = 0;

  const placeDetailCard = (idx, preserveScroll = false) => {
    if (!container || !detailCard) return;
    if (window.innerWidth < 1024) {
      const targetBtn = buttons[idx];
      if (targetBtn && targetBtn.nextElementSibling !== detailCard) {
        const prevTop = preserveScroll ? targetBtn.getBoundingClientRect().top : 0;
        targetBtn.after(detailCard);
        if (preserveScroll) {
          const nextTop = targetBtn.getBoundingClientRect().top;
          const delta = nextTop - prevTop;
          if (window.__lenis) {
            window.__lenis.scrollTo(window.scrollY + delta, { immediate: true });
          } else {
            window.scrollBy({ top: delta, behavior: 'instant' });
          }
        }
        window.dispatchEvent(new Event('resize'));
      }
    } else if (detailCard.parentElement !== container) {
      container.appendChild(detailCard);
      window.dispatchEvent(new Event('resize'));
    }
  };

  const setActiveStage = (idx, preserveScroll = false) => {
    const safeIdx = Math.max(0, Math.min(buttons.length - 1, idx));
    const alreadyActive = safeIdx === currentIdx && buttons[safeIdx]?.classList.contains('is-active');
    currentIdx = safeIdx;
    placeDetailCard(safeIdx, preserveScroll);
    if (alreadyActive) return;

    buttons.forEach((b, i) => {
      const active = i === safeIdx;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-selected', String(active));
    });

    const detail = WORKFLOW_DETAILS[safeIdx];
    if (detail) {
      if (stepEl) stepEl.textContent = detail.step;
      if (titleEl) titleEl.textContent = detail.title;
      if (descEl) descEl.textContent = detail.desc;
    }

    workflowScene?.setStage(safeIdx);
  };

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = Number(btn.dataset.workflowStage || 0);
      setActiveStage(idx, true);
    });
  });

  placeDetailCard(0);
  window.addEventListener('resize', () => placeDetailCard(currentIdx), { passive: true });

  // Scroll-driven stage activation on desktop (activates 01->05 on scroll down, 05->01 on scroll up)
  const gsap = window.gsap;
  const ScrollTrigger = window.ScrollTrigger;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (gsap && ScrollTrigger && !reducedMotion) {
    const mm = gsap.matchMedia();
    mm.add('(min-width: 1024px)', () => {
      ScrollTrigger.create({
        trigger: '.workflow-container',
        start: 'center 54%',
        end: '+=900',
        pin: true,
        scrub: true,
        onUpdate: (self) => {
          const nextIdx = Math.min(
            buttons.length - 1,
            Math.floor(self.progress * buttons.length)
          );
          setActiveStage(nextIdx);
        },
      });
    });
  }

  return setActiveStage;
}
