<?php
/**
 * Funktionen und Hooks für das KI ProzessNavigator Elementor Theme.
 *
 * @package KI_ProzessNavigator_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'KI_PN_THEME_VERSION' ) ) {
    define( 'KI_PN_THEME_VERSION', '1.0.0' );
}

/**
 * Theme-Setup.
 */
function ki_pn_theme_setup() {
    // Übersetzungen.
    load_theme_textdomain( 'ki-prozessnavigator', get_template_directory() . '/languages' );

    // Wichtige Theme-Supports.
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 300,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Menüs.
    register_nav_menus( array(
        'primary' => __( 'Hauptnavigation', 'ki-prozessnavigator' ),
        'footer'  => __( 'Footer-Navigation', 'ki-prozessnavigator' ),
    ) );
}
add_action( 'after_setup_theme', 'ki_pn_theme_setup' );

/**
 * Assets registrieren und laden.
 */
function ki_pn_enqueue_assets() {
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style( 'ki-pn-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap', array(), null );

    wp_enqueue_style( 'ki-pn-style', get_stylesheet_uri(), array(), KI_PN_THEME_VERSION );
    wp_enqueue_style( 'ki-pn-custom', $theme_uri . '/assets/css/custom.css', array( 'ki-pn-style' ), KI_PN_THEME_VERSION );

    wp_enqueue_script( 'ki-pn-custom', $theme_uri . '/assets/js/custom.js', array(), KI_PN_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ki_pn_enqueue_assets' );

/**
 * Fallback-Menü, falls keine Navigation hinterlegt ist.
 */
function ki_pn_fallback_menu( $args = array() ) {
    $defaults = array(
        'menu_id'    => 'navMenu',
        'menu_class' => 'nav-menu',
    );

    $args = wp_parse_args( $args, $defaults );

    $fallback_items = array(
        array(
            'title' => __( 'Home', 'ki-prozessnavigator' ),
            'url'   => home_url( '/' ),
        ),
        array(
            'title' => __( 'Das Problem', 'ki-prozessnavigator' ),
            'url'   => '#problem',
        ),
        array(
            'title' => __( 'Die Lösung', 'ki-prozessnavigator' ),
            'url'   => '#solutions',
        ),
        array(
            'title' => __( 'Vorgehensweise', 'ki-prozessnavigator' ),
            'url'   => '#process',
        ),
        array(
            'title' => __( 'Über mich', 'ki-prozessnavigator' ),
            'url'   => '#about',
        ),
        array(
            'title' => __( 'FAQ', 'ki-prozessnavigator' ),
            'url'   => '#faq',
        ),
    );

    printf( '<ul id="%1$s" class="%2$s">', esc_attr( $args['menu_id'] ), esc_attr( $args['menu_class'] ) );
    foreach ( $fallback_items as $item ) {
        printf(
            '<li><a href="%1$s">%2$s</a></li>',
            esc_url( $item['url'] ),
            esc_html( $item['title'] )
        );
    }
    echo '</ul>';
}

/**
 * Elementor-spezifische Einstellungen.
 */
function ki_pn_register_elementor_locations( $elementor_theme_manager ) {
    if ( ! isset( $elementor_theme_manager ) ) {
        return;
    }

    $elementor_theme_manager->register_location( 'header' );
    $elementor_theme_manager->register_location( 'footer' );
    $elementor_theme_manager->register_location( 'single' );
    $elementor_theme_manager->register_location( 'archive' );
}
add_action( 'elementor/theme/register_locations', 'ki_pn_register_elementor_locations' );

/**
 * Prüfen, ob eine Seite mit Elementor erstellt wurde.
 */
function ki_pn_is_elementor_page( $post_id = null ) {
    if ( ! class_exists( '\\Elementor\\Plugin' ) ) {
        return false;
    }

    $post_id = $post_id ? $post_id : get_the_ID();

    if ( ! $post_id ) {
        return false;
    }

    $document = \Elementor\Plugin::$instance->documents->get( $post_id );

    return $document ? $document->is_built_with_elementor() : false;
}

/**
 * Anpassung der Navigationsklassen für aktives Menü.
 */
function ki_pn_nav_menu_css_class( $classes, $item ) {
    if ( in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-parent', $classes, true ) ) {
        $classes[] = 'is-active';
    }

    return array_unique( $classes );
}
add_filter( 'nav_menu_css_class', 'ki_pn_nav_menu_css_class', 10, 2 );

/**
 * Setzt Standard-Bildgrößen für verwendete Assets.
 */
function ki_pn_register_image_sizes() {
    add_image_size( 'ki-pn-hero', 960, 640, false );
    add_image_size( 'ki-pn-icon', 200, 200, false );
}
add_action( 'after_setup_theme', 'ki_pn_register_image_sizes' );

