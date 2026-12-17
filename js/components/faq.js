export function initFAQ() {
  const items = document.querySelectorAll('#faq-accordion .faq-item');
  if (!items.length) return;

  const openItem = (targetItem) => {
    const trigger = targetItem.querySelector('.faq-trigger');
    const panel = targetItem.querySelector('.faq-panel');
    if (!trigger || !panel) return;

    items.forEach((other) => {
      if (other !== targetItem && other.classList.contains('is-open')) {
        other.classList.remove('is-open');
        const otherBtn = other.querySelector('.faq-trigger');
        const otherPanel = other.querySelector('.faq-panel');
        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
        if (otherPanel) otherPanel.style.height = '0px';
      }
    });

    targetItem.classList.add('is-open');
    trigger.setAttribute('aria-expanded', 'true');
    panel.style.height = `${panel.scrollHeight}px`;
  };

  items.forEach((item) => {
    const trigger = item.querySelector('.faq-trigger');
    const panel = item.querySelector('.faq-panel');
    if (!trigger || !panel) return;

    if (item.classList.contains('is-open')) {
      panel.style.height = `${panel.scrollHeight}px`;
    }

    trigger.addEventListener('click', () => {
      const isOpen = item.classList.contains('is-open');
      if (isOpen) {
        item.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        panel.style.height = '0px';
      } else {
        openItem(item);
      }
    });
  });

  // Quick-topic jump chips in sticky left panel
  document.querySelectorAll('[data-faq-jump]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const idx = Number(chip.dataset.faqJump || 0);
      const target = items[idx];
      if (!target) return;
      openItem(target);
      target.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  });
}
