<?php
/**
 * Template Name: About Me
 * AntiGravity Theme - About Page
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

get_header();

$name     = get_theme_mod( 'antigravity_about_name',    'Your Name' );
$role     = get_theme_mod( 'antigravity_about_role',    'Frontend Developer & Designer' );
$bio      = get_theme_mod( 'antigravity_about_bio',     'I create beautiful web animations and share them freely with the community. AntiGravity is my gift to the developer world.' );
$github   = get_theme_mod( 'antigravity_about_github',  '' );
$twitter  = get_theme_mod( 'antigravity_about_twitter', '' );
$linkedin = get_theme_mod( 'antigravity_about_linkedin','');
$avatar   = get_theme_mod( 'antigravity_about_avatar',  '' );

$skills = [
    [ 'icon' => '🎨', 'name' => 'CSS Animation',  'level' => 'Expert' ],
    [ 'icon' => '⚡', 'name' => 'JavaScript',      'level' => 'Advanced' ],
    [ 'icon' => '⚛️', 'name' => 'React',           'level' => 'Advanced' ],
    [ 'icon' => '🐘', 'name' => 'PHP / WordPress', 'level' => 'Advanced' ],
    [ 'icon' => '🎭', 'name' => 'SVG Animation',   'level' => 'Expert' ],
    [ 'icon' => '🖼️', 'name' => 'Figma / Design',  'level' => 'Intermediate' ],
    [ 'icon' => '🔧', 'name' => 'Vanilla JS',      'level' => 'Expert' ],
    [ 'icon' => '🚀', 'name' => 'Performance',     'level' => 'Advanced' ],
];
?>

<main class="site-main" id="main" role="main">

    <!-- ── About Hero ────────────────────────────────────────────────────── -->
    <div class="about-hero" style="background:linear-gradient(180deg,var(--color-surface) 0%,var(--color-bg) 100%);">
        <div class="container">
            <?php antigravity_breadcrumbs(); ?>

            <div class="about-hero__inner">

                <!-- Text side -->
                <div class="reveal">
                    <h1 class="about-hero__name"><?php echo esc_html( $name ); ?></h1>
                    <p class="about-hero__role gradient-text"><?php echo esc_html( $role ); ?></p>
                    <p class="about-hero__bio"><?php echo esc_html( $bio ); ?></p>

                    <!-- Social links -->
                    <div class="about-hero__social">
                        <?php if ( $github ) : ?>
                            <a href="<?php echo esc_url( $github ); ?>" class="about-social-link" target="_blank" rel="noopener noreferrer">
                                <?php echo antigravity_social_icon( 'github' ); ?>
                                GitHub
                            </a>
                        <?php endif; ?>
                        <?php if ( $twitter ) : ?>
                            <a href="<?php echo esc_url( $twitter ); ?>" class="about-social-link" target="_blank" rel="noopener noreferrer">
                                <?php echo antigravity_social_icon( 'twitter' ); ?>
                                Twitter / X
                            </a>
                        <?php endif; ?>
                        <?php if ( $linkedin ) : ?>
                            <a href="<?php echo esc_url( $linkedin ); ?>" class="about-social-link" target="_blank" rel="noopener noreferrer">
                                <?php echo antigravity_social_icon( 'linkedin' ); ?>
                                LinkedIn
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( antigravity_page_url( 'donate' ) ); ?>" class="about-social-link btn--primary" style="background:var(--color-accent);color:#fff;border-color:var(--color-accent);">
                            ☕ <?php _e( 'Buy Me a Coffee', UILIBRARY_TEXT ); ?>
                        </a>
                    </div>
                </div>

                <!-- Avatar side -->
                <div class="about-avatar reveal">
                    <div class="about-avatar__ring" aria-hidden="true"></div>
                    <?php if ( $avatar ) : ?>
                        <img
                            src="<?php echo esc_url( $avatar ); ?>"
                            alt="<?php echo esc_attr( $name ); ?>"
                            class="about-avatar__img"
                            width="320"
                            height="320"
                        >
                    <?php else : ?>
                        <div class="about-avatar__placeholder" aria-label="<?php esc_attr_e( 'Developer avatar', UILIBRARY_TEXT ); ?>">
                            👨‍💻
                        </div>
                    <?php endif; ?>
                </div>

            </div><!-- .about-hero__inner -->
        </div><!-- .container -->
    </div><!-- .about-hero -->

    <!-- ── Skills Section ───────────────────────────────────────────────── -->
    <section class="section" id="skills">
        <div class="container">

            <div class="section-header reveal">
                <span class="section-eyebrow"><?php _e( 'Toolkit', UILIBRARY_TEXT ); ?></span>
                <h2 class="section-title"><?php _e( 'Skills & Tools', UILIBRARY_TEXT ); ?></h2>
                <p class="section-subtitle">
                    <?php _e( 'Technologies and tools I use to craft AntiGravity animations.', UILIBRARY_TEXT ); ?>
                </p>
            </div>

            <div class="skills-grid reveal-stagger">
                <?php foreach ( $skills as $skill ) : ?>
                    <div class="skill-card">
                        <span class="skill-card__icon"><?php echo esc_html( $skill['icon'] ); ?></span>
                        <span class="skill-card__name"><?php echo esc_html( $skill['name'] ); ?></span>
                        <span class="skill-card__level"><?php echo esc_html( $skill['level'] ); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- ── Page Content (from editor) ───────────────────────────────────── -->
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

    <!-- ── Stats / Fun Facts ────────────────────────────────────────────── -->
    <section class="section section--sm" style="background:var(--color-surface);border-top:1px solid var(--color-border);border-bottom:1px solid var(--color-border);">
        <div class="container">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:var(--space-8);text-align:center;" class="reveal-stagger">
                <?php
                $total = wp_count_posts( 'animation_component' )->publish ?? 0;
                $cats  = wp_count_terms( 'component_category' );
                $items = [
                    [ 'number' => $total . '+', 'label' => __( 'Free Components', UILIBRARY_TEXT ) ],
                    [ 'number' => is_wp_error( $cats ) ? '0' : $cats, 'label' => __( 'Categories', UILIBRARY_TEXT ) ],
                    [ 'number' => '100%', 'label' => __( 'Free Forever', UILIBRARY_TEXT ) ],
                    [ 'number' => '∞',   'label' => __( 'Inspiration', UILIBRARY_TEXT ) ],
                ];
                foreach ( $items as $item ) :
                ?>
                <div>
                    <div class="hero__stat-number" style="font-size:2.5rem;"><?php echo esc_html( $item['number'] ); ?></div>
                    <div class="hero__stat-label"><?php echo esc_html( $item['label'] ); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ── CTA Section ──────────────────────────────────────────────────── -->
    <section class="section text-center">
        <div class="container">
            <div class="reveal">
                <h2 class="section-title"><?php _e( 'Browse the Library', UILIBRARY_TEXT ); ?></h2>
                <p class="section-subtitle"><?php _e( 'Explore all free animation components ready to drop into your project.', UILIBRARY_TEXT ); ?></p>
                <div style="display:flex;gap:var(--space-4);justify-content:center;flex-wrap:wrap;margin-top:var(--space-8);">
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'animation_component' ) ); ?>" class="btn btn--primary btn--lg">
                        <?php _e( 'Browse Components', UILIBRARY_TEXT ); ?>
                    </a>
                    <a href="<?php echo esc_url( antigravity_page_url( 'donate' ) ); ?>" class="btn btn--secondary btn--lg">
                        ☕ <?php _e( 'Support the Project', UILIBRARY_TEXT ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>

