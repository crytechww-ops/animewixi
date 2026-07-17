<?php
/**
 * AnimeWixi AJAX Search Logic
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handle AJAX Search Request
 */
function animewixi_ajax_search_handler() {
    // Check security nonce
    check_ajax_referer( 'animewixi_nonce', 'nonce' );

    $query_string = isset( $_GET['query'] ) ? sanitize_text_field( $_GET['query'] ) : '';

    if ( empty( $query_string ) ) {
        wp_send_json_error( 'Empty query' );
    }

    // Search in Anime Post Type
    $args = [
        'post_type'      => 'anime',
        'post_status'    => 'publish',
        'posts_per_page' => 8,
        's'              => $query_string,
    ];

    $search_query = new WP_Query( $args );
    $results = [];

    if ( $search_query->have_posts() ) {
        while ( $search_query->have_posts() ) {
            $search_query->the_post();
            
            // Get Thumbnail or Placeholder
            $thumb = get_the_post_thumbnail_url( get_the_ID(), 'anime-poster' );
            if ( ! $thumb ) {
                $thumb = 'https://via.placeholder.com/300x450?text=No+Poster';
            }

            // Get Year from Meta
            $year = get_post_meta( get_the_ID(), '_anime_year', true );

            $results[] = [
                'id'    => get_the_ID(),
                'title' => get_the_title(),
                'url'   => get_permalink(),
                'thumb' => $thumb,
                'year'  => $year ? esc_html( $year ) : '',
                'type'  => __( 'Anime', 'animewixi' )
            ];
        }
        wp_reset_postdata();
    }

    if ( ! empty( $results ) ) {
        wp_send_json_success( $results );
    } else {
        wp_send_json_error( 'No results found' );
    }

    wp_die(); // Always die at the end of AJAX
}

// Register for Logged in and Logged out users
add_action( 'wp_ajax_animewixi_ajax_search', 'animewixi_ajax_search_handler' );
add_action( 'wp_ajax_nopriv_animewixi_ajax_search', 'animewixi_ajax_search_handler' );