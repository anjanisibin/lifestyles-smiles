/**
 * Lifestyle Smiles - Custom Multi-Step Form Logic
 * Optimized for vanilla JS to keep performance scores high on Lighthouse.
 */

document.addEventListener('DOMContentLoaded', function () {
    // Expose the navigation function globally so our HTML onclick attributes can access it
    window.goToStep = function (stepNumber) {
        
        // Basic Client-Side Validation for Step 1
        if (stepNumber === 2) {
            const requiredInputs = document.querySelectorAll('#step-panel-1 input[required]');
            let isValid = true;

            requiredInputs.forEach(input => {
                // If it's a radio button group, check if one is selected
                if (input.type === 'radio') {
                    const radioGroup = document.querySelectorAll(`input[name="${input.name}"]:checked`);
                    if (radioGroup.length === 0) {
                        isValid = false;
                        input.closest('.form-group-row').style.borderBottom = '1px solid #ff4d4d';
                    } else {
                        input.closest('.form-group-row').style.borderBottom = 'none';
                    }
                } 
                // Standard text/email/date validation
                else if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#ff4d4d';
                } else {
                    input.style.borderColor = '#CCC';
                }
            });

            // If any required field is empty, stop execution and alert the user
            if (!isValid) {
                alert('Please fill out all required fields before proceeding.');
                return;
            }
        }

        // --- Switch Form Panels ---
        const panels = document.querySelectorAll('.form-step-panel');
        panels.forEach(panel => panel.classList.remove('active'));

        const targetPanel = document.getElementById('step-panel-' + stepNumber);
        if (targetPanel) {
            targetPanel.classList.add('active');
        }

        // --- Update Left Side Progress Indicators ---
        const indicators = document.querySelectorAll('.step-indicator');
        indicators.forEach(indicator => indicator.classList.remove('active'));

        const targetIndicator = document.querySelector(`.step-indicator[data-step="${stepNumber}"]`);
        if (targetIndicator) {
            targetIndicator.classList.add('active');
        }

        // Scroll smoothly to the form component on mobile viewports so the user doesn't lose track
        const formSection = document.getElementById('assessment');
        if (formSection && window.innerWidth < 992) {
            formSection.scrollIntoView({ behavior: 'smooth' });
        }
    };

    // Handle final form submission
    const form = document.getElementById('suitabilityForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            // If you aren't processing via AJAX yet, this lets the native submit proceed
            // alert('Form submitted successfully!');
        });
    }
});