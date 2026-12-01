<?php
/**
 * AntiGravity Theme - Single Post Fallback
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="site-main" id="main" role="main">
    <div class="section">
        <div class="container--narrow">
            <?php antigravity_breadcrumbs(); ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header" style="margin-bottom:var(--space-8);">
                        <?php antigravity_component_meta(); ?>
                        <h1 class="entry-title" style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:800;color:var(--color-text);margin-top:var(--space-4);">
                            <?php the_title(); ?>
                        </h1>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div style="margin-bottom:var(--space-8);border-radius:var(--radius);overflow:hidden;border:1px solid var(--color-border);">
                            <?php the_post_thumbnail( 'component-single' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content reveal">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
