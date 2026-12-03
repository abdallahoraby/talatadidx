/**
 * 2026 home page modules (Figma 7974:42661), styles in _home-final.scss:
 *
 *  - [data-hf-reveal]      fade-up as it scrolls into view;
 *  - [data-hf-count]       count up from 0 when it scrolls into view;
 *  - [data-hf-frames]      About: a frame sequence that turns with the scroll;
 *  - [data-hf-expanding]   "What we do": prev/next (or a click) makes the next
 *                          card active, it widens and the row slides to it;
 *  - [data-hf-spotlight]   testimonials: one card in focus, neighbours either
 *                          side, arrows / swipe / click move the focus;
 *  - [data-hf-panels]      Resources / Human Element: hover, focus or tap a
 *                          card to open it;
 *  - [data-hf-faq]         one question open at a time.
 *
 * Everything respects prefers-reduced-motion (no counting, no fade-up; the
 * CSS cuts the transitions short).
 */

const reduceMotion = () => window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
const isDesktop = () => window.matchMedia( '(min-width: 768px)' ).matches;

function onVisible( elements, callback, threshold = 0.2 ) {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		elements.forEach( callback );
		return;
	}
	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					observer.unobserve( entry.target );
					callback( entry.target );
				}
			} );
		},
		{ threshold, rootMargin: '0px 0px -8% 0px' }
	);
	elements.forEach( ( el ) => observer.observe( el ) );
}

function initReveals() {
	const items = [ ...document.querySelectorAll( '[data-hf-reveal]' ) ];
	if ( ! items.length || reduceMotion() ) {
		return;
	}
	document.documentElement.classList.add( 'hf-motion' );
	onVisible( items, ( el ) => el.classList.add( 'is-revealed' ), 0.15 );
}

function initCounters() {
	const items = [ ...document.querySelectorAll( '[data-hf-count]' ) ];
	if ( ! items.length || reduceMotion() ) {
		return;
	}
	items.forEach( ( el ) => {
		el.textContent = '0';
	} );
	onVisible( items, ( el ) => {
		const target = parseFloat( el.dataset.hfCount ) || 0;
		const duration = 1600;
		const start = performance.now();
		const step = ( now ) => {
			const t = Math.min( 1, ( now - start ) / duration );
			const eased = 1 - Math.pow( 1 - t, 3 );
			el.textContent = String( Math.round( target * eased ) );
			if ( t < 1 ) {
				requestAnimationFrame( step );
			}
		};
		requestAnimationFrame( step );
	}, 0.6 );
}

// About: the CSS hides the looping video for reduced motion (the poster still
// shows instead); pause it too so it stops downloading and decoding.
function initVideos() {
	document.querySelectorAll( '[data-hf-video]' ).forEach( ( video ) => {
		const sync = () => {
			if ( reduceMotion() ) {
				video.pause();
			} else {
				video.play().catch( () => {} );
			}
		};
		sync();
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).addEventListener?.( 'change', sync );
	} );
}

// About: [data-hf-frames] is a canvas that plays a WebP frame sequence with
// the scroll. Its stage entering the bottom of the screen shows the first
// frame and leaving the top shows the last, so scrolling down turns the model
// one way, scrolling up turns it back, and it holds when the scroll stops.
// The drawn frame eases toward the target so it stays smooth on a wheel.
// Reduced motion keeps the poster still (the CSS hides the canvas).
function initFrames( canvas ) {
	const count = parseInt( canvas.dataset.count, 10 ) || 0;
	const base = canvas.dataset.hfFrames;
	// The words + model stage: its trip up the screen is one full turn.
	const section = canvas.closest( '.hf-about__stage' ) || canvas.closest( '.hf-section' ) || canvas;
	if ( ! count || ! base || reduceMotion() ) {
		return;
	}
	const ctx = canvas.getContext( '2d' );
	const frames = new Array( count );
	let current = 0;
	let drawn = -1;
	let running = false;

	const load = ( i ) => {
		if ( frames[ i ] ) {
			return frames[ i ];
		}
		const img = new Image();
		img.decoding = 'async';
		// A standalone HTML export (tools/inline-static.js) ships the frames inline as window.threeddxFrames[base].
		const inline = window.threeddxFrames && window.threeddxFrames[ base ];
		img.src = inline ? inline[ i ] : `${ base }f${ String( i ).padStart( 3, '0' ) }.webp`;
		frames[ i ] = img;
		return img;
	};
	const ready = ( i ) => frames[ i ] && frames[ i ].complete && frames[ i ].naturalWidth > 0;

	// Nearest loaded frame, so a fast scroll never shows a blank canvas.
	const draw = ( i ) => {
		let pick = -1;
		for ( let d = 0; d < count && pick < 0; d++ ) {
			if ( ready( i - d ) ) {
				pick = i - d;
			} else if ( ready( i + d ) ) {
				pick = i + d;
			}
		}
		if ( pick < 0 || pick === drawn ) {
			return;
		}
		ctx.drawImage( frames[ pick ], 0, 0, canvas.width, canvas.height );
		drawn = pick;
		canvas.classList.add( 'is-ready' );
	};

	const target = () => {
		const r = section.getBoundingClientRect();
		const vh = window.innerHeight;
		const p = Math.min( 1, Math.max( 0, ( vh - r.top ) / ( vh + r.height ) ) );
		return p * ( count - 1 );
	};

	const tick = () => {
		const goal = target();
		current += ( goal - current ) * 0.18;
		if ( Math.abs( goal - current ) < 0.05 ) {
			current = goal;
		}
		draw( Math.round( current ) );
		if ( running ) {
			requestAnimationFrame( tick );
		}
	};

	// First frame straight away, then the rest in order once the section is
	// near; the loop only runs while it is on screen.
	current = target();
	const first = load( Math.round( current ) );
	first.addEventListener( 'load', () => draw( Math.round( current ) ) );

	let queued = false;
	const loadAll = () => {
		if ( queued ) {
			return;
		}
		queued = true;
		for ( let i = 0; i < count; i++ ) {
			load( i ).addEventListener( 'load', () => {
				if ( ! running ) {
					draw( Math.round( current ) );
				}
			} );
		}
	};

	if ( ! ( 'IntersectionObserver' in window ) ) {
		loadAll();
		running = true;
		requestAnimationFrame( tick );
		return;
	}
	new IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				loadAll();
				if ( ! running ) {
					running = true;
					requestAnimationFrame( tick );
				}
			} else {
				running = false;
			}
		} );
	}, { rootMargin: '50% 0px' } ).observe( section );
}

function initExpanding( section ) {
	const track = section.querySelector( '[data-hf-track]' );
	const cards = [ ...section.querySelectorAll( '[data-hf-item]' ) ];
	if ( ! track || cards.length < 2 ) {
		return;
	}
	const viewport = track.parentElement;
	let active = 0;

	// Offset that brings the active card to the left edge, without leaving
	// empty space after the last card. Measure a card that is neither the
	// new nor the previous active one: those two are mid-transition.
	const offsetFor = ( index, previous = index ) => {
		const gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
		const closed = cards.find( ( c, i ) => i !== index && i !== previous );
		const closedW = closed.getBoundingClientRect().width;
		const openW = closedW * ( 652 / 448 );
		const total = openW + ( cards.length - 1 ) * ( closedW + gap );
		const max = Math.max( 0, total - viewport.clientWidth );
		return Math.min( index * ( closedW + gap ), max );
	};

	const setActive = ( index ) => {
		const previous = active;
		active = ( index + cards.length ) % cards.length;
		if ( ! isDesktop() ) {
			viewport.scrollTo( { left: cards[ active ].offsetLeft - 16, behavior: reduceMotion() ? 'auto' : 'smooth' } );
			return;
		}
		cards.forEach( ( card, i ) => {
			card.classList.toggle( 'is-active', i === active );
			const select = card.querySelector( '[data-hf-select]' );
			if ( select ) {
				select.toggleAttribute( 'aria-current', i === active );
			}
		} );
		track.style.transform = `translateX(${ -offsetFor( active, previous ) }px)`;
	};

	section.querySelector( '[data-hf-prev]' )?.addEventListener( 'click', () => setActive( active - 1 ) );
	section.querySelector( '[data-hf-next]' )?.addEventListener( 'click', () => setActive( active + 1 ) );
	cards.forEach( ( card, i ) => {
		card.addEventListener( 'click', ( e ) => {
			if ( ! isDesktop() || i === active || e.target.closest( 'a' ) ) {
				return;
			}
			setActive( i );
		} );
	} );

	// Phones scroll natively; keep `active` in step with the swipe.
	viewport.addEventListener( 'scroll', () => {
		if ( isDesktop() ) {
			return;
		}
		const left = viewport.scrollLeft;
		let nearest = 0;
		cards.forEach( ( card, i ) => {
			if ( Math.abs( card.offsetLeft - 16 - left ) < Math.abs( cards[ nearest ].offsetLeft - 16 - left ) ) {
				nearest = i;
			}
		} );
		active = nearest;
	}, { passive: true } );

	window.addEventListener( 'resize', () => {
		track.style.transform = isDesktop() ? `translateX(${ -offsetFor( active ) }px)` : '';
	} );
}

function initSpotlight( section ) {
	const cards = [ ...section.querySelectorAll( '[data-hf-item]' ) ];
	if ( ! cards.length ) {
		return;
	}
	let current = cards.length > 1 ? 1 : 0; // Figma opens on the middle card.

	const render = () => {
		const n = cards.length;
		cards.forEach( ( card, i ) => {
			let pos = i - current;
			if ( pos > n / 2 ) {
				pos -= n;
			} else if ( pos < -n / 2 ) {
				pos += n;
			}
			const clamped = Math.max( -2, Math.min( 2, pos ) );
			card.style.setProperty( '--pos', clamped );
			card.classList.toggle( 'is-center', pos === 0 );
			card.classList.toggle( 'is-side', Math.abs( pos ) === 1 );
			card.classList.toggle( 'is-hidden', Math.abs( pos ) > 1 );
			card.setAttribute( 'aria-hidden', pos === 0 ? 'false' : 'true' );
			card.style.zIndex = String( 10 - Math.abs( clamped ) );
		} );
	};
	const go = ( delta ) => {
		current = ( current + delta + cards.length ) % cards.length;
		render();
	};

	section.querySelector( '[data-hf-prev]' )?.addEventListener( 'click', () => go( -1 ) );
	section.querySelector( '[data-hf-next]' )?.addEventListener( 'click', () => go( 1 ) );
	cards.forEach( ( card, i ) => {
		card.addEventListener( 'click', () => {
			if ( card.classList.contains( 'is-side' ) ) {
				current = i;
				render();
			}
		} );
	} );

	let startX = null;
	const track = section.querySelector( '[data-hf-track]' );
	track?.addEventListener( 'touchstart', ( e ) => {
		startX = e.touches[ 0 ].clientX;
	}, { passive: true } );
	track?.addEventListener( 'touchend', ( e ) => {
		if ( null === startX ) {
			return;
		}
		const dx = e.changedTouches[ 0 ].clientX - startX;
		if ( Math.abs( dx ) > 40 ) {
			go( dx < 0 ? 1 : -1 );
		}
		startX = null;
	} );

	render();
}

function initPanels( section ) {
	const cards = [ ...section.querySelectorAll( '[data-hf-item]' ) ];
	const open = ( target ) => {
		cards.forEach( ( card ) => {
			const on = card === target;
			card.classList.toggle( 'is-active', on );
			card.setAttribute( 'aria-expanded', on ? 'true' : 'false' );
		} );
	};
	cards.forEach( ( card ) => {
		card.addEventListener( 'mouseenter', () => {
			if ( isDesktop() ) {
				open( card );
			}
		} );
		card.addEventListener( 'focusin', () => open( card ) );
		card.addEventListener( 'click', ( e ) => {
			if ( ! e.target.closest( 'a' ) ) {
				open( card );
			}
		} );
		card.addEventListener( 'keydown', ( e ) => {
			if ( 'Enter' === e.key || ' ' === e.key ) {
				if ( e.target === card ) {
					e.preventDefault();
					open( card );
				}
			}
		} );
	} );
}

function initFaq( list ) {
	const items = [ ...list.querySelectorAll( '.hf-faq__item' ) ];
	items.forEach( ( item ) => {
		const button = item.querySelector( 'button' );
		button?.addEventListener( 'click', () => {
			const willOpen = ! item.classList.contains( 'is-open' );
			items.forEach( ( other ) => {
				const on = other === item && willOpen;
				other.classList.toggle( 'is-open', on );
				other.querySelector( 'button' )?.setAttribute( 'aria-expanded', on ? 'true' : 'false' );
			} );
		} );
	} );
}

export default function initHomeFinal() {
	initReveals();
	initCounters();
	initVideos();
	document.querySelectorAll( '[data-hf-frames]' ).forEach( initFrames );
	document.querySelectorAll( '[data-hf-expanding]' ).forEach( initExpanding );
	document.querySelectorAll( '[data-hf-spotlight]' ).forEach( initSpotlight );
	document.querySelectorAll( '[data-hf-panels]' ).forEach( initPanels );
	document.querySelectorAll( '[data-hf-faq]' ).forEach( initFaq );
}
