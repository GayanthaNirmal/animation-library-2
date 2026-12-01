<?php
/**
 * AntiGravity Theme - Single Content Template Part
 *
 * Generic card for blog posts shown in archive/search grids.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'component-card' ); ?>>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="card-preview">
            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                <?php the_post_thumbnail( 'component-card', [ 'class' => 'card-preview__image', 'loading' => 'lazy', 'alt' => '' ] ); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="card-body">
        <div class="card-header">
            <h2 class="card-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
        </div>
        <?php if ( get_the_excerpt() ) : ?>
            <p class="card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
        <?php endif; ?>
    </div>

    <div class="card-footer">
        <span class="meta-date">
            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                <?php echo esc_html( get_the_date() ); ?>
            </time>
        </span>
        <a href="<?php the_permalink(); ?>" class="btn btn--ghost btn--sm">
            <?php _e( 'Read More', UILIBRARY_TEXT ); ?> →
        </a>
    </div>

</article>

