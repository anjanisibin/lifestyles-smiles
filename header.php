<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package Lifestyle_Smiles
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?> </head>

<body <?php body_class(); ?>>
<div id="page" class="site">

<header id="masthead" class="site-header">
    <div class="container header-inner">
        
        <!-- Mobile Toggle: Left Side (Always visible on mobile) -->
        <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <!-- Center: Logo -->
        <div class="site-branding">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/lifestyle-smiles-horizontal-gold.png" alt="Lifestyle Smiles Logo" class="header-logo">
            </a>
        </div>

        <!-- Desktop Navigation: Hidden on mobile (toggled by JS) -->
        <nav id="site-navigation" class="main-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu-1',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'menu_class'     => 'nav-list',
            ) );
            ?>
        </nav>

        <!-- Right Side: CTA Button (Always visible) -->
        <div class="header-actions">
            <a href="tel:0395931811" class="btn btn-outline btn-phone desktop-only">03 9533 1811</a>
            <a href="#assessment" class="btn btn-primary">Apply Now</a>
        </div>
    </div>
</header>

<div id="content" class="site-content"> 
