/**
 * Video Hub (Cards: Video Hub): one large player plus a grid of video cards.
 *
 * Each card's link is read here, not on the server, so a card can be a YouTube
 * or Vimeo link or a direct video file. The large player starts on the first
 * card that has a playable link and switches to whichever card is clicked.
 *
 * - The first video autoplays, muted (browsers refuse anything else), once the
 *   player scrolls into view. Not when the visitor prefers reduced motion:
 *   then the poster waits for a click on it.
 * - Clicking a card plays it with sound and, if the player is off screen,
 *   scrolls back up to it.
 * - A card whose link can't be embedded, a modified click (new tab, etc.) and
 *   any visit without JavaScript just follow the link.
 * - A hub with no playable card is left exactly as the page rendered it.
 */
import { parseVideo, buildPlayer } from './video-embed';

const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

function initHub( hub ) {
	const stage = hub.querySelector( '[data-video-stage]' );

	if ( ! stage ) {
		return;
	}

	const poster = stage.querySelector( '[data-video-poster]' );
	const status = hub.querySelector( '[data-video-status]' );

	const cards = Array.from( hub.querySelectorAll( '[data-video-item]' ) ).map( ( element ) => ( {
		element,
		video: parseVideo( element.getAttribute( 'href' ) ),
		title: element.getAttribute( 'data-video-title' ) || '',
		poster: element.getAttribute( 'data-video-poster' ) || '',
	} ) );

	const playable = cards.filter( ( card ) => card.video );

	if ( ! playable.length ) {
		return;
	}

	let current = playable[ 0 ];
	let started = false;

	const markCurrent = ( card ) => {
		cards.forEach( ( other ) => {
			if ( other === card ) {
				other.element.setAttribute( 'aria-current', 'true' );
			} else {
				other.element.removeAttribute( 'aria-current' );
			}
		} );
	};

	const show = ( card, muted ) => {
		current = card;
		started = true;

		stage.querySelectorAll( '.vh-player' ).forEach( ( old ) => old.remove() );

		if ( poster && card.poster ) {
			poster.src = card.poster;
		}

		stage.appendChild( buildPlayer( card.video, { muted, title: card.title, poster: card.poster } ) );
		stage.classList.add( 'is-playing' );
		markCurrent( card );

		if ( status && card.title ) {
			status.textContent = `Now playing: ${ card.title }`;
		}
	};

	const bringIntoView = () => {
		const rect = stage.getBoundingClientRect();

		if ( rect.top < 100 || rect.bottom > window.innerHeight - 20 ) {
			stage.scrollIntoView( { behavior: reducedMotion.matches ? 'auto' : 'smooth', block: 'center' } );
		}
	};

	// Until something plays, the player shows the first video's own thumbnail.
	if ( poster && current.poster ) {
		poster.src = current.poster;
	}

	markCurrent( current );

	// The large play button plays the selected video, with sound.
	const playButton = stage.querySelector( '[data-video-play]' );

	if ( playButton ) {
		playButton.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			show( current, false );
		} );
	}

	cards.forEach( ( card ) => {
		card.element.addEventListener( 'click', ( event ) => {
			const modified = event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || 0 !== event.button;

			if ( ! card.video || modified ) {
				return;
			}

			event.preventDefault();

			if ( card === current && stage.classList.contains( 'is-playing' ) ) {
				bringIntoView();
				return;
			}

			show( card, false );
			bringIntoView();
		} );
	} );

	// The first video plays by itself, muted, once the player is on screen.
	if ( ! reducedMotion.matches && 'IntersectionObserver' in window ) {
		const observer = new window.IntersectionObserver( ( entries ) => {
			entries.forEach( ( entry ) => {
				if ( ! entry.isIntersecting ) {
					return;
				}

				observer.disconnect();

				if ( ! started ) {
					show( current, true );
				}
			} );
		}, { threshold: 0.5 } );

		observer.observe( stage );
	}
}

export default function initVideoHub() {
	document.querySelectorAll( '[data-video-hub]' ).forEach( initHub );
}
