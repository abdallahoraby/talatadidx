/**
 * Video Gallery (Cards: Video Gallery). A tile with a playable link plays in
 * place: the click builds the player over the tile instead of opening the
 * link. Links it can't embed open in a new tab as usual.
 */
import { parseVideo, buildPlayer } from './video-embed';

export default function initVideoGallery() {
	document.querySelectorAll( '[data-vg-video]' ).forEach( ( tile ) => {
		tile.addEventListener( 'click', ( event ) => {
			if ( tile.classList.contains( 'is-playing' ) ) {
				event.preventDefault();
				return;
			}
			const video = parseVideo( tile.getAttribute( 'href' ) );
			if ( ! video ) {
				return;
			}
			event.preventDefault();
			const player = buildPlayer( video, { title: tile.getAttribute( 'aria-label' ) || '' } );
			tile.appendChild( player );
			tile.classList.add( 'is-playing' );
		} );
	} );
}
