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
 * Only `bg-primary-500` is ever toggled on trigger/category buttons --
 * `text-white` is their permanent base color (needed in both the active
 * and inactive state), not a hover-only class. An earlier version toggled
 * both, which stripped the text color entirely on close and left nav
 * items unreadable against the dark hero background.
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
			trigger.classList.add( 'bg-primary-500' );
			trigger.setAttribute( 'aria-expanded', 'true' );
			updateHeaderBackground();
		};

		const close = () => {
			panel.classList.add( 'hidden' );
			trigger.classList.remove( 'bg-primary-500' );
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
				const isActive = button.dataset.index === index;
				button.classList.toggle( 'bg-primary-500', isActive );
				button.classList.toggle( 'hover:bg-white/5', ! isActive );
			} );

			categoryPanels.forEach( ( categoryPanel ) => {
				categoryPanel.classList.toggle( 'hidden', categoryPanel.dataset.index !== index );
			} );
		};

		categories.forEach( ( button ) => {
			button.addEventListener( 'mouseenter', () => setActiveCategory( button.dataset.index ) );
			button.addEventListener( 'click', () => setActiveCategory( button.dataset.index ) );
		} );
	} );
}
