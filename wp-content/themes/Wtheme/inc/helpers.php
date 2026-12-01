<?php
/**
 * AntiGravity Helper Functions
 *
 * Reusable utility functions used throughout the theme.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get component meta value.
 *
 * @param string $key     Meta key (without leading underscore).
 * @param int    $post_id Optional post ID. Defaults to current post.
 * @return mixed
 */
function antigravity_get_component_meta( $key, $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    return get_post_meta( $post_id, '_' . $key, true );
}

/**
 * Get difficulty badge HTML.
 *
 * @param string $level Difficulty level string.
 * @return string HTML badge.
 */
function antigravity_difficulty_badge( $level = '' ) {
    if ( empty( $level ) ) {
        $level = antigravity_get_component_meta( 'difficulty_level' ) ?: 'Beginner';
    }
    $classes = [
        'Beginner'     => 'badge--beginner',
        'Intermediate' => 'badge--intermediate',
        'Advanced'     => 'badge--advanced',
    ];
    $cls = $classes[ $level ] ?? 'badge--beginner';
    return '<span class="badge ' . esc_attr( $cls ) . '">' . esc_html( $level ) . '</span>';
}

/**
 * Get component categories as linked list.
 *
 * @param int $post_id Post ID.
 * @return string Comma-separated linked category names.
 */
function antigravity_get_categories_links( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    $terms   = get_the_terms( $post_id, 'component_category' );
    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return '';
    }
    $links = [];
    foreach ( $terms as $term ) {
        $links[] = '<a href="' . esc_url( get_term_link( $term ) ) . '" class="cat-link">' . esc_html( $term->name ) . '</a>';
    }
    return implode( ', ', $links );
}

/**
 * Get component tags HTML.
 *
 * @param int $post_id Post ID.
 * @return string Tag pills HTML.
 */
function antigravity_get_tags_html( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    $terms   = get_the_terms( $post_id, 'component_tag' );
    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return '';
    }
    $tags = '';
    foreach ( $terms as $term ) {
        $tags .= '<a href="' . esc_url( get_term_link( $term ) ) . '" class="tag-pill">#' . esc_html( $term->name ) . '</a>';
    }
    return $tags;
}

/**
 * Check if the current component is featured.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function antigravity_is_featured( $post_id = null ) {
    return '1' === antigravity_get_component_meta( 'is_featured', $post_id );
}

/**
 * Get all component categories for filter tabs.
 *
 * @return array
 */
function antigravity_get_all_categories() {
    return get_terms( [
        'taxonomy'   => 'component_category',
        'hide_empty' => false,
    ] );
}

/**
 * Truncate text to a given word count.
 *
 * @param string $text  Full text.
 * @param int    $words Word limit.
 * @return string
 */
function antigravity_truncate( $text, $words = 20 ) {
    return wp_trim_words( $text, $words, '…' );
}

/**
 * Get OG image URL — falls back to default.
 *
 * @param int $post_id Post ID.
 * @return string URL.
 */
function antigravity_og_image( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    if ( has_post_thumbnail( $post_id ) ) {
        return get_the_post_thumbnail_url( $post_id, 'component-single' );
    }
    return ANTIGRAVITY_URI . '/assets/images/og-default.jpg';
}

/**
 * Get social icon SVG by platform name.
 *
 * @param string $platform Platform slug.
 * @return string SVG markup.
 */
function antigravity_social_icon( $platform ) {
    $icons = [
        'github'   => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>',
        'twitter'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.713 5.896 5.45-5.896zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'linkedin' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'youtube'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
    ];
    return $icons[ $platform ] ?? '';
}

/**
 * Return the URL for a page by slug.
 *
 * @param string $slug Page slug.
 * @return string URL or '#'.
 */
function antigravity_page_url( $slug ) {
    $page = get_page_by_path( $slug );
    return $page ? get_permalink( $page->ID ) : '#';
}

/**
 * Get component count by category.
 *
 * @return array Associative array of category slug => count.
 */
function antigravity_component_counts() {
    $categories = antigravity_get_all_categories();
    $counts     = [];
    if ( ! is_wp_error( $categories ) ) {
        foreach ( $categories as $cat ) {
            $counts[ $cat->slug ] = $cat->count;
        }
    }
    return $counts;
}
