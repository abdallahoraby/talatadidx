/**
 * Brand Catalog (Cards: Brand Catalog). The arrow on a product row scrolls the
 * row by one card; a "prev" arrow scrolls back. Rows that don't overflow
 * simply don't move.
 */
export default function initBrandCatalog() {
	document.querySelectorAll( '[data-catalog]' ).forEach( ( root ) => {
		const track = root.querySelector( '[data-catalog-track]' );
		const arrow = root.querySelector( '[data-catalog-arrow]' );
		if ( ! track || ! arrow ) {
			return;
		}
		arrow.addEventListener( 'click', () => {
			const card = track.firstElementChild;
			const step = card ? card.getBoundingClientRect().width + parseFloat( getComputedStyle( track ).columnGap || 0 ) : track.clientWidth;
			const back = 'prev' === arrow.dataset.catalogArrow;
			const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
			// At the end, "next" wraps to the start so the arrow never goes dead.
			track.scrollTo( { left: back ? track.scrollLeft - step : ( atEnd ? 0 : track.scrollLeft + step ), behavior: 'smooth' } );
		} );
	} );
}
