<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <?php if ( have_posts() ) : ?>

            <header class="page-header">
                <?php
                if ( is_home() && ! is_front_page() ) :
                    ?>
                    <h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
                    <?php
                endif;
                ?>
            </header>

            <div class="content-grid">
                <?php
                /* Start the Loop */
                while ( have_posts() ) :
                    the_post();

                    /**
                     * We will create content-card.php later.
                     * For now, we show a basic structure.
                     */
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('anime-card'); ?>>
                        <a href="<?php the_permalink(); ?>" class="card-link">
                            <div class="aspect-ratio-box poster-ratio">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'anime-poster' ); ?>
                                <?php else : ?>
                                    <div class="placeholder-bg"></div>
                                <?php endif; ?>
                            </div>
                            <h2 class="entry-title"><?php the_title(); ?></h2>
                        </a>
                    </article>
                    <?php

                endwhile;
                ?>
            </div>

            <?php
            // Pagination
            the_posts_pagination([
                'prev_text' => '&laquo;',
                'next_text' => '&raquo;',
            ]);

        else :
            ?>
            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'animewixi' ); ?></h1>
                </header>
                <div class="page-content">
                    <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'animewixi' ); ?></p>
                    <?php get_search_form(); ?>
                </div>
            </section>
        <?php
        endif;
        ?>

    </div>
</main>

<?php
get_footer();