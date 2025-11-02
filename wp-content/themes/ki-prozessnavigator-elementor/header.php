<?php
/**
 * Header-Template.
 *
 * @package KI_ProzessNavigator_Elementor
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Zum Inhalt springen', 'ki-prozessnavigator' ); ?></a>

    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <?php
                    $logo_id = get_theme_mod( 'custom_logo' );
                    if ( $logo_id ) {
                        $logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
                        if ( $logo_src ) {
                            echo '<img src="' . esc_url( $logo_src[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="logo-img">';
                        }
                    } else {
                        echo '<span class="logo-placeholder" aria-hidden="true">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
                    }
                    ?>
                    <span class="logo-text"><?php bloginfo( 'name' ); ?></span>
                </div>

                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'navMenu',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'fallback_cb'    => 'ki_pn_fallback_menu',
                ) );
                ?>

                <a href="#kontakt" class="btn btn-primary"><?php esc_html_e( 'Kontakt', 'ki-prozessnavigator' ); ?></a>

                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="<?php esc_attr_e( 'Menü umschalten', 'ki-prozessnavigator' ); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <main id="main" class="site-main">
