import { initSmoothScrollAndGSAP } from './animations/gsapConfig.js';
import { initHeroAnimations } from './animations/heroAnimations.js';
import { initSectionAnimations } from './animations/sectionAnimations.js';
import { initWorkflowScene } from './three/WorkflowScene.js';

function anchorScrollDelta(el, prevTop) {
  const delta = el.getBoundingClientRect().top - prevTop;
  if (window.__lenis) {
    window.__lenis.scrollTo(window.scrollY + delta, { immediate: true });
  } else {
    window.scrollBy({ top: delta, behavior: 'instant' });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const isMobile = window.innerWidth < 768;

  if (window.lucide) {
    window.lucide.createIcons();
  }

  const { lenis, gsap, ScrollTrigger, reducedMotion } = initSmoothScrollAndGSAP();

  // 1. Header, Mega-Menu & Mobile Drawer
  const header = document.getElementById('site-header');
  const mobileToggle = document.getElementById('mobile-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const navLinks = document.querySelectorAll('.nav-link[data-nav]');
  const dropdownItems = document.querySelectorAll('[data-dropdown]');

  const onHeaderScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 24);
  window.addEventListener('scroll', onHeaderScroll, { passive: true });
  onHeaderScroll();

  dropdownItems.forEach((item) => {
    const trigger = item.querySelector('.nav-link');
    let closeTimer = 0;
    const open = () => {
      clearTimeout(closeTimer);
      dropdownItems.forEach((other) => {
        if (other !== item) {
          other.classList.remove('is-open');
          other.querySelector('.nav-link')?.setAttribute('aria-expanded', 'false');
        }
      });
      item.classList.add('is-open');
      trigger?.setAttribute('aria-expanded', 'true');
    };
    const scheduleClose = () => {
      clearTimeout(closeTimer);
      closeTimer = setTimeout(() => {
        item.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
      }, 170);
    };
    item.addEventListener('mouseenter', open);
    item.addEventListener('mouseleave', scheduleClose);
    trigger?.addEventListener('focus', open);
    item.addEventListener('focusout', (e) => {
      if (!item.contains(e.relatedTarget)) scheduleClose();
    });
    item.querySelectorAll('.nav-dropdown a').forEach((link) => {
      link.addEventListener('click', () => {
        clearTimeout(closeTimer);
        item.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
      });
    });
  });

  const setMobileOpen = (open) => {
    if (!mobileToggle || !mobileMenu) return;
    mobileToggle.classList.toggle('is-open', open);
    mobileToggle.setAttribute('aria-expanded', String(open));
    mobileMenu.classList.toggle('is-open', open);
    mobileMenu.setAttribute('aria-hidden', String(!open));
    document.body.style.overflow = open ? 'hidden' : '';
    if (lenis) {
      if (open) lenis.stop();
      else lenis.start();
    }
  };

  mobileToggle?.addEventListener('click', () => {
    setMobileOpen(!mobileToggle.classList.contains('is-open'));
  });

  document.querySelectorAll('.mobile-acc-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const sub = btn.nextElementSibling;
      if (!sub) return;
      const isOpen = btn.classList.contains('is-open');
      btn.classList.toggle('is-open', !isOpen);
      btn.setAttribute('aria-expanded', String(!isOpen));
      sub.hidden = isOpen;
    });
  });

  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      setMobileOpen(false);
      if (lenis) lenis.scrollTo(target, { offset: -72 });
      else target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  const sectionObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          navLinks.forEach((link) => link.classList.toggle('is-active', link.dataset.nav === entry.target.id));
        }
      });
    },
    { rootMargin: '-35% 0px -50% 0px' }
  );
  ['hero', 'services', 'solutions', 'industries', 'case-studies', 'process'].forEach((id) => {
    const el = document.getElementById(id);
    if (el) sectionObserver.observe(el);
  });

  // 2. Mobile Ecosystem "View More" Toggle
  const ecoGrid = document.querySelector('[data-ecosystem-grid]');
  const techMoreBtn = document.getElementById('tech-more-btn');
  if (ecoGrid && techMoreBtn) {
    techMoreBtn.addEventListener('click', () => {
      const expanded = ecoGrid.classList.toggle('is-expanded');
      techMoreBtn.setAttribute('aria-expanded', String(expanded));
      techMoreBtn.textContent = expanded ? 'Show Less' : 'View More Technologies (7)';
    });
  }

  // 3. Pricing Toggle (India / International)
  const pricingBtns = document.querySelectorAll('.pricing-toggle-btn');
  const pricingAmounts = document.querySelectorAll('.pricing-amount');
  pricingBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const region = btn.dataset.region;
      pricingBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
      pricingAmounts.forEach((el) => {
        const nextVal = region === 'international' ? el.dataset.priceIntl : el.dataset.priceIndia;
        if (!nextVal) return;
        el.style.opacity = '0';
        setTimeout(() => {
          el.textContent = nextVal;
          el.style.opacity = '1';
        }, 140);
      });
    });
  });

  // 4. FAQ Accordion + Quick-Topic Chips
  const faqItems = document.querySelectorAll('#faq-accordion .faq-item');
  const openFaqItem = (targetItem) => {
    const trigger = targetItem.querySelector('.faq-trigger');
    const panel = targetItem.querySelector('.faq-panel');
    if (!trigger || !panel) return;
    faqItems.forEach((other) => {
      if (other !== targetItem && other.classList.contains('is-open')) {
        other.classList.remove('is-open');
        other.querySelector('.faq-trigger')?.setAttribute('aria-expanded', 'false');
        const op = other.querySelector('.faq-panel');
        if (op) op.style.height = '0px';
      }
    });
    targetItem.classList.add('is-open');
    trigger.setAttribute('aria-expanded', 'true');
    panel.style.height = `${panel.scrollHeight}px`;
  };

  faqItems.forEach((item) => {
    const trigger = item.querySelector('.faq-trigger');
    const panel = item.querySelector('.faq-panel');
    if (!trigger || !panel) return;
    if (item.classList.contains('is-open')) panel.style.height = `${panel.scrollHeight}px`;
    trigger.addEventListener('click', () => {
      if (item.classList.contains('is-open')) {
        item.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        panel.style.height = '0px';
      } else {
        openFaqItem(item);
      }
    });
  });

  document.querySelectorAll('[data-faq-jump]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const target = faqItems[Number(chip.dataset.faqJump || 0)];
      if (!target) return;
      openFaqItem(target);
      target.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  });

  // 5. Consultation Modal & Form Validation
  const modal = document.getElementById('consultation-modal');
  const closeBtn = document.getElementById('modal-close-btn');
  const form = document.getElementById('consultation-form');
  const serviceSelect = document.getElementById('lead-service');
  const messageInput = document.getElementById('lead-message');
  const statusBox = document.getElementById('form-status');
  const submitBtn = document.getElementById('consultation-submit');

  const openModal = ({ plan = '', projectContext = '' } = {}) => {
    if (!modal) return;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (plan && serviceSelect) {
      const match = Array.from(serviceSelect.options).find((opt) => opt.value === plan);
      if (match) serviceSelect.value = plan;
    }
    if (projectContext && messageInput && !messageInput.value) {
      messageInput.value = `Interested in a solution similar to the ${projectContext}.`;
    }
    setTimeout(() => document.getElementById('lead-name')?.focus(), 120);
  };

  const closeModal = () => {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };

  document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const target = trigger.dataset.openModal;
      if (target?.startsWith('legal-')) {
        openModal({ projectContext: `Legal inquiry (${target.replace('legal-', '')})` });
      } else {
        openModal({ plan: trigger.dataset.plan || '', projectContext: trigger.dataset.projectContext || '' });
      }
    });
  });
  closeBtn?.addEventListener('click', closeModal);
  modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal?.classList.contains('is-open')) closeModal();
  });

  form?.addEventListener('submit', (e) => {
    e.preventDefault();
    statusBox.className = 'form-status';
    statusBox.textContent = '';
    form.querySelectorAll('[data-error-for]').forEach((el) => (el.textContent = ''));

    const name = form.elements.name.value.trim();
    const email = form.elements.email.value.trim();
    const service = form.elements.service.value.trim();
    const message = form.elements.message.value.trim();
    let hasError = false;

    if (name.length < 2) { form.querySelector('[data-error-for="name"]').textContent = 'Please enter your full name.'; hasError = true; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { form.querySelector('[data-error-for="email"]').textContent = 'Please enter a valid work email.'; hasError = true; }
    if (!service) { form.querySelector('[data-error-for="service"]').textContent = 'Please select a service.'; hasError = true; }
    if (message.length < 10) { form.querySelector('[data-error-for="message"]').textContent = 'Please share a brief description (at least 10 characters).'; hasError = true; }

    if (hasError) {
      statusBox.className = 'form-status is-error';
      statusBox.textContent = 'Please fix the highlighted fields before submitting.';
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending Enquiry...';
    setTimeout(() => {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Submit Enquiry';
      statusBox.className = 'form-status is-success';
      statusBox.textContent = 'Thank you! Your consultation request has been received. Our AI consulting team will respond within 1 business day.';
      form.reset();
    }, 650);
  });

  // 6. GSAP Animations
  initHeroAnimations(gsap, reducedMotion);
  initSectionAnimations(gsap, ScrollTrigger, reducedMotion);

  // 7. Interactive Workflow (HTML Panes + Canvas)
  const wfCanvas = document.getElementById('workflow-canvas');
  const workflowScene = initWorkflowScene(wfCanvas, { reducedMotion });
  const wfContainer = document.querySelector('.workflow-container');
  const wfDetailCard = document.querySelector('.workflow-detail-card');
  const wfButtons = document.querySelectorAll('[data-workflow-stage]');
  const wfPanes = document.querySelectorAll('[data-wf-pane]');
  let wfIdx = 0;

  const placeWfDetail = (idx, preserveScroll = false) => {
    if (!wfContainer || !wfDetailCard) return;
    if (window.innerWidth < 1024) {
      const btn = wfButtons[idx];
      if (btn && btn.nextElementSibling !== wfDetailCard) {
        const prevTop = preserveScroll ? btn.getBoundingClientRect().top : 0;
        btn.after(wfDetailCard);
        if (preserveScroll) anchorScrollDelta(btn, prevTop);
        window.dispatchEvent(new Event('resize'));
      }
    } else if (wfDetailCard.parentElement !== wfContainer) {
      wfContainer.appendChild(wfDetailCard);
      window.dispatchEvent(new Event('resize'));
    }
  };

  const setWfStage = (idx, preserveScroll = false) => {
    const safeIdx = Math.max(0, Math.min(wfButtons.length - 1, idx));
    const same = safeIdx === wfIdx && wfButtons[safeIdx]?.classList.contains('is-active');
    wfIdx = safeIdx;
    placeWfDetail(safeIdx, preserveScroll);
    if (same) return;

    wfButtons.forEach((b, i) => {
      b.classList.toggle('is-active', i === safeIdx);
      b.setAttribute('aria-selected', String(i === safeIdx));
    });
    wfPanes.forEach((p, i) => p.classList.toggle('is-active', i === safeIdx));
    workflowScene?.setStage(safeIdx);
  };

  wfButtons.forEach((btn) => btn.addEventListener('click', () => setWfStage(Number(btn.dataset.workflowStage || 0), true)));
  placeWfDetail(0);
  window.addEventListener('resize', () => placeWfDetail(wfIdx), { passive: true });

  if (gsap && ScrollTrigger && !reducedMotion && wfButtons.length) {
    gsap.matchMedia().add('(min-width: 1024px)', () => {
      ScrollTrigger.create({
        trigger: '.workflow-container',
        start: 'center 54%',
        end: '+=900',
        pin: true,
        scrub: true,
        onUpdate: (self) => setWfStage(Math.min(wfButtons.length - 1, Math.floor(self.progress * wfButtons.length))),
      });
    });
    ScrollTrigger.refresh();
  }

  // 8. Industries Spotlight (HTML Panes)
  const indLayout = document.querySelector('.industries-layout');
  const indSpotlight = document.getElementById('industry-spotlight');
  const indCards = document.querySelectorAll('.industry-card');
  const indPanes = document.querySelectorAll('[data-industry-pane]');
  const indProgressFill = document.getElementById('ind-spot-progress-fill');
  let indIdx = 0;
  let indTween = null;

  const placeIndSpotlight = (idx, preserveScroll = false) => {
    if (!indLayout || !indSpotlight) return;
    if (window.innerWidth < 1024) {
      const card = indCards[idx];
      if (card && card.nextElementSibling !== indSpotlight) {
        const prevTop = preserveScroll ? card.getBoundingClientRect().top : 0;
        card.after(indSpotlight);
        if (preserveScroll) anchorScrollDelta(card, prevTop);
      }
    } else if (indSpotlight.parentElement !== indLayout) {
      indLayout.prepend(indSpotlight);
    }
  };

  const startIndCycle = () => {
    if (reducedMotion || !gsap || !indProgressFill || window.innerWidth < 1024) return;
    indTween?.kill();
    indTween = gsap.fromTo(
      indProgressFill,
      { width: '0%' },
      { width: '100%', duration: 4.2, ease: 'none', onComplete: () => selectIndustry((indIdx + 1) % indCards.length, true) }
    );
  };

  const selectIndustry = (idx, restart = true, preserveScroll = false) => {
    indIdx = idx;
    placeIndSpotlight(idx, preserveScroll);
    indCards.forEach((c, i) => c.classList.toggle('is-active', i === idx));
    indPanes.forEach((p, i) => p.classList.toggle('is-active', i === idx));
    if (gsap && !reducedMotion) {
      const activePane = indPanes[idx];
      if (activePane) {
        gsap.fromTo(activePane.querySelectorAll('h3, p'), { y: 10, opacity: 0 }, { y: 0, opacity: 1, duration: 0.35, stagger: 0.05 });
        gsap.fromTo(activePane.querySelectorAll('li'), { x: -12, opacity: 0 }, { x: 0, opacity: 1, duration: 0.32, stagger: 0.06, delay: 0.06 });
      }
    }
    if (restart) startIndCycle();
  };

  indCards.forEach((card, idx) => card.addEventListener('click', () => selectIndustry(idx, true, true)));
  placeIndSpotlight(0);
  window.addEventListener('resize', () => placeIndSpotlight(indIdx), { passive: true });
  indLayout?.addEventListener('mouseenter', () => indTween?.pause());
  indLayout?.addEventListener('mouseleave', () => indTween?.resume());

  document.querySelectorAll('[data-industry-jump]').forEach((link) => {
    link.addEventListener('click', () => {
      const targetIdx = Array.from(indCards).findIndex((c) => c.dataset.industry === link.dataset.industryJump);
      if (targetIdx >= 0) selectIndustry(targetIdx, true);
    });
  });

  if (!reducedMotion && indLayout) {
    new IntersectionObserver(([e]) => (e.isIntersecting ? startIndCycle() : indTween?.pause()), { threshold: 0.2 }).observe(indLayout);
  }

  // 9. Case Studies Tabs (HTML Panes)
  const caseBtns = document.querySelectorAll('[data-case-tab]');
  const casePanes = document.querySelectorAll('[data-case-pane]');
  caseBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = Number(btn.dataset.caseTab || 0);
      caseBtns.forEach((b, i) => {
        b.classList.toggle('is-active', i === idx);
        b.setAttribute('aria-selected', String(i === idx));
      });
      casePanes.forEach((p, i) => p.classList.toggle('is-active', i === idx));
      if (gsap && !reducedMotion && casePanes[idx]) {
        gsap.fromTo(casePanes[idx].children, { y: 12, opacity: 0.5 }, { y: 0, opacity: 1, duration: 0.35, stagger: 0.05 });
      }
    });
  });

  // 10. Implementation Process Stepper (HTML Panes + Sticky Scroll)
  const processSplit = document.querySelector('.process-split');
  const processDetailPanel = document.getElementById('process-detail-panel');
  const railBtns = document.querySelectorAll('[data-process-step]');
  const procPanes = document.querySelectorAll('[data-proc-pane]');
  const procFill = document.getElementById('process-progress-fill');
  let procIdx = 0;

  const placeProcDetail = (idx, preserveScroll = false) => {
    if (!processSplit || !processDetailPanel) return;
    if (window.innerWidth < 1024) {
      const btn = railBtns[idx];
      if (btn && btn.nextElementSibling !== processDetailPanel) {
        const prevTop = preserveScroll ? btn.getBoundingClientRect().top : 0;
        btn.after(processDetailPanel);
        if (preserveScroll) anchorScrollDelta(btn, prevTop);
      }
    } else if (processDetailPanel.parentElement !== processSplit) {
      processSplit.appendChild(processDetailPanel);
    }
  };

  const setProcStage = (idx, preserveScroll = false) => {
    const safeIdx = Math.max(0, Math.min(railBtns.length - 1, idx));
    const same = safeIdx === procIdx && railBtns[safeIdx]?.classList.contains('is-active');
    procIdx = safeIdx;
    placeProcDetail(safeIdx, preserveScroll);
    if (same) return;

    railBtns.forEach((b, i) => {
      b.classList.toggle('is-active', i === safeIdx);
      b.setAttribute('aria-selected', String(i === safeIdx));
    });
    procPanes.forEach((p, i) => p.classList.toggle('is-active', i === safeIdx));
    if (procFill) procFill.style.height = `${((safeIdx + 1) / railBtns.length) * 100}%`;
    if (gsap && !reducedMotion && procPanes[safeIdx]) {
      gsap.fromTo(procPanes[safeIdx].children, { y: 10, opacity: 0.6 }, { y: 0, opacity: 1, duration: 0.3, stagger: 0.04 });
    }
  };

  railBtns.forEach((btn, idx) => btn.addEventListener('click', () => setProcStage(idx, true)));
  placeProcDetail(0);
  window.addEventListener('resize', () => placeProcDetail(procIdx), { passive: true });

  const pinTrack = document.getElementById('process-pin-track');
  const stickyFrame = document.getElementById('process-sticky-frame');
  if (!reducedMotion && railBtns.length && pinTrack && stickyFrame) {
    const updateProcScroll = () => {
      if (window.innerWidth < 1024) return;
      const rect = pinTrack.getBoundingClientRect();
      const stickyOffset = parseFloat(getComputedStyle(stickyFrame).top) || -84;
      const scrollable = Math.max(1, pinTrack.offsetHeight - stickyFrame.offsetHeight);
      const progress = Math.max(0, Math.min(0.999, (stickyOffset - rect.top) / scrollable));
      setProcStage(Math.floor(progress * railBtns.length));
    };
    window.addEventListener('scroll', updateProcScroll, { passive: true });
    updateProcScroll();
  }

  // 11. Lazy-loaded Three.js 3D Scenes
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
