<?php
/**
 * AntiGravity Theme - Hero Home Section Template Part (Replaced with UILibrary Design)
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;
?>

<!-- ============ HERO ============ -->
<section class="hero">
  <h1 class="headline" id="headline">
    <div class="line line-1">
      <span class="word"><span><?php esc_html_e( 'Business', UILIBRARY_TEXT ); ?></span></span>
      <span class="word"><span><?php esc_html_e( 'Teams', UILIBRARY_TEXT ); ?></span></span>
    </div>
    <div class="line line-2">
      <span class="inline-img" id="inlineImg"></span>
      <span class="word"><span><?php esc_html_e( 'Around', UILIBRARY_TEXT ); ?></span></span>
      <span class="idea-pill" id="ideaPill">
        <span class="txt"><?php echo wp_kses_post( __( 'Behind every<br />great idea', UILIBRARY_TEXT ) ); ?></span>
        <span class="leaf"></span>
      </span>
    </div>
    <div class="line line-3">
      <span class="word"><span><?php esc_html_e( 'Analytical', UILIBRARY_TEXT ); ?></span></span>
      <span class="word"><span><?php esc_html_e( 'Work', UILIBRARY_TEXT ); ?></span></span>
    </div>
  </h1>
</section>

<!-- ============ BELOW HERO ============ -->
<section class="below">

  <!-- LEFT -->
  <div class="col-left">
    <div class="stack-block">
      <h3><?php esc_html_e( 'Modern data stack', UILIBRARY_TEXT ); ?></h3>
      <p><?php esc_html_e( 'The investment you\'ve made in every layer of the stack, by getting data you\'ve made meaningful into everyone\'s.', UILIBRARY_TEXT ); ?></p>
      <a href="#" class="read-more"><?php esc_html_e( 'Read more →', UILIBRARY_TEXT ); ?></a>
    </div>
    <div class="mini-card">
      <div class="mini-img coral"></div>
      <div class="lbl"><?php esc_html_e( 'Modern Business Intelligence', UILIBRARY_TEXT ); ?></div>
    </div>
  </div>

  <!-- CENTER -->
  <div class="col-center">
    <div class="try-pill-wrap">
      <button class="try-pill"><?php esc_html_e( 'Try for free', UILIBRARY_TEXT ); ?></button>
    </div>
    <div class="big-image" id="bigImage">
      <div class="sphere sp-1"></div>
      <div class="sphere sp-2"></div>
      <div class="sphere sp-3"></div>
      <div class="sphere sp-4"></div>
      <div class="sphere sp-5"></div>
      <div class="sphere sp-6"></div>
      <div class="sphere sp-7"></div>
      <button class="play-btn" aria-label="<?php esc_attr_e( 'Play Video', UILIBRARY_TEXT ); ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
          <polygon points="6 4 20 12 6 20" />
        </svg>
      </button>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="col-right">
    <div class="experts">
      <div class="avatar-stack">
        <div style="background-image: url('https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop&crop=faces')"></div>
        <div style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=faces')"></div>
        <div style="background-image: url('https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=80&h=80&fit=crop&crop=faces')"></div>
      </div>
      <div class="ex-txt"><?php echo wp_kses_post( __( 'Connect<br />More Experts', UILIBRARY_TEXT ) ); ?></div>
    </div>
    <div class="stat-block">
      <div class="num" data-count="120"><span>0</span><small>+</small></div>
      <p><?php esc_html_e( 'Perform complex, ad hoc analysis and empower.', UILIBRARY_TEXT ); ?></p>
    </div>
    <div class="figurine-card">
      <div class="figurine-img"></div>
    </div>
  </div>

</section>

<!-- ============ SECTION 2: FEATURES ============ -->
<section class="features" id="features">
  <div class="features-head">
    <div>
      <div class="eyebrow"><?php esc_html_e( 'Why UILibrary · The product', UILIBRARY_TEXT ); ?></div>
      <h2><?php echo wp_kses_post( __( 'Less dashboards.<br />More decisions.', UILIBRARY_TEXT ) ); ?></h2>
    </div>
    <p><?php esc_html_e( 'Tools that turn raw data into the kind of insight your team can actually act on — without waiting on a queue from analytics.', UILIBRARY_TEXT ); ?></p>
  </div>

  <div class="features-grid">
    <article class="feat-card">
      <div class="feat-icon ic-1"></div>
      <h3><?php esc_html_e( 'Pipelines that just work', UILIBRARY_TEXT ); ?></h3>
      <p><?php esc_html_e( 'Ingest from 200+ sources, transform with SQL or natural language, and ship clean tables in minutes — not weeks.', UILIBRARY_TEXT ); ?></p>
      <a href="#" class="feat-link"><?php esc_html_e( 'Explore pipelines →', UILIBRARY_TEXT ); ?></a>
    </article>
    <article class="feat-card">
      <div class="feat-icon ic-2"></div>
      <h3><?php esc_html_e( 'Self-serve analytics', UILIBRARY_TEXT ); ?></h3>
      <p><?php esc_html_e( 'Anyone on the team can pull a metric, run a cohort, or build a dashboard. Real autonomy, no extra training required.', UILIBRARY_TEXT ); ?></p>
      <a href="#" class="feat-link"><?php esc_html_e( 'See self-serve →', UILIBRARY_TEXT ); ?></a>
    </article>
    <article class="feat-card">
      <div class="feat-icon ic-3"></div>
      <h3><?php esc_html_e( 'AI-assisted exploration', UILIBRARY_TEXT ); ?></h3>
      <p><?php esc_html_e( 'Ask questions in plain language, get charts back. UILibrary learns your schema and the way your team actually thinks.', UILIBRARY_TEXT ); ?></p>
      <a href="#" class="feat-link"><?php esc_html_e( 'Meet the AI →', UILIBRARY_TEXT ); ?></a>
    </article>
  </div>
</section>

<!-- ============ SECTION 3: CTA ============ -->
<section class="cta-section" id="pricing">
  <div class="cta-inner">
    <h2><?php echo wp_kses_post( __( 'Bring your team<br /><em>around the data</em>.', UILIBRARY_TEXT ) ); ?></h2>
    <div class="cta-right">
      <p><?php esc_html_e( '30-day trial. No credit card. Full access to every layer of the stack from day one.', UILIBRARY_TEXT ); ?></p>
      <button class="cta-btn">
        <?php esc_html_e( 'Start the trial', UILIBRARY_TEXT ); ?>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
          <line x1="7" y1="17" x2="17" y2="7" />
          <polyline points="7 7 17 7 17 17" />
        </svg>
      </button>
    </div>
  </div>
</section>

