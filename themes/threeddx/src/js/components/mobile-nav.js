/**
 * Mobile / tablet navigation: hamburger toggle, accordion disclosures for
 * items with children, Escape to close (focus returns to the toggle), and
 * auto-close when the viewport grows to the desktop-menu width.
 */
const DESKTOP_QUERY = '(min-width: 1100px)';

export default function initMobileNav() {
	const toggle = document.querySelector( '[data-mobile-nav-toggle]' );
	const panel = document.getElementById( 'mobile-menu' );
	const header = document.getElementById( 'masthead' );

	if ( ! toggle || ! panel ) {
		return;
	}

	const iconOpen = toggle.querySelector( '[data-icon-open]' );
	const iconClose = toggle.querySelector( '[data-icon-close]' );
	const disclosures = Array.from( panel.querySelectorAll( '[data-mobile-disclosure]' ) );

	const setDisclosure = ( button, open ) => {
		const sub = document.getElementById( button.getAttribute( 'aria-controls' ) );
		const chevron = button.querySelector( '[data-mobile-chevron]' );

		button.setAttribute( 'aria-expanded', String( open ) );
		if ( sub ) {
			sub.classList.toggle( 'hidden', ! open );
		}
		if ( chevron ) {
			chevron.classList.toggle( 'rotate-180', open );
		}
	};

	const setOpen = ( open ) => {
		toggle.setAttribute( 'aria-expanded', String( open ) );
		toggle.setAttribute( 'aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen );
		panel.classList.toggle( 'hidden', ! open );

		if ( iconOpen && iconClose ) {
			iconOpen.classList.toggle( 'hidden', open );
			iconClose.classList.toggle( 'hidden', ! open );
		}

		if ( header ) {
			header.classList.toggle( 'bg-primary-950', open );
			header.classList.toggle( 'bg-transparent', ! open );
		}

		if ( ! open ) {
			disclosures.forEach( ( button ) => setDisclosure( button, false ) );
		}
	};

	toggle.addEventListener( 'click', () => {
		setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
	} );

	disclosures.forEach( ( button ) => {
		button.addEventListener( 'click', () => {
			const willOpen = button.getAttribute( 'aria-expanded' ) !== 'true';
			disclosures.forEach( ( other ) => setDisclosure( other, other === button && willOpen ) );
		} );
	} );

	panel.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
			setOpen( false );
			toggle.focus();
		}
	} );

	document.addEventListener( 'click', ( event ) => {
		if (
			toggle.getAttribute( 'aria-expanded' ) === 'true' &&
			! panel.contains( event.target ) &&
			! toggle.contains( event.target )
		) {
			setOpen( false );
		}
	} );

	window.matchMedia( DESKTOP_QUERY ).addEventListener( 'change', ( event ) => {
		if ( event.matches ) {
			setOpen( false );
		}
	} );
}
