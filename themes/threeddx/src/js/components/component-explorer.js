/**
 * Component Explorer (Cards: Component Explorer). A list of tabs beside one
 * photo panel: choosing a tab shows its photo and its glass detail card, and
 * marks the tab active (white card, cyan bar, chevron). Arrow keys move
 * between tabs, as in a WAI-ARIA tab list.
 */
export default function initComponentExplorer() {
	document.querySelectorAll( '[data-explorer]' ).forEach( ( root ) => {
		const tabs = [ ...root.querySelectorAll( '[data-explorer-tab]' ) ];
		const panels = [ ...root.querySelectorAll( '[data-explorer-panel]' ) ];

		const select = ( index, focus = false ) => {
			tabs.forEach( ( tab, i ) => {
				const on = i === index;
				tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				tab.tabIndex = on ? 0 : -1;
				tab.dataset.active = on ? 'true' : 'false';
				if ( on && focus ) {
					tab.focus();
				}
			} );
			panels.forEach( ( panel, i ) => {
				const on = i === index;
				panel.dataset.active = on ? 'true' : 'false';
				panel.toggleAttribute( 'hidden', false );
				panel.setAttribute( 'aria-hidden', on ? 'false' : 'true' );
			} );
		};

		tabs.forEach( ( tab, i ) => {
			tab.addEventListener( 'click', () => select( i ) );
			tab.addEventListener( 'keydown', ( e ) => {
				const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[ e.key ];
				if ( step ) {
					e.preventDefault();
					select( ( i + step + tabs.length ) % tabs.length, true );
				}
			} );
		} );
	} );
}
