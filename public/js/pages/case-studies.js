/* Page Script: case_studies_portfolio_ai_consultant_agency */

document.addEventListener('DOMContentLoaded', () => {
      const typeButtons = document.querySelectorAll('.filter-btn');
      const industryButtons = document.querySelectorAll('.industry-chip');
      const projectCards = document.querySelectorAll('.project-card');
      const counter = document.getElementById('result-counter');

      let currentType = 'all';
      let currentIndustry = 'all';

      function updateFilters() {
        let visibleCount = 0;

        projectCards.forEach(card => {
          const cardType = card.getAttribute('data-category');
          const cardIndustry = card.getAttribute('data-industry');

          const matchesType = (currentType === 'all') || (cardType === currentType);
          const matchesIndustry = (currentIndustry === 'all') || (cardIndustry === currentIndustry);

          if (matchesType && matchesIndustry) {
            card.classList.remove('hidden');
            visibleCount++;
          } else {
            card.classList.add('hidden');
          }
        });

        if (counter) {
          counter.textContent = `Showing ${visibleCount} Production Artifacts`;
        }
      }

      typeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          typeButtons.forEach(b => {
            b.classList.remove('bg-primary-container', 'text-on-primary');
            b.classList.add('text-on-surface-variant');
          });
          btn.classList.add('bg-primary-container', 'text-on-primary');
          btn.classList.remove('text-on-surface-variant');
          currentType = btn.getAttribute('data-value');
          updateFilters();
        });
      });

      industryButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          industryButtons.forEach(b => {
            b.classList.remove('bg-surface-container-high', 'text-secondary');
            b.classList.add('bg-surface-container', 'text-on-surface-variant');
          });
          btn.classList.add('bg-surface-container-high', 'text-secondary');
          btn.classList.remove('bg-surface-container', 'text-on-surface-variant');
          currentIndustry = btn.getAttribute('data-industry');
          updateFilters();
        });
      });
    });
