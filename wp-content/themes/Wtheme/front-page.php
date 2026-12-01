<?php
/**
 * AntiGravity Theme - Homepage (front-page.php)
 *
 * Full-width hero, search, category tabs, and featured component cards.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<!-- ── Hero Section ─────────────────────────────────────────────────────── -->
<?php get_template_part( 'template-parts/hero/hero-home' ); ?>

<!-- ── Category Filter & Component Grid ─────────────────────────────────── -->
<section class="section" id="components-section">
    <div class="container">

        <!-- Section header -->
        <div class="section-header reveal">
            <span class="section-eyebrow"><?php _e( 'Component Library', UILIBRARY_TEXT ); ?></span>
            <h2 class="section-title">
                <?php _e( 'Browse All Animations', UILIBRARY_TEXT ); ?>
            </h2>
            <p class="section-subtitle">
                <?php _e( 'Hand-crafted, copy-paste ready CSS, JS, and HTML animations for your next project.', UILIBRARY_TEXT ); ?>
            </p>
        </div>

        <!-- Category Filter Tabs -->
        <?php
        $categories = antigravity_get_all_categories();
        $counts     = antigravity_component_counts();
        ?>
        <div class="filter-tabs reveal-stagger" id="category-filters" role="tablist">
            <button
                class="filter-tab is-active"
                data-filter="all"
                role="tab"
                aria-selected="true"
            >
                <?php _e( 'All', UILIBRARY_TEXT ); ?>
                <span class="filter-tab__count">
                    <?php
                    $total = wp_count_posts( 'animation_component' );
                    echo esc_html( $total->publish ?? 0 );
                    ?>
                </span>
            </button>

            <?php if ( ! is_wp_error( $categories ) ) : ?>
                <?php foreach ( $categories as $cat ) : ?>
                    <button
                        class="filter-tab"
                        data-filter="<?php echo esc_attr( $cat->slug ); ?>"
                        role="tab"
                        aria-selected="false"
                    >
                        <?php echo esc_html( $cat->name ); ?>
                        <span class="filter-tab__count"><?php echo esc_html( $cat->count ); ?></span>
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Difficulty filter -->
        <div class="flex-center mb-8" style="gap:var(--space-2);flex-wrap:wrap;">
            <?php foreach ( [ 'all' => __( 'All Levels', UILIBRARY_TEXT ), 'Beginner' => __( 'Beginner', UILIBRARY_TEXT ), 'Intermediate' => __( 'Intermediate', UILIBRARY_TEXT ), 'Advanced' => __( 'Advanced', UILIBRARY_TEXT ) ] as $val => $label ) : ?>
                <button
                    class="filter-tab difficulty-filter-btn <?php echo $val === 'all' ? 'is-active' : ''; ?>"
                    data-difficulty="<?php echo esc_attr( $val ); ?>"
                    style="font-size:0.8125rem;"
                >
                    <?php echo esc_html( $label ); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Result count -->
        <p class="archive-header__count mb-8" style="text-align:center;">
            <?php _e( 'Showing', UILIBRARY_TEXT ); ?>
            <strong id="components-count">
                <?php
                $q = new WP_Query( [ 'post_type' => 'animation_component', 'posts_per_page' => -1, 'post_status' => 'publish' ] );
                echo esc_html( $q->found_posts );
                wp_reset_postdata();
                ?>
            </strong>
            <?php _e( 'components', UILIBRARY_TEXT ); ?>
        </p>

        <!-- Components Grid -->
        <div class="components-grid reveal-stagger" id="components-grid">
            <?php
            $home_query = new WP_Query( [
                'post_type'      => 'animation_component',
                'posts_per_page' => 12,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ] );

            if ( $home_query->have_posts() ) :
                while ( $home_query->have_posts() ) :
                    $home_query->the_post();
                    get_template_part( 'template-parts/cards/component-card' );
                endwhile;
                wp_reset_postdata();
            else :
                get_template_part( 'template-parts/content/content-none' );
            endif;
            ?>
        </div><!-- #components-grid -->

        <!-- No results state (hidden by default) -->
        <div id="components-empty" class="empty-state" style="display:none;">
            <span class="empty-state__icon">🔍</span>
            <h3 class="empty-state__title"><?php _e( 'No Components Found', UILIBRARY_TEXT ); ?></h3>
            <p class="empty-state__text"><?php _e( 'Try selecting a different category or clear the filter.', UILIBRARY_TEXT ); ?></p>
            <button class="btn btn--secondary" onclick="document.querySelector('[data-filter=\'all\']').click();">
                <?php _e( 'Clear Filter', UILIBRARY_TEXT ); ?>
            </button>
        </div>

        <!-- View All link -->
        <div class="text-center mt-8">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'animation_component' ) ); ?>" class="btn btn--secondary btn--lg">
                <?php _e( 'View All Components', UILIBRARY_TEXT ); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>

    </div><!-- .container -->
</section>

<?php get_footer(); ?>

