/**
 * AntiGravity Theme — copy-code.js
 *
 * Clipboard copy logic for code tabs and card copy buttons.
 * Uses the native Clipboard API with a textarea fallback.
 *
 * @package AntiGravity
 */

'use strict';

document.addEventListener( 'DOMContentLoaded', () => {
    initCodeTabs();
    initCopyButtons();
    initCardCopyButtons();
} );

/* ── 1. Code Tabs ──────────────────────────────────────────────────────────── */
function initCodeTabs() {
    document.querySelectorAll( '.code-tabs' ).forEach( tabsEl => {
        const buttons = tabsEl.querySelectorAll( '.code-tab-btn' );
        const panels  = tabsEl.querySelectorAll( '.code-panel' );

        if ( ! buttons.length ) return;

        // Activate first tab by default if none active
        if ( ! tabsEl.querySelector( '.code-tab-btn.is-active' ) ) {
            buttons[0]?.classList.add( 'is-active' );
            panels[0]?.classList.add( 'is-active' );
        }

        buttons.forEach( btn => {
            btn.addEventListener( 'click', () => {
                const target = btn.dataset.tab;

                // Deactivate all
                buttons.forEach( b => b.classList.remove( 'is-active' ) );
                panels.forEach( p => p.classList.remove( 'is-active' ) );

                // Activate selected
                btn.classList.add( 'is-active' );
                const panel = tabsEl.querySelector( `[data-panel="${ target }"]` );
                if ( panel ) {
                    panel.classList.add( 'is-active' );
                    // Re-highlight with Prism if available
                    if ( window.Prism ) {
                        panel.querySelectorAll( 'code' ).forEach( code => {
                            Prism.highlightElement( code );
                        } );
                    }
                }
            } );
        } );

        // Keyboard navigation between tabs
        buttons.forEach( ( btn, i ) => {
            btn.addEventListener( 'keydown', ( e ) => {
                let next = null;
                if ( e.key === 'ArrowRight' ) next = buttons[ i + 1 ] || buttons[0];
                if ( e.key === 'ArrowLeft' )  next = buttons[ i - 1 ] || buttons[ buttons.length - 1 ];
                if ( next ) { e.preventDefault(); next.click(); next.focus(); }
            } );
        } );
    } );
}

/* ── 2. Per-panel Copy Buttons ─────────────────────────────────────────────── */
function initCopyButtons() {
    document.querySelectorAll( '.copy-btn' ).forEach( btn => {
        btn.addEventListener( 'click', () => {
            const panel   = btn.closest( '.code-panel' );
            const codeEl  = panel?.querySelector( 'code' ) || panel?.querySelector( 'pre' );
            if ( ! codeEl ) return;

            const text = codeEl.innerText || codeEl.textContent || '';
            copyToClipboard( text, btn );
        } );
    } );
}

/* ── 3. Card Copy Buttons (copies all code) ──────────────────────────────── */
function initCardCopyButtons() {
    document.querySelectorAll( '.card-copy-btn' ).forEach( btn => {
        btn.addEventListener( 'click', ( e ) => {
            e.preventDefault();
            e.stopPropagation();

            const htmlCode = btn.dataset.html || '';
            const cssCode  = btn.dataset.css  || '';
            const jsCode   = btn.dataset.js   || '';

            // Build a combined snippet
            let combined = '';
            if ( htmlCode ) combined += `<!-- HTML -->\n${ htmlCode }\n\n`;
            if ( cssCode  ) combined += `/* CSS */\n${ cssCode }\n\n`;
            if ( jsCode   ) combined += `// JS\n${ jsCode }`;

            copyToClipboard( combined.trim(), btn );
        } );
    } );
}

/* ── 4. Core Copy Utility ─────────────────────────────────────────────────── */
function copyToClipboard( text, triggerEl ) {
    const doFeedback = ( success ) => {
        if ( ! triggerEl ) return;
        const original = triggerEl.innerHTML;
        const successMsg = window.antigravityData?.copy_success || 'Copied!';
        const errorMsg   = window.antigravityData?.copy_error   || 'Error';
        const msg        = success ? successMsg : errorMsg;

        triggerEl.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> ${ msg }`;
        triggerEl.classList.add( success ? 'is-copied' : 'is-error' );

        setTimeout( () => {
            triggerEl.innerHTML = original;
            triggerEl.classList.remove( 'is-copied', 'is-error' );
        }, 2000 );
    };

    // Modern Clipboard API
    if ( navigator.clipboard && navigator.clipboard.writeText ) {
        navigator.clipboard.writeText( text )
            .then( () => doFeedback( true ) )
            .catch( () => fallbackCopy( text, doFeedback ) );
        return;
    }

    fallbackCopy( text, doFeedback );
}

/* Textarea-based fallback for older browsers */
function fallbackCopy( text, callback ) {
    const textarea = document.createElement( 'textarea' );
    textarea.value = text;
    textarea.setAttribute( 'readonly', '' );
    textarea.style.cssText = 'position:fixed;top:-9999px;left:-9999px;opacity:0;';
    document.body.appendChild( textarea );
    textarea.select();
    textarea.setSelectionRange( 0, textarea.value.length );

    try {
        const success = document.execCommand( 'copy' );
        callback( success );
    } catch {
        callback( false );
    } finally {
        document.body.removeChild( textarea );
    }
}

/* ── 5. Copy All Code (from code-tabs header button) ──────────────────────── */
document.addEventListener( 'click', ( e ) => {
    const copyAll = e.target.closest( '.code-tabs__copy-all' );
    if ( ! copyAll ) return;

    const tabsEl = copyAll.closest( '.code-tabs' );
    if ( ! tabsEl ) return;

    // Collect all visible panels
    let allCode = '';
    tabsEl.querySelectorAll( '.code-panel' ).forEach( panel => {
        const lang  = panel.dataset.panel || '';
        const code  = panel.querySelector( 'code, pre' );
        if ( code && code.textContent.trim() ) {
            const comment = lang === 'html' ? `<!-- ${ lang.toUpperCase() } -->`
                          : lang === 'css'  ? `/* ${ lang.toUpperCase() } */`
                          : `// ${ lang.toUpperCase() }`;
            allCode += `${ comment }\n${ code.innerText || code.textContent }\n\n`;
        }
    } );

    copyToClipboard( allCode.trim(), copyAll );
} );

// Expose for external use
window.AntiGravity = window.AntiGravity || {};
window.AntiGravity.copyToClipboard = copyToClipboard;
