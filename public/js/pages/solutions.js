/* Page Script: ai_solutions_overview_ai_consultant_agency */

function toggleFaq(card) {
    var content = card.querySelector('.faq-content');
    var icon = card.querySelector('.faq-icon');
    if (content.classList.contains('hidden')) {
      content.classList.remove('hidden');
      icon.style.transform = 'rotate(180deg)';
      card.classList.add('bg-surface-container');
    } else {
      content.classList.add('hidden');
      icon.style.transform = 'rotate(0deg)';
      card.classList.remove('bg-surface-container');
    }
  }
