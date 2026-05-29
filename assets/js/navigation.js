/**
 * Navigation Toggle Logic
 * Handles the mobile/tablet menu state for Lifestyle Smiles
 */
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-navigation');

    if (toggle && nav) {
        const toggleMenu = function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }

            toggle.classList.toggle('is-active');
            nav.classList.toggle('is-open');

            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', !isExpanded);
        };

        toggle.addEventListener('click', toggleMenu);
        
       toggle.addEventListener('touchstart', function(e) {
    if (e.cancelable) {
        e.preventDefault();
    }
    this.click(); 
}, { passive: false });
    }
});