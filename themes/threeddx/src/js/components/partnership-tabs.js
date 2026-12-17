/**
 * B2B Partnership Models tabs: a tab shows its model card and hides the
 * others. Arrow keys move between tabs.
 */
export default function initPartnershipTabs() {
	document.querySelectorAll( '[data-pm-tabs]' ).forEach( ( list ) => {
		const tabs = [ ...list.querySelectorAll( '[role="tab"]' ) ];
		const select = ( tab, focus ) => {
			tabs.forEach( ( t ) => {
				const on = t === tab;
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.tabIndex = on ? 0 : -1;
				const panel = document.getElementById( t.getAttribute( 'aria-controls' ) );
				if ( panel ) {
					panel.hidden = ! on;
					if ( on ) {
						panel.querySelectorAll( '[style*="opacity"]' ).forEach( ( el ) => {
							el.style.opacity = '';
							el.style.transform = '';
						} );
					}
				}
			} );
			if ( focus ) {
				tab.focus();
			}
		};
		tabs.forEach( ( tab, i ) => {
			tab.addEventListener( 'click', () => select( tab, false ) );
			tab.addEventListener( 'keydown', ( e ) => {
				const step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[ e.key ];
				if ( step ) {
					e.preventDefault();
					select( tabs[ ( i + step + tabs.length ) % tabs.length ], true );
				}
			} );
		} );
	} );
}
