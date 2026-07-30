/**
 * Wires prev/next buttons to scroll their sibling [data-carousel-track]
 * by roughly one card width, for every [data-carousel-controls] block on
 * the page (e.g. the Cards: Carousel module).
 */
export default function initCarousels() {
	document.querySelectorAll( '[data-carousel-controls]' ).forEach( ( controls ) => {
		const section = controls.closest( 'section' );
		const track = section ? section.querySelector( '[data-carousel-track]' ) : null;

		if ( ! track ) {
			return;
		}

		const scrollByCard = ( direction ) => {
			const card = track.querySelector( ':scope > *' );
			const amount = card ? card.getBoundingClientRect().width + 24 : track.clientWidth * 0.8;
			track.scrollBy( { left: direction * amount, behavior: 'smooth' } );
		};

		const prevButton = controls.querySelector( '[data-carousel-prev]' );
		const nextButton = controls.querySelector( '[data-carousel-next]' );

		if ( prevButton ) {
			prevButton.addEventListener( 'click', () => scrollByCard( -1 ) );
		}
		if ( nextButton ) {
			nextButton.addEventListener( 'click', () => scrollByCard( 1 ) );
		}
	} );
}
