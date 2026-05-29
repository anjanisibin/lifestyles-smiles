<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Lifestyle_Smiles
 */
?>

    <footer id="colophon" class="site-footer">
        <div class="container footer-inner-grid">
            
            <!-- Left Branding Column Area -->
            <div class="footer-brand-column">
                <div class="footer-logo-wrap">
<img src="<?php echo get_template_directory_uri(); ?>/assets/images/lifestyle-smiles-horizontal-gold.png" alt="Lifestyle Smiles Icon" class="footer-logo-icon">                    
                </div>
                <p class="brand-history-statement">Serving the Brighton community for over 50 years with compassionate, comprehensive dental care.</p>
            </div>

            <!-- Center Location Info Column Area -->
            <div class="footer-info-column">
                <h4 class="footer-heading-text">Location</h4>
                <p class="footer-detail-entry">Shop 2, 28 Carpenter St, Brighton</p>
                <a href="#directions" class="footer-inline-link">Get Directions &nbsp;&rarr;</a>
            </div>

            <!-- Right Contacts Info Column Area -->
            <div class="footer-info-column">
                <h4 class="footer-heading-text">Contact Details</h4>
                <h5 class="footer-subheading-text">Opening Hours</h5>
                <ul class="hours-listing-stack">
                    <li><span class="day-span">Mon – Fri,</span> 8:00am – 5:30pm</li>
                    <li><span class="day-span">Sat –</span> By appointment only</li>
                    <li><span class="day-span">Sun –</span> Closed</li>
                </ul>
            </div>

        </div>

        <!-- Symmetrical Bottom Legal Content Strip -->
        <div class="footer-legal-bar text-center">
            <div class="container">
                <p>Copyright &copy; <?php echo date('Y'); ?> Lifestyle Smiles. All Rights Reserved. | <a href="#disclaimer">Disclaimer</a> | <a href="#privacy">Privacy Statement</a></p>
            </div>
        </div>
    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>