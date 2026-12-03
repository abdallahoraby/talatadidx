/**
 * Webinar Library (Cards: Webinar Library). Topic tabs filter the cards by
 * their data-topics; the pager shows data-per-page cards at a time and is
 * rebuilt for the filtered set.
 */
export default function initWebinarLibrary() {
	document.querySelectorAll( '[data-webinar-library]' ).forEach( ( root ) => {
		const perPage = parseInt( root.dataset.perPage, 10 ) || 6;
		const items = [ ...root.querySelectorAll( '[data-wl-item]' ) ];
		const tabs = [ ...root.querySelectorAll( '[data-wl-topic]' ) ];
		const pager = root.querySelector( '[data-wl-pager]' );
		const pagesEl = root.querySelector( '[data-wl-pages]' );
		const prev = root.querySelector( '[data-wl-prev]' );
		const next = root.querySelector( '[data-wl-next]' );
		const template = pagesEl ? pagesEl.querySelector( '[data-wl-page]' ) : null;
		let topic = '';
		let page = 1;

		const matching = () => items.filter( ( item ) => ! topic || ( item.dataset.topics || '' ).split( ' ' ).includes( topic ) );

		const render = ( scroll ) => {
			const list = matching();
			const pages = Math.max( 1, Math.ceil( list.length / perPage ) );
			page = Math.min( Math.max( 1, page ), pages );
			items.forEach( ( item ) => {
				const index = list.indexOf( item );
				item.hidden = index < 0 || index < ( page - 1 ) * perPage || index >= page * perPage;
			} );
			if ( pagesEl && template ) {
				pagesEl.replaceChildren(
					...Array.from( { length: pages }, ( _, i ) => {
						const button = template.cloneNode( false );
						button.dataset.wlPage = String( i + 1 );
						button.textContent = String( i + 1 );
						if ( i + 1 === page ) {
							button.setAttribute( 'aria-current', 'page' );
						} else {
							button.removeAttribute( 'aria-current' );
						}
						return button;
					} )
				);
			}
			if ( prev ) {
				prev.disabled = page <= 1;
			}
			if ( next ) {
				next.disabled = page >= pages;
			}
			if ( scroll ) {
				const top = root.getBoundingClientRect().top + window.scrollY - 120;
				if ( window.scrollY > top ) {
					window.scrollTo( { top, behavior: 'smooth' } );
				}
			}
		};

		tabs.forEach( ( tab ) =>
			tab.addEventListener( 'click', () => {
				topic = tab.dataset.wlTopic || '';
				page = 1;
				tabs.forEach( ( t ) => t.setAttribute( 'aria-pressed', t === tab ? 'true' : 'false' ) );
				render( false );
			} )
		);
		if ( pager ) {
			pager.addEventListener( 'click', ( event ) => {
				const button = event.target.closest( 'button' );
				if ( ! button || button.disabled ) {
					return;
				}
				if ( button.hasAttribute( 'data-wl-prev' ) ) {
					page -= 1;
				} else if ( button.hasAttribute( 'data-wl-next' ) ) {
					page += 1;
				} else if ( button.dataset.wlPage ) {
					page = parseInt( button.dataset.wlPage, 10 );
				}
				render( true );
			} );
		}
	} );
}
