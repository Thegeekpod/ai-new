/* Page Script: technology_stack_overview_ai_consultant_agency */

document.addEventListener('DOMContentLoaded', () => {
      // FAQ Accordion functionality
      const faqItems = document.querySelectorAll('.faq-item');
      faqItems.forEach((item, index) => {
        const toggleBtn = item.querySelector('.faq-toggle');
        const content = item.querySelector('.faq-content');
        const icon = toggleBtn.querySelector('.material-symbols-outlined');

        // Open the first item by default for UX
        if (index === 0) {
          content.style.maxHeight = content.scrollHeight + 'px';
          icon.style.transform = 'rotate(180deg)';
        }

        toggleBtn.addEventListener('click', () => {
          const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

          // Close all
          faqItems.forEach((otherItem) => {
            const otherContent = otherItem.querySelector('.faq-content');
            const otherIcon = otherItem.querySelector('.faq-toggle .material-symbols-outlined');
            otherContent.style.maxHeight = '0px';
            otherIcon.style.transform = 'rotate(0deg)';
          });

          // Toggle clicked
          if (!isOpen) {
            content.style.maxHeight = content.scrollHeight + 'px';
            icon.style.transform = 'rotate(180deg)';
          }
        });
      });
    });

    function showAuditConfirmation() {
      const feedback = document.getElementById('form-feedback');
      if (feedback) {
        feedback.classList.remove('hidden');
        feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    }
