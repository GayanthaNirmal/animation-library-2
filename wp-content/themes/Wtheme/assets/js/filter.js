/**
 * AntiGravity Theme — filter.js
 *
 * Live category/tag filtering on the archive and home pages.
 * Filters component cards client-side (no page reload needed).
 *
 * @package AntiGravity
 */

'use strict';

document.addEventListener( 'DOMContentLoaded', () => {
    initFilterTabs();
    initDifficultyFilter();
    initSortControl();
    initViewToggle();
} );

/* ── 1. Category Filter Tabs ─────────────────────────────────────────────── */
function initFilterTabs() {
    const tabs        = document.querySelectorAll( '.filter-tab[data-filter]' );
    const grid        = document.getElementById( 'components-grid' );
    const emptyState  = document.getElementById( 'components-empty' );
    const countEl     = document.getElementById( 'components-count' );

    if ( ! tabs.length || ! grid ) return;

    tabs.forEach( tab => {
        tab.addEventListener( 'click', ( e ) => {
            e.preventDefault();

            // Update active tab
            tabs.forEach( t => t.classList.remove( 'is-active' ) );
            tab.classList.add( 'is-active' );

            const filter = tab.dataset.filter; // 'all' or category slug

            filterCards( grid, filter, getActiveFilters(), emptyState, countEl );
        } );
    } );
}

/* ── 2. Difficulty Filter Buttons ────────────────────────────────────────── */
function initDifficultyFilter() {
    const buttons     = document.querySelectorAll( '.difficulty-filter-btn' );
    const grid        = document.getElementById( 'components-grid' );
    const emptyState  = document.getElementById( 'components-empty' );
    const countEl     = document.getElementById( 'components-count' );

    if ( ! buttons.length || ! grid ) return;

    buttons.forEach( btn => {
        btn.addEventListener( 'click', () => {
            buttons.forEach( b => b.classList.remove( 'is-active' ) );
            btn.classList.add( 'is-active' );

            const activeTab = document.querySelector( '.filter-tab.is-active' );
            const catFilter = activeTab?.dataset.filter || 'all';

            filterCards( grid, catFilter, getActiveFilters(), emptyState, countEl );
        } );
    } );
}

/* ── Helper: collect all active filters ─────────────────────────────────── */
function getActiveFilters() {
    const difficulty = document.querySelector( '.difficulty-filter-btn.is-active' )?.dataset.difficulty || 'all';
    return { difficulty };
}

/* ── 3. Core Filter Function ─────────────────────────────────────────────── */
function filterCards( grid, catFilter, extraFilters, emptyState, countEl ) {
    const cards    = grid.querySelectorAll( '.component-card[data-category]' );
    let   visible  = 0;

    cards.forEach( ( card, i ) => {
        const cats       = ( card.dataset.category || '' ).split( ',' ).map( s => s.trim() );
        const difficulty = card.dataset.difficulty || 'beginner';

        // Category match
        const catMatch = catFilter === 'all' || cats.includes( catFilter );

        // Difficulty match
        const diffMatch = ! extraFilters.difficulty || extraFilters.difficulty === 'all'
            || difficulty.toLowerCase() === extraFilters.difficulty.toLowerCase();

        const show = catMatch && diffMatch;

        if ( show ) {
            card.style.display = '';
            card.style.order   = i;
            visible++;

            // Animate in
            card.style.opacity   = '0';
            card.style.transform = 'scale(0.97) translateY(8px)';
            const delay = Math.min( visible * 0.04, 0.3 );
            card.style.transition = `opacity 0.3s ease ${ delay }s, transform 0.3s ease ${ delay }s`;

            requestAnimationFrame( () => {
                requestAnimationFrame( () => {
                    card.style.opacity   = '1';
                    card.style.transform = 'none';
                } );
            } );
        } else {
            card.style.display = 'none';
        }
    } );

    // Update count
    if ( countEl ) {
        countEl.textContent = visible;
    }

    // Empty state
    if ( emptyState ) {
        emptyState.style.display = visible === 0 ? 'block' : 'none';
    }
}

/* ── 4. Sort Control ─────────────────────────────────────────────────────── */
function initSortControl() {
    const sortSelect = document.getElementById( 'sort-select' );
    const grid       = document.getElementById( 'components-grid' );
    if ( ! sortSelect || ! grid ) return;

    sortSelect.addEventListener( 'change', () => {
        const cards   = Array.from( grid.querySelectorAll( '.component-card' ) );
        const sortBy  = sortSelect.value;

        cards.sort( ( a, b ) => {
            if ( sortBy === 'newest' ) {
                return parseInt( b.dataset.date || 0 ) - parseInt( a.dataset.date || 0 );
            }
            if ( sortBy === 'oldest' ) {
                return parseInt( a.dataset.date || 0 ) - parseInt( b.dataset.date || 0 );
            }
            if ( sortBy === 'alpha' ) {
                return ( a.dataset.title || '' ).localeCompare( b.dataset.title || '' );
            }
            if ( sortBy === 'featured' ) {
                const aF = a.dataset.featured === '1' ? 0 : 1;
                const bF = b.dataset.featured === '1' ? 0 : 1;
                return aF - bF;
            }
            return 0;
        } );

        // Re-append in new order with animation
        cards.forEach( ( card, i ) => {
            card.style.transition = `transform 0.3s ease ${ i * 0.02 }s, opacity 0.3s ease ${ i * 0.02 }s`;
            grid.appendChild( card );
        } );
    } );
}

/* ── 5. Grid / List View Toggle ─────────────────────────────────────────── */
function initViewToggle() {
    const toggleBtns = document.querySelectorAll( '.view-toggle__btn' );
    const grid       = document.getElementById( 'components-grid' );
    if ( ! toggleBtns.length || ! grid ) return;

    toggleBtns.forEach( btn => {
        btn.addEventListener( 'click', () => {
            toggleBtns.forEach( b => b.classList.remove( 'is-active' ) );
            btn.classList.add( 'is-active' );

            const view = btn.dataset.view;

            grid.classList.remove( 'components-grid--list', 'components-grid--grid' );
            grid.classList.add( `components-grid--${ view }` );

            // Persist preference
            try { localStorage.setItem( 'ag_view', view ); } catch( _ ) {}
        } );
    } );

    // Restore preference
    try {
        const savedView = localStorage.getItem( 'ag_view' );
        if ( savedView ) {
            const btn = document.querySelector( `[data-view="${ savedView }"]` );
            btn?.click();
        }
    } catch( _ ) {}
}

/* ── 6. Tag filter links (clicks inside card tags) ───────────────────────── */
document.addEventListener( 'click', ( e ) => {
    const tagLink = e.target.closest( '.tag-pill[data-tag-filter]' );
    if ( ! tagLink ) return;

    e.preventDefault();
    const tag = tagLink.dataset.tagFilter;
    if ( ! tag ) return;

    // Activate "All" tab first to reset category, then apply tag search
    const searchInput = document.getElementById( 'component-search-input' );
    if ( searchInput ) {
        searchInput.value = tag;
        searchInput.dispatchEvent( new Event( 'input' ) );
    }
} );
