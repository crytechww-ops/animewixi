<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer" itemscope itemtype="https://schema.org/WPFooter">
        <div class="container">
            <div class="footer-widgets">
                <div class="footer-column branding">
                    <div class="footer-logo">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php bloginfo( 'name' ); ?><span>Wixi</span>
                        </a>
                    </div>
                    <p class="site-description">
                        <?php bloginfo( 'description' ); ?>
                    </p>
                    <div class="social-links">
                        <!-- Placeholder for social media icons -->
                    </div>
                </div>

                <div class="footer-column links">
                    <h3 class="footer-title"><?php esc_html_e( 'Quick Links', 'animewixi' ); ?></h3>
                    <?php
                    wp_nav_menu( [
                        'theme_location' => 'footer-menu',
                        'container'      => false,
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ] );
                    ?>
                </div>

                <div class="footer-column categories">
                    <h3 class="footer-title"><?php esc_html_e( 'Genres', 'animewixi' ); ?></h3>
                    <ul class="footer-genres-list">
                        <?php
                        // Get top 6 genres (will work once taxonomy is registered)
                        $genres = get_terms([
                            'taxonomy'   => 'genre',
                            'number'     => 6,
                            'hide_empty' => true,
                        ]);

                        if ( ! empty( $genres ) && ! is_wp_error( $genres ) ) :
                            foreach ( $genres as $genre ) :
                                echo '<li><a href="' . esc_url( get_term_link( $genre ) ) . '">' . esc_html( $genre->name ) . '</a></li>';
                            endforeach;
                        else :
                            echo '<li>' . esc_html__( 'No genres found', 'animewixi' ) . '</li>';
                        endif;
                        ?>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="copyright">
                    <?php
                    printf(
                        /* translators: 1: Current Year, 2: Site Name */
                        esc_html__( '&copy; %1$s %2$s. All Rights Reserved.', 'animewixi' ),
                        date_i18n( _x( 'Y', 'copyright date format', 'animewixi' ) ),
                        get_bloginfo( 'name' )
                    );
                    ?>
                </div>
                <div class="footer-credit">
                    <?php esc_html_e( 'High Quality Anime Streaming', 'animewixi' ); ?>
                </div>
            </div>
        </div>

        <!-- Scroll to Top Button -->
        <button id="scroll-to-top" class="scroll-to-top" aria-label="<?php esc_attr_e( 'Scroll to top', 'animewixi' ); ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
        </button>
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>