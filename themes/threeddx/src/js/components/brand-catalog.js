/**
 * Brand Catalog (Cards: Brand Catalog). The arrow on a product row moves the
 * row by one card. A row wider than the screen scrolls (and wraps back to the
 * start at the end); a row whose cards all fit rotates them like a carousel:
 * the cards glide one card over and the first one comes round to the end
 * ("prev" goes the other way). Reduced motion swaps the glide for a jump.
 */
const DURATION = 550;
const EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';

export default function initBrandCatalog() {
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	document.querySelectorAll( '[data-catalog]' ).forEach( ( root ) => {
		const track = root.querySelector( '[data-catalog-track]' );
		const arrows = root.querySelectorAll( '[data-catalog-arrow]' );
		if ( ! track || ! arrows.length ) {
			return;
		}
		// Paired controls navigate a finite list. Single overlay arrows retain carousel behavior.
		const controls = root.querySelector( '[data-catalog-controls]' );
		if ( controls ) {
			const sync = () => {
				const end = track.scrollWidth - track.clientWidth;
				controls.style.display = end <= 1 ? 'none' : '';
				arrows.forEach( ( arrow ) => {
					arrow.disabled = 'prev' === arrow.dataset.catalogArrow
						? track.scrollLeft <= 1
						: track.scrollLeft >= end - 1;
				} );
			};
			arrows.forEach( ( arrow ) => arrow.addEventListener( 'click', () => {
				const direction = 'prev' === arrow.dataset.catalogArrow ? -1 : 1;
				const gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
				track.scrollBy( {
					left: direction * ( track.firstElementChild.getBoundingClientRect().width + gap ),
					behavior: reduce.matches ? 'instant' : 'smooth',
				} );
			} ) );
			track.addEventListener( 'scroll', sync, { passive: true } );
			window.addEventListener( 'resize', sync );
			if ( window.ResizeObserver ) {
				const observer = new ResizeObserver( sync );
				observer.observe( track );
				observer.observe( track.firstElementChild );
			}
			sync();
			return;
		}

		let busy = false;

		const stepSize = () => {
			const card = track.firstElementChild;
			return card ? card.getBoundingClientRect().width + parseFloat( getComputedStyle( track ).columnGap || 0 ) : track.clientWidth;
		};

		const glide = ( from, to ) =>
			new Promise( ( resolve ) => {
				const cards = [ ...track.children ];
				if ( reduce.matches ) {
					resolve();
					return;
				}
				cards.forEach( ( c ) => {
					c.style.transition = 'none';
					c.style.transform = `translateX(${ from }px)`;
				} );
				// Force the start position, then animate to the end one.
				void track.offsetWidth; // eslint-disable-line no-void
				cards.forEach( ( c ) => {
					c.style.transition = `transform ${ DURATION }ms ${ EASE }`;
					c.style.transform = `translateX(${ to }px)`;
				} );
				window.setTimeout( resolve, DURATION );
			} );

		const reset = () =>
			[ ...track.children ].forEach( ( c ) => {
				c.style.transition = '';
				c.style.transform = '';
			} );

		arrows.forEach( ( arrow ) => arrow.addEventListener( 'click', async () => {
			if ( busy ) {
				return;
			}
			const back = 'prev' === arrow.dataset.catalogArrow;
			const step = stepSize();
			const overflows = track.scrollWidth > track.clientWidth + 2;

			if ( overflows ) {
				const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
				const atStart = track.scrollLeft <= 2;
				let left = back ? track.scrollLeft - step : track.scrollLeft + step;
				if ( ! back && atEnd ) {
					left = 0;
				} else if ( back && atStart ) {
					left = track.scrollWidth;
				}
				track.scrollTo( { left, behavior: reduce.matches ? 'auto' : 'smooth' } );
				return;
			}

			// Everything fits: rotate the cards.
			busy = true;
			// A copy of the card coming round fills the gap while the row glides,
			// then the original leaves from the other end.
			if ( back ) {
				const last = track.lastElementChild;
				track.prepend( last.cloneNode( true ) );
				await glide( -step, 0 );
				last.remove();
			} else {
				const first = track.firstElementChild;
				track.append( first.cloneNode( true ) );
				await glide( 0, -step );
				first.remove();
			}
			reset();
			busy = false;
		} ) );
	} );
}
