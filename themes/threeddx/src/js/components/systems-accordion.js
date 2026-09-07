/**
 * Systems accordion (Cards: Systems Accordion). One item open at a time per
 * [data-systems-accordion] group; the expanded item switches to the blue
 * gradient card style, and the image on the right swaps to match whichever
 * item is currently open.
 */
export default function initSystemsAccordion() {
	document.querySelectorAll( '[data-systems-accordion]' ).forEach( ( group ) => {
		const items = group.querySelectorAll( '[data-systems-item]' );
		const images = group.querySelectorAll( '[data-systems-image]' );

		const setOpen = ( item, isOpen ) => {
			const panel = item.querySelector( '[data-systems-panel]' );
			const title = item.querySelector( '[data-systems-title]' );
			const chevron = item.querySelector( '[data-systems-chevron]' );

			item.setAttribute( 'data-open', isOpen ? 'true' : 'false' );
			item.classList.toggle( 'bg-gradient-to-br', isOpen );
			item.classList.toggle( 'from-primary-600', isOpen );
			item.classList.toggle( 'to-primary-400', isOpen );
			item.classList.toggle( 'border', ! isOpen );
			item.classList.toggle( 'border-neutral-200', ! isOpen );
			item.classList.toggle( 'bg-white', ! isOpen );

			if ( panel ) {
				panel.style.gridTemplateRows = isOpen ? '1fr' : '0fr';
			}
			if ( title ) {
				title.classList.toggle( 'text-white', isOpen );
				title.classList.toggle( 'text-neutral-900', ! isOpen );
			}
			if ( chevron ) {
				chevron.classList.toggle( 'rotate-180', isOpen );
				chevron.classList.toggle( 'text-white', isOpen );
				chevron.classList.toggle( 'text-neutral-400', ! isOpen );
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

				items.forEach( ( other ) => setOpen( other, false ) );

				if ( ! wasOpen ) {
					setOpen( item, true );
				}
			} );
		} );
	} );
}
