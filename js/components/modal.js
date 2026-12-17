export function initModal() {
  const modal = document.getElementById('consultation-modal');
  const closeBtn = document.getElementById('modal-close-btn');
  const form = document.getElementById('consultation-form');
  const serviceSelect = document.getElementById('lead-service');
  const messageInput = document.getElementById('lead-message');
  const statusBox = document.getElementById('form-status');
  const submitBtn = document.getElementById('consultation-submit');

  if (!modal) return;

  const openModal = ({ plan = '', projectContext = '' } = {}) => {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    if (plan && serviceSelect) {
      const match = Array.from(serviceSelect.options).find((opt) => opt.value === plan);
      if (match) serviceSelect.value = plan;
    }
    if (projectContext && messageInput && !messageInput.value) {
      messageInput.value = `Interested in a solution similar to the ${projectContext} demo.`;
    }

    const firstInput = document.getElementById('lead-name');
    setTimeout(() => firstInput?.focus(), 120);
  };

  const closeModal = () => {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };

  document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
    trigger.addEventListener('click', (e) => {
      const target = trigger.dataset.openModal;
      if (target && target.startsWith('legal-')) {
        e.preventDefault();
        openModal({ projectContext: `Legal inquiry (${target.replace('legal-', '')})` });
        return;
      }
      e.preventDefault();
      openModal({
        plan: trigger.dataset.plan || '',
        projectContext: trigger.dataset.projectContext || '',
      });
    });
  });

  closeBtn?.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) {
      closeModal();
    }
  });

  // Form validation & submission state
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      statusBox.className = 'form-status';
      statusBox.textContent = '';

      const fields = {
        name: form.elements.name.value.trim(),
        email: form.elements.email.value.trim(),
        service: form.elements.service.value.trim(),
        message: form.elements.message.value.trim(),
      };

      // Clear previous errors
      form.querySelectorAll('[data-error-for]').forEach((el) => (el.textContent = ''));

      let hasError = false;
      if (fields.name.length < 2) {
        form.querySelector('[data-error-for="name"]').textContent = 'Please enter your full name.';
        hasError = true;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email)) {
        form.querySelector('[data-error-for="email"]').textContent = 'Please enter a valid work email.';
        hasError = true;
      }
      if (!fields.service) {
        form.querySelector('[data-error-for="service"]').textContent = 'Please select a service.';
        hasError = true;
      }
      if (fields.message.length < 10) {
        form.querySelector('[data-error-for="message"]').textContent = 'Please share a brief description (at least 10 characters).';
        hasError = true;
      }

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
  }
}
