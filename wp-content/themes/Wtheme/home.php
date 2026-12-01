<?php
/**
 * AntiGravity Theme - Blog Index (home.php)
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main" role="main">
    <div class="section">
        <div class="container">

            <header class="archive-header reveal">
                <h1 class="archive-header__title"><?php _e( 'Latest Posts', UILIBRARY_TEXT ); ?></h1>
            </header>

            <?php if ( have_posts() ) : ?>
                <div class="components-grid reveal-stagger">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php get_template_part( 'template-parts/content/content-single' ); ?>
                    <?php endwhile; ?>
                </div>
                <?php antigravity_pagination(); ?>
            <?php else : ?>
                <?php get_template_part( 'template-parts/content/content-none' ); ?>
            <?php endif; ?>

        </div>
    </div>
</main>

<?php get_footer(); ?>

