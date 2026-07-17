<?php
/**
 * Template Name: Watchlist Page
 * 
 * This template displays the user's saved anime watchlist.
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header(); ?>

<main id="primary" class="site-main watchlist-page-container">
    <div class="container">
        
        <header class="page-header">
            <h1 class="page-title">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-inline-end: 10px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
                <?php esc_html_e( 'My Watchlist', 'animewixi' ); ?>
            </h1>
            <p class="page-description"><?php esc_html_e( 'Your personal collection of anime to watch later.', 'animewixi' ); ?></p>
        </header>

        <?php
        if ( is_user_logged_in() ) :
            $user_id = get_current_user_id();
            $watchlist_ids = get_user_meta( $user_id, '_aw_watchlist', true );

            if ( ! empty( $watchlist_ids ) && is_array( $watchlist_ids ) ) :
                
                $args = [
                    'post_type'      => 'anime',
                    'post_status'    => 'publish',
                    'post__in'       => $watchlist_ids,
                    'posts_per_page' => -1,
                    'orderby'        => 'post__in' // ترتيب حسب وقت الإضافة
                ];

                $watchlist_query = new WP_Query( $args );

                if ( $watchlist_query->have_posts() ) :
                    ?>
                    <div class="content-grid">
                        <?php
                        while ( $watchlist_query->have_posts() ) : $watchlist_query->the_post();
                            $score = get_post_meta( get_the_ID(), '_anime_score', true );
                            ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('anime-card'); ?>>
                                <a href="<?php the_permalink(); ?>" class="card-link">
                                    <div class="aspect-ratio-box poster-ratio">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <?php the_post_thumbnail( 'anime-poster' ); ?>
                                        <?php endif; ?>
                                        
                                        <?php if ( $score ) : ?>
                                            <div class="card-score">
                                                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .587l3.668 7.568L24 9.423l-6 5.847 1.416 8.267L12 18.897l-7.417 4.64L6 15.27 0 9.423l8.332-1.268z"/></svg>
                                                <?php echo esc_html( $score ); ?>
                                            </div>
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
                    wp_reset_postdata();
                endif;

            else :
                // في حال كانت القائمة فارغة
                ?>
                <div class="empty-watchlist">
                    <div class="empty-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
                    </div>
                    <h2><?php esc_html_e( 'Your watchlist is empty', 'animewixi' ); ?></h2>
                    <p><?php esc_html_e( 'Explore our library and add some anime to your list!', 'animewixi' ); ?></p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Browse Anime', 'animewixi' ); ?></a>
                </div>
                <?php
            endif;

        else :
            // إذا كان المستخدم غير مسجل دخول
            ?>
            <div class="login-required-msg">
                <div class="empty-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
                <h2><?php esc_html_e( 'Login Required', 'animewixi' ); ?></h2>
                <p><?php esc_html_e( 'You need to be logged in to manage your watchlist.', 'animewixi' ); ?></p>
                <a href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Login to Your Account', 'animewixi' ); ?></a>
            </div>
        <?php
        endif;
        ?>

    </div>
</main>

<style>
.watchlist-page-container { padding: 40px 0; }
.page-header { margin-bottom: 40px; border-bottom: 1px solid var(--bg-surface-light); padding-bottom: 20px; }
.page-title { font-size: 2rem; margin: 0 0 10px; display: flex; align-items: center; }
.page-description { color: var(--text-muted); margin: 0; }

.empty-watchlist, .login-required-msg {
    text-align: center;
    padding: 80px 20px;
    background: var(--bg-surface);
    border-radius: var(--border-radius);
}
.empty-icon { color: var(--bg-surface-light); margin-bottom: 20px; }
.empty-watchlist h2, .login-required-msg h2 { margin-bottom: 10px; }
.empty-watchlist p, .login-required-msg p { color: var(--text-muted); margin-bottom: 30px; }

.card-score {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0,0,0,0.8);
    color: #ffc107;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 4px;
}

.btn-primary {
    display: inline-block;
    background: var(--primary);
    color: var(--bg-body);
    padding: 12px 30px;
    border-radius: 30px;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.9rem;
}
</style>

<?php
get_footer();