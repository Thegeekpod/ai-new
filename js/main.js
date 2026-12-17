import { initSmoothScrollAndGSAP } from './animations/gsapConfig.js';
import { initHeroAnimations } from './animations/heroAnimations.js';
import { initSectionAnimations } from './animations/sectionAnimations.js';
import { initHeader } from './components/header.js';
import { initPricing } from './components/pricing.js';
import { initFAQ } from './components/faq.js';
import { initModal } from './components/modal.js';
import { initIndustries } from './components/industries.js';
import { initWorkflow } from './components/workflow.js';
import { initCaseStudiesAndProcess } from './components/caseStudiesProcess.js';
import { initWorkflowScene } from './three/WorkflowScene.js';

document.addEventListener('DOMContentLoaded', () => {
  const isMobile = window.innerWidth < 768;

  // Render Lucide Icons
  if (window.lucide) {
    window.lucide.createIcons();
  }

  // Smooth Scroll + GSAP
  const { lenis, gsap, ScrollTrigger, reducedMotion } = initSmoothScrollAndGSAP();

  // UI Components
  initHeader(lenis);
  initPricing();
  initFAQ();
  initModal();
  initCaseStudiesAndProcess();

  // Mobile "View More" toggle for Technology Ecosystem
  const ecoGrid = document.querySelector('[data-ecosystem-grid]');
  const techMoreBtn = document.getElementById('tech-more-btn');
  if (ecoGrid && techMoreBtn) {
    techMoreBtn.addEventListener('click', () => {
      const expanded = ecoGrid.classList.toggle('is-expanded');
      techMoreBtn.setAttribute('aria-expanded', String(expanded));
      techMoreBtn.textContent = expanded ? 'Show Less' : 'View More Technologies (7)';
    });
  }

  // GSAP Timelines
  initHeroAnimations(gsap, reducedMotion);
  initSectionAnimations(gsap, ScrollTrigger, reducedMotion);

  // Lightweight 2D Canvas scenes
  const wfCanvas = document.getElementById('workflow-canvas');
  const workflowScene = initWorkflowScene(wfCanvas, { reducedMotion });
  initWorkflow(workflowScene);
  if (ScrollTrigger) {
    ScrollTrigger.refresh();
  }

  // Live node inspection on Hero AI Automation Board (no board tilt on hover)
  const autoBoard = document.getElementById('hero-auto-board');
  const tickerText = document.getElementById('auto-ticker-text');
  if (autoBoard) {
    autoBoard.querySelectorAll('[data-auto-info]').forEach((node) => {
      node.addEventListener('mouseenter', () => {
        if (tickerText) tickerText.textContent = node.dataset.autoInfo;
      });
    });
  }

  const lazyObserve = (elementId, loader) => {
    const el = document.getElementById(elementId);
    if (!el) return;
    const obs = new IntersectionObserver(
      (entries) => {
        if (entries.some((e) => e.isIntersecting)) {
          obs.disconnect();
          loader(el);
        }
      },
      { rootMargin: '250px 0px' }
    );
    obs.observe(el);
  };

  initIndustries();

  lazyObserve('stack-cubes-canvas', (canvas) => {
    import('./three/TechnologyObjects.js').then(({ initTechnologyObjects }) => {
      initTechnologyObjects(canvas, { isMobile, reducedMotion });
    });
  });

  lazyObserve('cta-portal-canvas', (canvas) => {
    import('./three/CTAScene.js').then(({ initCTAScene }) => {
      initCTAScene(canvas, { isMobile, reducedMotion });
    });
  });
});
