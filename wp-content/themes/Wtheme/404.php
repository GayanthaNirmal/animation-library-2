<?php
/**
 * AntiGravity Theme - 404 Not Found Page
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main" role="main">
    <section class="section">
        <div class="container">
            <div class="empty-state reveal">
                <div style="font-size:8rem;line-height:1;margin-bottom:var(--space-6);font-weight:900;background:linear-gradient(135deg,var(--color-accent),var(--color-accent-alt));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
                    404
                </div>
                <h1 class="empty-state__title"><?php _e( 'Page Not Found', UILIBRARY_TEXT ); ?></h1>
                <p class="empty-state__text">
                    <?php _e( 'The page you\'re looking for has drifted off into the void. But there are plenty of awesome animations waiting for you.', UILIBRARY_TEXT ); ?>
                </p>
                <div style="display:flex;gap:var(--space-4);justify-content:center;flex-wrap:wrap;">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
                        <?php _e( '← Go Home', UILIBRARY_TEXT ); ?>
                    </a>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'animation_component' ) ); ?>" class="btn btn--secondary">
                        <?php _e( 'Browse Components', UILIBRARY_TEXT ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

