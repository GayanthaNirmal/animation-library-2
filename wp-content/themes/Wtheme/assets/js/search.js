/**
 * AntiGravity Theme — search.js
 *
 * AJAX-powered live search using admin-ajax.php.
 * Debounces input and renders results in a dropdown or replaces grid.
 *
 * @package AntiGravity
 */

'use strict';

document.addEventListener( 'DOMContentLoaded', () => {
    initLiveSearch();
    initSearchPage();
} );

/* ── Debounce utility ────────────────────────────────────────────────────── */
function debounce( fn, delay ) {
    let timer;
    return ( ...args ) => {
        clearTimeout( timer );
        timer = setTimeout( () => fn( ...args ), delay );
    };
}

/* ── 1. Live Search (Hero / Archive search bar) ──────────────────────────── */
function initLiveSearch() {
    const inputs = document.querySelectorAll( '[data-live-search]' );

    inputs.forEach( input => {
        const wrapper     = input.closest( '.search-wrapper' );
        const resultsBox  = wrapper?.querySelector( '.search-results-live' );
        const targetGrid  = document.getElementById( 'components-grid' );
        const emptyState  = document.getElementById( 'components-empty' );
        const countEl     = document.getElementById( 'components-count' );

        if ( ! wrapper ) return;

        const doSearch = debounce( async ( value ) => {
            if ( ! value || value.length < 2 ) {
                // Restore all cards
                if ( targetGrid ) {
                    targetGrid.querySelectorAll( '.component-card' ).forEach( c => c.style.display = '' );
                }
                if ( resultsBox ) resultsBox.classList.remove( 'is-visible' );
                return;
            }

            // Show loading state
            if ( resultsBox ) {
                resultsBox.innerHTML = '<div class="search-result-item"><div class="loading-spinner"></div></div>';
                resultsBox.classList.add( 'is-visible' );
            }

            try {
                const data = await fetchSearch( value );
                handleSearchResults( data, resultsBox, targetGrid, emptyState, countEl, value );
            } catch( err ) {
                console.warn( 'AntiGravity Search Error:', err );
                if ( resultsBox ) {
                    resultsBox.innerHTML = `<div class="search-result-item">${ window.antigravityAjax?.strings?.error || 'Search error.' }</div>`;
                }
            }
        }, 300 );

        input.addEventListener( 'input', ( e ) => doSearch( e.target.value.trim() ) );

        // Close dropdown on outside click
        document.addEventListener( 'click', ( e ) => {
            if ( ! wrapper.contains( e.target ) ) {
                resultsBox?.classList.remove( 'is-visible' );
            }
        } );

        // Keyboard: close on Escape
        input.addEventListener( 'keydown', ( e ) => {
            if ( e.key === 'Escape' ) {
                resultsBox?.classList.remove( 'is-visible' );
                input.blur();
            }
        } );

        // Keyboard navigation in results
        input.addEventListener( 'keydown', ( e ) => {
            if ( ! resultsBox?.classList.contains( 'is-visible' ) ) return;
            const items = resultsBox.querySelectorAll( '.search-result-item' );
            const current = resultsBox.querySelector( '.search-result-item:focus' );
            let next;

            if ( e.key === 'ArrowDown' ) {
                e.preventDefault();
                next = current ? current.nextElementSibling : items[0];
                next?.focus();
            } else if ( e.key === 'ArrowUp' ) {
                e.preventDefault();
                next = current ? current.previousElementSibling : items[ items.length - 1 ];
                next?.focus();
            }
        } );
    } );
}

/* ── 2. Fetch search results via AJAX ────────────────────────────────────── */
async function fetchSearch( query, category = '', difficulty = '' ) {
    const config  = window.antigravityAjax;
    if ( ! config?.ajax_url ) throw new Error( 'No AJAX config' );

    const body = new URLSearchParams( {
        action:     config.action || 'antigravity_search',
        nonce:      config.nonce  || '',
        search:     query,
        category:   category,
        difficulty: difficulty,
    } );

    const response = await fetch( config.ajax_url, {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    body.toString(),
    } );

    if ( ! response.ok ) throw new Error( `HTTP ${ response.status }` );

    const json = await response.json();
    if ( ! json.success ) throw new Error( json.data || 'Search failed' );

    return json.data;
}

/* ── 3. Render search results ────────────────────────────────────────────── */
function handleSearchResults( results, resultsBox, targetGrid, emptyState, countEl, query ) {
    const noResults = window.antigravityAjax?.strings?.no_results || 'No components found.';

    // Update the dropdown results box
    if ( resultsBox ) {
        if ( ! results.length ) {
            resultsBox.innerHTML = `<div class="search-result-item"><span>${ noResults }</span></div>`;
        } else {
            resultsBox.innerHTML = results.map( item => `
                <a href="${ escapeHtml( item.permalink ) }" class="search-result-item" tabindex="0">
                    ${ item.thumbnail
                        ? `<img src="${ escapeHtml( item.thumbnail ) }" alt="" width="48" height="48" style="border-radius:6px;object-fit:cover;flex-shrink:0;">`
                        : `<div style="width:48px;height:48px;border-radius:6px;background:var(--color-card);flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">✨</div>`
                    }
                    <div>
                        <div class="search-result-item__title">${ escapeHtml( item.title ) }</div>
                        <div class="search-result-item__excerpt">${ escapeHtml( item.excerpt ) }</div>
                    </div>
                </a>
            ` ).join( '' );
        }
        resultsBox.classList.add( 'is-visible' );
    }

    // Filter the existing grid cards by title match
    if ( targetGrid ) {
        const lcQuery = query.toLowerCase();
        const cards   = targetGrid.querySelectorAll( '.component-card' );
        let   visible = 0;

        cards.forEach( card => {
            const title = ( card.dataset.title || '' ).toLowerCase();
            const tags  = ( card.dataset.tags  || '' ).toLowerCase();
            const match = title.includes( lcQuery ) || tags.includes( lcQuery );
            card.style.display = match ? '' : 'none';
            if ( match ) visible++;
        } );

        if ( countEl ) countEl.textContent = visible;
        if ( emptyState ) emptyState.style.display = visible === 0 ? 'block' : 'none';
    }
}

/* ── 4. Search Results Page ──────────────────────────────────────────────── */
function initSearchPage() {
    const form = document.querySelector( '.search-form' );
    if ( ! form ) return;

    // Highlight search terms in results
    const searchInput = form.querySelector( 'input[name="s"]' );
    if ( ! searchInput?.value ) return;

    const query = searchInput.value.trim();
    if ( ! query ) return;

    document.querySelectorAll( '.entry-title, .entry-excerpt' ).forEach( el => {
        highlightText( el, query );
    } );
}

/* ── Utility: highlight search term in element ───────────────────────────── */
function highlightText( el, term ) {
    if ( ! el.innerHTML || ! term ) return;
    const regex  = new RegExp( `(${ term.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' ) })`, 'gi' );
    el.innerHTML = el.innerHTML.replace( regex, '<mark style="background:rgba(124,58,237,0.3);color:inherit;border-radius:3px;padding:0 2px;">$1</mark>' );
}

/* ── Utility: escape HTML to prevent XSS in rendered results ─────────────── */
function escapeHtml( str ) {
    const el = document.createElement( 'div' );
    el.textContent = str || '';
    return el.innerHTML;
}

// Expose for external use
window.AntiGravity = window.AntiGravity || {};
window.AntiGravity.fetchSearch    = fetchSearch;
window.AntiGravity.escapeHtml     = escapeHtml;
