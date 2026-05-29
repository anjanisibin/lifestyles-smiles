<?php
/**
 * The template for displaying the footer
 *
 *
 * @package Lifestyle_Smiles
 */
?>

<footer class="site-footer">
    <div class="container">
        <div class="footer-inner-grid">
            
            <!-- Left Side: Brand Column -->
          <div class="footer-brand-column">
    <div class="footer-logo-wrap">
        <?php
        if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
            the_custom_logo();
        } else {
            echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/lifestyle-smiles-horizontal-gold.png' ) . '" alt="Lifestyle Smiles" class="footer-logo-icon">';
        }
        ?>
       
    </div>
    <p class="brand-history-statement">Serving the Brighton community for over 50 years 
        with compassionate, comprehensive dental care.
    </p>
</div>

            <!-- Right Side: Grouped Location and Contact columns -->
            <div class="footer-right-group">
                <div class="footer-info-column">
                    <h4 class="footer-heading-text">Location</h4>
                    <p class="footer-detail-entry">Shop 2, 28 Carpenter St, Brighton</p>
                    <a href="#" class="footer-inline-link">Get Directions →</a>
                </div>

                <div class="footer-info-column">
                    <h4 class="footer-heading-text">Contact Details</h4>
                    <div class="footer-subheading-text">Opening Hours</div>
                    <div class="hours-text-line">Mon – Fri, 8:00am – 5:30pm</div>
                    <div class="hours-text-line">Sat - By appointment only</div>
                    <div class="hours-text-line">Sun - Closed</div>
                </div>
            </div>
            
        </div>
       
<div class="footer-legal-bar">
    <p>Copyright © 2026 Lifestyle Smiles. All Rights Reserved. | <a href="#">Disclaimer</a> | <a href="#">Privacy Statement</a></p>
</div>
    </div>
</footer>

</div>

<?php wp_footer(); ?>

</body>
</html>