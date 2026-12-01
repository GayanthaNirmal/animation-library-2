<?php
/**
 * AntiGravity Hooks
 *
 * Central place for all add_action() and add_filter() calls
 * that don't belong to other include files.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

// ── Body class additions ─────────────────────────────────────────────────────
function antigravity_body_classes( $classes ) {
    $classes[] = 'antigravity-theme';

    if ( is_singular( 'animation_component' ) ) {
        $classes[] = 'is-component-single';
    }

    if ( is_post_type_archive( 'animation_component' ) ) {
        $classes[] = 'is-component-archive';
    }

    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }

    return $classes;
}
add_filter( 'body_class', 'antigravity_body_classes' );

// ── Custom excerpt length ────────────────────────────────────────────────────
add_filter( 'excerpt_length', function() {
    return 25;
} );

// ── Custom excerpt more string ───────────────────────────────────────────────
add_filter( 'excerpt_more', function() {
    return '&hellip;';
} );

// ── Title separator ──────────────────────────────────────────────────────────
add_filter( 'document_title_separator', function() {
    return '·';
} );

// ── Add SEO meta tags to head ────────────────────────────────────────────────
add_action( 'wp_head', 'antigravity_meta_tags', 5 );

// ── Remove emoji scripts (performance) ──────────────────────────────────────
remove_action( 'wp_head',             'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles',     'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles',  'print_emoji_styles' );
remove_filter( 'the_content_feed',    'wp_staticize_emoji' );
remove_filter( 'comment_text_rss',    'wp_staticize_emoji' );
remove_filter( 'wp_mail',             'wp_staticize_emoji_for_email' );
add_filter( 'tiny_mce_plugins', function( $plugins ) {
    return array_diff( $plugins, [ 'wpemoji' ] );
} );

// ── Modify search to include animation_component CPT ────────────────────────
function antigravity_search_includes_cpt( $query ) {
    if ( $query->is_search() && ! is_admin() && $query->is_main_query() ) {
        $query->set( 'post_type', [ 'post', 'page', 'animation_component' ] );
    }
    return $query;
}
add_action( 'pre_get_posts', 'antigravity_search_includes_cpt' );

// ── Set default CPT archive posts per page ───────────────────────────────────
function antigravity_archive_posts_per_page( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'animation_component' ) ) {
        $query->set( 'posts_per_page', 12 );
    }
    return $query;
}
add_action( 'pre_get_posts', 'antigravity_archive_posts_per_page' );

// ── Flush rewrite rules when switching theme ─────────────────────────────────
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

// ── Allow SVG uploads in media library ──────────────────────────────────────
add_filter( 'upload_mimes', function( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
} );

// ── Add async/defer to specific scripts ─────────────────────────────────────
function antigravity_script_attributes( $tag, $handle ) {
    $defer_scripts = [ 'antigravity-filter', 'antigravity-search', 'antigravity-preview' ];
    if ( in_array( $handle, $defer_scripts ) ) {
        $tag = str_replace( '<script ', '<script defer ', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'antigravity_script_attributes', 10, 2 );

// ── Wrap oEmbed in a responsive container ────────────────────────────────────
add_filter( 'embed_oembed_html', function( $html ) {
    return '<div class="responsive-video">' . $html . '</div>';
} );

// ── Add custom image sizes to Customizer media chooser ──────────────────────
add_filter( 'image_size_names_choose', function( $sizes ) {
    return array_merge( $sizes, [
        'component-card'   => __( 'Component Card', UILIBRARY_TEXT ),
        'component-single' => __( 'Component Single', UILIBRARY_TEXT ),
    ] );
} );

