/**
 * Service Hub diagram (see _service-hub.scss).
 *
 * Layout: draws each dashed line from the hub's centre to the edge of its node,
 * so it stops at the node's border instead of running underneath the
 * translucent fill. Runs in the diagram's own design units (807.8 wide), so it
 * follows the CSS scaling automatically.
 *
 * A node level with the hub (a middle-row pill) gets a flat horizontal line,
 * as in the design. Nothing is drawn while the diagram is in its stacked-list
 * layout, where the lines are hidden.
 *
 * Motion: the same pass numbers the pills clockwise from the top left
 * (--sh-order), which the stylesheet uses to stagger the entrance, and gives
 * each connector a solid mask (so it can be drawn on without breaking its
 * dashes) and a gradient stroke that is bright at the hub and dark at the pill.
 * The diagram then builds itself once when it scrolls into view, idles (hub
 * breathing, connectors flowing hub -> pill) only while it is on screen, and
 * lights a pill's own connector while that pill is hovered.
 */
const SVG_NS = 'http://www.w3.org/2000/svg';

// Mirrors the entrance timings in _service-hub.scss.
const ENTRANCE = { nodesStart: 900, step: 120, node: 650, dot: 350, padding: 150 };

// Stroke along a connector, hub end first: [offset, opacity].
const LIGHT_TO_DARK = [ [ 0, 1 ], [ 0.55, 0.62 ], [ 1, 0.28 ] ];

// Fraction of the diagram that must be visible before it builds.
const BUILD_AT = 0.35;

// Fraction that counts as "on screen" for the idle loops.
const LIVE_AT = 0.05;

let hubCount = 0;

/** Adds a mask (to draw the connector on) and a light-to-dark gradient for each line. */
function buildParts( canvas ) {
	const parts = { masks: new Map(), gradients: new Map() };
	const svg = canvas.querySelector( '.sh-lines' );

	if ( ! svg ) {
		return parts;
	}

	const id = hubCount++;
	const box = svg.viewBox.baseVal;
	const defs = document.createElementNS( SVG_NS, 'defs' );

	svg.insertBefore( defs, svg.firstChild );

	svg.querySelectorAll( '[data-sh-line]' ).forEach( ( line ) => {
		const key = line.dataset.shLine;

		const mask = document.createElementNS( SVG_NS, 'mask' );
		mask.setAttribute( 'id', `sh-mask-${ id }-${ key }` );
		mask.setAttribute( 'maskUnits', 'userSpaceOnUse' );
		mask.setAttribute( 'x', box.x - 20 );
		mask.setAttribute( 'y', box.y - 20 );
		mask.setAttribute( 'width', box.width + 40 );
		mask.setAttribute( 'height', box.height + 40 );

		const stroke = document.createElementNS( SVG_NS, 'line' );
		stroke.setAttribute( 'class', 'sh-line-mask' );

		mask.appendChild( stroke );
		defs.appendChild( mask );
		line.setAttribute( 'mask', `url(#sh-mask-${ id }-${ key })` );
		parts.masks.set( key, stroke );

		// Bright at the hub, fading to dark at the pill. Set in user space because a
		// flat (horizontal) connector has no height for a bounding-box gradient.
		const gradient = document.createElementNS( SVG_NS, 'linearGradient' );
		gradient.setAttribute( 'id', `sh-grad-${ id }-${ key }` );
		gradient.setAttribute( 'gradientUnits', 'userSpaceOnUse' );

		LIGHT_TO_DARK.forEach( ( [ offset, opacity ] ) => {
			const stop = document.createElementNS( SVG_NS, 'stop' );
			stop.setAttribute( 'offset', offset );
			stop.setAttribute( 'stop-color', '#8fe3ff' );
			stop.setAttribute( 'stop-opacity', opacity );
			gradient.appendChild( stop );
		} );

		defs.appendChild( gradient );
		line.style.setProperty( '--sh-stroke', `url(#sh-grad-${ id }-${ key })` );
		parts.gradients.set( key, gradient );
	} );

	return parts;
}

function layoutHub( hub, parts ) {
	const canvas = hub.querySelector( '[data-sh-canvas]' );
	const circle = hub.querySelector( '[data-sh-hub]' );
	const designWidth = parseFloat( hub.dataset.designWidth ) || 807.8;

	if ( ! canvas || ! circle ) {
		return;
	}

	const lines = canvas.querySelectorAll( '[data-sh-line]' );

	if ( ! lines.length || window.getComputedStyle( lines[ 0 ].ownerSVGElement ).display === 'none' ) {
		// Stacked list: no lines, so the pills simply arrive top to bottom.
		canvas.querySelectorAll( '[data-sh-node]' ).forEach( ( node, index ) => {
			node.style.setProperty( '--sh-order', index );
		} );
		return;
	}

	const box = canvas.getBoundingClientRect();
	const scale = box.width / designWidth;
	const hubRect = circle.getBoundingClientRect();
	const hubX = ( hubRect.left + hubRect.width / 2 - box.left ) / scale;
	const hubY = ( hubRect.top + hubRect.height / 2 - box.top ) / scale;
	// offsetWidth, not the rect: the hub may still be mid-entrance at 90% scale.
	const hubRadius = circle.offsetWidth / 2 / scale;

	const laidOut = [];

	lines.forEach( ( line ) => {
		const node = canvas.querySelector( `[data-sh-node="${ line.dataset.shLine }"]` );

		if ( ! node ) {
			return;
		}

		const rect = node.getBoundingClientRect();
		const left = ( rect.left - box.left ) / scale;
		const right = ( rect.right - box.left ) / scale;
		const top = ( rect.top - box.top ) / scale;
		const bottom = ( rect.bottom - box.top ) / scale;
		const nodeX = ( left + right ) / 2;
		const nodeY = ( top + bottom ) / 2;

		// Level with the hub: run flat at the node's height.
		const startY = Math.abs( nodeY - hubY ) < 8 ? nodeY : hubY;
		const dx = nodeX - hubX;
		const dy = nodeY - startY;

		// Where the segment first enters the node's box (slab method).
		let enter = 0;
		[ [ dx, hubX, left, right ], [ dy, startY, top, bottom ] ].forEach( ( [ delta, origin, min, max ] ) => {
			if ( Math.abs( delta ) < 1e-6 ) {
				return;
			}
			const near = Math.min( ( min - origin ) / delta, ( max - origin ) / delta );
			enter = Math.max( enter, near );
		} );

		const endX = hubX + dx * enter;
		const endY = startY + dy * enter;

		line.setAttribute( 'x1', hubX.toFixed( 2 ) );
		line.setAttribute( 'y1', startY.toFixed( 2 ) );
		line.setAttribute( 'x2', endX.toFixed( 2 ) );
		line.setAttribute( 'y2', endY.toFixed( 2 ) );

		const mask = parts.masks.get( line.dataset.shLine );

		if ( mask ) {
			mask.setAttribute( 'x1', hubX.toFixed( 2 ) );
			mask.setAttribute( 'y1', startY.toFixed( 2 ) );
			mask.setAttribute( 'x2', endX.toFixed( 2 ) );
			mask.setAttribute( 'y2', endY.toFixed( 2 ) );
			mask.style.setProperty( '--len', Math.ceil( mask.getTotalLength() ) + 2 );
		}

		const gradient = parts.gradients.get( line.dataset.shLine );

		if ( gradient ) {
			// The light starts where the connector leaves the hub's edge (the part
			// under the circle is never seen) and has faded by the time it reaches
			// the pill.
			const run = Math.hypot( endX - hubX, endY - startY ) || 1;

			gradient.setAttribute( 'x1', ( hubX + ( ( endX - hubX ) / run ) * hubRadius ).toFixed( 2 ) );
			gradient.setAttribute( 'y1', ( startY + ( ( endY - startY ) / run ) * hubRadius ).toFixed( 2 ) );
			gradient.setAttribute( 'x2', endX.toFixed( 2 ) );
			gradient.setAttribute( 'y2', endY.toFixed( 2 ) );
		}

		// Clockwise from the top-left pill: 0 degrees is straight up, and the
		// count starts at 300 degrees so the first pill is the upper left one.
		const angle = ( ( Math.atan2( nodeX - hubX, -( nodeY - hubY ) ) * 180 ) / Math.PI + 360 ) % 360;

		laidOut.push( { line, node, mask, turn: ( angle - 300 + 360 ) % 360 } );
	} );

	laidOut
		.sort( ( a, b ) => a.turn - b.turn )
		.forEach( ( { line, node, mask }, order ) => {
			[ line, node, mask ].forEach( ( element ) => {
				if ( element ) {
					element.style.setProperty( '--sh-order', order );
				}
			} );
		} );
}

/** Builds the diagram once when it scrolls in; idles only while it is on screen. */
function watchDiagram( hub, nodeCount, update ) {
	let built = false;
	let ready = false;
	let visible = false;

	const sync = () => hub.classList.toggle( 'is-sh-live', built && ready && visible );

	const build = ( instant ) => {
		if ( built ) {
			return;
		}

		built = true;
		hub.classList.add( 'is-sh-in' );

		if ( instant ) {
			// Above the fold on load (or scrolled past): nothing to stage.
			hub.classList.add( 'is-sh-instant', 'is-sh-ready' );
			ready = true;
			window.setTimeout( () => hub.classList.remove( 'is-sh-instant' ), 100 );
			sync();
			// The very first layout ran before .is-sh-in existed, so it measured
			// each node at its pre-entrance offset (translate: ...8px), not its
			// real position -- re-measure now that they're not offset any more.
			update();
			return;
		}

		const total = ENTRANCE.nodesStart
			+ ( Math.max( nodeCount, 1 ) - 1 ) * ENTRANCE.step
			+ ENTRANCE.node
			+ ENTRANCE.dot
			+ ENTRANCE.padding;

		window.setTimeout( () => {
			hub.classList.add( 'is-sh-ready' );
			ready = true;
			sync();
			// Same as above: the nodes have now finished animating in from their
			// translated start position, so their real (settled) edges need to be
			// re-measured -- otherwise every connector stays sized for where its
			// node started out, not where it ended up.
			update();
		}, total );
	};

	if ( ! ( 'IntersectionObserver' in window ) ) {
		build( true );
		visible = true;
		sync();
		return;
	}

	if ( hub.getBoundingClientRect().bottom < 0 ) {
		build( true );
	}

	const observer = new window.IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			visible = entry.intersectionRatio > LIVE_AT;

			if ( ! built && entry.intersectionRatio >= BUILD_AT ) {
				build( false );
			}

			sync();
		} );
	}, { threshold: [ 0, LIVE_AT, BUILD_AT ] } );

	observer.observe( hub );
}

/** Hovering a pill lights its own connector and dims the rest. */
function wireHover( hub ) {
	if ( ! window.matchMedia( '(hover: hover)' ).matches ) {
		return;
	}

	const canvas = hub.querySelector( '[data-sh-canvas]' );

	if ( ! canvas ) {
		return;
	}

	canvas.querySelectorAll( '[data-sh-node]' ).forEach( ( node ) => {
		const line = canvas.querySelector( `[data-sh-line="${ node.dataset.shNode }"]` );

		node.addEventListener( 'pointerenter', () => {
			if ( ! hub.classList.contains( 'is-sh-ready' ) ) {
				return;
			}

			canvas.classList.add( 'has-active' );
			node.classList.add( 'is-active' );

			if ( line ) {
				line.classList.add( 'is-lit' );
			}
		} );

		node.addEventListener( 'pointerleave', () => {
			canvas.classList.remove( 'has-active' );
			node.classList.remove( 'is-active' );

			if ( line ) {
				line.classList.remove( 'is-lit' );
			}
		} );
	} );
}

export default function initServiceHub() {
	document.querySelectorAll( '[data-service-hub]' ).forEach( ( hub ) => {
		const canvas = hub.querySelector( '[data-sh-canvas]' );
		const parts = canvas ? buildParts( canvas ) : { masks: new Map(), gradients: new Map() };
		const update = () => layoutHub( hub, parts );

		update();

		if ( 'ResizeObserver' in window ) {
			new window.ResizeObserver( update ).observe( hub );
		}

		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( update );
		}

		try {
			wireHover( hub );
			watchDiagram( hub, hub.querySelectorAll( '[data-sh-node]' ).length, update );
		} catch ( error ) {
			// Never leave the diagram hidden because the choreography failed.
			hub.classList.add( 'is-sh-in', 'is-sh-ready' );
		}
	} );
}
