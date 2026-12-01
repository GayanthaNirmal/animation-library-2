<?php
/**
 * Template Name: Donate
 * AntiGravity Theme - Donate Page
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();

$message   = get_theme_mod( 'antigravity_donate_message',  __( 'If AntiGravity saved you time or sparked inspiration, consider buying me a coffee!', UILIBRARY_TEXT ) );
$bmc_url   = get_theme_mod( 'antigravity_donate_bmc_url',   '' );
$paypal_url= get_theme_mod( 'antigravity_donate_paypal_url','');
$kofi_url  = get_theme_mod( 'antigravity_donate_kofi_url',  '' );

// Fallback placeholders if not configured
$bmc_url    = $bmc_url    ?: 'https://www.buymeacoffee.com/yourusername';
$paypal_url = $paypal_url ?: 'https://paypal.me/yourusername';
$kofi_url   = $kofi_url   ?: 'https://ko-fi.com/yourusername';

// Supporter wall — these would normally come from a CPT or option
$supporters = [
    [ 'name' => 'Alex M.',     'avatar' => '', 'amount' => '☕ x3' ],
    [ 'name' => 'Sarah K.',    'avatar' => '', 'amount' => '☕' ],
    [ 'name' => 'Dev Studio',  'avatar' => '', 'amount' => '☕ x5' ],
    [ 'name' => 'Jake P.',     'avatar' => '', 'amount' => '☕ x2' ],
    [ 'name' => 'Maria L.',    'avatar' => '', 'amount' => '☕' ],
    [ 'name' => 'Anonymous',   'avatar' => '', 'amount' => '☕' ],
];
?>

<main class="site-main" id="main" role="main">

    <!-- ── Donate Hero ───────────────────────────────────────────────────── -->
    <section class="section" style="background:linear-gradient(180deg,var(--color-surface) 0%,var(--color-bg) 60%);">
        <div class="container">
            <?php antigravity_breadcrumbs(); ?>

            <div class="donate-hero reveal">
                <span class="donate-hero__icon">☕</span>
                <h1 class="donate-hero__title">
                    <?php _e( 'Support', UILIBRARY_TEXT ); ?>
                    <span class="gradient-text"><?php _e( 'AntiGravity', UILIBRARY_TEXT ); ?></span>
                </h1>
                <p class="donate-hero__text"><?php echo esc_html( $message ); ?></p>

                <!-- Donation Buttons -->
                <div class="donate-buttons">

                    <a href="<?php echo esc_url( $bmc_url ); ?>" class="donate-btn donate-btn--bmc" target="_blank" rel="noopener noreferrer">
                        <span class="donate-btn__icon">☕</span>
                        <?php _e( 'Buy Me a Coffee', UILIBRARY_TEXT ); ?>
                    </a>

                    <a href="<?php echo esc_url( $paypal_url ); ?>" class="donate-btn donate-btn--paypal" target="_blank" rel="noopener noreferrer">
                        <span class="donate-btn__icon">💰</span>
                        <?php _e( 'Donate via PayPal', UILIBRARY_TEXT ); ?>
                    </a>

                    <a href="<?php echo esc_url( $kofi_url ); ?>" class="donate-btn donate-btn--kofi" target="_blank" rel="noopener noreferrer">
                        <span class="donate-btn__icon">🎮</span>
                        <?php _e( 'Support on Ko-fi', UILIBRARY_TEXT ); ?>
                    </a>

                </div><!-- .donate-buttons -->
            </div>

        </div>
    </section>

    <!-- ── Why Donate Section ───────────────────────────────────────────── -->
    <section class="section section--sm">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow"><?php _e( 'Why Support?', UILIBRARY_TEXT ); ?></span>
                <h2 class="section-title"><?php _e( 'Keep AntiGravity Free', UILIBRARY_TEXT ); ?></h2>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:var(--space-6);" class="reveal-stagger">
                <?php
                $reasons = [
                    [ 'icon' => '🆓', 'title' => __( 'Always Free',      UILIBRARY_TEXT ), 'desc' => __( 'Every component will always be free. No paywalls, no subscriptions.', UILIBRARY_TEXT ) ],
                    [ 'icon' => '⚡', 'title' => __( 'More Components',   UILIBRARY_TEXT ), 'desc' => __( 'Your support helps me spend more time creating new animations.', UILIBRARY_TEXT ) ],
                    [ 'icon' => '🔧', 'title' => __( 'Better Quality',    UILIBRARY_TEXT ), 'desc' => __( 'Donations fund better tooling and higher quality code.', UILIBRARY_TEXT ) ],
                    [ 'icon' => '🌍', 'title' => __( 'Open to Everyone',  UILIBRARY_TEXT ), 'desc' => __( 'AntiGravity is for all developers, regardless of budget.', UILIBRARY_TEXT ) ],
                ];
                foreach ( $reasons as $r ) :
                ?>
                <div style="background:var(--color-card);border:1px solid var(--color-border);border-radius:var(--radius);padding:var(--space-6);text-align:center;" class="component-card" style="cursor:default;">
                    <div style="font-size:2.5rem;margin-bottom:var(--space-4);"><?php echo esc_html( $r['icon'] ); ?></div>
                    <h3 style="font-size:1rem;font-weight:700;color:var(--color-text);margin-bottom:var(--space-3);"><?php echo esc_html( $r['title'] ); ?></h3>
                    <p style="font-size:0.875rem;color:var(--color-text-muted);"><?php echo esc_html( $r['desc'] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ── Page Content (editor) ────────────────────────────────────────── -->
    <?php while ( have_posts() ) : the_post(); ?>
        <?php if ( get_the_content() ) : ?>
            <section class="section section--sm">
                <div class="container--narrow">
                    <div class="entry-content reveal">
                        <?php the_content(); ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endwhile; ?>

    <!-- ── Supporter Wall ───────────────────────────────────────────────── -->
    <section class="section supporter-wall" style="border-top:1px solid var(--color-border);">
        <div class="container">

            <div class="section-header reveal">
                <span class="section-eyebrow"><?php _e( 'Thank You', UILIBRARY_TEXT ); ?></span>
                <h2 class="section-title">🌟 <?php _e( 'Our Supporters', UILIBRARY_TEXT ); ?></h2>
                <p class="section-subtitle">
                    <?php _e( 'These amazing people have supported AntiGravity. You rock!', UILIBRARY_TEXT ); ?>
                </p>
            </div>

            <div class="supporter-avatars reveal-stagger">
                <?php foreach ( $supporters as $s ) : ?>
                    <div class="supporter-avatar" title="<?php echo esc_attr( $s['name'] . ' — ' . $s['amount'] ); ?>">
                        <?php if ( $s['avatar'] ) : ?>
                            <img src="<?php echo esc_url( $s['avatar'] ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>" class="supporter-avatar__img">
                        <?php else : ?>
                            <div class="supporter-avatar__img" style="background:linear-gradient(135deg,var(--color-accent),var(--color-accent-alt));display:flex;align-items:center;justify-content:center;border-radius:50%;width:56px;height:56px;font-size:1.5rem;">
                                ☕
                            </div>
                        <?php endif; ?>
                        <p class="supporter-avatar__name"><?php echo esc_html( $s['name'] ); ?></p>
                        <p style="font-size:0.625rem;color:var(--color-border);"><?php echo esc_html( $s['amount'] ); ?></p>
                    </div>
                <?php endforeach; ?>

                <!-- Placeholder prompt -->
                <div class="supporter-avatar">
                    <a href="<?php echo esc_url( $bmc_url ); ?>" target="_blank" rel="noopener noreferrer" style="display:flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:50%;border:2px dashed var(--color-border);color:var(--color-text-muted);font-size:1.25rem;text-decoration:none;transition:all 0.2s;" title="Join the supporters!">
                        +
                    </a>
                    <p class="supporter-avatar__name"><?php _e( 'You?', UILIBRARY_TEXT ); ?></p>
                </div>
            </div>

        </div>
    </section>

    <!-- ── CTA repeat ───────────────────────────────────────────────────── -->
    <section class="section text-center" style="background:var(--color-surface);border-top:1px solid var(--color-border);">
        <div class="container">
            <div class="reveal">
                <h2 class="section-title"><?php _e( 'Not ready to donate?', UILIBRARY_TEXT ); ?></h2>
                <p class="section-subtitle"><?php _e( 'That\'s totally fine! Browse the library and use the components freely.', UILIBRARY_TEXT ); ?></p>
                <div style="margin-top:var(--space-8);">
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'animation_component' ) ); ?>" class="btn btn--secondary btn--lg">
                        <?php _e( '← Browse Components', UILIBRARY_TEXT ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>

