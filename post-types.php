<?php
/**
 * Register Custom Post Types and Taxonomies
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register Taxonomies
 */
function animewixi_register_taxonomies() {
    
    // Taxonomy: Genres (الأصناف)
    register_taxonomy( 'genre', [ 'anime' ], [
        'hierarchical'      => true,
        'labels'            => [
            'name'              => _x( 'Genres', 'taxonomy general name', 'animewixi' ),
            'singular_name'     => _x( 'Genre', 'taxonomy singular name', 'animewixi' ),
            'search_items'      => __( 'Search Genres', 'animewixi' ),
            'all_items'         => __( 'All Genres', 'animewixi' ),
            'edit_item'         => __( 'Edit Genre', 'animewixi' ),
            'update_item'       => __( 'Update Genre', 'animewixi' ),
            'add_new_item'      => __( 'Add New Genre', 'animewixi' ),
            'new_item_name'     => __( 'New Genre Name', 'animewixi' ),
            'menu_name'         => __( 'Genres', 'animewixi' ),
        ],
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => [ 'slug' => 'genre' ],
        'show_in_rest'      => true,
    ]);

    // Taxonomy: Season (الموسم)
    register_taxonomy( 'anime_season', [ 'anime' ], [
        'hierarchical'      => false,
        'labels'            => [
            'name'              => _x( 'Seasons', 'taxonomy general name', 'animewixi' ),
            'singular_name'     => _x( 'Season', 'taxonomy singular name', 'animewixi' ),
            'menu_name'         => __( 'Seasons', 'animewixi' ),
        ],
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ]);

    // Taxonomy: Status (الحالة: مستمر، منتهي)
    register_taxonomy( 'anime_status', [ 'anime' ], [
        'hierarchical'      => true,
        'labels'            => [
            'name'              => _x( 'Status', 'taxonomy general name', 'animewixi' ),
            'singular_name'     => _x( 'Status', 'taxonomy singular name', 'animewixi' ),
            'menu_name'         => __( 'Status', 'animewixi' ),
        ],
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ]);
}
add_action( 'init', 'animewixi_register_taxonomies', 0 );

/**
 * Register Post Types
 */
function animewixi_register_post_types() {

    // Post Type: Anime
    register_post_type( 'anime', [
        'label'               => __( 'Anime', 'animewixi' ),
        'description'         => __( 'Anime Database', 'animewixi' ),
        'labels'              => [
            'name'                => _x( 'Anime', 'Post Type General Name', 'animewixi' ),
            'singular_name'       => _x( 'Anime', 'Post Type Singular Name', 'animewixi' ),
            'menu_name'           => __( 'Anime', 'animewixi' ),
            'all_items'           => __( 'All Anime', 'animewixi' ),
            'add_new_item'        => __( 'Add New Anime', 'animewixi' ),
            'add_new'             => __( 'Add New', 'animewixi' ),
            'edit_item'           => __( 'Edit Anime', 'animewixi' ),
            'view_item'           => __( 'View Anime', 'animewixi' ),
        ],
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'comments', 'custom-fields' ],
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-video-alt3',
        'show_in_nav_menus'   => true,
        'can_export'          => true,
        'has_archive'         => true,
        'exclude_from_search' => false,
        'publicly_queryable'  => true,
        'capability_type'     => 'post',
        'show_in_rest'        => true,
        'rewrite'             => [ 'slug' => 'anime' ],
    ]);

    // Post Type: Episodes
    register_post_type( 'episode', [
        'label'               => __( 'Episodes', 'animewixi' ),
        'labels'              => [
            'name'                => _x( 'Episodes', 'Post Type General Name', 'animewixi' ),
            'singular_name'       => _x( 'Episode', 'Post Type Singular Name', 'animewixi' ),
            'menu_name'           => __( 'Episodes', 'animewixi' ),
        ],
        'supports'            => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'public'              => true,
        'show_ui'             => true,
        'menu_icon'           => 'dashicons-controls-play',
        'has_archive'         => false,
        'show_in_rest'        => true,
        'rewrite'             => [ 'slug' => 'episode' ],
    ]);
}
add_action( 'init', 'animewixi_register_post_types', 0 );