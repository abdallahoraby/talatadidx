/**
 * Article Body (Cards: Article Body). The contents list follows the reading
 * position (the last section whose top has passed a third of the screen), and
 * the copy-link button copies the page address.
 */
export default function initArticleBody() {
	document.querySelectorAll( '[data-article-body]' ).forEach( ( root ) => {
		const links = [ ...root.querySelectorAll( '[data-ab-toc]' ) ];
		const sections = links
			.map( ( link ) => root.querySelector( link.getAttribute( 'href' ) ) )
			.filter( Boolean );

		if ( links.length && sections.length ) {
			let ticking = false;
			const update = () => {
				ticking = false;
				const line = window.innerHeight / 3;
				let current = 0;
				sections.forEach( ( section, i ) => {
					if ( section.getBoundingClientRect().top <= line ) {
						current = i;
					}
				} );
				links.forEach( ( link, i ) => {
					if ( i === current ) {
						link.setAttribute( 'aria-current', 'true' );
					} else {
						link.removeAttribute( 'aria-current' );
					}
				} );
			};
			window.addEventListener(
				'scroll',
				() => {
					if ( ! ticking ) {
						ticking = true;
						window.requestAnimationFrame( update );
					}
				},
				{ passive: true }
			);
			update();
		}

		root.querySelectorAll( '[data-ab-copy]' ).forEach( ( button ) => {
			button.addEventListener( 'click', ( event ) => {
				event.preventDefault();
				const url = button.getAttribute( 'href' ) || window.location.href;
				const done = () => {
					const label = button.getAttribute( 'aria-label' );
					button.setAttribute( 'aria-label', button.dataset.copied || 'Link copied' );
					button.classList.add( 'border-primary-500', 'text-primary-500' );
					window.setTimeout( () => {
						button.setAttribute( 'aria-label', label );
						button.classList.remove( 'border-primary-500', 'text-primary-500' );
					}, 2000 );
				};
				if ( navigator.clipboard && window.isSecureContext ) {
					navigator.clipboard.writeText( url ).then( done ).catch( () => window.prompt( '', url ) );
				} else {
					window.prompt( '', url );
				}
			} );
		} );
	} );
}
