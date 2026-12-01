<?php
/**
 * AntiGravity Theme - Global Header
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( ANTIGRAVITY_URI ); ?>/assets/images/favicon.svg">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<!-- Grain overlay -->
<div class="grain"></div>

<!-- Nav -->
<nav class="nav">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">UILibrary</a>
    <ul class="nav-links">
        <li><a href="#components"><?php esc_html_e( 'Components', UILIBRARY_TEXT ); ?> <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></a></li>
        <li><a href="#templates"><?php esc_html_e( 'Templates', UILIBRARY_TEXT ); ?> <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></a></li>
        <li><a href="#features"><?php esc_html_e( 'Features', UILIBRARY_TEXT ); ?></a></li>
        <li><a href="#pricing"><?php esc_html_e( 'Pricing', UILIBRARY_TEXT ); ?></a></li>
    </ul>
    <button class="contact-pill"><?php esc_html_e( 'Get Code Free', UILIBRARY_TEXT ); ?></button>
</nav>
<div class="site-wrapper">

    <!-- ── Main Content Wrapper ─────────────────────────────────────────── -->
    <div class="site-content" id="content">

