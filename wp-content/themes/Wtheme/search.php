<?php
/**
 * AntiGravity Theme - Search Results Page
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();

$search_query = get_search_query();
?>

<main class="site-main" id="main" role="main">
    <div class="section section--sm">
        <div class="container">

            <div class="search-header reveal">
                <h1 class="search-header__title">
                    <?php
                    if ( $search_query ) {
                        printf(
                            /* translators: %s: search query */
                            esc_html__( 'Results for: "%s"', UILIBRARY_TEXT ),
                            '<span class="gradient-text">' . esc_html( $search_query ) . '</span>'
                        );
                    } else {
                        _e( 'Search Results', UILIBRARY_TEXT );
                    }
                    ?>
                </h1>
                <p class="search-header__info">
                    <?php
                    global $wp_query;
                    printf(
                        /* translators: %s: number of results */
                        esc_html__( 'Found %s results', UILIBRARY_TEXT ),
                        '<strong>' . esc_html( $wp_query->found_posts ) . '</strong>'
                    );
                    ?>
                </p>
            </div>

            <!-- Search form -->
            <div class="search-wrapper" style="max-width:560px;margin-bottom:var(--space-8);">
                <?php get_search_form(); ?>
            </div>

            <?php if ( have_posts() ) : ?>
                <div class="components-grid reveal-stagger" id="components-grid">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        if ( get_post_type() === 'animation_component' ) :
                            get_template_part( 'template-parts/cards/component-card' );
                        else :
                            get_template_part( 'template-parts/content/content-single' );
                        endif;
                    endwhile;
                    ?>
                </div>

                <?php antigravity_pagination(); ?>

            <?php else : ?>
                <?php get_template_part( 'template-parts/content/content-none' ); ?>
            <?php endif; ?>

        </div>
    </div>
</main>

<?php get_footer(); ?>

