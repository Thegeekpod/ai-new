/* Page Script: ai_insights_resources_ai_consultant_agency */

document.addEventListener('keydown', function(e) {
      if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.getElementById('insightsSearch');
        if (searchInput) {
          searchInput.focus();
        }
      }
    });
