<?php
/**
 * AntiGravity Theme - Code Tabs Template Part
 *
 * HTML/CSS/JS tab switcher with syntax highlighting and copy buttons.
 *
 * @package AntiGravity
 */

defined( 'ABSPATH' ) || exit;

$post_id   = get_the_ID();
$html_code = antigravity_get_component_meta( 'html_code', $post_id );
$css_code  = antigravity_get_component_meta( 'css_code',  $post_id );
$js_code   = antigravity_get_component_meta( 'js_code',   $post_id );

// Determine first available tab
$first_tab = $html_code ? 'html' : ( $css_code ? 'css' : ( $js_code ? 'js' : '' ) );

if ( ! $first_tab ) return;
?>

<div class="code-tabs" id="code-tabs">

    <!-- Tab Header -->
    <div class="code-tabs__header" role="tablist" aria-label="<?php esc_attr_e( 'Code tabs', UILIBRARY_TEXT ); ?>">

        <?php if ( $html_code ) : ?>
            <button
                class="code-tab-btn <?php echo $first_tab === 'html' ? 'is-active' : ''; ?>"
                data-tab="html"
                data-lang="html"
                role="tab"
                aria-selected="<?php echo $first_tab === 'html' ? 'true' : 'false'; ?>"
                aria-controls="panel-html"
            >
                <span class="code-tab-btn__lang">HTML</span>
                HTML
            </button>
        <?php endif; ?>

        <?php if ( $css_code ) : ?>
            <button
                class="code-tab-btn <?php echo $first_tab === 'css' ? 'is-active' : ''; ?>"
                data-tab="css"
                data-lang="css"
                role="tab"
                aria-selected="<?php echo $first_tab === 'css' ? 'true' : 'false'; ?>"
                aria-controls="panel-css"
            >
                <span class="code-tab-btn__lang">CSS</span>
                CSS
            </button>
        <?php endif; ?>

        <?php if ( $js_code ) : ?>
            <button
                class="code-tab-btn <?php echo $first_tab === 'js' ? 'is-active' : ''; ?>"
                data-tab="js"
                data-lang="js"
                role="tab"
                aria-selected="<?php echo $first_tab === 'js' ? 'true' : 'false'; ?>"
                aria-controls="panel-js"
            >
                <span class="code-tab-btn__lang">JS</span>
                JavaScript
            </button>
        <?php endif; ?>

        <div class="code-tabs__header-spacer"></div>

        <!-- Copy All button -->
        <button class="code-tabs__copy-all" aria-label="<?php esc_attr_e( 'Copy all code', UILIBRARY_TEXT ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
            <?php _e( 'Copy All', UILIBRARY_TEXT ); ?>
        </button>

    </div><!-- .code-tabs__header -->

    <!-- HTML Panel -->
    <?php if ( $html_code ) : ?>
        <div
            class="code-panel <?php echo $first_tab === 'html' ? 'is-active' : ''; ?>"
            data-panel="html"
            id="panel-html"
            role="tabpanel"
            aria-labelledby="tab-html"
        >
            <button class="copy-btn" aria-label="<?php esc_attr_e( 'Copy HTML code', UILIBRARY_TEXT ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                <?php _e( 'Copy', UILIBRARY_TEXT ); ?>
            </button>
            <pre><code class="language-html"><?php echo esc_html( $html_code ); ?></code></pre>
        </div>
    <?php endif; ?>

    <!-- CSS Panel -->
    <?php if ( $css_code ) : ?>
        <div
            class="code-panel <?php echo $first_tab === 'css' ? 'is-active' : ''; ?>"
            data-panel="css"
            id="panel-css"
            role="tabpanel"
            aria-labelledby="tab-css"
        >
            <button class="copy-btn" aria-label="<?php esc_attr_e( 'Copy CSS code', UILIBRARY_TEXT ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                <?php _e( 'Copy', UILIBRARY_TEXT ); ?>
            </button>
            <pre><code class="language-css"><?php echo esc_html( $css_code ); ?></code></pre>
        </div>
    <?php endif; ?>

    <!-- JS Panel -->
    <?php if ( $js_code ) : ?>
        <div
            class="code-panel <?php echo $first_tab === 'js' ? 'is-active' : ''; ?>"
            data-panel="js"
            id="panel-js"
            role="tabpanel"
            aria-labelledby="tab-js"
        >
            <button class="copy-btn" aria-label="<?php esc_attr_e( 'Copy JavaScript code', UILIBRARY_TEXT ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                <?php _e( 'Copy', UILIBRARY_TEXT ); ?>
            </button>
            <pre><code class="language-javascript"><?php echo esc_html( $js_code ); ?></code></pre>
        </div>
    <?php endif; ?>

</div><!-- .code-tabs -->

