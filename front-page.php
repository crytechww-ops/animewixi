<?php
/**
 * AnimeWixi - Ultra Pro Front Page
 * 
 * Features: 
 * - Dual-Image Slider (Banner for PC / Poster for Mobile)
 * - Rich Data (Score, Status, Genres, Season)
 * - Fixed Star/Score Alignment
 * - Professional Grid Sections
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

get_header(); ?>

<main id="primary" class="site-main">

    <!-- 1. Hero Slider (Featured Anime) -->
    <section class="hero-slider" id="main-slider">
    <div class="slider-container">
        <?php
        $featured = new WP_Query(['post_type' => 'anime', 'posts_per_page' => 5]);
        if ( $featured->have_posts() ) : $count = 0; while ( $featured->have_posts() ) : $featured->the_post();
            $post_id = get_the_ID();
            $poster = get_the_post_thumbnail_url($post_id, 'full');
            $banner = get_post_meta($post_id, '_anime_banner', true) ?: $poster;
            $score  = get_post_meta($post_id, '_anime_score', true);
            $status = get_the_terms($post_id, 'anime_status');
            $season = get_the_terms($post_id, 'anime_season');
            $studio = get_post_meta($post_id, '_anime_studio', true);
            ?>
            <div class="slider-item <?php echo ($count === 0) ? 'active' : ''; ?>" 
                 style="--desktop-bg: url('<?php echo esc_url($banner); ?>'); --mobile-bg: url('<?php echo esc_url($poster); ?>');">
                <div class="slider-content container">
                    <div class="slider-text-side"> <!-- محاذاة جانبية -->
                        <div class="slider-badges-pro">
                            <?php if($score): ?><span class="s-badge score">⭐ <?php echo $score; ?></span><?php endif; ?>
                            <?php if($status): ?><span class="s-badge status"><?php echo $status[0]->name; ?></span><?php endif; ?>
                            <?php if($season): ?><span class="s-badge season"><?php echo $season[0]->name; ?></span><?php endif; ?>
                            <?php if($studio): ?><span class="s-badge studio"><?php echo $studio; ?></span><?php endif; ?>
                        </div>
                        <h2 class="slider-title-pro"><?php the_title(); ?></h2>
                        <div class="slider-genres-pro"><?php echo get_the_term_list($post_id, 'genre', '', ' • ', ''); ?></div>
                        <p class="slider-excerpt-pro"><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
                        <div class="slider-actions">
                            <a href="<?php the_permalink(); ?>" class="btn-pro-watch">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                <?php esc_html_e('Watch Now', 'animewixi'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php $count++; endwhile; wp_reset_postdata(); endif; ?>
    </div>

    <!-- مؤشرات الخطوط السفلية (Indicators) -->
    <div class="slider-indicators">
        <?php for($i=0; $i<$count; $i++): ?>
            <span class="ind-line <?php echo ($i===0)?'active':''; ?>" data-slide="<?php echo $i; ?>"></span>
        <?php endfor; ?>
    </div>
</section>

    <div class="container">
        
        <!-- قسم أكمل المشاهدة -->
        <div id="continue-watching-wrapper"></div>

        <!-- 2. قسم أحدث الحلقات (بشكل مستطيل 16:9) -->
        <section class="home-section">
            <div class="section-header">
                <h2 class="section-title"><span class="dot"></span> <?php esc_html_e('Latest Episodes', 'animewixi'); ?></h2>
                <a href="<?php echo get_post_type_archive_link('episode'); ?>" class="view-all"><?php esc_html_e('View All', 'animewixi'); ?></a>
            </div>
            <div class="episodes-pro-grid">
                <?php
                $latest_ep = new WP_Query(['post_type' => 'episode', 'posts_per_page' => 12]);
                if ( $latest_ep->have_posts() ) :
                    while ( $latest_ep->have_posts() ) : $latest_ep->the_post();
                        $ep_num = get_post_meta(get_the_ID(), '_episode_number', true);
                        $parent_id = get_post_meta(get_the_ID(), '_parent_anime', true);
                        ?>
                        <article class="ep-card-pro">
                            <a href="<?php the_permalink(); ?>">
                                <div class="ep-thumb aspect-ratio-box episode-ratio">
                                    <?php the_post_thumbnail('episode-thumb'); ?>
                                    <div class="ep-number-tag"><?php echo 'EP ' . ($ep_num ?: '??'); ?></div>
                                    <div class="play-btn-overlay"><svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></div>
                                </div>
                                <div class="ep-details">
                                    <h3 class="ep-title"><?php the_title(); ?></h3>
                                    <span class="ep-anime-name"><?php echo get_the_title($parent_id); ?></span>
                                </div>
                            </a>
                        </article>
                    <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </section>

        <!-- 3. الأقسام الثلاثة (بشكل بوستر 2:3) -->
        
        <?php 
        $sections = [
            ['title' => '✨ Recommended For You', 'query' => ['post_type' => 'anime', 'posts_per_page' => 6, 'orderby' => 'rand']],
            ['title' => '🔥 Trending Anime', 'query' => ['post_type' => 'anime', 'posts_per_page' => 6, 'meta_key' => '_anime_score', 'orderby' => 'meta_value_num', 'order' => 'DESC']],
            ['title' => '🏆 Popular Now', 'query' => ['post_type' => 'anime', 'posts_per_page' => 6, 'orderby' => 'comment_count']]
        ];

        foreach($sections as $sec) : ?>
            <section class="home-section">
                <div class="section-header">
                    <h2 class="section-title"><?php echo esc_html($sec['title']); ?></h2>
                </div>
                <div class="anime-pro-grid">
                    <?php
                    $q = new WP_Query($sec['query']);
                    if ( $q->have_posts() ) :
                        while ( $q->have_posts() ) : $q->the_post();
                            $pid = get_the_ID();
                            $score = get_post_meta($pid, '_anime_score', true);
                            $status = get_the_terms($pid, 'anime_status');
                            ?>
                            <article class="anime-card-v2">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="aspect-ratio-box poster-ratio">
                                        <?php the_post_thumbnail('anime-poster'); ?>
                                        <div class="card-overlay-pro">
    <?php if($status): ?>
        <span class="status-tag"><?php echo esc_html($status[0]->name); ?></span>
    <?php endif; ?>

    <?php if($score): ?>
<div class="score-tag-fixed">
    <span class="star-icon">⭐</span>
    <span class="score-value"><?php echo $score; ?></span>
</div>
    <?php endif; ?>
</div>
                                    </div>
                                    <div class="anime-info-v2">
                                        <h3 class="anime-title-v2"><?php the_title(); ?></h3>
                                        <div class="anime-genres-v2"><?php echo get_the_term_list($pid, 'genre', '', ', ', ''); ?></div>
                                    </div>
                                </a>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </section>
        <?php endforeach; ?>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const items = document.querySelectorAll('.slider-item');
    const lines = document.querySelectorAll('.ind-line');
    let current = 0;
    let timer;

    function showSlide(n) {
        items[current].classList.remove('active');
        lines[current].classList.remove('active');
        current = (n + items.length) % items.length;
        items[current].classList.add('active');
        lines[current].classList.add('active');
    }

    function startTimer() {
        timer = setInterval(() => showSlide(current + 1), 6000); // 6 ثواني
    }

    lines.forEach((line, index) => {
        line.addEventListener('click', () => {
            clearInterval(timer);
            showSlide(index);
            startTimer();
        });
    });

    startTimer();
});
</script>

<?php get_footer(); ?>