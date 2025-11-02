<?php
/**
 * Front-Page Template.
 *
 * @package KI_ProzessNavigator_Elementor
 */

get_header();

if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();

        if ( ki_pn_is_elementor_page( get_the_ID() ) ) {
            the_content();
        } else {
            get_template_part( 'template-parts/home/hero' );
            get_template_part( 'template-parts/home/problem' );
        }

    endwhile;
endif;

get_footer();
