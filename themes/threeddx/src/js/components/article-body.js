/**
 * Article Body (Cards: Article Body). The contents list follows the reading
 * position, its cyan marker gliding from item to item; a contents click glides
 * the page to that section. The copy-link button copies the page address.
 */
export default function initArticleBody() {
	document.querySelectorAll( '[data-article-body]' ).forEach( ( root ) => {
		const links = [ ...root.querySelectorAll( '[data-ab-toc]' ) ];
		const sections = links
			.map( ( link ) => root.querySelector( link.getAttribute( 'href' ) ) )
			.filter( Boolean );

		if ( links.length && sections.length ) {
			const marker = root.querySelector( '[data-ab-marker]' );
			const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			let ticking = false;
			let lockUntil = 0;
			let currentIndex = -1;

			// The 3px cyan marker glides to the current item (top and height ease together).
			const setCurrent = ( index ) => {
				if ( index === currentIndex ) {
					return;
				}
				currentIndex = index;
				links.forEach( ( link, i ) => {
					if ( i === index ) {
						link.setAttribute( 'aria-current', 'true' );
					} else {
						link.removeAttribute( 'aria-current' );
					}
				} );
				if ( marker && links[ index ] ) {
					marker.style.transform = `translateY(${ links[ index ].offsetTop }px)`;
					marker.style.height = `${ links[ index ].offsetHeight }px`;
				}
			};

			const update = () => {
				ticking = false;
				// While a contents click is scrolling the page, keep the clicked item.
				if ( Date.now() < lockUntil ) {
					return;
				}
				// A section is current once its top passes 200px (just under the sticky header,
				// where a contents click lands it); at the very bottom the last one wins.
				const line = Math.min( 200, window.innerHeight / 3 );
				let current = 0;
				sections.forEach( ( section, i ) => {
					if ( section.getBoundingClientRect().top <= line ) {
						current = i;
					}
				} );
				if ( window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4 ) {
					current = sections.length - 1;
				}
				setCurrent( current );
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
			window.addEventListener( 'scrollend', () => {
				lockUntil = 0;
				update();
			} );
			window.addEventListener( 'resize', () => {
				const i = currentIndex;
				currentIndex = -1;
				setCurrent( Math.max( 0, i ) );
			} );

			// Contents links glide to their section (its scroll-margin keeps it clear of the sticky header).
			links.forEach( ( link, i ) => {
				link.addEventListener( 'click', ( event ) => {
					const target = sections[ i ];
					if ( ! target ) {
						return;
					}
					event.preventDefault();
					setCurrent( i );
					lockUntil = Date.now() + 1200;
					target.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
					window.history.replaceState( null, '', link.getAttribute( 'href' ) );
				} );
			} );

			setCurrent( 0 );
			update();
			if ( marker ) {
				// Turn the glide on only after the first placement, so the marker doesn't sweep in on load.
				window.requestAnimationFrame( () => marker.classList.add( 'is-ready' ) );
			}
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
