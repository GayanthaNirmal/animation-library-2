<?php
/**
 * AntiGravity Security Hardening
 *
 * Removes version numbers, disables unnecessary features, and adds
 * basic security headers.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

// ── Remove WordPress version number from <head> ──────────────────────────────
remove_action( 'wp_head', 'wp_generator' );

// ── Remove version from script/style query strings ──────────────────────────
function antigravity_remove_version_from_assets( $src ) {
    if ( strpos( $src, 'ver=' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}
add_filter( 'style_loader_src',  'antigravity_remove_version_from_assets' );
add_filter( 'script_loader_src', 'antigravity_remove_version_from_assets' );

// ── Disable XML-RPC ──────────────────────────────────────────────────────────
add_filter( 'xmlrpc_enabled', '__return_false' );

// ── Remove X-Pingback header ─────────────────────────────────────────────────
add_filter( 'wp_headers', function( $headers ) {
    unset( $headers['X-Pingback'] );
    return $headers;
} );

// ── Disable file editing in admin ────────────────────────────────────────────
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
    define( 'DISALLOW_FILE_EDIT', true );
}

// ── Remove RSD link ──────────────────────────────────────────────────────────
remove_action( 'wp_head', 'rsd_link' );

// ── Remove wlwmanifest link ──────────────────────────────────────────────────
remove_action( 'wp_head', 'wlwmanifest_link' );

// ── Remove shortlink ─────────────────────────────────────────────────────────
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// ── Disable REST API user enumeration ────────────────────────────────────────
add_filter( 'rest_endpoints', function( $endpoints ) {
    if ( ! current_user_can( 'edit_posts' ) ) {
        unset( $endpoints['/wp/v2/users'] );
        unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );

// ── Limit login attempts by adding nonce to login form (basic) ───────────────
// Note: For production, use a dedicated plugin like Limit Login Attempts Reloaded.

// ── Prevent user enumeration via author archives ─────────────────────────────
function antigravity_prevent_user_enum() {
    if ( ! is_admin() && isset( $_GET['author'] ) && is_numeric( $_GET['author'] ) ) {
        wp_redirect( home_url(), 301 );
        exit;
    }
}
add_action( 'init', 'antigravity_prevent_user_enum' );

// ── Add security headers ─────────────────────────────────────────────────────
function antigravity_security_headers() {
    if ( ! headers_sent() ) {
        header( 'X-Content-Type-Options: nosniff' );
        header( 'X-Frame-Options: SAMEORIGIN' );
        header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    }
}
add_action( 'send_headers', 'antigravity_security_headers' );

// ── Sanitize uploaded file types ─────────────────────────────────────────────
function antigravity_allowed_mimes( $mimes ) {
    // Add webp support if not present
    $mimes['webp'] = 'image/webp';
    return $mimes;
}
add_filter( 'upload_mimes', 'antigravity_allowed_mimes' );
