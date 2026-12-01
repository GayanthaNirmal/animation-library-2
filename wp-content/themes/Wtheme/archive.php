<?php
/**
 * AntiGravity Theme - Generic Archive Template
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
                <h1 class="archive-header__title">
                    <?php the_archive_title(); ?>
                </h1>
                <?php the_archive_description( '<div class="archive-header__desc">', '</div>' ); ?>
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
