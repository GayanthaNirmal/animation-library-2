<?php
/**
 * AntiGravity Theme - Footer Widgets Template Part
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

$footer_about    = get_theme_mod( 'antigravity_footer_about', __( 'UILibrary is a free animation component library for developers and designers.', UILIBRARY_TEXT ) );
$github_url      = get_theme_mod( 'antigravity_about_github',  'https://github.com/yourusername' );
$twitter_url     = get_theme_mod( 'antigravity_about_twitter', 'https://twitter.com/yourusername' );
$linkedin_url    = get_theme_mod( 'antigravity_about_linkedin', '' );
?>

<div class="footer-widgets">
    <div class="container">
        <div class="footer-widgets__grid">

            <!-- Column 1: Brand / About -->
            <div class="footer-col footer-col--brand">
                <?php if ( is_active_sidebar( 'footer-about' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-about' ); ?>
                <?php else : ?>
                    <!-- Default brand content -->
                    <div class="widget">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-brand__logo">
                            UI<span class="accent">Library</span>
                        </a>
                        <p class="footer-brand__desc"><?php echo esc_html( $footer_about ); ?></p>

                        <!-- Social icons -->
                        <div class="footer-social">
                            <?php if ( $github_url ) : ?>
                                <a href="<?php echo esc_url( $github_url ); ?>" class="footer-social__link" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                                    <?php echo antigravity_social_icon( 'github' ); ?>
                                </a>
                            <?php endif; ?>
                            <?php if ( $twitter_url ) : ?>
                                <a href="<?php echo esc_url( $twitter_url ); ?>" class="footer-social__link" target="_blank" rel="noopener noreferrer" aria-label="Twitter/X">
                                    <?php echo antigravity_social_icon( 'twitter' ); ?>
                                </a>
                            <?php endif; ?>
                            <?php if ( $linkedin_url ) : ?>
                                <a href="<?php echo esc_url( $linkedin_url ); ?>" class="footer-social__link" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                                    <?php echo antigravity_social_icon( 'linkedin' ); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="footer-col footer-col--links">
                <?php if ( is_active_sidebar( 'footer-links' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-links' ); ?>
                <?php else : ?>
                    <!-- Default quick links -->
                    <div class="widget">
                        <h3 class="widget-title"><?php _e( 'Quick Links', UILIBRARY_TEXT ); ?></h3>
                        <ul>
                            <li>
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                    <?php _e( 'Home', UILIBRARY_TEXT ); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( get_post_type_archive_link( 'animation_component' ) ); ?>">
                                    <?php _e( 'All Components', UILIBRARY_TEXT ); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( antigravity_page_url( 'about' ) ); ?>">
                                    <?php _e( 'About Me', UILIBRARY_TEXT ); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( antigravity_page_url( 'donate' ) ); ?>">
                                    <?php _e( 'Donate / Support', UILIBRARY_TEXT ); ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Column 3: Categories -->
            <div class="footer-col footer-col--categories">
                <?php if ( is_active_sidebar( 'footer-categories' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-categories' ); ?>
                <?php else : ?>
                    <!-- Default categories list -->
                    <div class="widget">
                        <h3 class="widget-title"><?php _e( 'Categories', UILIBRARY_TEXT ); ?></h3>
                        <?php
                        $cats = get_terms( [
                            'taxonomy'   => 'component_category',
                            'hide_empty' => true,
                            'number'     => 8,
                        ] );
                        if ( ! is_wp_error( $cats ) && $cats ) :
                        ?>
                        <ul>
                            <?php foreach ( $cats as $cat ) : ?>
                                <li>
                                    <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
                                        <?php echo esc_html( $cat->name ); ?>
                                        <span style="color:var(--color-border);font-size:0.75rem;">(<?php echo esc_html( $cat->count ); ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php else : ?>
                            <p style="font-size:0.875rem;color:var(--color-text-muted);">
                                <?php _e( 'No categories yet.', UILIBRARY_TEXT ); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div><!-- .footer-widgets__grid -->
    </div><!-- .container -->
</div><!-- .footer-widgets -->

