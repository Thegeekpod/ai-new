export function initSectionAnimations(gsap, ScrollTrigger, reducedMotion) {
  if (!gsap || !ScrollTrigger || reducedMotion) return () => {};

  const ctx = gsap.context(() => {
    // SECTION 02: Technology Ecosystem staggered 3D badge entrance
    gsap.from('[data-eco-badge]', {
      y: 28,
      scale: 0.95,
      opacity: 0,
      duration: 0.65,
      stagger: 0.06,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: '[data-ecosystem-grid]',
        start: 'top 82%',
        once: true,
      },
    });

    // SECTION 03: Business Challenges — Chaos to Clarity ScrollTrigger
    const clarityNodes = gsap.utils.toArray('[data-clarity-node]');
    if (clarityNodes.length) {
      const chaosOffsets = [
        { x: -45, y: -35, rotation: -8 },
        { x: 48, y: -28, rotation: 7 },
        { x: -38, y: 40, rotation: 6 },
        { x: 42, y: 36, rotation: -7 },
      ];

      clarityNodes.forEach((node, idx) => {
        const offset = chaosOffsets[idx % chaosOffsets.length];
        gsap.fromTo(
          node,
          { x: offset.x, y: offset.y, rotation: offset.rotation, opacity: 0.45 },
          {
            x: 0,
            y: 0,
            rotation: 0,
            opacity: 1,
            ease: 'power2.out',
            scrollTrigger: {
              trigger: '#clarity-stage',
              start: 'top 78%',
              end: 'center 52%',
              scrub: 1,
            },
          }
        );
      });

      gsap.from('[data-clarity-core]', {
        scale: 0.6,
        opacity: 0,
        scrollTrigger: {
          trigger: '#clarity-stage',
          start: 'top 75%',
          end: 'center 55%',
          scrub: 1,
        },
      });
    }

    // SECTION 04: AI Solutions — Asymmetric Bento Entrance
    gsap.from('[data-solution-card]', {
      y: 24,
      opacity: 0,
      duration: 0.55,
      stagger: 0.05,
      ease: 'power2.out',
      clearProps: 'transform',
      scrollTrigger: {
        trigger: '.solutions-bento',
        start: 'top 85%',
        once: true,
      },
    });

    // SECTION 05: Core Services — SVG Path Draw
    const srvPath = document.querySelector('#services-flow-path');
    if (srvPath) {
      const length = srvPath.getTotalLength();
      gsap.set(srvPath, { strokeDasharray: length, strokeDashoffset: length });
      gsap.to(srvPath, {
        strokeDashoffset: 0,
        ease: 'none',
        scrollTrigger: {
          trigger: '#services',
          start: 'top 65%',
          end: 'bottom 70%',
          scrub: 1,
        },
      });
    }

    // SECTION 08: Smooth reveal for Case Showcase
    gsap.from('#case-showcase', {
      y: 28,
      opacity: 0,
      duration: 0.7,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: '#case-showcase',
        start: 'top 84%',
        once: true,
      },
    });

    // SECTION 10: Tech Stack Panels
    gsap.from('[data-stack-panel]', {
      y: 26,
      opacity: 0,
      duration: 0.65,
      stagger: 0.08,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: '.stack-categories',
        start: 'top 82%',
        once: true,
      },
    });

    // SECTION 11: Pricing Cards
    gsap.from('[data-pricing-card]', {
      y: 30,
      opacity: 0,
      duration: 0.65,
      stagger: 0.1,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: '#pricing-grid',
        start: 'top 82%',
        once: true,
      },
    });

    // GLOBAL FOOTER: Smooth Parallax Depth Reveal
    gsap.fromTo(
      '.footer-inner',
      { y: -55, opacity: 0.65 },
      {
        y: 0,
        opacity: 1,
        ease: 'none',
        scrollTrigger: {
          trigger: '#footer',
          start: 'top bottom',
          end: 'bottom bottom',
          scrub: true,
        },
      }
    );

    gsap.fromTo(
      '.footer-glow--left',
      { y: -70 },
      {
        y: 30,
        ease: 'none',
        scrollTrigger: {
          trigger: '#footer',
          start: 'top bottom',
          end: 'bottom bottom',
          scrub: true,
        },
      }
    );

    gsap.fromTo(
      '.footer-glow--right',
      { y: 50 },
      {
        y: -40,
        ease: 'none',
        scrollTrigger: {
          trigger: '#footer',
          start: 'top bottom',
          end: 'bottom bottom',
          scrub: true,
        },
      }
    );
  });

  return () => ctx.revert();
}
