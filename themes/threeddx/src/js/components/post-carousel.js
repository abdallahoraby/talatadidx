/**
 * Dot-pagination carousel for the Blog: Latest Posts module — one dot per
 * card. Clicking a dot scrolls its card into view; the dot for whichever
 * card is most visible lights up automatically via IntersectionObserver.
 */
export default function initPostCarousels() {
	document.querySelectorAll( '[data-post-carousel]' ).forEach( ( root ) => {
		const track = root.querySelector( '[data-post-carousel-track]' );
		const dots = root.querySelectorAll( '[data-post-carousel-dot]' );
		const items = root.querySelectorAll( '[data-post-carousel-item]' );

		if ( ! track || ! dots.length || ! items.length ) {
			return;
		}

		const setActive = ( index ) => {
			dots.forEach( ( dot, i ) => {
				const isActive = i === index;
				dot.classList.toggle( 'w-6', isActive );
				dot.classList.toggle( 'bg-primary-500', isActive );
				dot.classList.toggle( 'w-2', ! isActive );
				dot.classList.toggle( 'bg-primary-100', ! isActive );
			} );
		};

		dots.forEach( ( dot, i ) => {
			dot.addEventListener( 'click', () => {
				const item = items[ i ];
				if ( item ) {
					track.scrollTo( { left: item.offsetLeft, behavior: 'smooth' } );
				}
			} );
		} );

		if ( 'IntersectionObserver' in window ) {
			const observer = new IntersectionObserver(
				( entries ) => {
					entries.forEach( ( entry ) => {
						if ( entry.isIntersecting ) {
							setActive( Array.prototype.indexOf.call( items, entry.target ) );
						}
					} );
				},
				{ root: track, threshold: 0.6 }
			);

			items.forEach( ( item ) => observer.observe( item ) );
		}
	} );
}
