<?php
/**
 * AntiGravity Theme - Single Animation Component
 *
 * Shows live preview, tabbed code viewer, how-to-use, and related components.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
    the_post();

    $html_code    = antigravity_get_component_meta( 'html_code' );
    $css_code     = antigravity_get_component_meta( 'css_code' );
    $js_code      = antigravity_get_component_meta( 'js_code' );
    $preview_type = antigravity_get_component_meta( 'preview_type' ) ?: 'iframe';
    $difficulty   = antigravity_get_component_meta( 'difficulty_level' ) ?: 'Beginner';
    $is_featured  = antigravity_is_featured();
    $post_id      = get_the_ID();

    // Encode for data attribute (safe passing to JS)
    $html_encoded = rawurlencode( $html_code ?: '' );
    $css_encoded  = rawurlencode( $css_code  ?: '' );
    $js_encoded   = rawurlencode( $js_code   ?: '' );
?>

<main class="site-main" id="main" role="main">
    <div class="section section--sm">
        <div class="container">

            <!-- Breadcrumbs -->
            <?php antigravity_breadcrumbs(); ?>

            <article class="single-component" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <!-- ── Single Layout ─────────────────────────────────────── -->
                <div class="single-component__layout">

                    <!-- ── Main Column ──────────────────────────────────── -->
                    <div class="single-component__main">

                        <!-- Component Header -->
                        <header class="single-component__header">
                            <div class="single-component__meta">
                                <?php if ( $is_featured ) : ?>
                                    <span class="badge badge--featured">⭐ <?php _e( 'Featured', UILIBRARY_TEXT ); ?></span>
                                <?php endif; ?>
                                <?php echo antigravity_difficulty_badge( $difficulty ); ?>
                                <?php echo antigravity_get_categories_links( $post_id ); ?>
                            </div>

                            <h1 class="single-component__title"><?php the_title(); ?></h1>

                            <?php if ( get_the_excerpt() ) : ?>
                                <p class="single-component__desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
                            <?php endif; ?>

                            <!-- Tags -->
                            <?php $tags = antigravity_get_tags_html( $post_id ); ?>
                            <?php if ( $tags ) : ?>
                                <div class="tags-list" style="margin-top:var(--space-4);">
                                    <?php echo $tags; ?>
                                </div>
                            <?php endif; ?>
                        </header>

                        <!-- ── Live Preview Panel ──────────────────────── -->
                        <?php get_template_part( 'template-parts/components/live-preview' ); ?>

                        <!-- ── Code Tabs ───────────────────────────────── -->
                        <?php get_template_part( 'template-parts/components/code-tabs' ); ?>

                        <!-- ── How to Use ──────────────────────────────── -->
                        <div class="how-to-use" id="how-to-use">
                            <button class="how-to-use__toggle" aria-expanded="false" aria-controls="how-to-content">
                                <span><?php _e( '📖 How to Use This Component', UILIBRARY_TEXT ); ?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </button>
                            <div class="how-to-use__content" id="how-to-content">
                                <ol class="how-to-use__steps">
                                    <li><?php _e( 'Click the <strong>HTML</strong>, <strong>CSS</strong>, or <strong>JS</strong> tab above to view the code.', UILIBRARY_TEXT ); ?></li>
                                    <li><?php _e( 'Click the <strong>Copy</strong> button to copy the code to your clipboard.', UILIBRARY_TEXT ); ?></li>
                                    <li><?php _e( 'Paste the HTML into your page, the CSS into your stylesheet, and JS into your script file.', UILIBRARY_TEXT ); ?></li>
                                    <li><?php _e( 'Customize colors, sizes, and timing variables to match your design.', UILIBRARY_TEXT ); ?></li>
                                    <?php if ( $js_code ) : ?>
                                        <li><?php _e( 'Make sure the JavaScript runs after the DOM is loaded (use <code>DOMContentLoaded</code>).', UILIBRARY_TEXT ); ?></li>
                                    <?php endif; ?>
                                </ol>
                            </div>
                        </div>

                        <!-- ── Post Content (optional extra docs) ──────── -->
                        <?php if ( get_the_content() ) : ?>
                            <div class="entry-content" style="margin-top:var(--space-8);">
                                <?php the_content(); ?>
                            </div>
                        <?php endif; ?>

                    </div><!-- .single-component__main -->

                    <!-- ── Sidebar ──────────────────────────────────────── -->
                    <aside class="single-component__sidebar" aria-label="<?php esc_attr_e( 'Component Details', UILIBRARY_TEXT ); ?>">

                        <!-- Info Card -->
                        <div class="component-info-card">
                            <h2 class="component-info-card__title"><?php _e( 'Component Info', UILIBRARY_TEXT ); ?></h2>

                            <div class="info-row">
                                <span class="info-row__label"><?php _e( 'Difficulty', UILIBRARY_TEXT ); ?></span>
                                <span class="info-row__value"><?php echo antigravity_difficulty_badge( $difficulty ); ?></span>
                            </div>

                            <div class="info-row">
                                <span class="info-row__label"><?php _e( 'Published', UILIBRARY_TEXT ); ?></span>
                                <span class="info-row__value">
                                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                        <?php echo esc_html( get_the_date() ); ?>
                                    </time>
                                </span>
                            </div>

                            <?php $cats = get_the_terms( $post_id, 'component_category' ); ?>
                            <?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
                                <div class="info-row">
                                    <span class="info-row__label"><?php _e( 'Category', UILIBRARY_TEXT ); ?></span>
                                    <span class="info-row__value"><?php echo esc_html( $cats[0]->name ); ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="info-row">
                                <span class="info-row__label"><?php _e( 'Has HTML', UILIBRARY_TEXT ); ?></span>
                                <span class="info-row__value"><?php echo $html_code ? '✅' : '—'; ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-row__label"><?php _e( 'Has CSS', UILIBRARY_TEXT ); ?></span>
                                <span class="info-row__value"><?php echo $css_code ? '✅' : '—'; ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-row__label"><?php _e( 'Has JS', UILIBRARY_TEXT ); ?></span>
                                <span class="info-row__value"><?php echo $js_code ? '✅' : '—'; ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-row__label"><?php _e( 'Preview', UILIBRARY_TEXT ); ?></span>
                                <span class="info-row__value"><?php echo esc_html( ucfirst( $preview_type ) ); ?></span>
                            </div>
                        </div>

                        <!-- Quick Copy Card -->
                        <div class="component-info-card">
                            <h2 class="component-info-card__title"><?php _e( 'Quick Actions', UILIBRARY_TEXT ); ?></h2>
                            <?php get_template_part( 'template-parts/components/copy-button' ); ?>
                        </div>

                        <!-- Share Card -->
                        <div class="component-info-card">
                            <h2 class="component-info-card__title"><?php _e( 'Share', UILIBRARY_TEXT ); ?></h2>
                            <div style="display:flex;gap:var(--space-2);flex-wrap:wrap;">
                                <a
                                    href="https://twitter.com/intent/tweet?text=<?php echo rawurlencode( get_the_title() . ' — free animation component via @AntiGravityUI' ); ?>&url=<?php echo rawurlencode( get_permalink() ); ?>"
                                    class="btn btn--ghost btn--sm"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <?php echo antigravity_social_icon( 'twitter' ); ?>
                                    Twitter
                                </a>
                                <button
                                    class="btn btn--ghost btn--sm"
                                    onclick="navigator.clipboard && navigator.clipboard.writeText('<?php echo esc_js( get_permalink() ); ?>').then(() => this.textContent = 'Copied!')"
                                >
                                    🔗 <?php _e( 'Copy Link', UILIBRARY_TEXT ); ?>
                                </button>
                            </div>
                        </div>

                        <!-- Donate nudge -->
                        <div class="component-info-card" style="text-align:center;background:linear-gradient(135deg,rgba(124,58,237,0.1),rgba(6,182,212,0.1));border-color:rgba(124,58,237,0.3);">
                            <span style="font-size:2rem;display:block;margin-bottom:var(--space-3);">☕</span>
                            <p style="font-size:0.9rem;color:var(--color-text-muted);margin-bottom:var(--space-4);">
                                <?php _e( 'Like this component? Buy me a coffee!', UILIBRARY_TEXT ); ?>
                            </p>
                            <a href="<?php echo esc_url( antigravity_page_url( 'donate' ) ); ?>" class="btn btn--primary btn--sm" style="width:100%;justify-content:center;">
                                <?php _e( 'Support the Project', UILIBRARY_TEXT ); ?>
                            </a>
                        </div>

                    </aside>

                </div><!-- .single-component__layout -->

            </article>

            <!-- ── Related Components ───────────────────────────────────── -->
            <?php
            $related_args = [
                'post_type'           => 'animation_component',
                'posts_per_page'      => 3,
                'post_status'         => 'publish',
                'post__not_in'        => [ $post_id ],
                'orderby'             => 'rand',
            ];

            // Try to get from same category
            $cat_terms = get_the_terms( $post_id, 'component_category' );
            if ( ! is_wp_error( $cat_terms ) && $cat_terms ) {
                $related_args['tax_query'] = [[
                    'taxonomy' => 'component_category',
                    'field'    => 'term_id',
                    'terms'    => wp_list_pluck( $cat_terms, 'term_id' ),
                ]];
            }

            $related_query = new WP_Query( $related_args );
            if ( $related_query->have_posts() ) :
            ?>
            <div class="related-components reveal">
                <h2 class="related-components__title">
                    <?php _e( 'More Like This', UILIBRARY_TEXT ); ?>
                </h2>
                <div class="related-grid reveal-stagger">
                    <?php
                    while ( $related_query->have_posts() ) :
                        $related_query->the_post();
                        get_template_part( 'template-parts/cards/component-card' );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
            <?php endif; ?>

        </div><!-- .container -->
    </div>
</main>

<?php
endwhile;

get_footer();
?>

