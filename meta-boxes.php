<?php
/**
 * AnimeWixi Unified Meta Boxes
 * Handles Anime details (Banner, Score, etc.) and Episode data (Servers, Subtitles).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. Register Meta Boxes
 */
function animewixi_register_all_meta_boxes() {
    // صندوق معلومات الأنمي
    add_meta_box(
        'anime_details_box',
        __( 'Anime Information', 'animewixi' ),
        'animewixi_anime_fields_callback',
        'anime',
        'normal',
        'high'
    );

    // صندوق معلومات الحلقة
    add_meta_box(
        'episode_details_box',
        __( 'Episode Player & Data', 'animewixi' ),
        'animewixi_episode_fields_callback',
        'episode',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'animewixi_register_all_meta_boxes' );

/**
 * 2. Anime Fields (Banner, Score, Year, Studio)
 */
function animewixi_anime_fields_callback( $post ) {
    wp_nonce_field( 'aw_meta_nonce_action', 'aw_meta_nonce_field' );

    $score  = get_post_meta( $post->ID, '_anime_score', true );
    $year   = get_post_meta( $post->ID, '_anime_year', true );
    $studio = get_post_meta( $post->ID, '_anime_studio', true );
    $banner = get_post_meta( $post->ID, '_anime_banner', true );

    ?>
    <div class="aw-meta-wrapper">
        <p><strong><?php _e('التقييم (مثال: 8.5):', 'animewixi'); ?></strong></p>
        <input type="text" name="anime_score" value="<?php echo esc_attr($score); ?>" class="widefat">

        <p><strong><?php _e('سنة الإنتاج:', 'animewixi'); ?></strong></p>
        <input type="number" name="anime_year" value="<?php echo esc_attr($year); ?>" class="widefat">

        <p><strong><?php _e('الاستوديو:', 'animewixi'); ?></strong></p>
        <input type="text" name="anime_studio" value="<?php echo esc_attr($studio); ?>" class="widefat">

        <p><strong><?php _e('رابط البانر (للحاسوب فقط):', 'animewixi'); ?></strong></p>
        <input type="text" name="anime_banner" value="<?php echo esc_attr($banner); ?>" class="widefat" placeholder="https://site.com/banner.jpg">
        <p class="description">يستخدم في السلايدر وفي خلفية صفحة الأنمي.</p>
    </div>
    <?php
}

/**
 * 3. Episode Fields (Anime Parent, Number, Servers, Subtitles, Downloads)
 */
function animewixi_episode_fields_callback( $post ) {
    $parent_anime = get_post_meta( $post->ID, '_parent_anime', true );
    $ep_number    = get_post_meta( $post->ID, '_episode_number', true );
    $servers      = get_post_meta( $post->ID, '_video_servers', true );
    $subtitles    = get_post_meta( $post->ID, '_subtitle_tracks', true );
    $downloads    = get_post_meta( $post->ID, '_download_links', true );

    ?>
    <div class="aw-meta-wrapper">
        <p><strong><?php _e('اختر الأنمي التابع له:', 'animewixi'); ?></strong></p>
        <select name="parent_anime" class="widefat">
            <option value=""><?php _e('-- اختر الأنمي --', 'animewixi'); ?></option>
            <?php
            $animes = get_posts(['post_type' => 'anime', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC']);
            foreach ( $animes as $anime ) {
                echo '<option value="' . $anime->ID . '" ' . selected( $parent_anime, $anime->ID, false ) . '>' . esc_html( $anime->post_title ) . '</option>';
            }
            ?>
        </select>

        <p><strong><?php _e('رقم الحلقة:', 'animewixi'); ?></strong></p>
        <input type="number" name="episode_number" value="<?php echo esc_attr($ep_number); ?>" class="widefat">

        <p><strong><?php _e('سيرفرات المشاهدة (الاسم|الرابط):', 'animewixi'); ?></strong></p>
        <textarea name="video_servers" rows="4" class="widefat" placeholder="ServerName|URL"><?php echo esc_textarea($servers); ?></textarea>

        <p><strong><?php _e('ملفات الترجمة (اللغة|الرابط):', 'animewixi'); ?></strong></p>
        <textarea name="subtitle_tracks" rows="4" class="widefat" placeholder="Arabic|URL"><?php echo esc_textarea($subtitles); ?></textarea>

        <p><strong><?php _e('روابط التحميل (الجودة|الرابط):', 'animewixi'); ?></strong></p>
        <textarea name="download_links" rows="3" class="widefat" placeholder="1080p|URL"><?php echo esc_textarea($downloads); ?></textarea>
    </div>
    <?php
}

/**
 * 4. Universal Save Function
 */
function animewixi_save_all_meta( $post_id ) {
    // التحقق من الأمان
    if ( ! isset( $_POST['aw_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['aw_meta_nonce_field'], 'aw_meta_nonce_action' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    // قائمة الحقول المطلوب حفظها
    $fields = [
        'anime_score'     => '_anime_score',
        'anime_year'      => '_anime_year',
        'anime_studio'    => '_anime_studio',
        'anime_banner'    => '_anime_banner',
        'parent_anime'    => '_parent_anime',
        'episode_number'  => '_episode_number',
        'video_servers'   => '_video_servers',
        'subtitle_tracks' => '_subtitle_tracks',
        'download_links'  => '_download_links',
    ];

    foreach ( $fields as $key => $meta_key ) {
        if ( isset( $_POST[$key] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_textarea_field( $_POST[$key] ) );
        }
    }
}
add_action( 'save_post', 'animewixi_save_all_meta' );