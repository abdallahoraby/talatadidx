/**
 * Systems accordion (Cards: Systems Accordion). One item open at a time per
 * [data-systems-accordion] group. The look of an open or closed item (blue
 * gradient card, badge, title and chevron colours, the checklist) comes from
 * _systems-accordion.scss, keyed on the item's data-open attribute; this only
 * flips that attribute, opens or closes the panel, and swaps the image on the
 * right to match whichever item is currently open.
 */
export default function initSystemsAccordion() {
	document.querySelectorAll( '[data-systems-accordion]' ).forEach( ( group ) => {
		const items = group.querySelectorAll( '[data-systems-item]' );
		const images = group.querySelectorAll( '[data-systems-image]' );
		const stage = images[ 0 ] ? images[ 0 ].parentElement : null;

		// The stage is a fixed shape (aspect-[4/3]) so images never need cropping
		// (object-contain) -- but that leaves empty top/bottom (or side) padding
		// whenever a photo's own proportions don't happen to match 4:3. Matching
		// the stage's own aspect-ratio to whichever image is showing removes
		// that padding entirely, for any photo shape.
		const matchStageToImage = ( img ) => {
			if ( ! stage || ! img ) {
				return;
			}

			const apply = () => {
				if ( img.naturalWidth && img.naturalHeight ) {
					stage.style.aspectRatio = `${ img.naturalWidth } / ${ img.naturalHeight }`;
				}
			};

			if ( img.complete ) {
				apply();
			} else {
				img.addEventListener( 'load', apply, { once: true } );
			}
		};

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
						if ( isMatch ) {
							matchStageToImage( img );
						}
					} );
				}
			}
		};

		// The image that's open by default won't go through setOpen() on load, so
		// the stage needs its initial match here too.
		matchStageToImage( group.querySelector( '[data-systems-image].opacity-100' ) );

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
