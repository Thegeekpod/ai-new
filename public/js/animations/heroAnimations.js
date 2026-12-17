export function initHeroAnimations(gsap, reducedMotion) {
  if (!gsap || reducedMotion) return;

  const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

  tl.from('[data-hero-eyebrow]', {
    y: 18,
    opacity: 0,
    duration: 0.65,
  })
    .from(
      '.hero-title-line',
      {
        y: 38,
        opacity: 0,
        duration: 0.8,
        stagger: 0.14,
      },
      '-=0.35'
    )
    .from(
      '[data-hero-desc]',
      {
        y: 22,
        opacity: 0,
        duration: 0.7,
      },
      '-=0.45'
    )
    .from(
      '[data-hero-ctas] > *',
      {
        y: 18,
        opacity: 0,
        duration: 0.6,
        stagger: 0.1,
      },
      '-=0.45'
    )
    .from(
      '[data-hero-trust]',
      {
        y: 12,
        opacity: 0,
        duration: 0.5,
      },
      '-=0.35'
    )
    .from(
      '[data-hero-visual]',
      {
        scale: 0.94,
        opacity: 0,
        duration: 0.85,
        ease: 'power2.out',
      },
      0.15
    )
    .from(
      '.auto-node, .auto-core-card',
      {
        y: 16,
        opacity: 0,
        duration: 0.55,
        stagger: 0.08,
        ease: 'power2.out',
      },
      0.35
    );
}
