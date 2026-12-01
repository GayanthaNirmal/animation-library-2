<?php
/**
 * AntiGravity Theme - Live Preview Template Part
 *
 * Renders the live iframe preview panel for a single component.
 * Relies on preview.js to actually inject content into the iframe.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

$post_id      = get_the_ID();
$html_code    = antigravity_get_component_meta( 'html_code',    $post_id );
$css_code     = antigravity_get_component_meta( 'css_code',     $post_id );
$js_code      = antigravity_get_component_meta( 'js_code',      $post_id );
$preview_type = antigravity_get_component_meta( 'preview_type', $post_id ) ?: 'iframe';
?>

<div
    class="live-preview"
    id="live-preview"
    data-preview-type="<?php echo esc_attr( $preview_type ); ?>"
    data-html="<?php echo esc_attr( rawurlencode( $html_code ?: '' ) ); ?>"
    data-css="<?php echo esc_attr( rawurlencode( $css_code  ?: '' ) ); ?>"
    data-js="<?php echo esc_attr( rawurlencode( $js_code   ?: '' ) ); ?>"
>
    <!-- Toolbar -->
    <div class="live-preview__toolbar">
        <div class="live-preview__dots" aria-hidden="true">
            <span class="live-preview__dot"></span>
            <span class="live-preview__dot"></span>
            <span class="live-preview__dot"></span>
        </div>

        <span class="live-preview__label">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:middle;margin-right:4px;"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg>
            <?php _e( 'Live Preview', UILIBRARY_TEXT ); ?>
        </span>

        <div class="live-preview__actions">
            <!-- Refresh preview -->
            <button
                class="preview-action-btn"
                id="refresh-preview"
                title="<?php esc_attr_e( 'Refresh preview', UILIBRARY_TEXT ); ?>"
                aria-label="<?php esc_attr_e( 'Refresh preview', UILIBRARY_TEXT ); ?>"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
            </button>

            <!-- Open in new tab -->
            <button
                class="preview-action-btn preview-open-btn"
                title="<?php esc_attr_e( 'Open in new tab', UILIBRARY_TEXT ); ?>"
                aria-label="<?php esc_attr_e( 'Open preview in new tab', UILIBRARY_TEXT ); ?>"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            </button>
        </div>
    </div><!-- .live-preview__toolbar -->

    <!-- Iframe wrapper (JS injects iframe here) -->
    <div class="live-preview__iframe-wrapper" id="preview-iframe-wrapper">
        <!-- No-JS fallback -->
        <noscript>
            <div class="live-preview__inline" style="text-align:center;padding:var(--space-8);">
                <p style="color:var(--color-text-muted);">
                    <?php _e( 'Enable JavaScript to see the live preview.', UILIBRARY_TEXT ); ?>
                </p>
            </div>
        </noscript>

        <?php if ( ! $html_code && ! $css_code && ! $js_code ) : ?>
            <div class="live-preview__inline" style="text-align:center;">
                <span style="font-size:3rem;display:block;margin-bottom:var(--space-4);opacity:0.3;">🎨</span>
                <p style="color:var(--color-text-muted);"><?php _e( 'No preview available.', UILIBRARY_TEXT ); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Size controls -->
    <div class="preview-size-controls">
        <span style="font-size:0.75rem;color:var(--color-text-muted);margin-right:var(--space-2);"><?php _e( 'Preview size:', UILIBRARY_TEXT ); ?></span>
        <button class="preview-size-btn" data-size="mobile" title="Mobile (375px)">
            📱 <?php _e( 'Mobile', UILIBRARY_TEXT ); ?>
        </button>
        <button class="preview-size-btn" data-size="tablet" title="Tablet (768px)">
            📟 <?php _e( 'Tablet', UILIBRARY_TEXT ); ?>
        </button>
        <button class="preview-size-btn is-active" data-size="desktop" title="Desktop (100%)">
            🖥 <?php _e( 'Desktop', UILIBRARY_TEXT ); ?>
        </button>
    </div>

</div><!-- .live-preview -->

