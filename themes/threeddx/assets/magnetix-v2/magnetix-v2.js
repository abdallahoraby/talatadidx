/**
 * MagnetiX Redesign (template-magnetix-v2.php): behaviour and animations.
 *
 * Plain JS, no dependencies:
 * - [data-mx-reveal]   fades/rises in when scrolled into view
 * - [data-mx-split]    heading words rise out of a mask one after another
 * - [data-mx-count]    numbers count up when in view
 * - [data-mx-parallax] moves at a fraction of the scroll speed
 * - [data-mx-grow]     scales up to full size as it enters the viewport
 * - [data-mx-steps]    rail fills with scroll, step in view is highlighted
 * - [data-mx-track]    timeline line draws in
 * - [data-mx-spot]     light follows the pointer
 * - [data-mx-magnetic] buttons lean towards the pointer
 * - [data-mx-compare]  before/after slider
 * - [data-mx-cinema]   video playlist into one player
 * - [data-mx-autoplay] muted loop videos play only while visible
 *
 * Under prefers-reduced-motion everything shows in its final state at once.
 */
( function () {
	'use strict';

	var root = document.querySelector( '[data-mx]' );

	if ( ! root ) {
		return;
	}

	window.__mxReady = true;

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var finePointer = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var $$ = function ( sel, ctx ) {
		return Array.prototype.slice.call( ( ctx || root ).querySelectorAll( sel ) );
	};

	/* ---------- Word split ---------- */

	function splitWords( el ) {
		var baseDelay = parseInt( el.getAttribute( 'data-mx-split-delay' ) || '0', 10 );
		var index = 0;
		var walker = document.createTreeWalker( el, NodeFilter.SHOW_TEXT, null );
		var nodes = [];

		while ( walker.nextNode() ) {
			nodes.push( walker.currentNode );
		}

		nodes.forEach( function ( node ) {
			var parts = node.textContent.split( /(\s+)/ );
			var frag = document.createDocumentFragment();

			parts.forEach( function ( part ) {
				if ( ! part ) {
					return;
				}

				if ( /^\s+$/.test( part ) ) {
					frag.appendChild( document.createTextNode( ' ' ) );
					return;
				}

				var outer = document.createElement( 'span' );
				var inner = document.createElement( 'span' );
				outer.className = 'mx-w';
				inner.className = 'mx-w__i';
				inner.style.setProperty( '--mx-wd', baseDelay + index * 60 + 'ms' );
				inner.textContent = part;
				outer.appendChild( inner );
				frag.appendChild( outer );
				index++;
			} );

			node.parentNode.replaceChild( frag, node );
		} );

		el.setAttribute( 'aria-label', el.textContent.replace( /\s+/g, ' ' ).trim() );
		$$( '.mx-w', el ).forEach( function ( w ) {
			w.setAttribute( 'aria-hidden', 'true' );
		} );
	}

	/* ---------- Counters ---------- */

	function countUp( el ) {
		var target = parseInt( el.getAttribute( 'data-mx-count' ), 10 ) || 0;
		var pad = el.textContent.trim().length > 1 || target < 10 ? 2 : 0;
		var format = function ( n ) {
			var s = String( n );
			return pad && s.length < pad ? '0' + s : s;
		};

		if ( reduce ) {
			el.textContent = format( target );
			return;
		}

		var start = null;
		var duration = 1400 + target * 40;

		function frame( t ) {
			if ( ! start ) {
				start = t;
			}

			var p = Math.min( ( t - start ) / duration, 1 );
			var eased = 1 - Math.pow( 1 - p, 4 );
			el.textContent = format( Math.round( eased * target ) );

			if ( p < 1 ) {
				requestAnimationFrame( frame );
			}
		}

		el.textContent = format( 0 );
		requestAnimationFrame( frame );
	}

	/* ---------- Reveal on scroll ---------- */

	function reveal( el ) {
		if ( el.classList.contains( 'is-in' ) ) {
			return;
		}

		el.classList.add( 'is-in' );
		$$( '[data-mx-count]', el ).forEach( countUp );

		if ( el.hasAttribute( 'data-mx-count' ) ) {
			countUp( el );
		}

		var delay = parseInt( getComputedStyle( el ).getPropertyValue( '--mx-delay' ) || '0', 10 ) || 0;
		setTimeout( function () {
			el.classList.add( 'is-done' );
		}, delay + 1000 );
	}

	$$( '[data-mx-split]' ).forEach( function ( el ) {
		if ( ! reduce ) {
			splitWords( el );
		}
	} );

	var targets = $$( '[data-mx-reveal], [data-mx-split], [data-mx-track]' );

	if ( reduce || ! ( 'IntersectionObserver' in window ) ) {
		targets.forEach( reveal );
	} else {
		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						reveal( entry.target );
						io.unobserve( entry.target );
					}
				} );
			},
			{ rootMargin: '0px 0px -12% 0px', threshold: 0.12 }
		);

		targets.forEach( function ( el ) {
			io.observe( el );
		} );
	}

	/* ---------- Scroll-linked: parallax, grow, steps rail ---------- */

	var parallax = reduce ? [] : $$( '[data-mx-parallax]' );
	var growers = reduce ? [] : $$( '[data-mx-grow]' );
	var stepLists = $$( '[data-mx-steps]' );
	var ticking = false;

	function onScroll() {
		var vh = window.innerHeight;

		parallax.forEach( function ( el ) {
			var box = el.parentNode.getBoundingClientRect();

			if ( box.bottom < -100 || box.top > vh + 100 ) {
				return;
			}

			var speed = parseFloat( el.getAttribute( 'data-mx-parallax' ) ) || 0.2;
			var offset = ( box.top + box.height / 2 - vh / 2 ) * -speed;
			el.style.setProperty( '--mx-par', offset.toFixed( 1 ) + 'px' );
		} );

		growers.forEach( function ( el ) {
			var box = el.getBoundingClientRect();
			var p = 1 - ( box.top - vh * 0.25 ) / ( vh * 0.75 );
			el.style.setProperty( '--g', Math.max( 0, Math.min( 1, p ) ).toFixed( 3 ) );
		} );

		stepLists.forEach( function ( list ) {
			var box = list.getBoundingClientRect();
			var line = vh * 0.55;
			var progress = ( line - box.top ) / box.height;
			var fill = list.querySelector( '[data-mx-rail]' );
			var steps = $$( '.mx-step', list );
			var active = -1;

			if ( fill ) {
				fill.style.setProperty( '--mx-progress', Math.max( 0, Math.min( 1, progress ) ).toFixed( 3 ) );
			}

			steps.forEach( function ( step, i ) {
				if ( step.getBoundingClientRect().top < line ) {
					active = i;
				}
			} );

			active = Math.max( 0, active );
			steps.forEach( function ( step, i ) {
				step.classList.toggle( 'is-active', i === active );
				step.classList.toggle( 'is-past', i < active );
			} );

			var section = list.closest( 'section' );
			var counter = section && section.querySelector( '[data-mx-step-current]' );

			if ( counter && steps[ active ] ) {
				counter.textContent = steps[ active ].getAttribute( 'data-mx-step' );
			}
		} );

		ticking = false;
	}

	function requestTick() {
		if ( ! ticking ) {
			ticking = true;
			requestAnimationFrame( onScroll );
		}
	}

	if ( parallax.length || growers.length || stepLists.length ) {
		window.addEventListener( 'scroll', requestTick, { passive: true } );
		window.addEventListener( 'resize', requestTick );
		onScroll();
	}

	/* ---------- Pointer effects ---------- */

	if ( finePointer && ! reduce ) {
		$$( '[data-mx-spot]' ).forEach( function ( el ) {
			el.addEventListener( 'pointermove', function ( e ) {
				var box = el.getBoundingClientRect();
				el.style.setProperty( '--mx-x', e.clientX - box.left + 'px' );
				el.style.setProperty( '--mx-y', e.clientY - box.top + 'px' );
			} );
		} );

		$$( '[data-mx-magnetic]' ).forEach( function ( el ) {
			el.addEventListener( 'pointermove', function ( e ) {
				var box = el.getBoundingClientRect();
				var x = ( e.clientX - box.left - box.width / 2 ) * 0.18;
				var y = ( e.clientY - box.top - box.height / 2 ) * 0.3;
				el.style.setProperty( '--mx-mx', x.toFixed( 1 ) + 'px' );
				el.style.setProperty( '--mx-my', y.toFixed( 1 ) + 'px' );
			} );

			el.addEventListener( 'pointerleave', function () {
				el.style.setProperty( '--mx-mx', '0px' );
				el.style.setProperty( '--mx-my', '0px' );
			} );
		} );
	}

	/* ---------- Before / after ---------- */

	$$( '[data-mx-compare]' ).forEach( function ( el ) {
		var range = el.querySelector( 'input[type="range"]' );

		if ( ! range ) {
			return;
		}

		var update = function () {
			el.style.setProperty( '--pos', range.value + '%' );
		};

		range.addEventListener( 'input', update );
		update();

		// A short sweep on first view hints that the slider can be dragged.
		if ( ! reduce && 'IntersectionObserver' in window ) {
			var hint = new IntersectionObserver(
				function ( entries ) {
					if ( ! entries[ 0 ].isIntersecting ) {
						return;
					}

					hint.disconnect();
					var t0 = null;

					var sweep = function ( t ) {
						if ( ! t0 ) {
							t0 = t;
						}

						var p = Math.min( ( t - t0 ) / 1600, 1 );
						range.value = 50 + Math.sin( p * Math.PI * 2 ) * 18 * ( 1 - p );
						update();

						if ( p < 1 ) {
							requestAnimationFrame( sweep );
						}
					};

					requestAnimationFrame( sweep );
				},
				{ threshold: 0.5 }
			);

			hint.observe( el );
		}
	} );

	/* ---------- Video playlist ---------- */

	function embedUrl( url ) {
		var m = url.match( /(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/ );

		if ( m ) {
			return { type: 'iframe', src: 'https://www.youtube-nocookie.com/embed/' + m[ 1 ] + '?autoplay=1&rel=0&modestbranding=1' };
		}

		m = url.match( /vimeo\.com\/(?:video\/)?(\d+)/ );

		if ( m ) {
			return { type: 'iframe', src: 'https://player.vimeo.com/video/' + m[ 1 ] + '?autoplay=1' };
		}

		if ( /\.(mp4|webm|ogg)(\?|$)/i.test( url ) ) {
			return { type: 'video', src: url };
		}

		return null;
	}

	$$( '[data-mx-cinema]' ).forEach( function ( hub ) {
		var stage = hub.querySelector( '[data-mx-stage]' );
		var play = hub.querySelector( '[data-mx-play]' );
		var now = hub.querySelector( '[data-mx-now]' );
		var poster = stage && stage.querySelector( '.mx-cinema__poster' );
		var clips = $$( '[data-mx-clip]', hub );

		if ( ! stage || ! play ) {
			return;
		}

		function clear() {
			var player = stage.querySelector( 'iframe, video' );

			if ( player ) {
				player.remove();
			}

			stage.classList.remove( 'is-playing' );
		}

		function start( url, title ) {
			var embed = url && embedUrl( url );

			if ( ! embed ) {
				return false;
			}

			clear();
			var node = document.createElement( embed.type );
			node.src = embed.src;

			if ( 'iframe' === embed.type ) {
				node.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
				node.allowFullscreen = true;
				node.title = title || 'Video';
			} else {
				node.controls = true;
				node.autoplay = true;
				node.playsInline = true;
			}

			stage.appendChild( node );
			stage.classList.add( 'is-playing' );
			return true;
		}

		play.addEventListener( 'click', function ( e ) {
			if ( start( play.getAttribute( 'data-mx-src' ), now ? now.textContent : '' ) ) {
				e.preventDefault();
			}
		} );

		clips.forEach( function ( clip ) {
			clip.addEventListener( 'click', function ( e ) {
				var src = clip.getAttribute( 'data-mx-src' );
				var title = clip.getAttribute( 'data-mx-title' );

				if ( ! embedUrl( src || '' ) ) {
					return;
				}

				e.preventDefault();
				clips.forEach( function ( c ) {
					c.classList.toggle( 'is-active', c === clip );
				} );

				if ( poster && clip.getAttribute( 'data-mx-poster' ) ) {
					poster.src = clip.getAttribute( 'data-mx-poster' );
				}

				if ( now ) {
					now.textContent = title;
				}

				play.setAttribute( 'data-mx-src', src );
				play.setAttribute( 'href', src );
				start( src, title );
				stage.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'center' } );
			} );
		} );
	} );

	/* ---------- Muted loops play only while visible ---------- */

	var videos = $$( 'video[data-mx-autoplay]' );

	if ( videos.length ) {
		if ( reduce || ! ( 'IntersectionObserver' in window ) ) {
			videos.forEach( function ( v ) {
				v.controls = true;
			} );
		} else {
			var vio = new IntersectionObserver(
				function ( entries ) {
					entries.forEach( function ( entry ) {
						var v = entry.target;

						if ( entry.isIntersecting ) {
							var p = v.play();

							if ( p && p.catch ) {
								p.catch( function () {} );
							}
						} else {
							v.pause();
						}
					} );
				},
				{ threshold: 0.25 }
			);

			videos.forEach( function ( v ) {
				vio.observe( v );
			} );
		}
	}
}() );
