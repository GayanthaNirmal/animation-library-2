<?php
/**
 * AntiGravity Theme - Footer Bottom Bar Template Part
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

$copyright = get_theme_mod(
    'antigravity_footer_copyright',
    sprintf( __( '© %s UILibrary. All rights reserved.', UILIBRARY_TEXT ), date( 'Y' ) )
);

$terms_url   = antigravity_page_url( 'terms-and-conditions' );
$privacy_url = antigravity_page_url( 'privacy-policy' );

$github_url  = get_theme_mod( 'antigravity_about_github',  '' );
$twitter_url = get_theme_mod( 'antigravity_about_twitter', '' );
?>

<div class="footer-bottom">
    <div class="container">
        <div class="footer-bottom__inner">

            <!-- Copyright text -->
            <p class="footer-copyright">
                <?php echo wp_kses_post( $copyright ); ?>
                <span style="margin-left:var(--space-2);color:var(--color-border);">·</span>
                <?php printf(
                    /* translators: %s: emoji heart */
                    esc_html__( 'Made with %s for the web', UILIBRARY_TEXT ),
                    '❤️'
                ); ?>
            </p>

            <!-- Footer links + Social icons -->
            <div class="footer-links">
                <?php if ( $terms_url && $terms_url !== '#' ) : ?>
                    <a href="<?php echo esc_url( $terms_url ); ?>"><?php _e( 'Terms & Conditions', UILIBRARY_TEXT ); ?></a>
                <?php endif; ?>

                <?php if ( $privacy_url && $privacy_url !== '#' ) : ?>
                    <a href="<?php echo esc_url( $privacy_url ); ?>"><?php _e( 'Privacy Policy', UILIBRARY_TEXT ); ?></a>
                <?php endif; ?>

                <?php if ( has_nav_menu( 'footer' ) ) : ?>
                    <?php
                    wp_nav_menu( [
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'footer-nav-items',
                        'depth'          => 1,
                        'walker'         => null,
                        'fallback_cb'    => false,
                        'items_wrap'     => '%3$s', // no ul wrapper, just items
                        'before'         => '',
                        'after'          => '',
                    ] );
                    ?>
                <?php endif; ?>

                <!-- Social mini icons -->
                <div style="display:flex;gap:var(--space-2);margin-left:var(--space-2);">
                    <?php if ( $github_url ) : ?>
                        <a href="<?php echo esc_url( $github_url ); ?>" class="footer-social__link" style="width:28px;height:28px;" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                            <?php echo antigravity_social_icon( 'github' ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $twitter_url ) : ?>
                        <a href="<?php echo esc_url( $twitter_url ); ?>" class="footer-social__link" style="width:28px;height:28px;" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                            <?php echo antigravity_social_icon( 'twitter' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- .footer-bottom__inner -->
    </div><!-- .container -->
</div><!-- .footer-bottom -->

