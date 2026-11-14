/* Contact Page Script */
document.addEventListener('DOMContentLoaded', function () {
    const contactForm = document.querySelector('form[action*="contact/submit"]');
    if (contactForm) {
        contactForm.addEventListener('submit', function () {
            const btn = contactForm.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="inline-block animate-spin mr-2">⟳</span> Submitting...';
            }
        });
    }
});

