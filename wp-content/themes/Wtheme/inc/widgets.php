<?php
/**
 * AntiGravity Widget Areas
 *
 * Registers sidebar and footer widget areas.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

function antigravity_register_widgets() {

    // Footer column 1 — About
    register_sidebar( [
        'name'          => __( 'Footer: About', UILIBRARY_TEXT ),
        'id'            => 'footer-about',
        'description'   => __( 'Footer left column — about blurb.', UILIBRARY_TEXT ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );

    // Footer column 2 — Quick Links
    register_sidebar( [
        'name'          => __( 'Footer: Quick Links', UILIBRARY_TEXT ),
        'id'            => 'footer-links',
        'description'   => __( 'Footer center column — quick navigation links.', UILIBRARY_TEXT ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );

    // Footer column 3 — Categories
    register_sidebar( [
        'name'          => __( 'Footer: Categories', UILIBRARY_TEXT ),
        'id'            => 'footer-categories',
        'description'   => __( 'Footer right column — component categories.', UILIBRARY_TEXT ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );

    // Optional sidebar for component archive
    register_sidebar( [
        'name'          => __( 'Components Sidebar', UILIBRARY_TEXT ),
        'id'            => 'components-sidebar',
        'description'   => __( 'Sidebar on the components archive page.', UILIBRARY_TEXT ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );
}
add_action( 'widgets_init', 'antigravity_register_widgets' );

