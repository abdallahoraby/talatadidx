/**
 * Mega menu: hover-intent open/close (with a short close delay so moving
 * the mouse from the trigger down into the panel doesn't close it), the
 * active-tab highlight while a panel is open, category switching inside
 * an open panel, and darkening the whole header when any panel is open
 * (so the transparent nav row and the dark panel below read as one
 * continuous block instead of two disconnected tones).
 *
 * The panel is positioned full-width against the <header>, not the small
 * nav item that triggers it (see template-parts/header/mega-menu.php), so
 * open/close can't be pure CSS group-hover -- hence the JS here.
 *
 * The open tab and the open category only get an `is-active` class; their
 * colours (cyan-500 fill, bold text, white arrow) live in
 * src/scss/components/_mega-menu.scss (Figma 7387:14833).
 */
const CLOSE_DELAY = 150;

export default function initMegaMenu() {
	const header = document.getElementById( 'masthead' );
	const items = document.querySelectorAll( '[data-mega-item]' );
	const panels = Array.from( items )
		.map( ( item ) => item.querySelector( '[data-mega-panel]' ) )
		.filter( Boolean );

	const updateHeaderBackground = () => {
		if ( ! header ) {
			return;
		}
		const anyOpen = panels.some( ( panel ) => ! panel.classList.contains( 'hidden' ) );
		header.classList.toggle( 'bg-primary-950', anyOpen );
		header.classList.toggle( 'bg-transparent', ! anyOpen );
		// Figma 9.2 (10346:19255): with a menu open the whole header, utility bar
		// included, is navy, and only the open tab is highlighted.
		header.closest( '.site-header-wrapper' )?.classList.toggle( 'is-mega-open', anyOpen );
	};

	items.forEach( ( item ) => {
		const trigger = item.querySelector( '[data-mega-trigger]' );
		const panel = item.querySelector( '[data-mega-panel]' );

		if ( ! trigger || ! panel ) {
			return;
		}

		let closeTimer = null;

		const open = () => {
			clearTimeout( closeTimer );
			panel.classList.remove( 'hidden' );
			trigger.classList.add( 'is-active' );
			trigger.setAttribute( 'aria-expanded', 'true' );
			updateHeaderBackground();
		};

		const close = () => {
			panel.classList.add( 'hidden' );
			trigger.classList.remove( 'is-active' );
			trigger.setAttribute( 'aria-expanded', 'false' );
			updateHeaderBackground();
		};

		const scheduleClose = () => {
			closeTimer = setTimeout( close, CLOSE_DELAY );
		};

		item.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && ! panel.classList.contains( 'hidden' ) ) {
				clearTimeout( closeTimer );
				close();
				trigger.focus();
			}
		} );

		item.addEventListener( 'mouseenter', open );
		item.addEventListener( 'mouseleave', scheduleClose );

		trigger.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			if ( panel.classList.contains( 'hidden' ) ) {
				open();
			} else {
				scheduleClose();
			}
		} );

		const categories = panel.querySelectorAll( '[data-mega-category]' );
		const categoryPanels = panel.querySelectorAll( '[data-mega-category-panel]' );

		const setActiveCategory = ( index ) => {
			categories.forEach( ( button ) => {
				button.classList.toggle( 'is-active', button.dataset.index === index );
			} );

			categoryPanels.forEach( ( categoryPanel ) => {
				categoryPanel.classList.toggle( 'hidden', categoryPanel.dataset.index !== index );
			} );
		};

		// Hovering or focusing a category shows its links. A category that is a
		// link (to its own page) still navigates on click.
		categories.forEach( ( button ) => {
			button.addEventListener( 'mouseenter', () => setActiveCategory( button.dataset.index ) );
			button.addEventListener( 'focus', () => setActiveCategory( button.dataset.index ) );
			if ( button.tagName === 'BUTTON' ) {
				button.addEventListener( 'click', () => setActiveCategory( button.dataset.index ) );
			}
		} );
	} );
}
