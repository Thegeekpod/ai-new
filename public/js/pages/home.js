/* Page Script: ai_consultant_agency_homepage_india_ai_development_automation */

// Tab Switcher for Functional Solutions
    function switchFunction(tabId) {
      // Buttons
      const buttons = document.querySelectorAll('.func-tab-btn');
      buttons.forEach(btn => {
        btn.classList.remove('bg-primary-container', 'text-on-primary-container');
        btn.classList.add('bg-surface-container', 'text-on-surface-variant');
      });

      // Target Button
      event.currentTarget.classList.add('bg-primary-container', 'text-on-primary-container');
      event.currentTarget.classList.remove('bg-surface-container', 'text-on-surface-variant');

      // Panels
      const panels = document.querySelectorAll('.func-panel');
      panels.forEach(panel => panel.classList.add('hidden'));

      const target = document.getElementById('func-' + tabId);
      if (target) {
        target.classList.remove('hidden');
      }
    }

    // Collapsible FAQ Accordion
    function toggleFaq(btn) {
      const parent = btn.parentElement;
      const content = parent.querySelector('.faq-content');
      const icon = btn.querySelector('.material-symbols-outlined');

      if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.add('rotate-180');
      } else {
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
      }
    }

    // Interactive Form Submission
    function handleFormSubmit(e) {
      e.preventDefault();
      const feedback = document.getElementById('form-feedback');
      feedback.classList.remove('hidden');
      e.target.reset();
    }
