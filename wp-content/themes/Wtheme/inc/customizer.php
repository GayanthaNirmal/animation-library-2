<?php
/**
 * AntiGravity Customizer Options
 *
 * Registers Customizer panels, sections, settings, and controls.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

function antigravity_customizer( WP_Customize_Manager $wp_customize ) {

    // ── Panel: AntiGravity Theme ─────────────────────────────────────────────
    $wp_customize->add_panel( 'antigravity_panel', [
        'title'    => __( 'AntiGravity Theme', UILIBRARY_TEXT ),
        'priority' => 30,
    ] );

    /* ── Section: Colors ─────────────────────────────────────────────────── */
    $wp_customize->add_section( 'antigravity_colors', [
        'title'    => __( 'Colors', UILIBRARY_TEXT ),
        'panel'    => 'antigravity_panel',
        'priority' => 10,
    ] );

    $color_settings = [
        'accent_color'     => [ 'label' => __( 'Accent Color (Purple)', UILIBRARY_TEXT ),   'default' => '#7c3aed' ],
        'accent_alt_color' => [ 'label' => __( 'Accent Alt Color (Cyan)', UILIBRARY_TEXT ),  'default' => '#06b6d4' ],
        'bg_color'         => [ 'label' => __( 'Background Color', UILIBRARY_TEXT ),         'default' => '#0a0a0f' ],
        'surface_color'    => [ 'label' => __( 'Surface Color', UILIBRARY_TEXT ),            'default' => '#13131a' ],
        'card_color'       => [ 'label' => __( 'Card Color', UILIBRARY_TEXT ),               'default' => '#1a1a24' ],
        'text_color'       => [ 'label' => __( 'Text Color', UILIBRARY_TEXT ),               'default' => '#e2e8f0' ],
        'text_muted_color' => [ 'label' => __( 'Muted Text Color', UILIBRARY_TEXT ),         'default' => '#94a3b8' ],
    ];

    foreach ( $color_settings as $key => $args ) {
        $wp_customize->add_setting( 'antigravity_' . $key, [
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'antigravity_' . $key, [
            'label'   => $args['label'],
            'section' => 'antigravity_colors',
        ] ) );
    }

    /* ── Section: Hero ───────────────────────────────────────────────────── */
    $wp_customize->add_section( 'antigravity_hero', [
        'title'    => __( 'Hero Section', UILIBRARY_TEXT ),
        'panel'    => 'antigravity_panel',
        'priority' => 20,
    ] );

    $wp_customize->add_setting( 'antigravity_hero_headline', [
        'default'           => __( 'Beautiful Animations,\nFree to Copy.', UILIBRARY_TEXT ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'antigravity_hero_headline', [
        'type'    => 'textarea',
        'label'   => __( 'Hero Headline', UILIBRARY_TEXT ),
        'section' => 'antigravity_hero',
    ] );

    $wp_customize->add_setting( 'antigravity_hero_subtext', [
        'default'           => __( 'Browse, preview, and copy free CSS, JS & HTML animation components. No sign-up required.', UILIBRARY_TEXT ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'antigravity_hero_subtext', [
        'type'    => 'textarea',
        'label'   => __( 'Hero Sub-text', UILIBRARY_TEXT ),
        'section' => 'antigravity_hero',
    ] );

    $wp_customize->add_setting( 'antigravity_hero_cta_text', [
        'default'           => __( 'Browse Components', UILIBRARY_TEXT ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'antigravity_hero_cta_text', [
        'type'  => 'text',
        'label' => __( 'CTA Button Text', UILIBRARY_TEXT ),
        'section' => 'antigravity_hero',
    ] );

    /* ── Section: About Page ─────────────────────────────────────────────── */
    $wp_customize->add_section( 'antigravity_about', [
        'title'    => __( 'About Page', UILIBRARY_TEXT ),
        'panel'    => 'antigravity_panel',
        'priority' => 30,
    ] );

    $about_fields = [
        'about_name'    => [ 'type' => 'text',     'label' => __( 'Your Name', UILIBRARY_TEXT ),       'default' => 'Your Name' ],
        'about_role'    => [ 'type' => 'text',     'label' => __( 'Your Role', UILIBRARY_TEXT ),       'default' => 'Frontend Developer & Designer' ],
        'about_bio'     => [ 'type' => 'textarea', 'label' => __( 'Your Bio', UILIBRARY_TEXT ),        'default' => 'I create beautiful web animations and share them freely with the community.' ],
        'about_github'  => [ 'type' => 'url',      'label' => __( 'GitHub URL', UILIBRARY_TEXT ),     'default' => 'https://github.com/yourusername' ],
        'about_twitter' => [ 'type' => 'url',      'label' => __( 'Twitter/X URL', UILIBRARY_TEXT ),  'default' => 'https://twitter.com/yourusername' ],
        'about_linkedin'=> [ 'type' => 'url',      'label' => __( 'LinkedIn URL', UILIBRARY_TEXT ),   'default' => '' ],
        'about_avatar'  => [ 'type' => 'url',      'label' => __( 'Avatar Image URL', UILIBRARY_TEXT ),'default' => '' ],
    ];

    foreach ( $about_fields as $key => $args ) {
        $sanitize = 'url' === $args['type'] ? 'esc_url_raw' : ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' );
        $wp_customize->add_setting( 'antigravity_' . $key, [
            'default'           => $args['default'] ?? '',
            'sanitize_callback' => $sanitize,
        ] );
        $type = $args['type'] === 'url' ? 'text' : $args['type'];
        $wp_customize->add_control( 'antigravity_' . $key, [
            'type'    => $type,
            'label'   => $args['label'],
            'section' => 'antigravity_about',
        ] );
    }

    /* ── Section: Donate Page ────────────────────────────────────────────── */
    $wp_customize->add_section( 'antigravity_donate', [
        'title'    => __( 'Donate Page', UILIBRARY_TEXT ),
        'panel'    => 'antigravity_panel',
        'priority' => 40,
    ] );

    $donate_fields = [
        'donate_bmc_url'   => [ 'label' => __( 'Buy Me a Coffee URL', UILIBRARY_TEXT ), 'default' => '' ],
        'donate_paypal_url'=> [ 'label' => __( 'PayPal Donation URL', UILIBRARY_TEXT ), 'default' => '' ],
        'donate_kofi_url'  => [ 'label' => __( 'Ko-fi URL', UILIBRARY_TEXT ),           'default' => '' ],
        'donate_message'   => [ 'label' => __( 'Donate Page Message', UILIBRARY_TEXT ),  'default' => 'If AntiGravity saved you time or sparked inspiration, consider buying me a coffee!' ],
    ];

    foreach ( $donate_fields as $key => $args ) {
        $wp_customize->add_setting( 'antigravity_' . $key, [
            'default'           => $args['default'],
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'antigravity_' . $key, [
            'type'    => 'text',
            'label'   => $args['label'],
            'section' => 'antigravity_donate',
        ] );
    }

    /* ── Section: Footer ─────────────────────────────────────────────────── */
    $wp_customize->add_section( 'antigravity_footer', [
        'title'    => __( 'Footer', UILIBRARY_TEXT ),
        'panel'    => 'antigravity_panel',
        'priority' => 50,
    ] );

    $wp_customize->add_setting( 'antigravity_footer_about', [
        'default'           => __( 'AntiGravity is a free animation component library for developers and designers.', UILIBRARY_TEXT ),
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 'antigravity_footer_about', [
        'type'    => 'textarea',
        'label'   => __( 'Footer About Blurb', UILIBRARY_TEXT ),
        'section' => 'antigravity_footer',
    ] );

    $wp_customize->add_setting( 'antigravity_footer_copyright', [
        'default'           => sprintf( __( '© %s AntiGravity. All rights reserved.', UILIBRARY_TEXT ), date( 'Y' ) ),
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'antigravity_footer_copyright', [
        'type'    => 'text',
        'label'   => __( 'Copyright Text', UILIBRARY_TEXT ),
        'section' => 'antigravity_footer',
    ] );
}
add_action( 'customize_register', 'antigravity_customizer' );

// ── Output dynamic CSS variables from Customizer ─────────────────────────────
function antigravity_customizer_css() {
    $accent     = get_theme_mod( 'antigravity_accent_color',     '#7c3aed' );
    $accent_alt = get_theme_mod( 'antigravity_accent_alt_color', '#06b6d4' );
    $bg         = get_theme_mod( 'antigravity_bg_color',         '#0a0a0f' );
    $surface    = get_theme_mod( 'antigravity_surface_color',    '#13131a' );
    $card       = get_theme_mod( 'antigravity_card_color',       '#1a1a24' );
    $text       = get_theme_mod( 'UILIBRARY_TEXT_color',       '#e2e8f0' );
    $text_muted = get_theme_mod( 'UILIBRARY_TEXT_muted_color', '#94a3b8' );
    ?>
    <style id="antigravity-customizer-css">
        :root {
            --color-bg:         <?php echo esc_attr( $bg ); ?>;
            --color-surface:    <?php echo esc_attr( $surface ); ?>;
            --color-card:       <?php echo esc_attr( $card ); ?>;
            --color-accent:     <?php echo esc_attr( $accent ); ?>;
            --color-accent-alt: <?php echo esc_attr( $accent_alt ); ?>;
            --color-text:       <?php echo esc_attr( $text ); ?>;
            --color-text-muted: <?php echo esc_attr( $text_muted ); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'antigravity_customizer_css' );

