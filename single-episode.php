<?php
/**
 * The template for displaying episode watch page
 * Full Version: ArtPlayer + Multi-Subtitles + Server Switcher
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

    // 1. جلب بيانات الحلقة الأساسية
    $parent_anime_id = get_post_meta( $post_id, '_parent_anime', true );
    $episode_number  = intval( get_post_meta( $post_id, '_episode_number', true ) );
    $servers_raw     = get_post_meta( $post_id, '_video_servers', true );
    $downloads_raw   = get_post_meta( $post_id, '_download_links', true );
    $subtitles_raw   = get_post_meta( $post_id, '_subtitle_tracks', true );

    // 2. معالجة السيرفرات
    $servers = [];
    if ( ! empty( $servers_raw ) ) {
        $lines = explode( "\n", str_replace( "\r", "", $servers_raw ) );
        foreach ( $lines as $line ) {
            $parts = explode( "|", $line );
            if ( count( $parts ) >= 2 ) {
                $servers[] = [ 'name' => trim( $parts[0] ), 'url' => trim( $parts[1] ) ];
            }
        }
    }

    // 3. معالجة الترجمات (تحويل النص إلى مصفوفة JSON للمشغل)
    $subtitle_tracks = [];
    $default_sub_url = '';
    if ( ! empty( $subtitles_raw ) ) {
        $sub_lines = explode( "\n", str_replace( "\r", "", $subtitles_raw ) );
        foreach ( $sub_lines as $line ) {
            $sub_parts = explode( "|", $line );
            if ( count( $sub_parts ) >= 2 ) {
                $lang_name = trim( $sub_parts[0] );
                $lang_url  = trim( $sub_parts[1] );
                $track = [ 'html' => $lang_name, 'url' => $lang_url ];
                // اختيار الترجمة العربية تلقائياً
                if ( ( is_rtl() && ( stripos($lang_name, 'Ar') !== false ) ) || empty($default_sub_url) ) {
                    $track['default'] = true;
                    $default_sub_url = $lang_url;
                }
                $subtitle_tracks[] = $track;
            }
        }
    }

    // 4. جلب الحلقة السابقة والتالية
    $prev_ep = new WP_Query([
        'post_type' => 'episode',
        'meta_query' => [
            ['key' => '_parent_anime', 'value' => $parent_anime_id],
            ['key' => '_episode_number', 'value' => $episode_number - 1]
        ],
        'posts_per_page' => 1
    ]);
    $next_ep = new WP_Query([
        'post_type' => 'episode',
        'meta_query' => [
            ['key' => '_parent_anime', 'value' => $parent_anime_id],
            ['key' => '_episode_number', 'value' => $episode_number + 1]
        ],
        'posts_per_page' => 1
    ]);
    ?>

    <main class="watch-page">
        <div class="container">
            
            <nav class="watch-nav-top">
                <a href="<?php echo get_permalink( $parent_anime_id ); ?>" class="back-to-anime">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <?php echo get_the_title( $parent_anime_id ); ?>
                </a>
                <span class="current-ep-label"><?php echo esc_html__( 'Episode', 'animewixi' ) . ' ' . esc_html( $episode_number ); ?></span>
            </nav>

            <section class="player-section">
                <div id="artplayer-container" class="video-container"></div>
                
                <div class="server-switcher">
                    <div class="server-label">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 11a9 9 0 0 1 9 9"></path><path d="M4 4a16 16 0 0 1 16 16"></path><circle cx="5" cy="19" r="1"></circle></svg>
                        <?php esc_html_e( 'Switch Server:', 'animewixi' ); ?>
                    </div>
                    <div class="server-list">
                        <?php foreach ( $servers as $index => $server ) : ?>
                            <button class="server-btn <?php echo $index === 0 ? 'active' : ''; ?>" data-url="<?php echo esc_url( $server['url'] ); ?>">
                                <?php echo esc_html( $server['name'] ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <div class="episodes-navigation">
                <?php if ( $prev_ep->have_posts() ) : $prev_ep->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="nav-btn prev-ep"><span><?php esc_html_e( 'Previous Episode', 'animewixi' ); ?></span></a>
                <?php wp_reset_postdata(); endif; ?>

                <?php if ( $next_ep->have_posts() ) : $next_ep->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="nav-btn next-ep"><span><?php esc_html_e( 'Next Episode', 'animewixi' ); ?></span></a>
                <?php wp_reset_postdata(); endif; ?>
            </div>

            <div class="episode-details-grid">
                <div class="ep-info-main">
                    <h1 class="ep-title"><?php the_title(); ?></h1>
                    <div class="ep-description"><?php the_content(); ?></div>
                </div>

                <aside class="download-sidebar">
                    <div class="download-box">
                        <h3><?php esc_html_e( 'Download Episode', 'animewixi' ); ?></h3>
                        <div class="download-links">
                            <?php 
                            if ( ! empty( $downloads_raw ) ) {
                                $dl_lines = explode( "\n", str_replace( "\r", "", $downloads_raw ) );
                                foreach ( $dl_lines as $line ) {
                                    $dl_parts = explode( "|", $line );
                                    if ( count( $dl_parts ) >= 2 ) {
                                        echo '<a href="'.esc_url(trim($dl_parts[1])).'" class="dl-item" target="_blank" rel="nofollow">';
                                        echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>';
                                        echo esc_html(trim($dl_parts[0])) . '</a>';
                                    }
                                }
                            } ?>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- تضمين مكتبة المشغل -->
    <script src="https://cdn.jsdelivr.net/npm/artplayer/dist/artplayer.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const serverBtns = document.querySelectorAll('.server-btn');
        const initialUrl = serverBtns.length > 0 ? serverBtns[0].getAttribute('data-url') : '';
        if (!initialUrl) return;

        const art = new ArtPlayer({
            container: '#artplayer-container',
            url: initialUrl,
            subtitle: {
                url: '<?php echo esc_url($default_sub_url); ?>',
                type: 'vtt',
                style: { color: '#fff', fontSize: '28px' },
                encoding: 'utf-8',
            },
            setting: true,
            settings: [
                <?php if ( ! empty( $subtitle_tracks ) ) : ?>
                {
                    width: 200,
                    html: '<?php esc_html_e( 'Subtitles', 'animewixi' ); ?>',
                    tooltip: '<?php echo esc_html($subtitle_tracks[0]['html']); ?>',
                    selector: <?php echo json_encode( $subtitle_tracks ); ?>,
                    onSelect: function (item) {
                        art.subtitle.url = item.url;
                        return item.html;
                    },
                },
                <?php endif; ?>
            ],
            playbackRate: true,
            aspectRatio: true,
            fullscreen: true,
            theme: '#66fcf1',
            lang: '<?php echo ( is_rtl() ? 'ar' : 'en' ); ?>',
        });

        serverBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                serverBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                art.switchUrl(this.getAttribute('data-url'));
            });
        });

        art.on('video:timeupdate', () => {
    const currentTime = Math.floor(art.video.currentTime);
    const duration = Math.floor(art.video.duration);
    
    localStorage.setItem('aw_watch_<?php echo $post_id; ?>', currentTime);

    // تحديث التاريخ كل 10 ثوانٍ
    if (currentTime % 10 === 0 && currentTime > 0) {
        WatchHistory.saveStep({
            id: '<?php echo $post_id; ?>',
            animeTitle: '<?php echo get_the_title( $parent_anime_id ); ?>',
            epNumber: '<?php echo $episode_number; ?>',
            thumb: '<?php echo get_the_post_thumbnail_url($post_id, "episode-thumb"); ?>',
            url: window.location.href,
            time: currentTime,
            duration: duration
        });
    }
});
        art.once('ready', () => {
            const savedTime = localStorage.getItem('aw_watch_<?php echo $post_id; ?>');
            if (savedTime) art.video.currentTime = savedTime;
        });
    });
    </script>

<?php
endwhile;
get_footer();