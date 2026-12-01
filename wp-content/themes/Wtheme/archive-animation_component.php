<?php
/**
 * AntiGravity Theme - Components Archive
 *
 * Masonry/grid layout of all animation components with filters.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();

$paged      = get_query_var( 'paged' ) ?: 1;
$categories = antigravity_get_all_categories();
$total      = $wp_query->found_posts;
?>

<main class="site-main" id="main" role="main">

    <!-- ── Archive Header ────────────────────────────────────────────────── -->
    <div class="archive-header" style="background:var(--color-surface);border-bottom:1px solid var(--color-border);">
        <div class="container">
            <?php antigravity_breadcrumbs(); ?>
            <div class="reveal">
                <h1 class="archive-header__title">
                    <span class="gradient-text"><?php _e( 'Animation', UILIBRARY_TEXT ); ?></span>
                    <?php _e( 'Components', UILIBRARY_TEXT ); ?>
                </h1>
                <p class="archive-header__count">
                    <?php
                    printf(
                        /* translators: %s: number of components */
                        esc_html__( 'Showing %s free animations ready to copy and use.', UILIBRARY_TEXT ),
                        '<strong>' . esc_html( $total ) . '</strong>'
                    );
                    ?>
                </p>
            </div>
        </div>
    </div>

    <!-- ── Search Bar ────────────────────────────────────────────────────── -->
    <div style="background:var(--color-surface);padding:var(--space-6) 0;border-bottom:1px solid var(--color-border);">
        <div class="container">
            <div class="search-wrapper" style="max-width:600px;margin:0 auto;">
                <div class="search-bar" role="search">
                    <div class="search-bar__icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </div>
                    <input
                        type="text"
                        id="component-search-input"
                        class="search-bar__input"
                        placeholder="<?php esc_attr_e( 'Search components, tags, or effects…', UILIBRARY_TEXT ); ?>"
                        data-live-search
                        autocomplete="off"
                        aria-label="<?php esc_attr_e( 'Search components', UILIBRARY_TEXT ); ?>"
                    >
                </div>
                <div class="search-results-live" id="search-results-live" role="listbox" aria-live="polite"></div>
            </div>
        </div>
    </div>

    <!-- ── Main Layout ───────────────────────────────────────────────────── -->
    <section class="section section--sm">
        <div class="container">

            <!-- Filter Tabs (top) -->
            <div class="filter-tabs mb-8 reveal-stagger" id="category-filters" role="tablist">
                <button class="filter-tab is-active" data-filter="all" role="tab" aria-selected="true">
                    <?php _e( 'All', UILIBRARY_TEXT ); ?>
                    <span class="filter-tab__count"><?php echo esc_html( $total ); ?></span>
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

            <!-- Archive Toolbar -->
            <div class="archive-toolbar reveal">
                <div class="archive-sort">
                    <span class="sort-label"><?php _e( 'Sort by:', UILIBRARY_TEXT ); ?></span>
                    <select class="sort-select" id="sort-select">
                        <option value="newest"><?php _e( 'Newest First', UILIBRARY_TEXT ); ?></option>
                        <option value="oldest"><?php _e( 'Oldest First', UILIBRARY_TEXT ); ?></option>
                        <option value="alpha"><?php _e( 'A–Z', UILIBRARY_TEXT ); ?></option>
                        <option value="featured"><?php _e( 'Featured First', UILIBRARY_TEXT ); ?></option>
                    </select>
                </div>

                <div style="display:flex;align-items:center;gap:var(--space-4);">
                    <!-- Difficulty filter -->
                    <div style="display:flex;gap:var(--space-2);">
                        <?php foreach ( [ 'all' => 'All', 'Beginner' => 'Beginner', 'Intermediate' => 'Intermediate', 'Advanced' => 'Advanced' ] as $val => $label ) : ?>
                            <button
                                class="filter-tab difficulty-filter-btn <?php echo $val === 'all' ? 'is-active' : ''; ?>"
                                data-difficulty="<?php echo esc_attr( $val ); ?>"
                                style="font-size:0.75rem;padding:var(--space-1) var(--space-3);"
                            >
                                <?php echo esc_html( $label ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <!-- View toggle -->
                    <div class="view-toggle" role="group" aria-label="<?php esc_attr_e( 'View', UILIBRARY_TEXT ); ?>">
                        <button class="view-toggle__btn is-active" data-view="grid" aria-label="<?php esc_attr_e( 'Grid view', UILIBRARY_TEXT ); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                        </button>
                        <button class="view-toggle__btn" data-view="list" aria-label="<?php esc_attr_e( 'List view', UILIBRARY_TEXT ); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Count -->
            <p style="font-size:0.875rem;color:var(--color-text-muted);margin-bottom:var(--space-6);">
                <?php _e( 'Showing', UILIBRARY_TEXT ); ?>
                <strong id="components-count"><?php echo esc_html( $total ); ?></strong>
                <?php _e( 'components', UILIBRARY_TEXT ); ?>
            </p>

            <!-- Components Grid -->
            <div class="components-grid" id="components-grid">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/cards/component-card' );
                    endwhile;
                else :
                    get_template_part( 'template-parts/content/content-none' );
                endif;
                ?>
            </div><!-- #components-grid -->

            <!-- Empty State -->
            <div id="components-empty" class="empty-state" style="display:none;">
                <span class="empty-state__icon">🔍</span>
                <h3 class="empty-state__title"><?php _e( 'No Components Found', UILIBRARY_TEXT ); ?></h3>
                <p class="empty-state__text"><?php _e( 'Try a different category or search term.', UILIBRARY_TEXT ); ?></p>
                <button class="btn btn--secondary" onclick="document.querySelector('[data-filter=\'all\']').click();">
                    <?php _e( 'Clear Filters', UILIBRARY_TEXT ); ?>
                </button>
            </div>

            <!-- Pagination -->
            <?php antigravity_pagination(); ?>

        </div><!-- .container -->
    </section>

</main>

<?php get_footer(); ?>

