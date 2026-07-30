/**
 * Hover-expand card row (Solutions: Expandable Cards). Only toggles the
 * `data-active` attribute -- every visual change (width, grayscale, which
 * content layer is visible) is driven by Tailwind's data-attribute variants
 * on the card markup itself, not JS-toggled classes.
 */
export default function initExpandableCards() {
	document.querySelectorAll( '[data-expandable-group]' ).forEach( ( group ) => {
		const cards = group.querySelectorAll( '[data-expandable-card]' );

		cards.forEach( ( card ) => {
			card.addEventListener( 'mouseenter', () => {
				cards.forEach( ( other ) => {
					other.setAttribute( 'data-active', other === card ? 'true' : 'false' );
				} );
			} );
		} );
	} );
}
