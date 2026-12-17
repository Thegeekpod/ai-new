export function initPricing() {
  const buttons = document.querySelectorAll('.pricing-toggle-btn');
  const amounts = document.querySelectorAll('.pricing-amount');
  if (!buttons.length || !amounts.length) return;

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const region = btn.dataset.region;
      buttons.forEach((b) => b.classList.toggle('is-active', b === btn));

      amounts.forEach((el) => {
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
}
