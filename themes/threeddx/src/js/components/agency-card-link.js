/**
 * Workflow: Agency Services -- each card's own link normally only opens from
 * its small "open" action button (top-right). This makes the whole card
 * follow that same link, so clicking anywhere on it behaves the same as
 * clicking the button.
 */
export default function initAgencyCardLink() {
	document.querySelectorAll( '.agency-card' ).forEach( ( card ) => {
		const action = card.querySelector( '.agency-card__action' );

		if ( ! action ) {
			return;
		}

		card.addEventListener( 'click', ( event ) => {
			// Clicking the action link itself (or another link inside the
			// card, should one ever be added) already navigates on its own.
			if ( event.target.closest( 'a' ) ) {
				return;
			}

			const modified = event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || 0 !== event.button;

			if ( modified ) {
				return;
			}

			action.click();
		} );
	} );
}
