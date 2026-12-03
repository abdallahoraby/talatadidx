/**
 * FAQ Hub (Cards: FAQ Hub). Topic pills switch the question list (arrow keys
 * move between pills); a question opens on click and closes the one that was
 * open, its answer sliding down. Each topic opens on its first question.
 */
export default function initFaqHub() {
	document.querySelectorAll( '[data-faq-hub]' ).forEach( ( root ) => {
		const tabs = [ ...root.querySelectorAll( '[data-faq-tab]' ) ];
		const panels = [ ...root.querySelectorAll( '[data-faq-panel]' ) ];

		const setOpen = ( item, open ) => {
			item.dataset.open = open ? 'true' : 'false';
			const toggle = item.querySelector( '[data-faq-toggle]' );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			}
		};

		const showTopic = ( index, focus ) => {
			tabs.forEach( ( tab, i ) => {
				tab.setAttribute( 'aria-selected', i === index ? 'true' : 'false' );
				tab.tabIndex = i === index ? 0 : -1;
			} );
			panels.forEach( ( panel, i ) => {
				panel.hidden = i !== index;
				if ( i === index ) {
					panel.querySelectorAll( '[data-faq-item]' ).forEach( ( item, qi ) => setOpen( item, 0 === qi ) );
				}
			} );
			if ( focus && tabs[ index ] ) {
				tabs[ index ].focus();
			}
		};

		tabs.forEach( ( tab, i ) => {
			tab.addEventListener( 'click', () => showTopic( i, false ) );
			tab.addEventListener( 'keydown', ( event ) => {
				const keys = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
				if ( keys[ event.key ] ) {
					event.preventDefault();
					showTopic( ( i + keys[ event.key ] + tabs.length ) % tabs.length, true );
				} else if ( 'Home' === event.key || 'End' === event.key ) {
					event.preventDefault();
					showTopic( 'Home' === event.key ? 0 : tabs.length - 1, true );
				}
			} );
		} );

		root.querySelectorAll( '[data-faq-toggle]' ).forEach( ( toggle ) => {
			toggle.addEventListener( 'click', () => {
				const item = toggle.closest( '[data-faq-item]' );
				const opening = 'true' !== item.dataset.open;
				item.parentElement.querySelectorAll( '[data-faq-item]' ).forEach( ( other ) => setOpen( other, false ) );
				setOpen( item, opening );
			} );
		} );

		if ( tabs.length ) {
			showTopic( 0, false );
		}
	} );
}
