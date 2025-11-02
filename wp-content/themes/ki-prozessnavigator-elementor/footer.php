<?php
/**
 * Footer-Template.
 *
 * @package KI_ProzessNavigator_Elementor
 */

?>
    </main><!-- #main -->

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <?php
                        $logo_id = get_theme_mod( 'custom_logo' );
                        if ( $logo_id ) {
                            $logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
                            if ( $logo_src ) {
                                echo '<img src="' . esc_url( $logo_src[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="footer-logo-img">';
                            }
                        }
                        ?>
                        <span class="footer-logo-text"><?php bloginfo( 'name' ); ?></span>
                    </div>
                    <p class="footer-tagline"><?php bloginfo( 'description' ); ?></p>
                </div>

                <div class="footer-links">
                    <div class="footer-column">
                        <h4><?php esc_html_e( 'Navigation', 'ki-prozessnavigator' ); ?></h4>
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-menu',
                            'container'      => false,
                            'fallback_cb'    => 'ki_pn_fallback_menu',
                        ) );
                        ?>
                    </div>

                    <div class="footer-column">
                        <h4><?php esc_html_e( 'Rechtliches', 'ki-prozessnavigator' ); ?></h4>
                        <ul class="footer-menu">
                            <li><a href="<?php echo esc_url( home_url( '/impressum' ) ); ?>"><?php esc_html_e( 'Impressum', 'ki-prozessnavigator' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/datenschutz' ) ); ?>"><?php esc_html_e( 'Datenschutz', 'ki-prozessnavigator' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/agb' ) ); ?>"><?php esc_html_e( 'AGB', 'ki-prozessnavigator' ); ?></a></li>
                        </ul>
                    </div>

                    <div class="footer-column">
                        <h4><?php esc_html_e( 'Kontakt', 'ki-prozessnavigator' ); ?></h4>
                        <ul class="footer-contact">
                            <li>
                                <svg class="footer-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                <a href="mailto:info@ki-prozessnavigator.de">info@ki-prozessnavigator.de</a>
                            </li>
                            <li>
                                <svg class="footer-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                <a href="tel:+491234567890">+49 123 456 7890</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Alle Rechte vorbehalten.', 'ki-prozessnavigator' ); ?></p>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
