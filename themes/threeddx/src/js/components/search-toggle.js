/**
 * Toggles the search form dropdown in the header.
 */
export default function initSearchToggle() {
	const toggle = document.querySelector( '[data-search-toggle]' );
	const panel = document.querySelector( '[data-search-panel]' );

	if ( ! toggle || ! panel ) {
		return;
	}

	toggle.addEventListener( 'click', () => {
		panel.classList.toggle( 'hidden' );
	} );

	document.addEventListener( 'click', ( event ) => {
		if ( ! panel.contains( event.target ) && ! toggle.contains( event.target ) ) {
			panel.classList.add( 'hidden' );
		}
	} );
}
