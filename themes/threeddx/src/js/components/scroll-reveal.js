/**
 * Scroll-driven reveal for card grids, step lists and point lists (see
 * _motion.scss).
 *
 * Every direct child of a [data-reveal-group] is an item. Items are watched
 * individually, so a grid taller than the screen reveals row by row as it is
 * scrolled, and a horizontal track reveals as it is swiped.
 *
 * Items that cross into view in the same frame are staggered in document
 * order: for a grid that reads left to right and then row by row, for a step
 * or point list it reads one by one. Each batch restarts its count, so a row
 * that scrolls in later plays straight away instead of queueing behind rows
 * that already finished.
 *
 * A group nested inside another group's item (the points inside a card) is
 * only watched once that item has been revealed, and its first point starts
 * shortly after the card does, so the points never play behind an invisible
 * card.
 *
 * Once an item has settled, .reveal-done hands it back to its own classes.
 */
const OBSERVER_MARGIN = '0px 0px -8% 0px';
const SETTLE_PADDING = 80;
const MAX_TOTAL_DELAY = 960;

// How long after its card starts the first nested point may start.
const HOST_LEAD = 380;

// Gap between neighbours, and how long one item takes; the CSS holds the same
// durations, this is only for knowing when an item is finished.
const TYPES = {
	card: { stagger: 120, duration: 900 },
	step: { stagger: 190, duration: 800 },
	point: { stagger: 170, duration: 650 },
};

const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

// element -> performance.now() at which its own animation begins
const startTimes = new WeakMap();

// item -> groups nested inside it, held back until the item is revealed
const waiting = new Map();

let observer = null;

/** The item (direct child of a group) that a group sits inside or is, if any. */
function hostOf( group ) {
	for ( let node = group; node; node = node.parentElement ) {
		if ( node.parentElement && node.parentElement.hasAttribute( 'data-reveal-group' ) ) {
			return node;
		}
	}

	return null;
}

function watch( group ) {
	Array.from( group.children ).forEach( ( element ) => observer.observe( element ) );
}

function release( element ) {
	const nested = waiting.get( element );

	if ( ! nested ) {
		return;
	}

	waiting.delete( element );
	nested.forEach( watch );
}

function settle( element, delay, duration ) {
	window.setTimeout( () => {
		element.classList.add( 'reveal-done' );
		element.style.removeProperty( '--r-delay' );
	}, delay + duration + SETTLE_PADDING );
}

function showNow( element ) {
	element.classList.add( 'is-revealed', 'reveal-done' );
	release( element );
}

function playBatch( group, items ) {
	const type = TYPES[ group.getAttribute( 'data-reveal-group' ) ] || TYPES.card;
	const children = Array.from( group.children );
	const now = window.performance.now();
	const host = hostOf( group );

	items.sort( ( a, b ) => children.indexOf( a ) - children.indexOf( b ) );

	// Points wait for the card they belong to, if it is still arriving.
	const lead = host && ! reducedMotion.matches
		? Math.max( 0, ( startTimes.get( host ) || 0 ) + HOST_LEAD - now )
		: 0;

	// A group may ask for a slower beat (data-reveal-stagger), e.g. big image
	// tiles that need to read as arriving one by one.
	const beat = parseInt( group.getAttribute( 'data-reveal-stagger' ), 10 ) || type.stagger;

	// A long batch is squeezed rather than allowed to trail off for seconds.
	const stagger = items.length > 1
		? Math.min( beat, MAX_TOTAL_DELAY / ( items.length - 1 ) )
		: 0;

	items.forEach( ( element, index ) => {
		const delay = reducedMotion.matches ? 0 : Math.round( lead + ( index * stagger ) );

		startTimes.set( element, now + delay );
		element.style.setProperty( '--r-delay', delay + 'ms' );
		element.classList.add( 'is-revealed' );
		settle( element, delay, type.duration );
	} );

	items.forEach( release );
}

export default function initScrollReveal() {
	const groups = Array.from( document.querySelectorAll( '[data-reveal-group]' ) );

	if ( ! groups.length ) {
		return;
	}

	const everyItem = () => groups.flatMap( ( group ) => Array.from( group.children ) );

	if ( ! ( 'IntersectionObserver' in window ) ) {
		everyItem().forEach( showNow );
		return;
	}

	observer = new window.IntersectionObserver( ( entries ) => {
		try {
			const batches = new Map();

			entries.forEach( ( entry ) => {
				const element = entry.target;

				if ( ! entry.isIntersecting ) {
					// Already scrolled past (reload mid-page, anchor jump): nothing to
					// stage, and nobody to see it.
					if ( entry.boundingClientRect.bottom < 0 ) {
						observer.unobserve( element );
						showNow( element );
					}
					return;
				}

				observer.unobserve( element );

				const group = element.parentElement;

				if ( ! batches.has( group ) ) {
					batches.set( group, [] );
				}

				batches.get( group ).push( element );
			} );

			batches.forEach( ( items, group ) => playBatch( group, items ) );
		} catch ( error ) {
			// Never leave content hidden because the choreography failed.
			everyItem().forEach( showNow );
		}
	}, { rootMargin: OBSERVER_MARGIN, threshold: 0 } );

	groups.forEach( ( group ) => {
		const host = hostOf( group );

		if ( ! host ) {
			watch( group );
			return;
		}

		if ( ! waiting.has( host ) ) {
			waiting.set( host, [] );
		}

		waiting.get( host ).push( group );
	} );
}
