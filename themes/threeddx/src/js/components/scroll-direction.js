/**
 * Tracks which way the page last scrolled, so entrance animations can skip
 * themselves when the reader is heading back up over content.
 */
let lastY = window.scrollY;
let up = false;

window.addEventListener( 'scroll', () => {
	const y = window.scrollY;

	if ( y !== lastY ) {
		up = y < lastY;
		lastY = y;
	}
}, { passive: true } );

export default function isScrollingUp() {
	return up;
}
