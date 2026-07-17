<?php
/**
 * The template for displaying single anime (The "Parent" Anime Page)
 * Fully fixed for Status, Season, and Episode count.
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();
    $post_id = get_the_ID();

    // 1. جلب البيانات المخصصة (Metadata)
    $score  = get_post_meta( $post_id, '_anime_score', true );
    $year   = get_post_meta( $post_id, '_anime_year', true );
    $studio = get_post_meta( $post_id, '_anime_studio', true );
    $banner = get_post_meta( $post_id, '_anime_banner', true ); // البانر العريض

    // 2. جلب التصنيفات (Taxonomies) - تم الإصلاح هنا
    $genres_list = get_the_term_list( $post_id, 'genre', '', ' ', '' );
    $status_terms = get_the_terms( $post_id, 'anime_status' );
    $season_terms = get_the_terms( $post_id, 'anime_season' );
    
    $status_display = ( $status_terms && ! is_wp_error( $status_terms ) ) ? $status_terms[0]->name : esc_html__( 'Unknown', 'animewixi' );
    $season_display = ( $season_terms && ! is_wp_error( $season_terms ) ) ? $season_terms[0]->name : esc_html__( 'N/A', 'animewixi' );

    // 3. التحقق من قائمة المشاهدة
    $in_watchlist = animewixi_is_in_watchlist( $post_id );

    // 4. جلب الحلقات وحساب عددها الحقيقي
    $episodes_query = new WP_Query([
        'post_type'      => 'episode',
        'posts_per_page' => -1,
        'meta_query'     => [
            [
                'key'   => '_parent_anime',
                'value' => $post_id,
            ]
        ]
    ]);
    $total_episodes = $episodes_query->found_posts;
    ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class( 'anime-pro-details' ); ?> itemscope itemtype="https://schema.org/TVSeries">
        
        <!-- خلفية البانر الضبابية (Backdrop) -->
        <div class="anime-hero-backdrop">
            <div class="backdrop-img" style="background-image: url('<?php echo esc_url( $banner ?: get_the_post_thumbnail_url($post_id, 'full') ); ?>');"></div>
            <div class="backdrop-overlay"></div>
        </div>

        <div class="container anime-main-layout">
            
            <!-- الجانب الأيسر: البوستر والمعلومات السريعة -->
            <aside class="anime-sidebar-pro">
                <div class="poster-container">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'anime-poster', ['class' => 'main-poster-img', 'itemprop' => 'image'] ); ?>
                    <?php endif; ?>
                </div>

                <div class="watchlist-action-area">
                    <button class="btn-watchlist-toggle watchlist-add <?php echo $in_watchlist ? 'active' : ''; ?>" data-id="<?php echo esc_attr( $post_id ); ?>">
                        <span class="icon"><?php echo $in_watchlist ? '✓' : '+'; ?></span>
                        <span class="text"><?php echo $in_watchlist ? esc_html__( 'In Watchlist', 'animewixi' ) : esc_html__( 'Add to Watchlist', 'animewixi' ); ?></span>
                    </button>
                </div>

                <div class="quick-info-grid">
                    <div class="q-item">
                        <span class="q-label"><?php esc_html_e( 'Status', 'animewixi' ); ?></span>
                        <span class="q-value status-tag"><?php echo esc_html( $status_display ); ?></span>
                    </div>
                    <div class="q-item">
                        <span class="q-label"><?php esc_html_e( 'Season', 'animewixi' ); ?></span>
                        <span class="q-value"><?php echo esc_html( $season_display ); ?></span>
                    </div>
                    <div class="q-item">
                        <span class="q-label"><?php esc_html_e( 'Episodes', 'animewixi' ); ?></span>
                        <span class="q-value"><?php echo esc_html( $total_episodes ); ?></span>
                    </div>
                    <div class="q-item">
                        <span class="q-label"><?php esc_html_e( 'Studio', 'animewixi' ); ?></span>
                        <span class="q-value"><?php echo $studio ? esc_html( $studio ) : '—'; ?></span>
                    </div>
                </div>
            </aside>

            <!-- الجانب الأيمن: المحتوى الرئيسي -->
            <div class="anime-content-pro">
                <header class="anime-header-pro">
                    <div class="meta-top">
                        <?php if ( $score ) : ?>
                            <span class="meta-score-big">⭐ <?php echo esc_html( $score ); ?></span>
                        <?php endif; ?>
                        <span class="meta-year-big"><?php echo esc_html( $year ); ?></span>
                    </div>
                    <h1 class="anime-title-pro" itemprop="name"><?php the_title(); ?></h1>
                    <div class="genres-cloud">
                        <?php echo $genres_list; ?>
                    </div>
                </header>

                <section class="anime-section synopsis-box">
                    <h3 class="section-title-pro"><?php esc_html_e( 'Synopsis', 'animewixi' ); ?></h3>
                    <div class="synopsis-content" itemprop="description">
                        <?php the_content(); ?>
                    </div>
                </section>

                <section class="anime-section episodes-box">
                    <div class="section-header-pro">
                        <h3 class="section-title-pro"><?php esc_html_e( 'Episodes List', 'animewixi' ); ?></h3>
                        <span class="ep-total-badge"><?php echo esc_html( $total_episodes ); ?> <?php esc_html_e( 'EPs', 'animewixi' ); ?></span>
                    </div>

                    <div class="episodes-pro-list">
                        <?php
                        if ( $episodes_query->have_posts() ) :
                            while ( $episodes_query->have_posts() ) : $episodes_query->the_post();
                                $ep_num = get_post_meta( get_the_ID(), '_episode_number', true );
                                ?>
                                <a href="<?php the_permalink(); ?>" class="ep-row-item">
                                    <div class="ep-row-play">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                    <div class="ep-row-info">
                                        <span class="ep-row-num"><?php echo esc_html__( 'Episode', 'animewixi' ) . ' ' . esc_html( $ep_num ); ?></span>
                                        <h4 class="ep-row-title"><?php the_title(); ?></h4>
                                    </div>
                                    <div class="ep-row-action">
                                        <span class="watch-tag"><?php esc_html_e( 'Watch', 'animewixi' ); ?></span>
                                    </div>
                                </a>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            echo '<div class="no-episodes-msg">' . esc_html__( 'No episodes have been added yet.', 'animewixi' ) . '</div>';
                        endif;
                        ?>
                    </div>
                </section>
            </div>

        </div>
    </article>

<?php
endwhile;

get_footer();