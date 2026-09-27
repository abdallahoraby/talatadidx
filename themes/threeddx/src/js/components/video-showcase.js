/**
 * Video Showcase (Cards: Video Showcase): a large featured video and a smaller
 * action card with its own video.
 *
 * Both links are read here, so each can be a YouTube or Vimeo link or a direct
 * video file:
 * - the featured poster plays in place, where it is;
 * - the action card's poster is only a small square, so its video opens in a
 *   dialog instead, closed by its button, Escape or a click outside.
 *
 * Any other stage marked data-video-inline (for instance the Video with Title
 * component's "Video link") plays in place the same way as the featured video.
 *
 * A link that can't be embedded, a modified click (new tab, etc.) and any visit
 * without JavaScript just follow the link.
 */
import { parseVideo, buildPlayer } from './video-embed';

const isModified = ( event ) => event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || 0 !== event.button;

function initFeatured( stage ) {
	const trigger = stage.querySelector( '[data-video-play]' );
	const video = trigger ? parseVideo( trigger.getAttribute( 'href' ) ) : null;

	if ( ! video ) {
		return;
	}

	trigger.addEventListener( 'click', ( event ) => {
		if ( isModified( event ) ) {
			return;
		}

		event.preventDefault();

		stage.querySelectorAll( '.vh-player' ).forEach( ( old ) => old.remove() );
		stage.appendChild( buildPlayer( video, { title: stage.getAttribute( 'data-video-title' ) || '' } ) );
		stage.classList.add( 'is-playing' );
	} );
}

let dialog = null;
let dialogStage = null;
let opener = null;

/** Stops the video, unlocks the page and hands focus back to the poster that opened it. */
function cleanUp() {
	if ( dialogStage ) {
		dialogStage.replaceChildren();
	}

	document.documentElement.classList.remove( 'vs-lock' );

	if ( opener ) {
		opener.focus();
	}
}

function closeDialog() {
	dialog.close();
	cleanUp();
}

function getDialog() {
	if ( dialog ) {
		return dialog;
	}

	dialog = document.createElement( 'dialog' );
	dialog.className = 'vs-dialog';
	dialog.innerHTML = `
		<button type="button" class="vs-dialog__close" aria-label="Close video">
			<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
		</button>
		<div class="vs-dialog__stage"></div>`;

	dialogStage = dialog.querySelector( '.vs-dialog__stage' );

	dialog.querySelector( '.vs-dialog__close' ).addEventListener( 'click', closeDialog );

	// The dialog has no padding, so a click that lands on the dialog itself is a
	// click on the backdrop.
	dialog.addEventListener( 'click', ( event ) => {
		if ( event.target === dialog ) {
			closeDialog();
		}
	} );

	// Escape closes it natively; the button and backdrop go through closeDialog().
	// Cleanup is safe to run more than once, so any of these can arrive first.
	dialog.addEventListener( 'cancel', cleanUp );
	dialog.addEventListener( 'close', cleanUp );

	document.body.appendChild( dialog );

	return dialog;
}

function initModal( trigger ) {
	const video = parseVideo( trigger.getAttribute( 'href' ) );

	if ( ! video || 'function' !== typeof window.HTMLDialogElement ) {
		return;
	}

	trigger.addEventListener( 'click', ( event ) => {
		if ( isModified( event ) ) {
			return;
		}

		event.preventDefault();

		const box = getDialog();
		const title = trigger.getAttribute( 'data-video-title' ) || '';

		opener = trigger;
		box.setAttribute( 'aria-label', title );
		dialogStage.replaceChildren( buildPlayer( video, { title } ) );
		document.documentElement.classList.add( 'vs-lock' );
		box.showModal();
	} );
}

export default function initVideoShowcase() {
	document.querySelectorAll( '[data-video-inline]' ).forEach( initFeatured );

	document.querySelectorAll( '[data-video-showcase]' ).forEach( ( section ) => {
		section.querySelectorAll( '[data-video-stage]' ).forEach( initFeatured );
		section.querySelectorAll( '[data-video-modal]' ).forEach( initModal );
	} );
}
