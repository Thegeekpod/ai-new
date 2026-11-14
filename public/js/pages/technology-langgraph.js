/* Page Script: langgraph_architecture_multi_agent_integration_ai_consultant_agency */

function toggleFaq(element) {
    const paragraph = element.querySelector('p');
    const icon = element.querySelector('.material-symbols-outlined');
    if (paragraph.classList.contains('hidden')) {
      paragraph.classList.remove('hidden');
      icon.style.transform = 'rotate(180deg)';
    } else {
      paragraph.classList.add('hidden');
      icon.style.transform = 'rotate(0deg)';
    }
  }
