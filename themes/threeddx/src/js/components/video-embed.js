/**
 * Shared by the video components (Video Hub, Video Showcase): works out what
 * kind of video a link is, and builds the element that plays it.
 */
const VIDEO_FILE = /\.(mp4|webm|ogv|ogg|mov|m4v)$/i;

/** What kind of video a link is, or null if it can't be played inline. */
export function parseVideo( href ) {
	let url;

	try {
		url = new URL( href, window.location.href );
	} catch ( error ) {
		return null;
	}

	if ( ! /^https?:$/.test( url.protocol ) ) {
		return null;
	}

	const host = url.hostname.replace( /^(www|m)\./, '' );
	const parts = url.pathname.split( '/' ).filter( Boolean );
	let id = null;

	if ( 'youtu.be' === host ) {
		id = parts[ 0 ];
	} else if ( 'youtube.com' === host || 'youtube-nocookie.com' === host ) {
		if ( 'watch' === parts[ 0 ] ) {
			id = url.searchParams.get( 'v' );
		} else if ( [ 'embed', 'shorts', 'live', 'v' ].includes( parts[ 0 ] ) ) {
			id = parts[ 1 ];
		}
	}

	if ( id && /^[\w-]{6,}$/.test( id ) ) {
		// A page opened straight from disk (file://, e.g. the static HTML export)
		// sends YouTube no Referer, which it now rejects with error 153 -- so
		// don't embed there; the caller falls back to following the link, which
		// opens the video on YouTube in a new tab.
		if ( 'file:' === window.location.protocol ) {
			return null;
		}

		return { kind: 'youtube', id };
	}

	if ( 'vimeo.com' === host || 'player.vimeo.com' === host ) {
		const match = url.pathname.match( /(\d{5,})(?:\/([a-z0-9]+))?/i );

		if ( match ) {
			return { kind: 'vimeo', id: match[ 1 ], hash: match[ 2 ] || url.searchParams.get( 'h' ) || '' };
		}
	}

	if ( VIDEO_FILE.test( url.pathname ) ) {
		return { kind: 'file', src: url.href };
	}

	return null;
}

/**
 * The element that plays a video (an iframe, or a <video> for a file), with the
 * .vh-player class that positions it over its stage and fades it in once loaded.
 */
export function buildPlayer( video, { muted = false, title = '', poster = '' } = {} ) {
	let player;

	if ( 'file' === video.kind ) {
		player = document.createElement( 'video' );
		player.controls = true;
		player.playsInline = true;
		player.muted = muted;
		player.setAttribute( 'autoplay', '' );
		player.setAttribute( 'aria-label', title );

		if ( poster ) {
			player.poster = poster;
		}

		player.src = video.src;
		player.addEventListener( 'loadeddata', () => player.classList.add( 'is-ready' ), { once: true } );
	} else {
		const params = new URLSearchParams( { autoplay: '1', playsinline: '1' } );
		let src;

		if ( 'youtube' === video.kind ) {
			params.set( 'rel', '0' );
			params.set( 'modestbranding', '1' );

			// youtube-nocookie.com enforces embedding restrictions more strictly
			// (surfaces as YouTube error 153 for some videos/origins, notably a
			// standalone HTML export with no real page origin) -- youtube.com is
			// the same player, just less prone to rejecting the embed outright.
			if ( 'null' !== window.location.origin ) {
				params.set( 'origin', window.location.origin );
			}

			if ( muted ) {
				params.set( 'mute', '1' );
			}

			src = `https://www.youtube.com/embed/${ video.id }?${ params }`;
		} else {
			if ( muted ) {
				params.set( 'muted', '1' );
			}

			if ( video.hash ) {
				params.set( 'h', video.hash );
			}

			src = `https://player.vimeo.com/video/${ video.id }?${ params }`;
		}

		player = document.createElement( 'iframe' );
		player.src = src;
		player.title = title;
		// YouTube needs the embedding page's origin as the Referer (error 153
		// without it); pin the policy so a stricter site-wide one can't strip it.
		player.referrerPolicy = 'strict-origin-when-cross-origin';
		player.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		player.allowFullscreen = true;
		player.addEventListener( 'load', () => player.classList.add( 'is-ready' ), { once: true } );
	}

	player.classList.add( 'vh-player' );

	// Never leave the poster covering a player that loaded without telling us.
	window.setTimeout( () => player.classList.add( 'is-ready' ), 2500 );

	return player;
}
