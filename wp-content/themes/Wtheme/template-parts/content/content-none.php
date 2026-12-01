<?php
/**
 * AntiGravity Theme - Content None Template Part
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="empty-state content-none">
    <span class="empty-state__icon">🌌</span>
    <h2 class="empty-state__title">
        <?php
        if ( is_search() ) {
            _e( 'Nothing Found', UILIBRARY_TEXT );
        } else {
            _e( 'No Content Yet', UILIBRARY_TEXT );
        }
        ?>
    </h2>
    <p class="empty-state__text">
        <?php
        if ( is_search() ) {
            _e( 'Sorry, no results matched your search. Try different keywords or browse all components.', UILIBRARY_TEXT );
        } elseif ( is_post_type_archive( 'animation_component' ) ) {
            _e( 'No animation components have been published yet. Check back soon!', UILIBRARY_TEXT );
        } else {
            _e( 'It looks like nothing was found at this location.', UILIBRARY_TEXT );
        }
        ?>
    </p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
        <?php _e( 'Return Home', UILIBRARY_TEXT ); ?>
    </a>
</div>

