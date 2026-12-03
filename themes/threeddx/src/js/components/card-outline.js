/**
 * Prepares cards for the hover outline in _card-outline.scss.
 *
 * Cards that get it:
 * - the items of every [data-reveal-group="card"], unless the group says
 *   data-reveal-outline="off" (items that have no visible box of their own);
 * - the items of a step group that says data-reveal-outline="on" (steps drawn
 *   as boxed cards);
 * - never a card marked data-card-outline="off" (cards with a gradient hover);
 * - any element carrying data-card-outline, whose value (a hex colour) becomes
 *   that card's line colour -- for cards with their own theme. The line is a
 *   gradient (see _card-outline.scss): data-card-outline-mid sets the deeper
 *   colour through the middle, or one is derived by darkening the main colour;
 * - "face" tiles: in a group that says data-reveal-outline="face", the ring goes
 *   on the [data-outline-face] element inside each item (the image, say), and
 *   the whole item is the hover target.
 *
 * The outline is a ::after that must sit exactly on the card, so the card has
 * to be a positioning context. Cards that are already positioned are left
 * alone; a static card gets position: relative. A card that already uses its
 * own ::after is skipped rather than overwritten.
 *
 * The ring is set to overlap the card's own border. A card that clips its
 * content (overflow other than visible) would cut off anything outside its
 * padding box, so there the ring sits just inside instead.
 */
const SELECTOR = [
	'[data-reveal-group="card"]:not([data-reveal-outline="off"]):not([data-reveal-outline="face"]) > *',
	'[data-reveal-group]:not([data-reveal-group="card"])[data-reveal-outline="on"] > *',
	'[data-card-outline]',
].join( ',' );

function prepare( card ) {
	// Cards that fill with the brand gradient on hover already show the hover
	// clearly, so they opt out of the spinning ring with data-card-outline="off".
	if ( 'off' === card.getAttribute( 'data-card-outline' ) ) {
		return;
	}

	const styles = window.getComputedStyle( card );

	if ( 'none' !== window.getComputedStyle( card, '::after' ).content ) {
		return;
	}

	if ( 'static' === styles.position ) {
		card.style.position = 'relative';
	}

	const clips = 'visible' !== styles.overflowX || 'visible' !== styles.overflowY;
	const border = parseFloat( styles.borderTopWidth ) || 0;

	card.style.setProperty( '--outline-inset', clips ? '0px' : `${ -border }px` );

	const color = card.getAttribute( 'data-card-outline' );

	if ( color ) {
		const mid = card.getAttribute( 'data-card-outline-mid' ) || `color-mix(in srgb, ${ color } 65%, black)`;

		card.style.setProperty( '--outline-color', color );
		card.style.setProperty( '--outline-color-mid', mid );
	}

	card.classList.add( 'card-outline' );
}

export default function initCardOutline() {
	document.querySelectorAll( SELECTOR ).forEach( prepare );

	document.querySelectorAll( '[data-reveal-group][data-reveal-outline="face"] > *' ).forEach( ( item ) => {
		const face = item.querySelector( '[data-outline-face]' );

		if ( face ) {
			item.classList.add( 'card-outline-host' );
			prepare( face );
		}
	} );
}
