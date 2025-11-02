<?php
/**
 * Fallback-Template (Blog, Archive, Suchergebnisse).
 *
 * @package KI_ProzessNavigator_Elementor
 */

get_header();

if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'default-article container' ); ?>>
            <header class="entry-header">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </header>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
        <?php
    endwhile;

    the_posts_navigation();
else :
    ?>
    <section class="no-results not-found container">
        <h2><?php esc_html_e( 'Keine Inhalte gefunden.', 'ki-prozessnavigator' ); ?></h2>
        <p><?php esc_html_e( 'Bitte versuchen Sie es mit einer anderen Suche oder fügen Sie Inhalte hinzu.', 'ki-prozessnavigator' ); ?></p>
        <?php get_search_form(); ?>
    </section>
    <?php
endif;

get_footer();
