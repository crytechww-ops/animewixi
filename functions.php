<?php
/**
 * AnimeWixi Functions and definitions
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Basic Theme Setup
 */
function animewixi_setup() {
    // Make theme available for translation.
    load_theme_textdomain( 'animewixi', get_template_directory() . '/languages' );

    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Set standard image sizes for Anime Posters and Episodes
    add_image_size( 'anime-poster', 300, 450, true ); // 2:3 Ratio
    add_image_size( 'episode-thumb', 640, 360, true ); // 16:9 Ratio

    // Switch default core markup for search form, comment form, and comments to output valid HTML5.
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Register Navigation Menus
    register_nav_menus([
        'main-menu' => esc_html__( 'Primary Menu', 'animewixi' ),
        'footer-menu' => esc_html__( 'Footer Menu', 'animewixi' ),
    ]);
}
add_action( 'after_setup_theme', 'animewixi_setup' );

/**
 * Enqueue scripts and styles.
 */
function animewixi_scripts() {
    // 1. ملف التنسيق الأساسي (الريست)
    wp_enqueue_style( 'animewixi-style', get_stylesheet_uri(), [], '1.0.0' );

    // 2. دعم اللغة العربية تلقائياً
    if ( is_rtl() ) {
        wp_enqueue_style( 'animewixi-rtl', get_template_directory_uri() . '/rtl.css', [ 'animewixi-style' ], '1.0.0' );
    }

    // 3. الخطوط والخطوط العامة للموقع
    wp_enqueue_style( 'animewixi-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap', [], null );
    wp_enqueue_style( 'animewixi-layout', get_template_directory_uri() . '/assets/css/layout.css', [], '1.0.0' );
    wp_enqueue_style( 'animewixi-navigation', get_template_directory_uri() . '/assets/css/navigation.css', [], '1.0.0' );

    // 4. تنسيقات الصفحة الرئيسية (السلايدر والتاريخ)
    if ( is_front_page() || is_home() ) {
        wp_enqueue_style( 'animewixi-slider', get_template_directory_uri() . '/assets/css/home-slider.css', [], '1.0.0' );
        wp_enqueue_style( 'animewixi-history-css', get_template_directory_uri() . '/assets/css/history.css', [], '1.0.0' );
    }

    // 5. تنسيقات صفحة الأنمي الفردية (هذا السطر كان مفقوداً عندك)
    if ( is_singular( 'anime' ) ) {
        wp_enqueue_style( 'animewixi-single-anime', get_template_directory_uri() . '/assets/css/single-anime.css', [], '1.0.0' );
    }

    // 6. تنسيقات صفحة المشاهدة
    if ( is_singular( 'episode' ) ) {
        wp_enqueue_style( 'animewixi-watch-page', get_template_directory_uri() . '/assets/css/watch-page.css', [], '1.0.0' );
    }

    // 7. ملفات الجافاسكريبت
    wp_enqueue_script( 'animewixi-main', get_template_directory_uri() . '/assets/js/main.js', [], '1.0.0', true );
    wp_enqueue_script( 'animewixi-history', get_template_directory_uri() . '/assets/js/history.js', [], '1.0.0', true );

    // تمرير البيانات لـ AJAX
    wp_localize_script( 'animewixi-main', 'animewixiData', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'is_rtl'   => is_rtl(),
        'nonce'    => wp_create_nonce( 'animewixi_nonce' )
    ]);
}
// تأكد من وجود هذا السطر مرة واحدة فقط
add_action( 'wp_enqueue_scripts', 'animewixi_scripts' );

/**
 * Set Content Width
 */
function animewixi_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'animewixi_content_width', 1200 );
}
add_action( 'after_setup_theme', 'animewixi_content_width', 0 );

/**
 * Clean up WordPress Head for Performance
 */
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/meta-boxes.php';
require get_template_directory() . '/inc/ajax-search.php';
require get_template_directory() . '/inc/watchlist.php';
