<?php
/**
 * Hero-Sektion.
 *
 * @package KI_ProzessNavigator_Elementor
 */

$theme_uri = get_template_directory_uri();
$hero_image = $theme_uri . '/assets/images/hero_automation.png';
?>

<section class="hero" id="home">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <p class="hero-label"><?php esc_html_e( 'DIGITALE EFFIZIENZ', 'ki-prozessnavigator' ); ?></p>
                <h1><?php esc_html_e( 'Schluss mit zeitfressender Büroarbeit – Automatisieren Sie Ihre Prozesse mit KI', 'ki-prozessnavigator' ); ?></h1>
                <p class="hero-subtitle"><?php esc_html_e( 'Ihr Navigator für automatisierte Prozesse. Mehr Zeit, mehr Marge, weniger Fehler – durch smarte KI-Prozessautomatisierung für KMU, Handwerk und Gesundheitswesen.', 'ki-prozessnavigator' ); ?></p>
                <div class="hero-cta">
                    <a href="#kontakt" class="btn btn-primary btn-large"><?php esc_html_e( 'Kostenloses Potenzial-Analysegespräch buchen', 'ki-prozessnavigator' ); ?></a>
                    <div class="hero-benefits">
                        <div class="benefit-item">
                            <svg class="check-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span><?php esc_html_e( '100% DSGVO-konform', 'ki-prozessnavigator' ); ?></span>
                        </div>
                        <div class="benefit-item">
                            <svg class="check-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span><?php esc_html_e( 'Keine Vorkenntnisse nötig', 'ki-prozessnavigator' ); ?></span>
                        </div>
                        <div class="benefit-item">
                            <svg class="check-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span><?php esc_html_e( 'ROI bereits ab dem ersten Monat', 'ki-prozessnavigator' ); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image-placeholder">
                    <img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'KI-Prozessautomatisierung', 'ki-prozessnavigator' ); ?>" class="hero-main-image" width="960" height="640" />
                </div>
            </div>
        </div>
    </div>
</section>
