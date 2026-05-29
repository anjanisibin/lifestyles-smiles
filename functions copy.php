<?php
/**
 * Lifestyle Smiles functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Lifestyle_Smiles
 */

function lifestyle_smiles_setup() {
    // This connects the 'theme_location' => 'menu-1' configuration from your header.php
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
    // 1. Load Google Fonts (Inter and Playfair Display) with display=swap for Lighthouse speed optimization
    wp_enqueue_style( 'lifestyle-smiles-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;1,400&display=swap', array(), null );

    // 2. Enqueue the main style.css stylesheet located in your theme's root folder
    wp_enqueue_style( 'lifestyle-smiles-style', get_stylesheet_uri(), array(), '1.0.0' );

    // 3. Enqueue the custom multi-step form JavaScript logic from your assets folder
    wp_enqueue_script( 'lifestyle-smiles-form-script', get_template_directory_uri() . '/assets/js/custom-form.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'lifestyle_smiles_scripts' );





function lifestyle_smiles_doctor_slider_script() {
    // Only execute this logic on the front-end pages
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
                if(dots[index]) {
                    dots[index].classList.add('active');
                }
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
        });
        ";
        
        // Output the script in the footer safely
        wp_register_script( 'lifestyle-doctor-slider', false );
        wp_enqueue_script( 'lifestyle-doctor-slider' );
        wp_add_inline_script( 'lifestyle-doctor-slider', $custom_js );
    }
}
add_action( 'wp_enqueue_scripts', 'lifestyle_smiles_doctor_slider_script' );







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



function lifestyle_smiles_enqueue_serif_font() {
    // Safely loads Playfair Display with normal, medium, and italic weights
    wp_enqueue_style( 'lifestyle-smiles-playfair', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'lifestyle_smiles_enqueue_serif_font' );





function lifestyle_smiles_enqueue_fonts() {
    // Enqueue Playfair Display for headers and Poppins for the navigation menu
    wp_enqueue_style( 'lifestyle-smiles-google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&family=Poppins:wght@400;500;600&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'lifestyle_smiles_enqueue_fonts' );
