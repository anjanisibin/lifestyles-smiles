/**
 * Navigation Toggle Logic
 * Handles the mobile/tablet menu state for Lifestyle Smiles
 */
document.addEventListener('DOMContentLoaded', function() {
    // Select the toggle button and the navigation container
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-navigation');

    // Check if both elements exist before adding the listener to avoid JS errors
    if (toggle && nav) {
        toggle.addEventListener('click', function() {
            // Toggle active classes for CSS animations
            toggle.classList.toggle('is-active');
            nav.classList.toggle('is-open');

            // Accessibility: Update aria-expanded state
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', !isExpanded);
        });
    }
});