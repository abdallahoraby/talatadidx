/**
 * Fills the fixed top progress bar according to how far the visitor has
 * scrolled through the full page.
 */
export default function initScrollProgress() {
	const fill = document.querySelector( '.scroll-progress-bar__fill' );

	if ( ! fill ) {
		return;
	}

	let ticking = false;

	const update = () => {
		const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
		const progress = scrollableHeight > 0 ? ( window.scrollY / scrollableHeight ) * 100 : 0;

		fill.style.width = `${ Math.min( 100, Math.max( 0, progress ) ) }%`;
		ticking = false;
	};

	window.addEventListener( 'scroll', () => {
		if ( ! ticking ) {
			window.requestAnimationFrame( update );
			ticking = true;
		}
	}, { passive: true } );

	window.addEventListener( 'resize', update );

	update();
}
