/**
 * Video popup for the Learning Center video tiles ([data-vg-video]: Video
 * Gallery, Featured Videos, Webinar Library, Workflow Guide, Video Cards).
 *
 * A tile with a playable link (YouTube, Vimeo or a video file) opens the
 * Figma "Video Modal" (9123:51861): a dark backdrop (#021721 at 85%), a 1040px
 * player card (24px padding, 28px corners, deep shadow) holding a 16:9 player
 * (16px corners), and a 48px glass close button at the top right. The backdrop,
 * the close button and Esc close it; focus moves into the popup and back to
 * the tile. Links it can't embed open in a new tab as usual.
 */
import { parseVideo, buildPlayer } from './video-embed';

let modal = null;
let lastTile = null;

const close = () => {
	if ( ! modal ) {
		return;
	}
	modal.classList.remove( 'is-open' );
	document.documentElement.classList.remove( 'vg-modal-open' );
	const stage = modal.querySelector( '[data-vg-stage]' );
	window.setTimeout( () => stage.replaceChildren(), 250 );
	if ( lastTile ) {
		lastTile.focus( { preventScroll: true } );
	}
};

const ensureModal = () => {
	if ( modal ) {
		return modal;
	}
	modal = document.createElement( 'div' );
	modal.className = 'vg-modal';
	modal.setAttribute( 'role', 'dialog' );
	modal.setAttribute( 'aria-modal', 'true' );
	modal.innerHTML = `
		<button type="button" class="vg-modal__backdrop" data-vg-close tabindex="-1" aria-hidden="true"></button>
		<div class="vg-modal__card"><div class="vg-modal__stage" data-vg-stage></div></div>
		<button type="button" class="vg-modal__close" data-vg-close aria-label="Close video">
			<svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M17 17l7 7m0 0 7 7m-7-7 7-7m-7 7-7 7" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
		</button>`;
	modal.querySelectorAll( '[data-vg-close]' ).forEach( ( b ) => b.addEventListener( 'click', close ) );
	document.addEventListener( 'keydown', ( event ) => {
		if ( ! modal.classList.contains( 'is-open' ) ) {
			return;
		}
		if ( 'Escape' === event.key ) {
			close();
		} else if ( 'Tab' === event.key ) {
			// Keep focus on the close button and the player.
			const focusables = [ ...modal.querySelectorAll( '.vg-modal__close, iframe, video' ) ];
			const first = focusables[ 0 ];
			const last = focusables[ focusables.length - 1 ];
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		}
	} );
	document.body.appendChild( modal );
	return modal;
};

export default function initVideoGallery() {
	document.querySelectorAll( '[data-vg-video]' ).forEach( ( tile ) => {
		tile.addEventListener( 'click', ( event ) => {
			const video = parseVideo( tile.getAttribute( 'href' ) );
			if ( ! video ) {
				return;
			}
			event.preventDefault();
			lastTile = tile;
			const m = ensureModal();
			const title = tile.getAttribute( 'aria-label' ) || '';
			m.setAttribute( 'aria-label', title );
			m.querySelector( '[data-vg-stage]' ).replaceChildren( buildPlayer( video, { title } ) );
			document.documentElement.classList.add( 'vg-modal-open' );
			window.requestAnimationFrame( () => {
				m.classList.add( 'is-open' );
				m.querySelector( '.vg-modal__close' ).focus( { preventScroll: true } );
			} );
		} );
	} );
}
