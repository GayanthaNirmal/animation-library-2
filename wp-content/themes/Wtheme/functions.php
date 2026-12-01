<?php
/**
 * AntiGravity Theme - Main Functions File
 *
 * Loads all include files and registers the custom post type.
 *
 * @package AntiGravity
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

// ── Theme constants ──────────────────────────────────────────────────────────
define( 'ANTIGRAVITY_VERSION', '1.0.0' );
define( 'ANTIGRAVITY_DIR',     get_template_directory() );
define( 'ANTIGRAVITY_URI',     get_template_directory_uri() );
define( 'UILIBRARY_TEXT',    'uilib' );

// ── Load include files ───────────────────────────────────────────────────────
$antigravity_includes = [
    '/inc/setup.php',
    '/inc/enqueue.php',
    '/inc/helpers.php',
    '/inc/template-tags.php',
    '/inc/customizer.php',
    '/inc/widgets.php',
    '/inc/security.php',
    '/inc/hooks.php',
];

foreach ( $antigravity_includes as $file ) {
    $filepath = ANTIGRAVITY_DIR . $file;
    if ( file_exists( $filepath ) ) {
        require_once $filepath;
    }
}

// ── Custom Post Type: animation_component ───────────────────────────────────
function antigravity_register_cpt() {

    $labels = [
        'name'                  => _x( 'Animation Components', 'Post type general name', UILIBRARY_TEXT ),
        'singular_name'         => _x( 'Animation Component',  'Post type singular name', UILIBRARY_TEXT ),
        'menu_name'             => _x( 'Components', 'Admin Menu text', UILIBRARY_TEXT ),
        'name_admin_bar'        => _x( 'Component', 'Add New on Toolbar', UILIBRARY_TEXT ),
        'add_new'               => __( 'Add New', UILIBRARY_TEXT ),
        'add_new_item'          => __( 'Add New Component', UILIBRARY_TEXT ),
        'new_item'              => __( 'New Component', UILIBRARY_TEXT ),
        'edit_item'             => __( 'Edit Component', UILIBRARY_TEXT ),
        'view_item'             => __( 'View Component', UILIBRARY_TEXT ),
        'all_items'             => __( 'All Components', UILIBRARY_TEXT ),
        'search_items'          => __( 'Search Components', UILIBRARY_TEXT ),
        'not_found'             => __( 'No components found.', UILIBRARY_TEXT ),
        'not_found_in_trash'    => __( 'No components found in Trash.', UILIBRARY_TEXT ),
        'featured_image'        => __( 'Component Preview Image', UILIBRARY_TEXT ),
        'set_featured_image'    => __( 'Set preview image', UILIBRARY_TEXT ),
        'remove_featured_image' => __( 'Remove preview image', UILIBRARY_TEXT ),
        'use_featured_image'    => __( 'Use as preview image', UILIBRARY_TEXT ),
        'archives'              => __( 'Component archives', UILIBRARY_TEXT ),
        'insert_into_item'      => __( 'Insert into component', UILIBRARY_TEXT ),
        'uploaded_to_this_item' => __( 'Uploaded to this component', UILIBRARY_TEXT ),
    ];

    $args = [
        'labels'             => $labels,
        'description'        => __( 'Animation component library entries.', UILIBRARY_TEXT ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => [ 'slug' => 'components' ],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-art',
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'show_in_rest'       => true,
    ];

    register_post_type( 'animation_component', $args );
}
add_action( 'init', 'antigravity_register_cpt' );

// ── Custom Taxonomies ────────────────────────────────────────────────────────

/** Component Category taxonomy */
function antigravity_register_taxonomies() {

    // Category
    register_taxonomy( 'component_category', 'animation_component', [
        'hierarchical'      => true,
        'labels'            => [
            'name'              => _x( 'Categories', 'taxonomy general name', UILIBRARY_TEXT ),
            'singular_name'     => _x( 'Category', 'taxonomy singular name', UILIBRARY_TEXT ),
            'search_items'      => __( 'Search Categories', UILIBRARY_TEXT ),
            'all_items'         => __( 'All Categories', UILIBRARY_TEXT ),
            'parent_item'       => __( 'Parent Category', UILIBRARY_TEXT ),
            'parent_item_colon' => __( 'Parent Category:', UILIBRARY_TEXT ),
            'edit_item'         => __( 'Edit Category', UILIBRARY_TEXT ),
            'update_item'       => __( 'Update Category', UILIBRARY_TEXT ),
            'add_new_item'      => __( 'Add New Category', UILIBRARY_TEXT ),
            'new_item_name'     => __( 'New Category Name', UILIBRARY_TEXT ),
            'menu_name'         => __( 'Categories', UILIBRARY_TEXT ),
        ],
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => [ 'slug' => 'component-category' ],
        'show_in_rest'      => true,
    ] );

    // Tags
    register_taxonomy( 'component_tag', 'animation_component', [
        'hierarchical'      => false,
        'labels'            => [
            'name'                       => _x( 'Tags', 'taxonomy general name', UILIBRARY_TEXT ),
            'singular_name'              => _x( 'Tag', 'taxonomy singular name', UILIBRARY_TEXT ),
            'search_items'               => __( 'Search Tags', UILIBRARY_TEXT ),
            'popular_items'              => __( 'Popular Tags', UILIBRARY_TEXT ),
            'all_items'                  => __( 'All Tags', UILIBRARY_TEXT ),
            'edit_item'                  => __( 'Edit Tag', UILIBRARY_TEXT ),
            'update_item'                => __( 'Update Tag', UILIBRARY_TEXT ),
            'add_new_item'               => __( 'Add New Tag', UILIBRARY_TEXT ),
            'new_item_name'              => __( 'New Tag Name', UILIBRARY_TEXT ),
            'separate_items_with_commas' => __( 'Separate tags with commas', UILIBRARY_TEXT ),
            'add_or_remove_items'        => __( 'Add or remove tags', UILIBRARY_TEXT ),
            'choose_from_most_used'      => __( 'Choose from the most used tags', UILIBRARY_TEXT ),
            'menu_name'                  => __( 'Tags', UILIBRARY_TEXT ),
        ],
        'show_ui'           => true,
        'show_admin_column' => true,
        'update_count_callback' => '_update_post_term_count',
        'query_var'         => true,
        'rewrite'           => [ 'slug' => 'component-tag' ],
        'show_in_rest'      => true,
    ] );
}
add_action( 'init', 'antigravity_register_taxonomies' );

// ── Custom Meta Boxes (no plugin dependency) ─────────────────────────────────
function antigravity_add_meta_boxes() {
    add_meta_box(
        'antigravity_component_code',
        __( 'Component Code & Settings', UILIBRARY_TEXT ),
        'antigravity_render_meta_box',
        'animation_component',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'antigravity_add_meta_boxes' );

function antigravity_render_meta_box( $post ) {
    wp_nonce_field( 'antigravity_save_meta', 'antigravity_meta_nonce' );

    $html_code    = get_post_meta( $post->ID, '_html_code', true );
    $css_code     = get_post_meta( $post->ID, '_css_code', true );
    $js_code      = get_post_meta( $post->ID, '_js_code', true );
    $preview_type = get_post_meta( $post->ID, '_preview_type', true ) ?: 'inline';
    $difficulty   = get_post_meta( $post->ID, '_difficulty_level', true ) ?: 'Beginner';
    $is_featured  = get_post_meta( $post->ID, '_is_featured', true );
    ?>
    <style>
        .ag-meta-box { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding: 12px 0; }
        .ag-meta-box .full { grid-column: 1 / -1; }
        .ag-meta-box label { display: block; font-weight: 600; margin-bottom: 6px; }
        .ag-meta-box textarea { width: 100%; font-family: monospace; font-size: 13px; background: #1a1a1a; color: #e2e8f0; border: 1px solid #3a3a3a; border-radius: 4px; padding: 8px; resize: vertical; }
        .ag-meta-box select, .ag-meta-box input[type="text"] { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .ag-meta-row { margin-bottom: 12px; }
    </style>
    <div class="ag-meta-box">
        <div class="ag-meta-row full">
            <label><?php _e( 'HTML Code', UILIBRARY_TEXT ); ?></label>
            <textarea name="ag_html_code" rows="10"><?php echo esc_textarea( $html_code ); ?></textarea>
        </div>
        <div class="ag-meta-row">
            <label><?php _e( 'CSS Code', UILIBRARY_TEXT ); ?></label>
            <textarea name="ag_css_code" rows="10"><?php echo esc_textarea( $css_code ); ?></textarea>
        </div>
        <div class="ag-meta-row">
            <label><?php _e( 'JS Code', UILIBRARY_TEXT ); ?></label>
            <textarea name="ag_js_code" rows="10"><?php echo esc_textarea( $js_code ); ?></textarea>
        </div>
        <div class="ag-meta-row">
            <label><?php _e( 'Preview Type', UILIBRARY_TEXT ); ?></label>
            <select name="ag_preview_type">
                <?php foreach ( [ 'inline', 'iframe', 'canvas' ] as $type ) : ?>
                    <option value="<?php echo esc_attr( $type ); ?>" <?php selected( $preview_type, $type ); ?>><?php echo esc_html( ucfirst( $type ) ); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="ag-meta-row">
            <label><?php _e( 'Difficulty Level', UILIBRARY_TEXT ); ?></label>
            <select name="ag_difficulty_level">
                <?php foreach ( [ 'Beginner', 'Intermediate', 'Advanced' ] as $level ) : ?>
                    <option value="<?php echo esc_attr( $level ); ?>" <?php selected( $difficulty, $level ); ?>><?php echo esc_html( $level ); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="ag-meta-row full">
            <label>
                <input type="checkbox" name="ag_is_featured" value="1" <?php checked( $is_featured, '1' ); ?> />
                <?php _e( 'Mark as Featured Component', UILIBRARY_TEXT ); ?>
            </label>
        </div>
    </div>
    <?php
}

function antigravity_save_meta_box( $post_id ) {
    if ( ! isset( $_POST['antigravity_meta_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['antigravity_meta_nonce'], 'antigravity_save_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [
        'ag_html_code'      => '_html_code',
        'ag_css_code'       => '_css_code',
        'ag_js_code'        => '_js_code',
        'ag_preview_type'   => '_preview_type',
        'ag_difficulty_level' => '_difficulty_level',
    ];

    foreach ( $fields as $post_key => $meta_key ) {
        if ( isset( $_POST[ $post_key ] ) ) {
            update_post_meta( $post_id, $meta_key, wp_kses_post( $_POST[ $post_key ] ) );
        }
    }

    // Featured checkbox
    $is_featured = isset( $_POST['ag_is_featured'] ) ? '1' : '0';
    update_post_meta( $post_id, '_is_featured', $is_featured );
}
add_action( 'save_post_animation_component', 'antigravity_save_meta_box' );

// ── AJAX Search ──────────────────────────────────────────────────────────────
function antigravity_ajax_search() {
    check_ajax_referer( 'antigravity_search_nonce', 'nonce' );

    $search_term = sanitize_text_field( $_POST['search'] ?? '' );
    $category    = sanitize_text_field( $_POST['category'] ?? '' );
    $difficulty  = sanitize_text_field( $_POST['difficulty'] ?? '' );

    $args = [
        'post_type'      => 'animation_component',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
        's'              => $search_term,
    ];

    if ( ! empty( $category ) ) {
        $args['tax_query'] = [[
            'taxonomy' => 'component_category',
            'field'    => 'slug',
            'terms'    => $category,
        ]];
    }

    if ( ! empty( $difficulty ) ) {
        $args['meta_query'] = [[
            'key'   => '_difficulty_level',
            'value' => $difficulty,
        ]];
    }

    $query = new WP_Query( $args );
    $results = [];

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $results[] = [
                'id'         => get_the_ID(),
                'title'      => get_the_title(),
                'permalink'  => get_permalink(),
                'excerpt'    => wp_trim_words( get_the_excerpt(), 15 ),
                'difficulty' => get_post_meta( get_the_ID(), '_difficulty_level', true ),
                'thumbnail'  => get_the_post_thumbnail_url( get_the_ID(), 'medium' ),
                'categories' => wp_get_post_terms( get_the_ID(), 'component_category', [ 'fields' => 'names' ] ),
            ];
        }
        wp_reset_postdata();
    }

    wp_send_json_success( $results );
}
add_action( 'wp_ajax_antigravity_search',        'antigravity_ajax_search' );
add_action( 'wp_ajax_nopriv_antigravity_search', 'antigravity_ajax_search' );

// ── Flush rewrite rules on activation ───────────────────────────────────────
function antigravity_activate() {
    antigravity_register_cpt();
    antigravity_register_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'antigravity_activate' );

