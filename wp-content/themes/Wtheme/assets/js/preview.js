/**
 * AntiGravity Theme — preview.js
 *
 * Live component preview renderer.
 * Handles iframe-based and inline previews for single component pages.
 *
 * @package AntiGravity
 */

'use strict';

document.addEventListener( 'DOMContentLoaded', () => {
    initLivePreviews();
    initPreviewSizeControls();
    initHowToUseAccordion();
    initNewTabPreview();
} );

/* ── 1. Build and Inject Iframe Preview ─────────────────────────────────── */
function initLivePreviews() {
    document.querySelectorAll( '.live-preview[data-preview-type]' ).forEach( container => {
        const type    = container.dataset.previewType || 'inline';
        const html    = decodeURIComponent( container.dataset.html  || '' );
        const css     = decodeURIComponent( container.dataset.css   || '' );
        const js      = decodeURIComponent( container.dataset.js    || '' );

        if ( ! html && ! css && ! js ) return;

        if ( type === 'iframe' || type === 'inline' ) {
            buildIframePreview( container, html, css, js );
        }
    } );
}

function buildIframePreview( container, html, css, js ) {
    const wrapper = container.querySelector( '.live-preview__iframe-wrapper' );
    if ( ! wrapper ) return;

    const iframe = document.createElement( 'iframe' );
    iframe.classList.add( 'live-preview__iframe' );
    iframe.setAttribute( 'sandbox', 'allow-scripts allow-same-origin' );
    iframe.setAttribute( 'title', 'Component Preview' );
    iframe.setAttribute( 'loading', 'lazy' );

    wrapper.innerHTML = '';
    wrapper.appendChild( iframe );

    const doc     = iframe.contentDocument || iframe.contentWindow?.document;
    if ( ! doc ) return;

    const iframeContent = buildPreviewHTML( html, css, js );
    doc.open();
    doc.write( iframeContent );
    doc.close();

    // Auto-size iframe to its content
    iframe.addEventListener( 'load', () => {
        try {
            const contentHeight = doc.documentElement.scrollHeight;
            iframe.style.height = Math.max( 240, Math.min( contentHeight, 600 ) ) + 'px';
        } catch( _ ) {}
    } );
}

function buildPreviewHTML( html, css, js ) {
    return `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* AntiGravity Preview Reset */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html, body {
    min-height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    font-family: system-ui, sans-serif;
}
${ css }
</style>
</head>
<body>
${ html }
<script>
(function() {
    'use strict';
    ${ js }
})();
<\/script>
</body>
</html>`;
}

/* ── 2. Preview Size Controls (Mobile / Tablet / Desktop) ───────────────── */
function initPreviewSizeControls() {
    document.querySelectorAll( '.preview-size-controls' ).forEach( controls => {
        const buttons = controls.querySelectorAll( '.preview-size-btn' );
        const iframe  = controls.closest( '.live-preview' )?.querySelector( '.live-preview__iframe' );
        const wrapper = controls.closest( '.live-preview' )?.querySelector( '.live-preview__iframe-wrapper' );

        if ( ! buttons.length ) return;

        const sizes = {
            mobile:  '375px',
            tablet:  '768px',
            desktop: '100%',
        };

        buttons.forEach( btn => {
            btn.addEventListener( 'click', () => {
                buttons.forEach( b => b.classList.remove( 'is-active' ) );
                btn.classList.add( 'is-active' );

                const sizeKey = btn.dataset.size || 'desktop';
                if ( iframe )  iframe.style.maxWidth  = sizes[ sizeKey ] || '100%';
                if ( wrapper ) wrapper.style.maxWidth  = sizes[ sizeKey ] || '100%';
            } );
        } );
    } );
}

/* ── 3. How-to-Use Accordion ─────────────────────────────────────────────── */
function initHowToUseAccordion() {
    document.querySelectorAll( '.how-to-use__toggle' ).forEach( toggle => {
        toggle.addEventListener( 'click', () => {
            const parent = toggle.closest( '.how-to-use' );
            if ( ! parent ) return;

            const isOpen = parent.classList.toggle( 'is-open' );
            toggle.setAttribute( 'aria-expanded', String( isOpen ) );
        } );
    } );
}

/* ── 4. Open Preview in New Tab ──────────────────────────────────────────── */
function initNewTabPreview() {
    document.querySelectorAll( '.preview-open-btn' ).forEach( btn => {
        btn.addEventListener( 'click', () => {
            const container = btn.closest( '.live-preview[data-preview-type]' );
            if ( ! container ) return;

            const html = decodeURIComponent( container.dataset.html || '' );
            const css  = decodeURIComponent( container.dataset.css  || '' );
            const js   = decodeURIComponent( container.dataset.js   || '' );

            const content = buildPreviewHTML( html, css, js );
            const blob    = new Blob( [ content ], { type: 'text/html' } );
            const url     = URL.createObjectURL( blob );
            const win     = window.open( url, '_blank' );

            if ( win ) {
                win.addEventListener( 'load', () => {
                    setTimeout( () => URL.revokeObjectURL( url ), 1000 );
                } );
            }
        } );
    } );
}

/* ── 5. Refresh Preview on Code Change (for future live editing) ─────────── */
function refreshPreview( container, html, css, js ) {
    buildIframePreview( container, html, css, js );
}

// Expose for potential future use
window.AntiGravity = window.AntiGravity || {};
window.AntiGravity.refreshPreview  = refreshPreview;
window.AntiGravity.buildPreviewHTML = buildPreviewHTML;
