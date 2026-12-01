/**
 * AntiGravity Theme — main.js
 *
 * Global scripts: mobile menu, header scroll, scroll reveal,
 * mouse-track card glow, and general UI enhancements.
 *
 * @package AntiGravity
 */

'use strict';

/* ── DOMContentLoaded gate ─────────────────────────────────────────────────── */
document.addEventListener( 'DOMContentLoaded', () => {
    initMobileMenu();
    initScrollHeader();
    initScrollReveal();
    initCardGlow();
    initSmoothScroll();
    initActiveNav();
    initDropdowns();
} );

/* ── 1. Mobile Menu ─────────────────────────────────────────────────────────── */
function initMobileMenu() {
    const toggle  = document.getElementById( 'menu-toggle' );
    const nav     = document.getElementById( 'main-nav' );
    const overlay = document.getElementById( 'nav-overlay' );

    if ( ! toggle || ! nav ) return;

    const open  = () => {
        toggle.classList.add( 'is-active' );
        nav.classList.add( 'is-open' );
        toggle.setAttribute( 'aria-expanded', 'true' );
        document.body.style.overflow = 'hidden';
        overlay && overlay.classList.add( 'is-visible' );
    };

    const close = () => {
        toggle.classList.remove( 'is-active' );
        nav.classList.remove( 'is-open' );
        toggle.setAttribute( 'aria-expanded', 'false' );
        document.body.style.overflow = '';
        overlay && overlay.classList.remove( 'is-visible' );
    };

    toggle.addEventListener( 'click', () => {
        const isOpen = nav.classList.contains( 'is-open' );
        isOpen ? close() : open();
    } );

    // Close on overlay click
    overlay && overlay.addEventListener( 'click', close );

    // Close on Escape key
    document.addEventListener( 'keydown', ( e ) => {
        if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) close();
    } );

    // Close when a nav link is clicked (on mobile)
    nav.querySelectorAll( 'a' ).forEach( link => {
        link.addEventListener( 'click', () => {
            if ( window.innerWidth < 768 ) close();
        } );
    } );
}

/* ── 2. Sticky Header Scroll Effect ────────────────────────────────────────── */
function initScrollHeader() {
    const header = document.querySelector( '.site-header' );
    if ( ! header ) return;

    const threshold = 20;
    let ticking    = false;

    const update = () => {
        const scrolled = window.scrollY > threshold;
        header.classList.toggle( 'scrolled', scrolled );
        ticking = false;
    };

    window.addEventListener( 'scroll', () => {
        if ( ! ticking ) {
            requestAnimationFrame( update );
            ticking = true;
        }
    }, { passive: true } );

    // Set initial state
    update();
}

/* ── 3. Scroll Reveal (Intersection Observer) ───────────────────────────────── */
function initScrollReveal() {
    if ( ! window.IntersectionObserver ) return;

    const elements = document.querySelectorAll( '.reveal, .reveal-stagger' );
    if ( ! elements.length ) return;

    const observer = new IntersectionObserver(
        ( entries ) => {
            entries.forEach( entry => {
                if ( entry.isIntersecting ) {
                    entry.target.classList.add( 'is-visible' );
                    observer.unobserve( entry.target );
                }
            } );
        },
        { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );

    elements.forEach( el => observer.observe( el ) );
}

/* ── 4. Card Mouse-Track Glow Effect ────────────────────────────────────────── */
function initCardGlow() {
    const cards = document.querySelectorAll( '.component-card' );
    if ( ! cards.length ) return;

    cards.forEach( card => {
        card.addEventListener( 'mousemove', ( e ) => {
            const rect = card.getBoundingClientRect();
            const x    = ( ( e.clientX - rect.left ) / rect.width ) * 100;
            const y    = ( ( e.clientY - rect.top ) / rect.height ) * 100;
            card.style.setProperty( '--mouse-x', `${ x }%` );
            card.style.setProperty( '--mouse-y', `${ y }%` );
        } );
    } );
}

/* ── 5. Smooth Scroll to Anchor ─────────────────────────────────────────────── */
function initSmoothScroll() {
    document.querySelectorAll( 'a[href^="#"]' ).forEach( anchor => {
        anchor.addEventListener( 'click', ( e ) => {
            const targetId = anchor.getAttribute( 'href' ).slice( 1 );
            if ( ! targetId ) return;

            const target = document.getElementById( targetId );
            if ( target ) {
                e.preventDefault();
                const headerH = parseInt( getComputedStyle( document.documentElement )
                    .getPropertyValue( '--header-height' ) ) || 72;
                const top = target.getBoundingClientRect().top + window.scrollY - headerH - 16;
                window.scrollTo( { top, behavior: 'smooth' } );
            }
        } );
    } );
}

/* ── 6. Highlight Active Nav Item ───────────────────────────────────────────── */
function initActiveNav() {
    const currentPath = window.location.pathname;
    document.querySelectorAll( '.nav-menu a' ).forEach( link => {
        try {
            const linkPath = new URL( link.href ).pathname;
            if ( linkPath === currentPath || ( linkPath !== '/' && currentPath.startsWith( linkPath ) ) ) {
                link.closest( 'li' )?.classList.add( 'current-menu-item' );
            }
        } catch( _ ) {}
    } );
}

/* ── 7. Dropdown Menus (sub-menus) ──────────────────────────────────────────── */
function initDropdowns() {
    const items = document.querySelectorAll( '.nav-menu .menu-item-has-children' );
    items.forEach( item => {
        const toggle = item.querySelector( 'a' );
        const sub    = item.querySelector( '.sub-menu' );
        if ( ! toggle || ! sub ) return;

        toggle.addEventListener( 'click', ( e ) => {
            if ( window.innerWidth < 768 ) {
                e.preventDefault();
                item.classList.toggle( 'is-open' );
            }
        } );
    } );
}

/* ── 8. Ripple Effect for Buttons ───────────────────────────────────────────── */
document.addEventListener( 'click', ( e ) => {
    const btn = e.target.closest( '.btn' );
    if ( ! btn ) return;

    const ripple = document.createElement( 'span' );
    const rect   = btn.getBoundingClientRect();
    const size   = Math.max( rect.width, rect.height );
    const x      = e.clientX - rect.left - size / 2;
    const y      = e.clientY - rect.top  - size / 2;

    ripple.style.cssText = `
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.25);
        width: ${ size }px;
        height: ${ size }px;
        left: ${ x }px;
        top: ${ y }px;
        transform: scale(0);
        animation: ripple-expand 0.5s ease-out forwards;
        pointer-events: none;
    `;

    if ( getComputedStyle( btn ).position === 'static' ) {
        btn.style.position = 'relative';
    }
    btn.style.overflow = 'hidden';
    btn.appendChild( ripple );
    ripple.addEventListener( 'animationend', () => ripple.remove() );
} );

// Add ripple keyframe dynamically if not in CSS
( () => {
    const style = document.createElement( 'style' );
    style.textContent = `@keyframes ripple-expand { to { transform: scale(2.5); opacity: 0; } }`;
    document.head.appendChild( style );
} )();

/* ── 9. Auto-reveal cards added dynamically ────────────────────────────────── */
function revealNewCards( container ) {
    const newCards = container.querySelectorAll( '.component-card:not(.reveal-added)' );
    newCards.forEach( ( card, i ) => {
        card.classList.add( 'reveal-added' );
        card.style.opacity = '0';
        card.style.transform = 'translateY(16px)';
        card.style.transition = `opacity 0.4s ease ${ i * 0.05 }s, transform 0.4s ease ${ i * 0.05 }s`;
        requestAnimationFrame( () => {
            requestAnimationFrame( () => {
                card.style.opacity = '1';
                card.style.transform = 'none';
            } );
        } );
    } );

    // Re-init card glow on new cards
    newCards.forEach( card => {
        card.addEventListener( 'mousemove', ( e ) => {
            const rect = card.getBoundingClientRect();
            const x    = ( ( e.clientX - rect.left ) / rect.width ) * 100;
            const y    = ( ( e.clientY - rect.top ) / rect.height ) * 100;
            card.style.setProperty( '--mouse-x', `${ x }%` );
            card.style.setProperty( '--mouse-y', `${ y }%` );
        } );
    } );
}

// Expose for use in filter.js and search.js
window.AntiGravity = window.AntiGravity || {};
window.AntiGravity.revealNewCards = revealNewCards;
