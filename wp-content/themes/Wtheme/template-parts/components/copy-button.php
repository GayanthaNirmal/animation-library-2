<?php
/**
 * AntiGravity Theme - Copy Button Template Part
 *
 * Quick-action copy buttons for the single component sidebar.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

$post_id   = get_the_ID();
$html_code = antigravity_get_component_meta( 'html_code', $post_id );
$css_code  = antigravity_get_component_meta( 'css_code',  $post_id );
$js_code   = antigravity_get_component_meta( 'js_code',   $post_id );
?>

<div class="quick-copy-actions" style="display:flex;flex-direction:column;gap:var(--space-3);">

    <?php if ( $html_code ) : ?>
        <button
            class="copy-btn"
            style="position:static;width:100%;justify-content:center;"
            data-copy-target="html"
            data-copy-value="<?php echo esc_attr( rawurlencode( $html_code ) ); ?>"
            aria-label="<?php esc_attr_e( 'Copy HTML', UILIBRARY_TEXT ); ?>"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
            <?php _e( 'Copy HTML', UILIBRARY_TEXT ); ?>
        </button>
    <?php endif; ?>

    <?php if ( $css_code ) : ?>
        <button
            class="copy-btn"
            style="position:static;width:100%;justify-content:center;"
            data-copy-target="css"
            data-copy-value="<?php echo esc_attr( rawurlencode( $css_code ) ); ?>"
            aria-label="<?php esc_attr_e( 'Copy CSS', UILIBRARY_TEXT ); ?>"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.07 4.93l-1.41 1.41M5.34 18.66l-1.41 1.41M14.12 2.75l-.5 1.93M10.38 19.32l-.5 1.93M19.07 19.07l-1.41-1.41M5.34 5.34 3.93 3.93M14.12 21.25l-.5-1.93M10.38 4.68l-.5-1.93"></path></svg>
            <?php _e( 'Copy CSS', UILIBRARY_TEXT ); ?>
        </button>
    <?php endif; ?>

    <?php if ( $js_code ) : ?>
        <button
            class="copy-btn"
            style="position:static;width:100%;justify-content:center;"
            data-copy-target="js"
            data-copy-value="<?php echo esc_attr( rawurlencode( $js_code ) ); ?>"
            aria-label="<?php esc_attr_e( 'Copy JavaScript', UILIBRARY_TEXT ); ?>"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
            <?php _e( 'Copy JavaScript', UILIBRARY_TEXT ); ?>
        </button>
    <?php endif; ?>

</div>

<script>
// Sidebar quick-copy buttons (self-contained, no dependency)
document.querySelectorAll('[data-copy-target]').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var raw = this.dataset.copyValue || '';
        var text = decodeURIComponent(raw);
        if (!text) return;

        var original = this.innerHTML;
        var self = this;

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                self.innerHTML = '✅ <?php esc_html_e( 'Copied!', UILIBRARY_TEXT ); ?>';
                self.classList.add('is-copied');
                setTimeout(function() {
                    self.innerHTML = original;
                    self.classList.remove('is-copied');
                }, 2000);
            });
        }
    });
});
</script>

