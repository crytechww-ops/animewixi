<?php
/**
 * AnimeWixi Watchlist Logic
 * Handles adding/removing anime from user watchlist via AJAX.
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handle AJAX Toggle Watchlist
 */
function animewixi_toggle_watchlist_handler() {
    // التحقق من الأمان (Nonce)
    check_ajax_referer( 'animewixi_nonce', 'nonce' );

    if ( ! is_user_logged_in() ) {
        wp_send_json_error( [ 'message' => __( 'Please login first', 'animewixi' ) ] );
    }

    $anime_id = isset( $_POST['anime_id'] ) ? intval( $_POST['anime_id'] ) : 0;
    $user_id  = get_current_user_id();

    if ( ! $anime_id || get_post_type( $anime_id ) !== 'anime' ) {
        wp_send_json_error( [ 'message' => __( 'Invalid Anime ID', 'animewixi' ) ] );
    }

    // جلب القائمة الحالية للمستخدم
    $watchlist = get_user_meta( $user_id, '_aw_watchlist', true );
    if ( ! is_array( $watchlist ) ) {
        $watchlist = [];
    }

    $status = '';
    if ( ( $key = array_search( $anime_id, $watchlist ) ) !== false ) {
        // إذا كان موجوداً، نقوم بحذفه
        unset( $watchlist[$key] );
        $status = 'removed';
        $message = __( 'Removed from Watchlist', 'animewixi' );
    } else {
        // إذا لم يكن موجوداً، نقوم بإضافته
        $watchlist[] = $anime_id;
        $status = 'added';
        $message = __( 'Added to Watchlist', 'animewixi' );
    }

    // تحديث البيانات في قاعدة البيانات
    update_user_meta( $user_id, '_aw_watchlist', array_values( $watchlist ) );

    wp_send_json_success([
        'status'  => $status,
        'message' => $message,
        'label'   => ( $status === 'added' ) ? __( 'In Watchlist', 'animewixi' ) : __( 'Add to Watchlist', 'animewixi' )
    ]);

    wp_die();
}
add_action( 'wp_ajax_animewixi_toggle_watchlist', 'animewixi_toggle_watchlist_handler' );

/**
 * Helper function to check if anime is in user watchlist
 */
function animewixi_is_in_watchlist( $anime_id ) {
    if ( ! is_user_logged_in() ) return false;
    
    $watchlist = get_user_meta( get_current_user_id(), '_aw_watchlist', true );
    if ( ! is_array( $watchlist ) ) return false;

    return in_array( $anime_id, $watchlist );
}