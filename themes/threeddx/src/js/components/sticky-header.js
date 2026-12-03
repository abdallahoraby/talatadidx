/**
 * Hides the utility bar + main header when scrolling down, and brings
 * them back on scroll up. Left alone near the very top so the header
 * doesn't flicker away on tiny scroll jitters. Also marks the header
 * `is-scrolled` once the page has moved, so it can take a solid fill
 * instead of floating transparently over light sections.
 */
export default function initStickyHeader() {
	const header = document.querySelector( '.site-header-wrapper' );

	if ( ! header ) {
		return;
	}

	const hideThreshold = 80;
	const scrolledThreshold = 8;
	let lastScrollY = window.scrollY;
	let ticking = false;

	header.classList.toggle( 'is-scrolled', window.scrollY > scrolledThreshold );

	const onScroll = () => {
		const currentScrollY = window.scrollY;
		const menuOpen = header.querySelector( '[data-mobile-nav-toggle][aria-expanded="true"]' );

		header.classList.toggle( 'is-scrolled', currentScrollY > scrolledThreshold );

		if ( ! menuOpen && currentScrollY > lastScrollY && currentScrollY > hideThreshold ) {
			header.classList.add( 'is-header-hidden' );
		} else {
			header.classList.remove( 'is-header-hidden' );
		}

		lastScrollY = currentScrollY;
		ticking = false;
	};

	window.addEventListener( 'scroll', () => {
		if ( ! ticking ) {
			window.requestAnimationFrame( onScroll );
			ticking = true;
		}
	}, { passive: true } );
}
