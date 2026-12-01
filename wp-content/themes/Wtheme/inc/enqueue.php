<?php
/**
 * AntiGravity Enqueue Scripts & Styles
 *
 * All stylesheets and JavaScript are loaded here with proper versioning.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

// ── Helper: get file modification time for cache-busting ────────────────────
function antigravity_asset_version( $relative_path ) {
    $abs = ANTIGRAVITY_DIR . $relative_path;
    return file_exists( $abs ) ? filemtime( $abs ) : ANTIGRAVITY_VERSION;
}

// ── Frontend styles & scripts ────────────────────────────────────────────────
function antigravity_enqueue_assets() {

    /* ── Styles ── */
    wp_enqueue_style(
        'antigravity-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'antigravity-main',
        ANTIGRAVITY_URI . '/assets/css/main.css',
        [ 'antigravity-google-fonts' ],
        antigravity_asset_version( '/assets/css/main.css' )
    );

    wp_enqueue_style(
        'antigravity-components',
        ANTIGRAVITY_URI . '/assets/css/components.css',
        [ 'antigravity-main' ],
        antigravity_asset_version( '/assets/css/components.css' )
    );

    wp_enqueue_style(
        'antigravity-animations',
        ANTIGRAVITY_URI . '/assets/css/animations.css',
        [ 'antigravity-main' ],
        antigravity_asset_version( '/assets/css/animations.css' )
    );

    // Prism.js syntax highlighting CSS
    wp_enqueue_style(
        'antigravity-syntax',
        ANTIGRAVITY_URI . '/assets/css/syntax.css',
        [ 'antigravity-main' ],
        antigravity_asset_version( '/assets/css/syntax.css' )
    );

    /* ── Scripts ── */

    // Prism.js (loaded in footer)
    wp_enqueue_script(
        'prismjs',
        ANTIGRAVITY_URI . '/assets/js/prism.js',
        [],
        antigravity_asset_version( '/assets/js/prism.js' ),
        true
    );

    // Main global script
    wp_enqueue_script(
        'antigravity-main',
        ANTIGRAVITY_URI . '/assets/js/main.js',
        [],
        antigravity_asset_version( '/assets/js/main.js' ),
        true
    );

    // Front page GSAP & Animations
    if ( is_front_page() ) {
        wp_enqueue_script(
            'gsap',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
            [],
            '3.12.5',
            true
        );
        wp_enqueue_script(
            'gsap-scrolltrigger',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
            [ 'gsap' ],
            '3.12.5',
            true
        );
        wp_enqueue_script(
            'antigravity-hero-animations',
            ANTIGRAVITY_URI . '/assets/js/hero-animations.js',
            [ 'gsap-scrolltrigger' ],
            antigravity_asset_version( '/assets/js/hero-animations.js' ),
            true
        );
    }

    // Search script
    wp_enqueue_script(
        'antigravity-search',
        ANTIGRAVITY_URI . '/assets/js/search.js',
        [ 'antigravity-main' ],
        antigravity_asset_version( '/assets/js/search.js' ),
        true
    );

    // Filter script (archive page)
    if ( is_post_type_archive( 'animation_component' ) || is_front_page() ) {
        wp_enqueue_script(
            'antigravity-filter',
            ANTIGRAVITY_URI . '/assets/js/filter.js',
            [ 'antigravity-main' ],
            antigravity_asset_version( '/assets/js/filter.js' ),
            true
        );
    }

    // Single component scripts
    if ( is_singular( 'animation_component' ) ) {
        wp_enqueue_script(
            'antigravity-copy-code',
            ANTIGRAVITY_URI . '/assets/js/copy-code.js',
            [],
            antigravity_asset_version( '/assets/js/copy-code.js' ),
            true
        );

        wp_enqueue_script(
            'antigravity-preview',
            ANTIGRAVITY_URI . '/assets/js/preview.js',
            [],
            antigravity_asset_version( '/assets/js/preview.js' ),
            true
        );
    }

    // ── Localize script data ─────────────────────────────────────────────────
    wp_localize_script( 'antigravity-search', 'antigravityAjax', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'antigravity_search_nonce' ),
        'action'   => 'antigravity_search',
        'strings'  => [
            'no_results'  => __( 'No components found.', UILIBRARY_TEXT ),
            'searching'   => __( 'Searching…', UILIBRARY_TEXT ),
            'error'       => __( 'Search error. Please try again.', UILIBRARY_TEXT ),
        ],
    ] );

    wp_localize_script( 'antigravity-main', 'antigravityData', [
        'theme_uri'     => ANTIGRAVITY_URI,
        'is_rtl'        => is_rtl() ? 'true' : 'false',
        'copy_success'  => __( 'Copied!', UILIBRARY_TEXT ),
        'copy_error'    => __( 'Copy failed.', UILIBRARY_TEXT ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'antigravity_enqueue_assets' );

// ── Admin styles ─────────────────────────────────────────────────────────────
function antigravity_admin_styles( $hook ) {
    if ( in_array( $hook, [ 'post.php', 'post-new.php' ] ) ) {
        wp_enqueue_style(
            'antigravity-admin',
            ANTIGRAVITY_URI . '/assets/css/admin.css',
            [],
            ANTIGRAVITY_VERSION
        );
    }
}
add_action( 'admin_enqueue_scripts', 'antigravity_admin_styles' );

