<?php
/**
 * AntiGravity Template Tags
 *
 * Custom template tag functions used in template files.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the site logo or text fallback.
 */
function antigravity_site_branding() {
    ?>
    <div class="site-branding">
        <?php if ( has_custom_logo() ) : ?>
            <div class="site-logo"><?php the_custom_logo(); ?></div>
        <?php else : ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-name-link" rel="home">
                <span class="site-logo-text">Anti<span class="accent">Gravity</span></span>
            </a>
        <?php endif; ?>
        <?php if ( display_header_text() ) : ?>
            <p class="site-description"><?php echo esc_html( get_bloginfo( 'description', 'display' ) ); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Render the primary navigation menu.
 */
function antigravity_primary_nav() {
    wp_nav_menu( [
        'theme_location'  => 'primary',
        'menu_id'         => 'primary-menu',
        'container'       => 'nav',
        'container_class' => 'main-nav',
        'container_id'    => 'main-nav',
        'menu_class'      => 'nav-menu',
        'fallback_cb'     => 'antigravity_fallback_nav',
    ] );
}

/**
 * Fallback navigation if no menu is assigned.
 */
function antigravity_fallback_nav() {
    ?>
    <nav class="main-nav" id="main-nav">
        <ul class="nav-menu">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', UILIBRARY_TEXT ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/components/' ) ); ?>"><?php _e( 'Components', UILIBRARY_TEXT ); ?></a></li>
            <li><a href="<?php echo esc_url( antigravity_page_url( 'about' ) ); ?>"><?php _e( 'About', UILIBRARY_TEXT ); ?></a></li>
            <li><a href="<?php echo esc_url( antigravity_page_url( 'donate' ) ); ?>"><?php _e( 'Donate', UILIBRARY_TEXT ); ?></a></li>
        </ul>
    </nav>
    <?php
}

/**
 * Output post meta for a component (date, categories, difficulty).
 */
function antigravity_component_meta() {
    $difficulty = antigravity_get_component_meta( 'difficulty_level' );
    ?>
    <div class="component-meta">
        <?php if ( $difficulty ) : ?>
            <?php echo antigravity_difficulty_badge( $difficulty ); ?>
        <?php endif; ?>
        <span class="meta-date">
            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                <?php echo esc_html( get_the_date() ); ?>
            </time>
        </span>
        <?php
        $cats = antigravity_get_categories_links();
        if ( $cats ) :
        ?>
            <span class="meta-cats"><?php echo $cats; ?></span>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Output pagination for archives.
 */
function antigravity_pagination() {
    the_posts_pagination( [
        'mid_size'           => 2,
        'prev_text'          => '<span class="pagination-arrow">&#8592;</span> ' . __( 'Previous', UILIBRARY_TEXT ),
        'next_text'          => __( 'Next', UILIBRARY_TEXT ) . ' <span class="pagination-arrow">&#8594;</span>',
        'before_page_number' => '<span class="screen-reader-text">' . __( 'Page', UILIBRARY_TEXT ) . ' </span>',
    ] );
}

/**
 * Print SEO / OG meta tags in <head>.
 */
function antigravity_meta_tags() {
    $description = '';
    $image       = ANTIGRAVITY_URI . '/assets/images/og-default.jpg';
    $title       = get_bloginfo( 'name' );
    $url         = home_url( '/' );

    if ( is_singular() ) {
        global $post;
        $description = wp_strip_all_tags( get_the_excerpt() );
        $image       = antigravity_og_image( $post->ID );
        $title       = get_the_title() . ' - ' . get_bloginfo( 'name' );
        $url         = get_permalink();
    } elseif ( is_front_page() ) {
        $description = esc_attr( get_bloginfo( 'description' ) );
    } elseif ( is_post_type_archive( 'animation_component' ) ) {
        $title       = __( 'Animation Components', UILIBRARY_TEXT ) . ' - ' . get_bloginfo( 'name' );
        $description = __( 'Browse free CSS, JS, and HTML animations ready to copy and use.', UILIBRARY_TEXT );
    }

    // Basic meta
    echo '<meta name="description" content="' . esc_attr( $description ?: get_bloginfo( 'description' ) ) . '">' . "\n";

    // OG Tags
    echo '<meta property="og:title" content="'       . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ?: get_bloginfo( 'description' ) ) . '">' . "\n";
    echo '<meta property="og:url" content="'         . esc_url( $url ) . '">' . "\n";
    echo '<meta property="og:image" content="'       . esc_url( $image ) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="'       . esc_attr( $title ) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $description ?: get_bloginfo( 'description' ) ) . '">' . "\n";
    echo '<meta name="twitter:image" content="'       . esc_url( $image ) . '">' . "\n";
}

/**
 * Render the breadcrumb trail.
 */
function antigravity_breadcrumbs() {
    if ( is_front_page() ) return;
    ?>
    <nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', UILIBRARY_TEXT ); ?>">
        <ol class="breadcrumbs__list">
            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', UILIBRARY_TEXT ); ?></a>
            </li>
            <?php if ( is_singular( 'animation_component' ) ) : ?>
                <li class="breadcrumbs__item">
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'animation_component' ) ); ?>">
                        <?php _e( 'Components', UILIBRARY_TEXT ); ?>
                    </a>
                </li>
                <li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">
                    <?php the_title(); ?>
                </li>
            <?php elseif ( is_page() ) : ?>
                <li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">
                    <?php the_title(); ?>
                </li>
            <?php elseif ( is_post_type_archive( 'animation_component' ) ) : ?>
                <li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">
                    <?php _e( 'Components', UILIBRARY_TEXT ); ?>
                </li>
            <?php endif; ?>
        </ol>
    </nav>
    <?php
}

