/**
 * Route Steps (template-parts/modules/workflow/route-steps.php): the route
 * draws itself as the page scrolls, and the steps come in two at a time.
 *
 * The route's tip follows a line 60% down the screen. Every piece of the route
 * (each row holds the half curve into its dot and the half curve out of it,
 * the finale its own connector) is uncovered from the top as the tip passes
 * through it, so the pieces read as one line. The drawn colour moves from a
 * light cyan to the deep #0A6F94 as more of the route is drawn, and each dot
 * lights up once the tip reaches it.
 *
 * Steps 1 and 2 come in as the list enters the screen; each next pair comes in
 * when the route reaches the dot of its first step, and the finale when the
 * route runs into it. Everything is driven by the scroll position, so
 * scrolling back up hides the pairs and rubs the line out again.
 *
 * Without JavaScript, or with reduced motion, the section stays as drawn:
 * every step visible and the route complete.
 *
 * From 1024px the rows are also tightened (Aia: two steps on one screen).
 * The cards alternate sides, so a row only has to be tall enough that a card
 * clears the phase name beside the next card, and the next card on its own
 * side; the shortest such row height (never taller than the design's, never
 * under 240px) is used for every row of the section, and the list gets room
 * above and below for a first or last card taller than its row.
 */

const HEAD = 0.6;
const LIGHT = [ 166, 225, 243 ]; // #A6E1F3
const DARK = [ 10, 111, 148 ]; // #0A6F94

const mix = ( t ) => `rgb(${ LIGHT.map( ( c, i ) => Math.round( c + ( DARK[ i ] - c ) * t ) ).join( ',' ) })`;
const clamp = ( v ) => Math.min( 1, Math.max( 0, v ) );

function setup( list ) {
	const rows = Array.from( list.children ).filter( ( el ) => el.classList.contains( 'route-step' ) );
	if ( ! rows.length ) {
		return null;
	}
	const lines = Array.from( list.querySelectorAll( '.route-line' ) );
	const dots = rows.map( ( row ) => row.querySelector( '.route-dot' ) );

	// Pairs of rows; a finale always starts a group of its own.
	const groups = [];
	rows.forEach( ( row ) => {
		const last = groups[ groups.length - 1 ];
		const finale = row.classList.contains( 'route-step--finale' );
		if ( ! last || last.length === 2 || finale || last[ 0 ].classList.contains( 'route-step--finale' ) ) {
			groups.push( [ row ] );
		} else {
			last.push( row );
		}
	} );

	groups.forEach( ( group ) => group[ 1 ] && group[ 1 ].classList.add( 'route-step--pair-second' ) );
	list.classList.add( 'route-draw-ready' );

	return () => {
		const head = window.innerHeight * HEAD;

		// Draw each piece from its top down to the tip.
		let drawn = 0;
		let total = 0;
		const fracs = lines.map( ( line ) => {
			const box = line.getBoundingClientRect();
			const f = box.height ? clamp( ( head - box.top ) / box.height ) : ( head >= box.top ? 1 : 0 );
			drawn += f * box.height;
			total += box.height;
			return f;
		} );
		list.style.setProperty( '--route-color', mix( total ? drawn / total : 0 ) );
		lines.forEach( ( line, i ) => line.style.setProperty( '--route-p', fracs[ i ].toFixed( 4 ) ) );

		dots.forEach( ( dot ) => {
			if ( dot ) {
				const box = dot.getBoundingClientRect();
				dot.classList.toggle( 'is-on', box.top + ( box.height / 2 ) <= head );
			}
		} );

		groups.forEach( ( group, index ) => {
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
}

const GAP = 32;
const MIN_ROW = 240;

function compact( list ) {
	const section = list.closest( '.route-steps' );
	const rows = Array.from( list.children ).filter( ( el ) => el.classList.contains( 'route-step' ) && ! el.classList.contains( 'route-step--finale' ) );
	const finale = list.querySelector( '.route-step--finale' );
	const design = parseFloat( getComputedStyle( section ).getPropertyValue( '--row-h' ) ) || 400;

	return () => {
		list.style.removeProperty( '--row-h' );
		list.style.paddingTop = '';
		list.style.paddingBottom = '';
		if ( window.innerWidth < 1024 || rows.length < 2 ) {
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
		const last = rows.length - 1;
		if ( finale ) {
			// The last card must not spill into the finale's lead-in.
			const lead = parseFloat( getComputedStyle( finale ).paddingTop ) || 40;
			row = Math.max( row, card[ last ] - ( 2 * Math.max( 0, lead - GAP ) ) );
		}
		row = Math.round( Math.min( design, row ) );
		list.style.setProperty( '--row-h', row + 'px' );
		// Keep the first and last steps clear of the header and the buttons.
		const boxOf = ( i ) => {
			const c = rows[ i ].querySelector( '.route-card' ).getBoundingClientRect();
			const ph = rows[ i ].querySelector( '.route-phase' ).getBoundingClientRect();
			return { top: Math.min( c.top, ph.top ), bottom: Math.max( c.bottom, ph.bottom ) };
		};
		const before = list.previousElementSibling;
		if ( before ) {
			const clash = before.getBoundingClientRect().bottom + GAP - boxOf( 0 ).top;
			if ( clash > 0 ) {
				list.style.paddingTop = Math.ceil( clash ) + 'px';
			}
		}
		const after = list.nextElementSibling;
		if ( after && ! finale ) {
			const clash = boxOf( last ).bottom + GAP - after.getBoundingClientRect().top;
			if ( clash > 0 ) {
				list.style.paddingBottom = Math.ceil( clash ) + 'px';
			}
		}
	};
}

export default function initRouteDraw() {
	const lists = Array.from( document.querySelectorAll( '[data-route-draw]' ) );
	const tighten = lists.map( compact );
	const relayout = () => tighten.forEach( ( fn ) => fn() );
	relayout();
	window.addEventListener( 'resize', relayout );
	window.addEventListener( 'load', relayout );
	if ( document.fonts ) {
		document.fonts.ready.then( relayout );
	}

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	const updates = lists.map( setup ).filter( Boolean );
	if ( ! updates.length ) {
		return;
	}

	let queued = false;
	const update = () => {
		queued = false;
		updates.forEach( ( fn ) => fn() );
	};
	const queue = () => {
		if ( ! queued ) {
			queued = true;
			window.requestAnimationFrame( update );
		}
	};

	update();
	window.addEventListener( 'scroll', queue, { passive: true } );
	window.addEventListener( 'resize', queue );
	window.addEventListener( 'load', queue );
}
