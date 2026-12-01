<?php
/**
 * AntiGravity Theme - Generic Page Template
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
                        <h1 class="entry-title" style="font-size:clamp(1.75rem,3.5vw,2.5rem);font-weight:800;color:var(--color-text);">
                            <?php the_title(); ?>
                        </h1>
                    </header>
                    <div class="entry-content reveal">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
