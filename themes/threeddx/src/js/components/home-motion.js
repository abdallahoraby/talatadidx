/**
 * 2026 home page motion layer (styles: _home-motion.scss). It sits on top of
 * the module behaviour in home-final.js and only adds entrances and scroll
 * motion, so every module keeps working without it.
 *
 *  - Section headings: split into masked words that rise in turn.
 *  - Choreography: blocks get an entrance type (rise, slide, clip, pop,
 *    stage) and siblings a stagger, from the CHOREOGRAPHY map below, so the
 *    module templates need no extra markup.
 *  - Siblings that already fade up ([data-hf-reveal]) get the same stagger.
 *  - Scroll: the hero's video drifts and its copy fades as it leaves, and a
 *    few images drift a little ([data-hf-parallax]).
 *
 * The hero's load-in is pure CSS (it runs before this script does).
 * Reduced motion: nothing here runs, and the CSS turns the hero off.
 */

const reduceMotion = () => window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

// selector -> entrance. `group` names the ancestor whose matches stagger
// together (default: the element's parent); `step` is the gap in ms.
const CHOREOGRAPHY = [
	{ selector: '.hf-wwd__card', type: 'slide', step: 90 },
	{ selector: '.hf-wwd__arrows', type: 'rise' },
	{ selector: '.bac__desc', type: 'rise' },
	{ selector: '.bac__card', type: 'clip', step: 160 },
	{ selector: '.hf-event .ep', type: 'clip' },
	{ selector: '.hf-logos__item', type: 'pop', step: 45, group: '.hf-section' },
	{ selector: '.hf-testi__stage', type: 'stage' },
	{ selector: '.hf-image-banner__box', type: 'clip' },
	{ selector: '.hf-panels__card', type: 'rise', step: 110 },
	{ selector: '.hf-cta-panel__box', type: 'clip' },
	{ selector: '.hf-faq__item', type: 'rise', step: 90 },
	{ selector: '.hf-faq__intro > .hf-pill', type: 'rise' },
	{ selector: '.hf-about__lineup', type: 'rise' },
];

// Headings that split into words. The About "3DDX" heading is gradient text
// (background-clip), which does not survive being split, and the banner
// headings sit inside their own clip reveal.
const HEADINGS = '.hf-section:not(.hf-hero) h2:not(.hf-about__heading):not(.hf-about__words):not(.ep__title):not(.hf-image-banner__heading)';

const WORD_STEP = 60;
const MAX_STAGGER = 900;

function onVisible( elements, callback, options = {} ) {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		elements.forEach( callback );
		return;
	}
	const observer = new IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			// Already above the screen (reload mid-page, anchor jump): just show it.
			if ( entry.isIntersecting || entry.boundingClientRect.bottom < 0 ) {
				observer.unobserve( entry.target );
				callback( entry.target );
			}
		} );
	}, { threshold: options.threshold ?? 0.15, rootMargin: '0px 0px -8% 0px' } );
	elements.forEach( ( el ) => observer.observe( el ) );
}

// ---------------------------------------------------------------- headings
function splitWords( node, counter ) {
	[ ...node.childNodes ].forEach( ( child ) => {
		if ( Node.TEXT_NODE === child.nodeType ) {
			const fragment = document.createDocumentFragment();
			child.textContent.split( /(\s+)/ ).forEach( ( part ) => {
				if ( ! part ) {
					return;
				}
				if ( ! part.trim() ) {
					fragment.appendChild( document.createTextNode( part ) );
					return;
				}
				const outer = document.createElement( 'span' );
				const inner = document.createElement( 'span' );
				outer.className = 'hf-word';
				outer.style.setProperty( '--i', counter.i++ );
				inner.textContent = part;
				outer.appendChild( inner );
				fragment.appendChild( outer );
			} );
			node.replaceChild( fragment, child );
		} else if ( Node.ELEMENT_NODE === child.nodeType && 'BR' !== child.tagName ) {
			splitWords( child, counter );
		}
	} );
}

function initHeadings() {
	const headings = [ ...document.querySelectorAll( HEADINGS ) ];
	headings.forEach( ( heading ) => {
		const label = heading.textContent.replace( /\s+/g, ' ' ).trim();
		const inner = document.createElement( 'span' );
		inner.setAttribute( 'aria-hidden', 'true' );
		while ( heading.firstChild ) {
			inner.appendChild( heading.firstChild );
		}
		heading.appendChild( inner );
		heading.setAttribute( 'aria-label', label );
		heading.classList.add( 'hf-split' );
		heading.style.setProperty( '--word-step', WORD_STEP + 'ms' );
		splitWords( inner, { i: 0 } );
	} );
	onVisible( headings, ( heading ) => heading.classList.add( 'is-in' ), { threshold: 0.4 } );
}

// ------------------------------------------------------------ choreography
function stagger( elements, step, groupOf ) {
	const groups = new Map();
	elements.forEach( ( el ) => {
		const key = groupOf( el );
		if ( ! groups.has( key ) ) {
			groups.set( key, [] );
		}
		groups.get( key ).push( el );
	} );
	groups.forEach( ( items ) => {
		const gap = items.length > 1 ? Math.min( step, MAX_STAGGER / ( items.length - 1 ) ) : 0;
		items.forEach( ( el, i ) => el.style.setProperty( '--hf-delay', Math.round( i * gap ) + 'ms' ) );
	} );
}

function initChoreography() {
	const animated = [];
	// element -> every element in its stagger group. A group plays as one the
	// moment any member is seen: the cards still off to the side of a carousel
	// would otherwise never count as visible.
	const siblings = new Map();

	CHOREOGRAPHY.forEach( ( { selector, type, step = 0, group } ) => {
		const elements = [ ...document.querySelectorAll( selector ) ].filter( ( el ) => el.closest( '.hf-section' ) );
		if ( ! elements.length ) {
			return;
		}
		elements.forEach( ( el ) => {
			// This entrance replaces the plain fade-up, never stacks with it.
			el.removeAttribute( 'data-hf-reveal' );
			el.setAttribute( 'data-hf-anim', type );
			animated.push( el );
		} );
		if ( step ) {
			const groupOf = ( el ) => ( group ? el.closest( group ) : el.parentElement );
			stagger( elements, step, groupOf );
			elements.forEach( ( el ) => siblings.set( el, elements.filter( ( other ) => groupOf( other ) === groupOf( el ) ) ) );
		}
	} );

	// The logo rows' wrapper used to fade up; its logos pop in one by one now.
	document.querySelectorAll( '.hf-logos__body[data-hf-reveal]' ).forEach( ( el ) => el.removeAttribute( 'data-hf-reveal' ) );

	// Blocks that keep the plain fade-up (headings + intros, steps, stats) arrive
	// one after another instead of all at once.
	const reveals = [ ...document.querySelectorAll( '.hf-section [data-hf-reveal]' ) ];
	stagger( reveals, 140, ( el ) => el.parentElement );

	document.documentElement.classList.add( 'hf-anim' );
	// A clip entrance starts fully clipped, which the observer counts as never
	// visible, so its parent is watched in its place.
	const owners = new Map();
	animated.forEach( ( el ) => {
		const target = 'clip' === el.getAttribute( 'data-hf-anim' ) ? el.parentElement : el;
		owners.set( target, [ ...( owners.get( target ) || [] ), el ] );
	} );
	onVisible( [ ...owners.keys() ], ( target ) => {
		owners.get( target ).forEach( ( el ) => {
			( siblings.get( el ) || [ el ] ).forEach( ( member ) => member.classList.add( 'is-in' ) );
		} );
	} );
}

// ------------------------------------------------------------------ scroll
function initScroll() {
	const hero = document.querySelector( '.hf-hero' );
	// Only images cropped by their box drift; elsewhere a drift would open a gap.
	const parallax = [ ...document.querySelectorAll( '.hf-image-banner__visual' ) ];
	parallax.forEach( ( el ) => el.setAttribute( 'data-hf-parallax', '' ) );

	if ( ! hero && ! parallax.length ) {
		return;
	}

	// Only what is on screen gets measured each frame.
	const visible = new Set();
	if ( 'IntersectionObserver' in window ) {
		const io = new IntersectionObserver( ( entries ) => {
			entries.forEach( ( entry ) => ( entry.isIntersecting ? visible.add( entry.target ) : visible.delete( entry.target ) ) );
			request();
		}, { rootMargin: '10% 0px' } );
		if ( hero ) {
			io.observe( hero );
		}
		parallax.forEach( ( el ) => io.observe( el ) );
	} else {
		if ( hero ) {
			visible.add( hero );
		}
		parallax.forEach( ( el ) => visible.add( el ) );
	}

	let queued = false;
	const update = () => {
		queued = false;
		const vh = window.innerHeight;
		visible.forEach( ( el ) => {
			const r = el.getBoundingClientRect();
			if ( el === hero ) {
				// 0 at the top of the page, 1 once the hero has scrolled away.
				const p = Math.min( 1, Math.max( 0, -r.top / ( r.height || 1 ) ) );
				hero.style.setProperty( '--hf-hero-p', p.toFixed( 4 ) );
				return;
			}
			// -1 as the element enters at the bottom, 1 as it leaves at the top.
			const p = ( vh / 2 - ( r.top + r.height / 2 ) ) / ( vh / 2 + r.height / 2 );
			el.style.setProperty( '--hf-par', Math.max( -1, Math.min( 1, p ) ).toFixed( 4 ) );
		} );
	};
	const request = () => {
		if ( ! queued ) {
			queued = true;
			requestAnimationFrame( update );
		}
	};
	window.addEventListener( 'scroll', request, { passive: true } );
	window.addEventListener( 'resize', request );
	update();
}

export default function initHomeMotion() {
	if ( ! document.querySelector( '.hf-section' ) || reduceMotion() ) {
		return;
	}
	initHeadings();
	initChoreography();
	initScroll();
}
