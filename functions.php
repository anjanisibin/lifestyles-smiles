<?php
/**
 * Lifestyle Smiles functions and definitions
 *
 * @package Lifestyle_Smiles
 */

function lifestyle_smiles_setup() {
    register_nav_menus(
        array(
            'menu-1' => esc_html__( 'Primary Menu', 'lifestyle-smiles' ),
        )
    );
}
add_action( 'after_setup_theme', 'lifestyle_smiles_setup' );

/**
 * Enqueue scripts and styles properly.
 */
function lifestyle_smiles_scripts() {
    // 1. Google Fonts
    wp_enqueue_style( 'lifestyle-smiles-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;1,400&family=Poppins:wght@400;500;600&display=swap', array(), null );

    // 2. Main Styles
    wp_enqueue_style( 'lifestyle-smiles-style', get_stylesheet_uri(), array(), '1.0.0' );

    // 3. Custom Form JS
    wp_enqueue_script( 'lifestyle-smiles-form-script', get_template_directory_uri() . '/assets/js/custom-form.js', array(), '1.0.0', true );
    
    // 4. NAVIGATION JS (Fixes mobile toggle)
    wp_enqueue_script( 'lifestyle-smiles-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'lifestyle_smiles_scripts' );

/**
 * Doctor Slider Logic
 */
function lifestyle_smiles_doctor_slider_script() {
    if ( ! is_admin() ) {
        $custom_js = "
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('.doctor-img');
            const dots = document.querySelectorAll('.slider-dots .dot');
            const nextBtn = document.querySelector('.slider-arrow-next');
            let currentIndex = 0;

            function showSlide(index) {
                if (images.length === 0) return;
                images.forEach(img => img.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                images[index].classList.add('active');
                if(dots[index]) dots[index].classList.add('active');
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function() {
                    currentIndex = (currentIndex + 1) % images.length;
                    showSlide(currentIndex);
                });
            }

            dots.forEach(dot => {
                dot.addEventListener('click', function() {
                    currentIndex = parseInt(this.getAttribute('data-index'));
                    showSlide(currentIndex);
                });
            });
        });";
        wp_register_script( 'lifestyle-doctor-slider', false );
        wp_enqueue_script( 'lifestyle-doctor-slider' );
        wp_add_inline_script( 'lifestyle-doctor-slider', $custom_js );
    }
}
add_action( 'wp_enqueue_scripts', 'lifestyle_smiles_doctor_slider_script' );

/**
 * Assessment Sync Logic
 */
function lifestyle_smiles_assessment_sync_script() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const indicators = document.querySelectorAll('.step-indicator');
        const formPanels = document.querySelectorAll('.form-step-panel');

        window.goToStep = function(stepNumber) {
            indicators.forEach(ind => {
                parseInt(ind.getAttribute('data-step')) === stepNumber ? ind.classList.add('active') : ind.classList.remove('active');
            });
            formPanels.forEach((panel, idx) => {
                (idx + 1) === stepNumber ? panel.classList.add('active') : panel.classList.remove('active');
            });
        };

        indicators.forEach(indicator => {
            indicator.addEventListener('click', function() {
                goToStep(parseInt(this.getAttribute('data-step')));
            });
        });
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'lifestyle_smiles_assessment_sync_script' );





function handle_smile_assessment_form() {
    if (isset($_FILES['smile_photos'])) {
        $uploaded_files = $_FILES['smile_photos'];
       
        error_log('Files received count: ' . count($uploaded_files['name']));
        
       
    }
    
    wp_redirect(home_url('/assessment-success/'));
    exit;
}
add_action('admin_post_nopriv_handle_smile_assessment', 'handle_smile_assessment_form');
add_action('admin_post_handle_smile_assessment', 'handle_smile_assessment_form');






add_action('wp_footer', function() {
?>
<script>
window.goToStep = function(stepNumber) {
    const currentStep = stepNumber - 1; 
    
    // 1. Validate Step 1 before going to Step 2
    if (stepNumber === 2) {
        const inputs = document.querySelectorAll('#step-panel-1 input[required]');
        let isValid = true;
        inputs.forEach(input => {
            if (!input.value) isValid = false;
        });
        if (!isValid) {
            alert("Please complete all required fields in Step 1.");
            return;
        }
    }

    // 2. Validate Step 2 (Files) before going to Step 3
    if (stepNumber === 3) {
        const fileInput = document.getElementById('smile-upload');
        if (fileInput.files.length === 0) {
            alert("Please upload your smile photo.");
            return;
        }
    }

    // Proceed with transition
    const indicators = document.querySelectorAll('.step-indicator');
    const formPanels = document.querySelectorAll('.form-step-panel');

    indicators.forEach(ind => {
        parseInt(ind.getAttribute('data-step')) === stepNumber ? ind.classList.add('active') : ind.classList.remove('active');
    });
    formPanels.forEach((panel, idx) => {
        (idx + 1) === stepNumber ? panel.classList.add('active') : panel.classList.remove('active');
    });
};
</script>
<?php
});




add_action( 'wp_footer', function() {
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const indicators = document.querySelectorAll('.step-indicator');
        const formPanels = document.querySelectorAll('.form-step-panel');

        window.goToStep = function(stepNumber) {
            // 1. Validation Logic
            if (stepNumber === 2) {
                const inputs = document.querySelectorAll('#step-panel-1 input[required]');
                let isValid = true;
                inputs.forEach(input => { if (!input.value) isValid = false; });
                if (!isValid) { alert("Please complete all required fields in Step 1."); return; }
            }

            if (stepNumber === 3) {
                const fileInput = document.getElementById('smile-upload');
                if (fileInput && fileInput.files.length === 0) {
                    alert("Please upload your smile photo.");
                    return;
                }
            }

            // 2. Transition Logic
            indicators.forEach(ind => {
                parseInt(ind.getAttribute('data-step')) === stepNumber ? ind.classList.add('active') : ind.classList.remove('active');
            });
            formPanels.forEach((panel, idx) => {
                (idx + 1) === stepNumber ? panel.classList.add('active') : panel.classList.remove('active');
            });
        };
    });
    </script>
    <?php
});