<?php
/**
 * header.php - Pro Modern Version
 * Compatible with layout.css and AnimeWixi Pro UI.
 *
 * @package AnimeWixi
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <meta name="theme-color" content="#0b0c10">
    
    <?php wp_head(); ?>
    
    <style>
        /* وقاية إضافية لضمان عدم تمدد الأيقونات قبل تحميل ملف الـ CSS */
        svg { max-width: 22px; height: auto; vertical-align: middle; }
        .site-title a span { color: var(--primary); }
    </style>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <!-- رابط تخطي للمحتوى لـ Accessibility -->
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'animewixi' ); ?></a>

    <header id="masthead" class="site-header" itemscope itemtype="https://schema.org/WPHeader">
        <div class="container header-container">
            
            <!-- 1. اسم الموقع (براندينج نصي) -->
            <div class="site-branding">
                <h1 class="site-title">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                        <?php 
                        $site_name = get_bloginfo( 'name' );
                        // فحص ذكي لعدم تكرار كلمة Wixi
                        if ( stripos($site_name, 'Wixi') !== false ) {
                            echo esc_html($site_name);
                        } else {
                            echo esc_html($site_name) . '<span>Wixi</span>';
                        }
                        ?>
                    </a>
                </h1>
            </div>

            <!-- 2. القائمة الرئيسية (Desktop) -->
            <nav id="site-navigation" class="main-navigation" itemscope itemtype="https://schema.org/SiteNavigationElement">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                
                <?php
                wp_nav_menu( [
                    'theme_location' => 'main-menu',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                ] );
                ?>
            </nav>

            <!-- 3. أزرار التفاعل (Actions) -->
            <div class="header-actions">
                <!-- زر البحث الذكي -->
                <button id="search-open" class="action-btn" aria-label="<?php esc_attr_e( 'Search', 'animewixi' ); ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </button>

                <?php if ( is_user_logged_in() ) : ?>
                    <!-- زر قائمة المشاهدة للمسجلين -->
                    <a href="<?php echo esc_url( home_url( '/watchlist' ) ); ?>" class="action-btn watchlist-icon" title="<?php esc_attr_e( 'Watchlist', 'animewixi' ); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
                    </a>
                    <!-- صورة البروفايل -->
                    <a href="<?php echo esc_url( get_edit_user_link() ); ?>" class="user-avatar-link">
                        <?php echo get_avatar( get_current_user_id(), 38, '', '', ['class' => 'header-avatar'] ); ?>
                    </a>
                <?php else : ?>
                    <!-- زر الدخول لغير المسجلين -->
                    <a href="<?php echo esc_url( wp_login_url() ); ?>" class="login-btn-pro"><?php esc_html_e( 'Login', 'animewixi' ); ?></a>
                <?php endif; ?>
            </div>

        </div><!-- .container -->

        <!-- غطاء البحث AJAX (Overlay) -->
        <div id="search-overlay" class="search-overlay">
            <div class="container">
                <div class="search-modal-content">
                    <form role="search" method="get" class="ajax-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="search" id="ajax-search-input" class="search-field" placeholder="<?php echo esc_attr_x( 'Search Anime...', 'placeholder', 'animewixi' ); ?>" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" />
                        <div class="search-hint"><?php esc_html_e( 'Press ESC to close', 'animewixi' ); ?></div>
                    </form>
                    <div id="search-results" class="search-results-grid"></div>
                </div>
            </div>
        </div>
    </header>

    <div id="content" class="site-content">