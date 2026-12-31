/**
 * Drag to scroll: a sideways row marked [data-drag-scroll] (Partner Logos,
 * Educational Partners) has no scrollbar, as in Figma, so a mouse can
 * scroll it by clicking and dragging. Touch and trackpads keep their native
 * swipe; only mouse pointers are handled here.
 *
 * A drag of more than a few pixels doesn't count as a click, so letting go
 * over a partner card scrolls the row without opening the link.
 */
const THRESHOLD = 5; // px moved before a press becomes a drag

export default function initDragScroll() {
	document.querySelectorAll( '[data-drag-scroll]' ).forEach( ( row ) => {
		let startX = 0;
		let startScroll = 0;
		let pressed = false;
		let dragged = false;

		row.addEventListener( 'pointerdown', ( event ) => {
			if ( 'mouse' !== event.pointerType || 0 !== event.button ) {
				return;
			}
			pressed = true;
			dragged = false;
			startX = event.clientX;
			startScroll = row.scrollLeft;
		} );

		row.addEventListener( 'pointermove', ( event ) => {
			if ( ! pressed ) {
				return;
			}
			const dx = event.clientX - startX;
			if ( ! dragged && Math.abs( dx ) > THRESHOLD ) {
				dragged = true;
				row.classList.add( 'is-dragging' );
				row.setPointerCapture( event.pointerId );
			}
			if ( dragged ) {
				row.scrollLeft = startScroll - dx;
			}
		} );

		const release = ( event ) => {
			if ( ! pressed ) {
				return;
			}
			pressed = false;
			row.classList.remove( 'is-dragging' );
			if ( row.hasPointerCapture( event.pointerId ) ) {
				row.releasePointerCapture( event.pointerId );
			}
		};
		row.addEventListener( 'pointerup', release );
		row.addEventListener( 'pointercancel', release );

		// Swallow the click that ends a drag, so the card link under the
		// pointer doesn't open.
		row.addEventListener( 'click', ( event ) => {
			if ( dragged ) {
				event.preventDefault();
				event.stopPropagation();
				dragged = false;
			}
		}, true );

		// Stop the browser dragging the logo images or links as files.
		row.addEventListener( 'dragstart', ( event ) => event.preventDefault() );
	} );
}
