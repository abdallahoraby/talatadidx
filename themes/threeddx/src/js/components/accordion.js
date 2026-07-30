/**
 * FAQ-style accordion: one open item at a time per [data-accordion] group.
 */
export default function initAccordions() {
	document.querySelectorAll( '[data-accordion]' ).forEach( ( accordion ) => {
		const items = accordion.querySelectorAll( '[data-accordion-item]' );

		const setOpen = ( item, isOpen ) => {
			const panel = item.querySelector( '[data-accordion-panel]' );
			const plus = item.querySelector( '[data-icon-plus]' );
			const minus = item.querySelector( '[data-icon-minus]' );

			item.setAttribute( 'data-open', isOpen ? 'true' : 'false' );
			item.classList.toggle( 'bg-neutral-700', isOpen );
			item.classList.toggle( 'bg-neutral-800', ! isOpen );
			if ( panel ) {
				panel.style.gridTemplateRows = isOpen ? '1fr' : '0fr';
			}
			if ( plus ) {
				plus.classList.toggle( 'hidden', isOpen );
			}
			if ( minus ) {
				minus.classList.toggle( 'hidden', ! isOpen );
			}
		};

		items.forEach( ( item ) => {
			const trigger = item.querySelector( '[data-accordion-trigger]' );

			if ( ! trigger ) {
				return;
			}

			trigger.addEventListener( 'click', () => {
				const wasOpen = item.getAttribute( 'data-open' ) === 'true';

				items.forEach( ( other ) => setOpen( other, false ) );

				if ( ! wasOpen ) {
					setOpen( item, true );
				}
			} );
		} );
	} );
}
