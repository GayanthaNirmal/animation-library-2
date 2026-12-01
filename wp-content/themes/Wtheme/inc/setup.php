<?php
/**
 * AntiGravity Theme Setup
 *
 * Registers theme supports, menus, image sizes, and initial pages.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

function antigravity_setup() {

    // ── Load text domain ─────────────────────────────────────────────────────
    load_theme_textdomain( UILIBRARY_TEXT, ANTIGRAVITY_DIR . '/languages' );

    // ── Theme supports ───────────────────────────────────────────────────────
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
    ] );
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );

    // ── Image sizes ──────────────────────────────────────────────────────────
    set_post_thumbnail_size( 800, 500, true );
    add_image_size( 'component-card',   400, 280, true );
    add_image_size( 'component-single', 1200, 675, true );
    add_image_size( 'component-thumb',  200, 150, true );

    // ── Navigation menus ─────────────────────────────────────────────────────
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', UILIBRARY_TEXT ),
        'footer'   => __( 'Footer Navigation',  UILIBRARY_TEXT ),
        'social'   => __( 'Social Links',       UILIBRARY_TEXT ),
    ] );
}
add_action( 'after_setup_theme', 'antigravity_setup' );

// ── Content width ────────────────────────────────────────────────────────────
function antigravity_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'antigravity_content_width', 1200 );
}
add_action( 'after_setup_theme', 'antigravity_content_width', 0 );

// ── Create default pages on theme activation ─────────────────────────────────
function antigravity_create_default_pages() {
    $pages = [
        [
            'title'   => __( 'About', UILIBRARY_TEXT ),
            'slug'    => 'about',
            'template' => 'page-about.php',
            'content' => __( 'About page content goes here.', UILIBRARY_TEXT ),
        ],
        [
            'title'   => __( 'Donate', UILIBRARY_TEXT ),
            'slug'    => 'donate',
            'template' => 'page-donate.php',
            'content' => __( 'Donate page content goes here.', UILIBRARY_TEXT ),
        ],
        [
            'title'   => __( 'Terms and Conditions', UILIBRARY_TEXT ),
            'slug'    => 'terms-and-conditions',
            'template' => '',
            'content' => antigravity_terms_placeholder(),
        ],
        [
            'title'   => __( 'Privacy Policy', UILIBRARY_TEXT ),
            'slug'    => 'privacy-policy',
            'template' => '',
            'content' => antigravity_privacy_placeholder(),
        ],
    ];

    foreach ( $pages as $page_data ) {
        $existing = get_page_by_path( $page_data['slug'] );
        if ( ! $existing ) {
            $page_id = wp_insert_post( [
                'post_title'   => $page_data['title'],
                'post_name'    => $page_data['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => $page_data['content'],
            ] );
            if ( ! empty( $page_data['template'] ) && ! is_wp_error( $page_id ) ) {
                update_post_meta( $page_id, '_wp_page_template', $page_data['template'] );
            }
        }
    }
}
add_action( 'after_switch_theme', 'antigravity_create_default_pages' );

function antigravity_terms_placeholder() {
    return '<h2>Terms and Conditions</h2>
<p>Last updated: ' . date( 'F j, Y' ) . '</p>
<p>Welcome to AntiGravity. By using this website, you agree to these terms.</p>
<h3>Use of Content</h3>
<p>All animation code and components on this site are free to use in personal and commercial projects. Attribution is appreciated but not required.</p>
<h3>Intellectual Property</h3>
<p>The AntiGravity theme, design, and original content are owned by the site author. Copying the site design without permission is prohibited.</p>
<h3>Disclaimer</h3>
<p>This website is provided "as is" without any warranties of any kind. We are not responsible for any issues arising from the use of code found on this site.</p>
<h3>Changes to Terms</h3>
<p>We reserve the right to modify these terms at any time. Continued use of the site constitutes acceptance of the new terms.</p>
<h3>Contact</h3>
<p>If you have any questions about these terms, please contact us through the contact page.</p>';
}

function antigravity_privacy_placeholder() {
    return '<h2>Privacy Policy</h2>
<p>Last updated: ' . date( 'F j, Y' ) . '</p>
<p>Your privacy is important to us. This policy explains how AntiGravity collects and uses your information.</p>
<h3>Information We Collect</h3>
<p>We may collect anonymous usage data through analytics tools to improve the site experience. We do not collect personally identifiable information without your consent.</p>
<h3>Cookies</h3>
<p>This site may use cookies for session management and analytics. You can disable cookies in your browser settings, though this may affect site functionality.</p>
<h3>Third-Party Services</h3>
<p>We may use third-party services such as Google Analytics, Buy Me a Coffee, and PayPal. These services have their own privacy policies.</p>
<h3>Data Security</h3>
<p>We take reasonable precautions to protect your data, but no internet transmission is 100% secure.</p>
<h3>Your Rights</h3>
<p>You have the right to request access to, correction of, or deletion of your personal data. Contact us for such requests.</p>
<h3>Contact</h3>
<p>Questions about this Privacy Policy? Contact us through the website contact page.</p>';
}

