/**
 * Route Steps (template-parts/modules/workflow/route-steps.php): the route
 * draws itself as the page scrolls, and the steps come in two at a time.
 *
 * Pinned (from 1024px, when a pair of steps fits on the screen): the section
 * no longer runs down the page step after step. Its heading scrolls up as
 * usual, then a window holding the steps pins to the screen and shows one pair
 * at a time (Nardine: "2 steps per scroll inside the section"). Every
 * PER_PAIR of a screen scrolled slides the next pair into the window, fades the
 * last pair out and draws the route on through the new dots; a finale shares
 * the window with a last step left on its own (Guided Surgery: 5 + finale).
 * After the last pair the window scrolls away and the page
 * carries on to the buttons. Scrolling back up plays it in reverse.
 *
 * Unpinned (phones, tablets, and screens too short for the tallest pair): the
 * steps stay one under another. The route's tip follows a line 60% down the
 * screen; every piece of the route (each row holds the half curve into its dot
 * and the half curve out of it, the finale its own connector) is uncovered
 * from the top as the tip passes through it, so the pieces read as one line.
 * Steps 1 and 2 come in as the list enters the screen; each next pair comes in
 * when the route reaches the dot of its first step, and the finale when the
 * route runs into it.
 *
 * Both ways the drawn colour moves from a light cyan to the deep #0A6F94 as
 * more of the route is drawn, and each dot lights up once the route reaches it.
 *
 * Without JavaScript, or with reduced motion, the section stays as drawn:
 * every step visible, the route complete and nothing pinned.
 *
 * From 1024px the rows are also tightened (Aia: two steps on one screen).
 * The cards alternate sides, so a row only has to be tall enough that a card
 * clears the phase name beside the next card, and the next card on its own
 * side; the shortest such row height (never taller than the design's, never
 * under 240px) is used for every row of the section, and the unpinned list
 * gets room above and below for a first or last card taller than its row.
 */

const HEAD = 0.6;
const LIGHT = [ 166, 225, 243 ]; // #A6E1F3
const DARK = [ 10, 111, 148 ]; // #0A6F94

// Pinning.
const PIN_MIN = 1024; // px wide
const PER_PAIR = 0.4; // of the screen's height scrolled per pair
// Room in the window above and below a pair (the bottom for the cards'
// 24px-offset shadows); kept small so the tallest pairs (Veneers, 825px) still
// pin on a 900px-tall screen.
const PAD_TOP = 20;
const PAD_BOTTOM = 44;
const DRAW_STEP = 0.3; // s between route pieces drawn one after another

const mix = ( t ) => `rgb(${ LIGHT.map( ( c, i ) => Math.round( c + ( DARK[ i ] - c ) * t ) ).join( ',' ) })`;
const clamp = ( v ) => Math.min( 1, Math.max( 0, v ) );

const stepRows = ( list ) => Array.from( list.children ).filter( ( el ) => el.classList.contains( 'route-step' ) );

// Pairs of rows. Scrolling down the page a finale always starts a group of its
// own; pinned (joinFinale) it shares the window with a last step left on its
// own, so every turn of the window still shows two.
function groupRows( rows, joinFinale = false ) {
	const groups = [];
	rows.forEach( ( row ) => {
		const last = groups[ groups.length - 1 ];
		const finale = row.classList.contains( 'route-step--finale' );
		if ( ! last || last.length === 2 || ( finale && ! joinFinale ) || last[ 0 ].classList.contains( 'route-step--finale' ) ) {
			groups.push( [ row ] );
		} else {
			last.push( row );
		}
	} );
	return groups;
}

// Distance from the top of the list to an element, ignoring transforms (the
// list is position: relative once ready, so every offsetParent chain ends there).
function topIn( el, list ) {
	let top = 0;
	let node = el;
	while ( node && node !== list ) {
		top += node.offsetTop;
		node = node.offsetParent;
	}
	return node === list ? top : el.getBoundingClientRect().top - list.getBoundingClientRect().top;
}

// Top and bottom of a group's cards and phase names, within the list.
function extentOf( group, list ) {
	let top = Infinity;
	let bottom = -Infinity;
	group.forEach( ( row ) => {
		row.querySelectorAll( '.route-card, .route-phase' ).forEach( ( el ) => {
			if ( el.offsetParent ) {
				const t = topIn( el, list );
				top = Math.min( top, t );
				bottom = Math.max( bottom, t + el.offsetHeight );
			}
		} );
	} );
	return [ top, bottom ];
}

/**
 * Wraps the list in a track (as tall as the scroll the pairs need) and a
 * window that pins inside it. The wrappers have no effect until the section
 * gets .is-pinned.
 */
function buildPin( list ) {
	const track = document.createElement( 'div' );
	track.className = 'route-pin-track';
	const win = document.createElement( 'div' );
	win.className = 'route-pin-window';
	list.parentNode.insertBefore( track, list );
	track.appendChild( win );
	win.appendChild( list );
	return { track, win };
}

function setup( list ) {
	const rows = stepRows( list );
	if ( ! rows.length ) {
		return null;
	}
	const section = list.closest( '.route-steps' );
	const flowGroups = groupRows( rows );
	const groups = groupRows( rows, true ); // pinned
	const groupOf = new Map();
	groups.forEach( ( group, g ) => group.forEach( ( row ) => groupOf.set( row, g ) ) );

	// Every piece of the route, in drawing order, with the row it belongs to.
	const lines = Array.from( list.querySelectorAll( '.route-line' ) ).map( ( line ) => {
		const row = line.closest( '.route-step' );
		const g = groupOf.get( row );
		const d = line.getAttribute( 'd' ) || '';
		return {
			el: line,
			g,
			// A row's half curve out of its dot (d starts at the dot, y = 200).
			out: /^M\s*640\s+200/.test( d ),
			lastInGroup: groups[ g ][ groups[ g ].length - 1 ] === row,
		};
	} );
	const dots = rows.map( ( row ) => ( { el: row.querySelector( '.route-dot' ), g: groupOf.get( row ) } ) ).filter( ( d ) => d.el );

	// The second of a pair comes in a beat after the first (either grouping).
	[ ...flowGroups, ...groups ].forEach( ( group ) => group[ 1 ] && group[ 1 ].classList.add( 'route-step--pair-second' ) );
	list.classList.add( 'route-draw-ready' );

	const pin = { ...buildPin( list ), on: false, offsets: [], per: 0, top: 0, k: -1 };

	// Pinned: one pair in the window at a time.
	const pinned = () => {
		const vh = window.innerHeight;
		const span = pin.per * ( groups.length - 1 );
		const trackTop = pin.track.getBoundingClientRect().top;
		const visible = trackTop <= vh * 0.85;
		const scrolled = Math.min( span, Math.max( 0, pin.top - trackTop ) );
		const k = visible ? Math.min( groups.length - 1, Math.round( scrolled / pin.per ) ) : -1;
		if ( k === pin.k ) {
			return;
		}
		const forward = k > pin.k;
		pin.k = k;

		list.style.setProperty( '--pin-y', ( pin.offsets[ Math.max( 0, k ) ] || 0 ) + 'px' );
		groups.forEach( ( group, g ) => group.forEach( ( row ) => row.classList.toggle( 'is-shown', g === k ) ) );

		// The route is drawn up to the last dot of the pair on show, piece by
		// piece: on the way down the new pieces follow one another, on the way
		// up they all rub out at once.
		let drawn = 0;
		let wait = 0;
		lines.forEach( ( line ) => {
			const on = line.g < k || ( line.g === k && ! ( line.out && line.lastInGroup ) );
			const was = line.el.style.getPropertyValue( '--route-p' ) === '1';
			if ( on ) {
				drawn++;
			}
			let delay = 0;
			if ( on && ! was && forward ) {
				delay = wait;
				wait += DRAW_STEP;
			}
			line.el.style.transitionDelay = delay + 's';
			line.el.style.setProperty( '--route-p', on ? '1' : '0' );
		} );
		list.style.setProperty( '--route-color', mix( lines.length ? drawn / lines.length : 0 ) );
		dots.forEach( ( dot ) => dot.el.classList.toggle( 'is-on', dot.g <= k && k >= 0 ) );
	};

	// Unpinned: the route's tip follows a line across the screen.
	const flowing = () => {
		const head = window.innerHeight * HEAD;

		// Draw each piece from its top down to the tip.
		let drawn = 0;
		let total = 0;
		const fracs = lines.map( ( { el } ) => {
			const box = el.getBoundingClientRect();
			const f = box.height ? clamp( ( head - box.top ) / box.height ) : ( head >= box.top ? 1 : 0 );
			drawn += f * box.height;
			total += box.height;
			return f;
		} );
		list.style.setProperty( '--route-color', mix( total ? drawn / total : 0 ) );
		lines.forEach( ( { el }, i ) => {
			el.style.transitionDelay = '';
			el.style.setProperty( '--route-p', fracs[ i ].toFixed( 4 ) );
		} );

		dots.forEach( ( { el } ) => {
			const box = el.getBoundingClientRect();
			el.classList.toggle( 'is-on', box.top + ( box.height / 2 ) <= head );
		} );

		flowGroups.forEach( ( group, index ) => {
			const first = group[ 0 ];
			let shown;
			if ( 0 === index ) {
				shown = list.getBoundingClientRect().top <= window.innerHeight * 0.85;
			} else if ( first.classList.contains( 'route-step--finale' ) ) {
				shown = first.getBoundingClientRect().top <= head;
			} else {
				// The dot when there is one (desktop), else the middle of the row.
				const dot = first.querySelector( '.route-dot' );
				const box = dot && dot.offsetParent ? dot.getBoundingClientRect() : first.getBoundingClientRect();
				shown = box.top + ( box.height / 2 ) <= head + ( dot && dot.offsetParent ? 0 : window.innerHeight * 0.25 );
			}
			group.forEach( ( row ) => row.classList.toggle( 'is-shown', shown ) );
		} );
	};

	/**
	 * Decides whether to pin and sizes the window: tall enough for the tallest
	 * pair, centred under the site header when there is room for both. Run after
	 * the rows are tightened. Returns whether the section is pinned.
	 */
	const layout = () => {
		const vh = window.innerHeight;
		const ext = groups.map( ( group ) => extentOf( group, list ) );
		const tallest = Math.max( ...ext.map( ( [ a, b ] ) => b - a ) );
		const winH = Math.ceil( tallest + PAD_TOP + PAD_BOTTOM );
		const on = window.innerWidth >= PIN_MIN && groups.length > 1 && Number.isFinite( tallest ) && winH <= vh;

		section.classList.toggle( 'is-pinned', on );
		pin.k = -1;
		if ( ! on ) {
			pin.on = false;
			pin.track.style.height = '';
			pin.win.style.top = '';
			pin.win.style.height = '';
			list.style.removeProperty( '--pin-y' );
			return false;
		}

		const bar = document.querySelector( '.site-header-wrapper' );
		const barH = bar ? bar.offsetHeight : 0;
		pin.top = Math.round( winH + barH <= vh ? barH + ( ( vh - barH - winH ) / 2 ) : ( vh - winH ) / 2 );
		pin.per = Math.round( vh * PER_PAIR );
		pin.on = true;

		// The list keeps its own top margin inside the window; each pair is
		// slid up to sit centred between the window's paddings.
		const mt = parseFloat( getComputedStyle( list ).marginTop ) || 0;
		const room = winH - PAD_TOP - PAD_BOTTOM;
		pin.offsets = ext.map( ( [ a, b ] ) => Math.round( PAD_TOP + ( ( room - ( b - a ) ) / 2 ) - a - mt ) );

		pin.track.style.height = ( winH + ( pin.per * ( groups.length - 1 ) ) ) + 'px';
		pin.win.style.top = pin.top + 'px';
		pin.win.style.height = winH + 'px';
		return true;
	};

	return {
		layout,
		update: () => ( pin.on ? pinned() : flowing() ),
	};
}

const GAP = 32;
const MIN_ROW = 240;

/**
 * Tightens the rows from 1024px. Returns two steps: rows() sets the row
 * height, clear() then pads the list so its first and last steps stay clear of
 * the header and the buttons (skipped while pinned, where the window keeps
 * them apart).
 */
function compact( list ) {
	const section = list.closest( '.route-steps' );
	const rows = stepRows( list ).filter( ( el ) => ! el.classList.contains( 'route-step--finale' ) );
	const finale = list.querySelector( '.route-step--finale' );
	const design = parseFloat( getComputedStyle( section ).getPropertyValue( '--row-h' ) ) || 400;
	const active = () => window.innerWidth >= 1024 && rows.length >= 2;

	const tighten = () => {
		list.style.removeProperty( '--row-h' );
		list.style.paddingTop = '';
		list.style.paddingBottom = '';
		if ( ! active() ) {
			return;
		}
		const card = rows.map( ( r ) => r.querySelector( '.route-card' ).offsetHeight );
		const phase = rows.map( ( r ) => r.querySelector( '.route-phase' ).offsetHeight );
		let row = MIN_ROW;
		for ( let i = 0; i < rows.length - 1; i++ ) {
			row = Math.max( row, ( phase[ i ] / 2 ) + ( card[ i + 1 ] / 2 ) + GAP, ( card[ i ] / 2 ) + ( phase[ i + 1 ] / 2 ) + GAP );
			if ( i < rows.length - 2 ) {
				row = Math.max( row, ( ( card[ i ] / 2 ) + ( card[ i + 2 ] / 2 ) + GAP ) / 2 );
			}
		}
		if ( finale ) {
			// The last card must not spill into the finale's lead-in.
			const lead = parseFloat( getComputedStyle( finale ).paddingTop ) || 40;
			row = Math.max( row, card[ rows.length - 1 ] - ( 2 * Math.max( 0, lead - GAP ) ) );
		}
		row = Math.round( Math.min( design, row ) );
		list.style.setProperty( '--row-h', row + 'px' );
	};

	const clear = () => {
		if ( ! active() ) {
			return;
		}
		// Keep the first and last steps clear of the header and the buttons.
		const boxOf = ( i ) => {
			const c = rows[ i ].querySelector( '.route-card' ).getBoundingClientRect();
			const ph = rows[ i ].querySelector( '.route-phase' ).getBoundingClientRect();
			return { top: Math.min( c.top, ph.top ), bottom: Math.max( c.bottom, ph.bottom ) };
		};
		// The list may sit inside the pin wrappers; its neighbours are theirs.
		const anchor = list.closest( '.route-pin-track' ) || list;
		const before = anchor.previousElementSibling;
		if ( before ) {
			const clash = before.getBoundingClientRect().bottom + GAP - boxOf( 0 ).top;
			if ( clash > 0 ) {
				list.style.paddingTop = Math.ceil( clash ) + 'px';
			}
		}
		const after = anchor.nextElementSibling;
		if ( after && ! finale ) {
			const clash = boxOf( rows.length - 1 ).bottom + GAP - after.getBoundingClientRect().top;
			if ( clash > 0 ) {
				list.style.paddingBottom = Math.ceil( clash ) + 'px';
			}
		}
	};

	return { tighten, clear };
}

export default function initRouteDraw() {
	const lists = Array.from( document.querySelectorAll( '[data-route-draw]' ) );
	if ( ! lists.length ) {
		return;
	}
	const motion = ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const tight = lists.map( compact );
	const drawers = motion ? lists.map( setup ) : lists.map( () => null );

	let queued = false;
	const update = () => {
		queued = false;
		drawers.forEach( ( d ) => d && d.update() );
	};
	const queue = () => {
		if ( ! queued ) {
			queued = true;
			window.requestAnimationFrame( update );
		}
	};

	const relayout = () => {
		lists.forEach( ( list, i ) => {
			// Size changes land at once, not as a slide or a fade.
			list.style.transition = 'none';
			tight[ i ].tighten();
			const pinned = drawers[ i ] ? drawers[ i ].layout() : false;
			if ( ! pinned ) {
				tight[ i ].clear();
			}
		} );
		update();
		// Read layout once so the jump is committed before transitions return.
		void document.body.offsetHeight; // eslint-disable-line no-void
		lists.forEach( ( list ) => {
			list.style.transition = '';
		} );
	};

	relayout();
	window.addEventListener( 'resize', relayout );
	window.addEventListener( 'load', relayout );
	if ( document.fonts ) {
		document.fonts.ready.then( relayout );
	}

	if ( motion ) {
		window.addEventListener( 'scroll', queue, { passive: true } );
	}
}
