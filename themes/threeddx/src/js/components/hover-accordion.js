/**
 * Hover accordion (Cards: Hover Accordion). One card expanded at a time per
 * [data-hover-accordion] group; hovering (or focusing, for keyboard users) a
 * card expands it to two columns and swaps its collapsed short title for the
 * full title + description. The first card is expanded on load.
 */
export default function initHoverAccordion() {
	document.querySelectorAll( '[data-hover-accordion]' ).forEach( ( group ) => {
		const items = group.querySelectorAll( '[data-hover-item]' );

		const setActive = ( item, isActive ) => {
			item.setAttribute( 'data-active', isActive ? 'true' : 'false' );
			item.classList.toggle( 'md:col-span-2', isActive );
			item.classList.toggle( 'md:col-span-1', ! isActive );
			item.classList.toggle( 'shadow-lg', isActive );

			const collapsed = item.querySelector( '[data-hover-collapsed]' );
			const expanded = item.querySelector( '[data-hover-expanded]' );

			if ( collapsed ) {
				collapsed.classList.toggle( 'opacity-0', isActive );
				collapsed.classList.toggle( 'pointer-events-none', isActive );
				collapsed.classList.toggle( 'opacity-100', ! isActive );
			}
			if ( expanded ) {
				expanded.classList.toggle( 'opacity-100', isActive );
				expanded.classList.toggle( 'opacity-0', ! isActive );
				expanded.classList.toggle( 'pointer-events-none', ! isActive );
			}
		};

		items.forEach( ( item ) => {
			const activate = () => {
				items.forEach( ( other ) => setActive( other, other === item ) );
			};

			item.addEventListener( 'mouseenter', activate );
			item.addEventListener( 'focus', activate );
		} );
	} );
}
