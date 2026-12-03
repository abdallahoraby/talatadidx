/**
 * Promo: Offer Filters. A pill shows only the page sections whose
 * data-offer-groups list its group (sections without one always show);
 * "All offers" shows every section. The page scrolls back to the pill row
 * when the list below it changes.
 */
export default function initPromoFilters() {
	document.querySelectorAll( '[data-promo-filters]' ).forEach( ( row ) => {
		const pills = [ ...row.querySelectorAll( '[data-promo-filter]' ) ];
		const sections = [ ...document.querySelectorAll( '[data-offer-groups]' ) ];
		const band = row.closest( 'section' );

		pills.forEach( ( pill ) => {
			pill.addEventListener( 'click', () => {
				const group = pill.dataset.promoFilter;
				pills.forEach( ( p ) => p.setAttribute( 'aria-pressed', p === pill ? 'true' : 'false' ) );
				sections.forEach( ( section ) => {
					const groups = section.dataset.offerGroups.split( ' ' );
					section.hidden = !! group && ! groups.includes( group );
				} );
				if ( band && band.getBoundingClientRect().top < 0 ) {
					band.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}
			} );
		} );
	} );
}
