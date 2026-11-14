/**
 * Bharat AI Foundry / AI Consultant Agency - Common Application Script
 */

document.addEventListener('DOMContentLoaded', function () {
  // --- Mobile Drawer Toggle ---
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const closeDrawerBtn = document.getElementById('close-drawer-btn');
  const drawerBackdrop = document.getElementById('drawer-backdrop');

  function openDrawer() {
    if (mobileDrawer) {
      mobileDrawer.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeDrawer() {
    if (mobileDrawer) {
      mobileDrawer.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openDrawer);
  if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', closeDrawer);
  if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);

  // --- Consultation Modal ---
  const consultationModal = document.getElementById('consultation-modal');
  const modalBackdrop = document.getElementById('modal-backdrop');
  const closeModalBtns = document.querySelectorAll('.close-modal-btn');
  const openModalTriggers = document.querySelectorAll('[data-open-modal="consultation"], a[href="#consultation"]');

  function openConsultationModal(e) {
    if (e) e.preventDefault();
    if (consultationModal) {
      consultationModal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
      const firstInput = consultationModal.querySelector('input:not([type="hidden"])');
      if (firstInput) setTimeout(() => firstInput.focus(), 100);
    }
  }

  function closeConsultationModal() {
    if (consultationModal) {
      consultationModal.classList.add('hidden');
      document.body.style.overflow = '';
    }
  }

  openModalTriggers.forEach(el => {
    el.addEventListener('click', openConsultationModal);
  });

  closeModalBtns.forEach(btn => {
    btn.addEventListener('click', closeConsultationModal);
  });

  if (modalBackdrop) modalBackdrop.addEventListener('click', closeConsultationModal);

  // Close modals on Escape key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeDrawer();
      closeConsultationModal();
    }
  });

  // --- AJAX Consultation Form Handling ---
  const consultationForm = document.getElementById('consultation-form');
  const consultationSuccess = document.getElementById('consultation-success');
  if (consultationForm) {
    consultationForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const submitBtn = consultationForm.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="inline-block animate-spin mr-2">⟳</span> Booking...';
      }

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const formData = new FormData(consultationForm);
      const headers = {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      };
      if (csrfToken) headers['X-CSRF-TOKEN'] = csrfToken;

      fetch(consultationForm.action, {
        method: 'POST',
        headers: headers,
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }
        if (data.success) {
          consultationForm.classList.add('hidden');
          if (consultationSuccess) {
            consultationSuccess.classList.remove('hidden');
            const msgEl = consultationSuccess.querySelector('.success-msg');
            if (msgEl && data.message) msgEl.textContent = data.message;
          }
        }
      })
      .catch(err => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        }
        consultationForm.submit(); // fallback to normal submit
      });
    });
  }

  // --- Smooth Scroll for in-page anchors ---
  document.querySelectorAll('a[href^="#"]:not([href="#"]):not([data-open-modal])').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#consultation') return;
      const targetEl = document.querySelector(targetId);
      if (targetEl) {
        e.preventDefault();
        closeDrawer();
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
});
