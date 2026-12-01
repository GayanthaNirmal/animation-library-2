<?php
/**
 * AntiGravity Theme - Component Card Template Part
 *
 * Reusable card for displaying animation components in grids.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

$post_id      = get_the_ID();
$html_code    = antigravity_get_component_meta( 'html_code',      $post_id );
$css_code     = antigravity_get_component_meta( 'css_code',       $post_id );
$js_code      = antigravity_get_component_meta( 'js_code',        $post_id );
$difficulty   = antigravity_get_component_meta( 'difficulty_level', $post_id ) ?: 'Beginner';
$is_featured  = antigravity_is_featured( $post_id );
$preview_type = antigravity_get_component_meta( 'preview_type',   $post_id ) ?: 'iframe';

$cats     = get_the_terms( $post_id, 'component_category' );
$cat_slug = ( ! is_wp_error( $cats ) && $cats ) ? implode( ',', wp_list_pluck( $cats, 'slug' ) ) : 'all';
$cat_name = ( ! is_wp_error( $cats ) && $cats ) ? $cats[0]->name : '';

$tags_terms = get_the_terms( $post_id, 'component_tag' );
$tags_names = ( ! is_wp_error( $tags_terms ) && $tags_terms ) ? implode( ' ', wp_list_pluck( $tags_terms, 'name' ) ) : '';

// Combine all code for quick-copy data attribute
$combined_code = '';
if ( $html_code ) $combined_code .= htmlspecialchars( $html_code, ENT_QUOTES );
?>

<article
    id="component-<?php echo esc_attr( $post_id ); ?>"
    class="component-card <?php echo $is_featured ? 'is-featured' : ''; ?>"
    data-category="<?php echo esc_attr( $cat_slug ); ?>"
    data-difficulty="<?php echo esc_attr( $difficulty ); ?>"
    data-date="<?php echo esc_attr( get_the_date( 'U' ) ); ?>"
    data-title="<?php echo esc_attr( get_the_title() ); ?>"
    data-tags="<?php echo esc_attr( $tags_names ); ?>"
    data-featured="<?php echo $is_featured ? '1' : '0'; ?>"
    <?php post_class( '' ); ?>
>

    <!-- ── Preview Thumbnail ─────────────────────────────────────────────── -->
    <div class="card-preview">
        <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                <?php the_post_thumbnail( 'component-card', [
                    'class'   => 'card-preview__image',
                    'loading' => 'lazy',
                    'alt'     => '',
                ] ); ?>
            </a>
        <?php else : ?>
            <!-- Placeholder with animated gradient -->
            <a href="<?php the_permalink(); ?>" class="card-preview__placeholder" tabindex="-1" aria-hidden="true" style="display:flex;align-items:center;justify-content:center;height:100%;background:linear-gradient(135deg,var(--color-card),var(--color-surface));min-height:200px;">
                <span style="font-size:3rem;opacity:0.4;">✨</span>
            </a>
        <?php endif; ?>

        <!-- Hover overlay -->
        <div class="card-preview__overlay" aria-hidden="true">
            <a href="<?php the_permalink(); ?>" class="card-preview__overlay-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                <?php _e( 'View Component', UILIBRARY_TEXT ); ?>
            </a>
        </div>

        <!-- Featured badge -->
        <?php if ( $is_featured ) : ?>
            <div style="position:absolute;top:var(--space-3);left:var(--space-3);z-index:2;">
                <span class="badge badge--featured">⭐ <?php _e( 'Featured', UILIBRARY_TEXT ); ?></span>
            </div>
        <?php endif; ?>
    </div><!-- .card-preview -->

    <!-- ── Card Body ─────────────────────────────────────────────────────── -->
    <div class="card-body">
        <div class="card-header">
            <h2 class="card-title">
                <a href="<?php the_permalink(); ?>" rel="bookmark">
                    <?php the_title(); ?>
                </a>
            </h2>
            <?php echo antigravity_difficulty_badge( $difficulty ); ?>
        </div>

        <?php if ( get_the_excerpt() ) : ?>
            <p class="card-excerpt"><?php echo esc_html( antigravity_truncate( get_the_excerpt(), 18 ) ); ?></p>
        <?php endif; ?>

        <!-- Category -->
        <?php if ( $cat_name ) : ?>
            <div style="display:flex;align-items:center;gap:var(--space-2);">
                <span style="font-size:0.75rem;color:var(--color-text-muted);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                    <?php echo esc_html( $cat_name ); ?>
                </span>
            </div>
        <?php endif; ?>
    </div><!-- .card-body -->

    <!-- ── Card Footer ───────────────────────────────────────────────────── -->
    <div class="card-footer">
        <!-- Tags -->
        <div class="card-tags">
            <?php
            if ( ! is_wp_error( $tags_terms ) && $tags_terms ) :
                $shown = 0;
                foreach ( $tags_terms as $tag ) :
                    if ( $shown >= 3 ) break;
                    ?>
                    <span class="tag-pill" data-tag-filter="<?php echo esc_attr( $tag->name ); ?>">
                        #<?php echo esc_html( $tag->name ); ?>
                    </span>
                    <?php
                    $shown++;
                endforeach;
                if ( count( $tags_terms ) > 3 ) :
                    echo '<span class="tag-pill">+' . ( count( $tags_terms ) - 3 ) . '</span>';
                endif;
            endif;
            ?>
        </div>

        <!-- Copy Button -->
        <button
            class="card-copy-btn"
            data-html="<?php echo esc_attr( rawurlencode( $html_code ?: '' ) ); ?>"
            data-css="<?php echo esc_attr( rawurlencode( $css_code ?: '' ) ); ?>"
            data-js="<?php echo esc_attr( rawurlencode( $js_code ?: '' ) ); ?>"
            aria-label="<?php esc_attr_e( 'Copy component code', UILIBRARY_TEXT ); ?>"
            title="<?php esc_attr_e( 'Copy code to clipboard', UILIBRARY_TEXT ); ?>"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
            <?php _e( 'Copy', UILIBRARY_TEXT ); ?>
        </button>
    </div><!-- .card-footer -->

</article>

