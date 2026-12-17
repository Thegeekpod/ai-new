export function initHeader(lenis) {
  const header = document.getElementById('site-header');
  const mobileToggle = document.getElementById('mobile-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const navLinks = document.querySelectorAll('.nav-link[data-nav]');
  const dropdownItems = document.querySelectorAll('[data-dropdown]');

  // Sticky scroll state
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 24);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Desktop mega-menu hover with grace delay so cursor never loses dropdown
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

    // Close mega-menu when clicking any item inside it
    item.querySelectorAll('.nav-dropdown a').forEach((link) => {
      link.addEventListener('click', () => {
        clearTimeout(closeTimer);
        item.classList.remove('is-open');
        trigger?.setAttribute('aria-expanded', 'false');
      });
    });
  });

  // Mobile menu toggle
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

  if (mobileToggle) {
    mobileToggle.addEventListener('click', () => {
      const isOpen = mobileToggle.classList.contains('is-open');
      setMobileOpen(!isOpen);
    });
  }

  // Mobile accordion submenus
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

  // Smooth anchor scrolling
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      setMobileOpen(false);
      if (lenis) {
        lenis.scrollTo(target, { offset: -72 });
      } else {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Active section highlighting
  const sectionIds = ['hero', 'services', 'solutions', 'industries', 'case-studies', 'process'];
  const sectionEls = sectionIds.map((id) => document.getElementById(id)).filter(Boolean);

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const id = entry.target.id;
          navLinks.forEach((link) => {
            link.classList.toggle('is-active', link.dataset.nav === id);
          });
        }
      });
    },
    { rootMargin: '-35% 0px -50% 0px' }
  );

  sectionEls.forEach((el) => observer.observe(el));
}
