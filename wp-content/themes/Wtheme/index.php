<?php
/**
 * AntiGravity Theme - Fallback Index Template
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main" role="main">
    <div class="section">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="components-grid">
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
