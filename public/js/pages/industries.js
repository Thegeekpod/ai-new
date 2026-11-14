/* Page Script: industries_overview_ai_consultant_agency */

function toggleFaq(button) {
    const parent = button.parentElement;
    const content = parent.querySelector('div:last-child');
    const icon = button.querySelector('.material-symbols-outlined');
    
    if (content.classList.contains('hidden')) {
      content.classList.remove('hidden');
      icon.classList.add('rotate-180');
    } else {
      content.classList.add('hidden');
      icon.classList.remove('rotate-180');
    }
  }

  function handleConsultationSubmit(e) {
    e.preventDefault();
    const feedback = document.getElementById('form-feedback');
    if (feedback) {
      feedback.classList.remove('hidden');
      e.target.reset();
    }
  }
