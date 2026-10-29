/**
 * Systems accordion (Cards: Systems Accordion). One item open at a time per
 * [data-systems-accordion] group. The look of an open or closed item (blue
 * gradient card, badge, title and chevron colours, the checklist) comes from
 * _systems-accordion.scss, keyed on the item's data-open attribute; this only
 * flips that attribute, opens or closes the panel, and swaps the image on the
 * right to match whichever item is currently open. The image frame itself is
 * a fixed shape (Figma crops each photo to it), so nothing is resized here.
 */
export default function initSystemsAccordion() {
	document.querySelectorAll( '[data-systems-accordion]' ).forEach( ( group ) => {
		const items = group.querySelectorAll( '[data-systems-item]' );
		const images = group.querySelectorAll( '[data-systems-image]' );
		// Batch 2 accordions always keep one step open, so the photo beside them always matches a visible step.
		const keepOne = !! group.closest( '.sa--b2' );

		const setOpen = ( item, isOpen ) => {
			const panel = item.querySelector( '[data-systems-panel]' );
			const trigger = item.querySelector( '[data-systems-trigger]' );

			item.setAttribute( 'data-open', isOpen ? 'true' : 'false' );

			if ( trigger ) {
				trigger.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			}

			if ( panel ) {
				panel.style.gridTemplateRows = isOpen ? '1fr' : '0fr';
			}

			if ( isOpen ) {
				const imageIndex = item.getAttribute( 'data-image-index' );
				if ( imageIndex !== null ) {
					images.forEach( ( img ) => {
						const isMatch = img.getAttribute( 'data-image-index' ) === imageIndex;
						img.classList.toggle( 'opacity-100', isMatch );
						img.classList.toggle( 'opacity-0', ! isMatch );
					} );
				}
			}
		};

		items.forEach( ( item ) => {
			const trigger = item.querySelector( '[data-systems-trigger]' );

			if ( ! trigger ) {
				return;
			}

			trigger.addEventListener( 'click', () => {
				const wasOpen = item.getAttribute( 'data-open' ) === 'true';

				if ( wasOpen && keepOne ) {
					return;
				}

				items.forEach( ( other ) => setOpen( other, false ) );

				if ( ! wasOpen ) {
					setOpen( item, true );
				}
			} );
		} );
	} );
}
