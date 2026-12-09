// Pokhara Cafe JavaScript scaffold.
document.addEventListener('DOMContentLoaded', () => {
    // Mobile Nav Toggle
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('navMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const isOpen = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // FAQ Accordion
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.closest('.faq-item').classList.toggle('open');
        });
    });

    // Gallery Lightbox
    const lightbox = document.getElementById('galleryLightbox');
    if (lightbox) {
        const lbImg = lightbox.querySelector('img');
        const lbCaption = lightbox.querySelector('.lb-caption');
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('click', () => {
                lbImg.src = item.dataset.src;
                lbCaption.textContent = item.dataset.title || '';
                lightbox.classList.add('open');
            });
        });
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox || e.target.classList.contains('modal-close')) {
                lightbox.classList.remove('open');
            }
        });
    }
});