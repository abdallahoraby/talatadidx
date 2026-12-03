/**
 * MagnetiX™ concept B — behaviour. Plain JS, no dependencies.
 * Each block works on its own selector, so a section can be dropped
 * without breaking the others (the same file can be enqueued in WordPress).
 */
( function () {
	'use strict';

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var fine = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var $ = function ( s, c ) { return ( c || document ).querySelector( s ); };
	var $$ = function ( s, c ) { return Array.prototype.slice.call( ( c || document ).querySelectorAll( s ) ); };
	var clamp = function ( v, a, b ) { return Math.max( a, Math.min( b, v ) ); };

	/* Hero entrance */
	requestAnimationFrame( function () {
		var hero = $( '.hero' );
		if ( hero ) { hero.classList.add( 'is-ready' ); }
	} );

	/* Split headings into masked words */
	$$( '[data-split]' ).forEach( function ( el ) {
		if ( reduce ) { return; }
		var i = 0;
		var walk = function ( node ) {
			Array.prototype.slice.call( node.childNodes ).forEach( function ( child ) {
				if ( 3 === child.nodeType ) {
					var frag = document.createDocumentFragment();
					child.textContent.split( /(\s+)/ ).forEach( function ( part ) {
						if ( ! part ) { return; }
						if ( /^\s+$/.test( part ) ) { frag.appendChild( document.createTextNode( ' ' ) ); return; }
						var o = document.createElement( 'span' );
						var n = document.createElement( 'span' );
						o.className = 'wd';
						n.style.setProperty( '--d', i++ );
						n.textContent = part;
						o.appendChild( n );
						frag.appendChild( o );
					} );
					child.parentNode.replaceChild( frag, child );
				} else if ( 1 === child.nodeType ) {
					walk( child );
				}
			} );
		};
		el.setAttribute( 'aria-label', el.textContent.trim() );
		walk( el );
		el.classList.add( 'split' );
	} );

	/* Statement: wrap words so they light up with scroll */
	var fill = $( '[data-fill]' );
	var fillWords = [];
	if ( fill ) {
		fill.innerHTML = fill.textContent.trim().split( /\s+/ ).map( function ( w ) { return '<span class="w">' + w + '</span>'; } ).join( ' ' );
		fillWords = $$( '.w', fill );
		if ( reduce ) { fillWords.forEach( function ( w ) { w.classList.add( 'is-lit' ); } ); }
	}

	/* Counters */
	function count( el ) {
		var target = +el.getAttribute( 'data-count' );
		if ( reduce ) { el.textContent = target; return; }
		var t0 = null;
		var step = function ( t ) {
			t0 = t0 || t;
			var p = Math.min( ( t - t0 ) / 1400, 1 );
			el.textContent = Math.round( ( 1 - Math.pow( 1 - p, 3 ) ) * target );
			if ( p < 1 ) { requestAnimationFrame( step ); }
		};
		el.textContent = 0;
		requestAnimationFrame( step );
	}

	/* Validation checklist: toggles switch on one by one */
	function runChecklist( panel ) {
		var items = $$( '.checks li', panel );
		var countEl = $( '[data-check-count]', panel );
		var bar = $( '[data-check-bar]', panel );
		items.forEach( function ( li, i ) {
			setTimeout( function () {
				li.classList.add( 'is-on' );
				if ( countEl ) { countEl.textContent = i + 1; }
				if ( bar ) { bar.style.setProperty( '--v', ( i + 1 ) / items.length ); }
			}, reduce ? 0 : 350 + i * 420 );
		} );
	}

	/* Reveal on scroll */
	var onShow = function ( el ) {
		el.classList.add( 'is-in' );
		$$( '[data-count]', el ).forEach( count );
		$$( '.toggle', el ).forEach( function ( t ) { setTimeout( function () { t.classList.add( 'is-on' ); }, reduce ? 0 : 500 ); } );
		if ( el.hasAttribute( 'data-checklist' ) ) { runChecklist( el ); }
		if ( el.hasAttribute( 'data-deck' ) ) { el.classList.add( 'is-open' ); }
	};

	var watched = $$( '[data-reveal], .split, [data-checklist], [data-deck]' );
	if ( 'IntersectionObserver' in window && ! reduce ) {
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) {
				if ( e.isIntersecting ) { onShow( e.target ); io.unobserve( e.target ); }
			} );
		}, { threshold: 0.2, rootMargin: '0px 0px -8% 0px' } );
		watched.forEach( function ( el ) { io.observe( el ); } );
	} else {
		watched.forEach( onShow );
	}

	/* Scroll-driven scenes */
	var story = $( '[data-story]' );
	var slides = story ? $$( '.story__slide', story ) : [];
	var subject = story && $( '[data-story-subject]', story );
	var storyIndex = story && $( '[data-story-index]', story );
	var storyBar = story && $( '[data-story-bar]', story );
	// Where the glowing subject sits for each slide, and which side the copy takes.
	var poses = [
		{ x: '22vw', y: '0px', s: 1, right: false },
		{ x: '-22vw', y: '4vh', s: 0.9, right: true },
		{ x: '20vw', y: '-6vh', s: 1.1, right: false },
		{ x: '0vw', y: '0px', s: 1.35, right: false }
	];
	var current = -1;
	var marquee = $( '[data-marquee] span' );
	var nav = $( '[data-nav]' );
	var lastY = window.scrollY;

	function setSlide( i ) {
		if ( i === current ) { return; }
		current = i;
		slides.forEach( function ( s, n ) {
			s.classList.toggle( 'is-active', n === i );
			s.classList.toggle( 'is-right', !! ( poses[ n ] && poses[ n ].right ) );
		} );
		var pose = poses[ i ] || poses[ 0 ];
		if ( subject ) {
			subject.style.setProperty( '--sx', pose.x );
			subject.style.setProperty( '--sy', pose.y );
			subject.style.setProperty( '--ss', pose.s );
		}
		if ( storyIndex ) { storyIndex.textContent = ( '0' + ( i + 1 ) ).slice( -2 ); }
	}

	function onScroll() {
		var vh = window.innerHeight;
		var y = window.scrollY;

		if ( fillWords.length && ! reduce ) {
			var r = fill.getBoundingClientRect();
			var p = clamp( ( vh * 0.85 - r.top ) / ( r.height + vh * 0.35 ), 0, 1 );
			var lit = Math.round( p * fillWords.length );
			fillWords.forEach( function ( w, i ) { w.classList.toggle( 'is-lit', i < lit ); } );
		}

		if ( story && ! reduce ) {
			var sr = story.getBoundingClientRect();
			var sp = clamp( -sr.top / ( sr.height - vh ), 0, 0.9999 );
			setSlide( Math.floor( sp * slides.length ) );
			if ( storyBar ) { storyBar.parentNode.style.setProperty( '--p', sp.toFixed( 3 ) ); storyBar.style.setProperty( '--p', sp.toFixed( 3 ) ); }
			if ( nav ) { nav.classList.toggle( 'is-dark', sr.top < 60 && sr.bottom > 60 ); }
		}

		if ( marquee && ! reduce ) {
			var mr = marquee.parentNode.getBoundingClientRect();
			if ( mr.bottom > 0 && mr.top < vh ) {
				marquee.style.setProperty( '--mq', ( ( mr.top - vh ) * 0.6 ).toFixed( 1 ) + 'px' );
			}
		}

		if ( nav ) {
			nav.classList.toggle( 'is-hidden', y > lastY && y > 400 );
			lastY = y;
		}
	}

	var ticking = false;
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) { ticking = true; requestAnimationFrame( function () { onScroll(); ticking = false; } ); }
	}, { passive: true } );
	window.addEventListener( 'resize', onScroll );
	if ( story ) { setSlide( 0 ); }
	onScroll();

	/* Hero: orb tilts and product cards drift with the pointer */
	if ( fine && ! reduce ) {
		var hero = $( '.hero' );
		var orb = $( '[data-tilt]' );
		var floats = $$( '[data-depth]' );
		hero && hero.addEventListener( 'pointermove', function ( e ) {
			var x = e.clientX / window.innerWidth - 0.5;
			var y = e.clientY / window.innerHeight - 0.5;
			if ( orb ) { orb.style.setProperty( '--ry', ( x * 14 ).toFixed( 2 ) + 'deg' ); orb.style.setProperty( '--rx', ( -y * 14 ).toFixed( 2 ) + 'deg' ); }
			floats.forEach( function ( f ) {
				var d = +f.getAttribute( 'data-depth' );
				f.style.setProperty( '--px', ( x * d * 2 ).toFixed( 1 ) + 'px' );
				f.style.setProperty( '--py', ( y * d * 2 ).toFixed( 1 ) + 'px' );
			} );
		} );

		/* Magnetic pills */
		$$( '.pill' ).forEach( function ( b ) {
			b.addEventListener( 'pointermove', function ( e ) {
				var r = b.getBoundingClientRect();
				b.style.setProperty( '--mx', ( ( e.clientX - r.left - r.width / 2 ) * 0.2 ).toFixed( 1 ) + 'px' );
				b.style.setProperty( '--my', ( ( e.clientY - r.top - r.height / 2 ) * 0.3 ).toFixed( 1 ) + 'px' );
			} );
			b.addEventListener( 'pointerleave', function () { b.style.setProperty( '--mx', '0px' ); b.style.setProperty( '--my', '0px' ); } );
		} );
	}

	/* Light tunnel (canvas) + cycling word */
	var tunnel = $( '[data-tunnel]' );
	if ( tunnel ) {
		var canvas = $( 'canvas', tunnel );
		var ctx = canvas.getContext( '2d' );
		var stars = [];
		var running = false;
		var W = 0, H = 0, dpr = Math.min( window.devicePixelRatio || 1, 2 );
		var size = function () {
			W = tunnel.clientWidth; H = tunnel.clientHeight;
			canvas.width = W * dpr; canvas.height = H * dpr;
			ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
		};
		var spawn = function ( s ) {
			s.x = ( Math.random() - 0.5 ) * W; s.y = ( Math.random() - 0.5 ) * H; s.z = Math.random() * W; s.pz = s.z;
			s.h = Math.random() < 0.8 ? 195 : 260;
			return s;
		};
		size();
		for ( var k = 0; k < 420; k++ ) { stars.push( spawn( {} ) ); }

		var draw = function () {
			if ( ! running ) { return; }
			ctx.fillStyle = 'rgba(0, 4, 18, 0.35)';
			ctx.fillRect( 0, 0, W, H );
			var cx = W / 2, cy = H / 2, speed = W * 0.006;
			stars.forEach( function ( s ) {
				s.pz = s.z; s.z -= speed;
				if ( s.z < 1 ) { spawn( s ); s.z = s.pz = W; return; }
				var x = cx + ( s.x / s.z ) * W * 0.5, y = cy + ( s.y / s.z ) * W * 0.5;
				var px = cx + ( s.x / s.pz ) * W * 0.5, py = cy + ( s.y / s.pz ) * W * 0.5;
				var a = 1 - s.z / W;
				ctx.strokeStyle = 'hsla(' + s.h + ', 100%, 70%, ' + a + ')';
				ctx.lineWidth = a * 2.4;
				ctx.beginPath(); ctx.moveTo( px, py ); ctx.lineTo( x, y ); ctx.stroke();
			} );
			requestAnimationFrame( draw );
		};

		if ( reduce ) {
			running = true; draw(); running = false;
		} else if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( en ) {
				var was = running;
				running = en[ 0 ].isIntersecting;
				if ( running && ! was ) { requestAnimationFrame( draw ); }
			} ).observe( tunnel );
		}
		window.addEventListener( 'resize', size );

		var word = $( '[data-words]', tunnel );
		if ( word && ! reduce ) {
			var words = word.getAttribute( 'data-words' ).split( ',' );
			var wi = 0;
			setInterval( function () {
				word.classList.add( 'is-out' );
				setTimeout( function () { wi = ( wi + 1 ) % words.length; word.textContent = words[ wi ]; word.classList.remove( 'is-out' ); }, 420 );
			}, 2200 );
		}
	}

	/* Delivery switcher */
	$$( '[data-switcher]' ).forEach( function ( sw ) {
		var tabs = $$( '[role=tab]', sw );
		tabs.forEach( function ( tab, i ) {
			tab.addEventListener( 'click', function () {
				sw.setAttribute( 'data-active', i );
				tabs.forEach( function ( t, n ) {
					t.setAttribute( 'aria-selected', n === i ? 'true' : 'false' );
					var panel = document.getElementById( t.getAttribute( 'aria-controls' ) );
					panel.hidden = n !== i;
					panel.classList.toggle( 'is-active', n === i );
				} );
			} );
		} );
	} );

	/* Before / after */
	$$( '[data-compare]' ).forEach( function ( c ) {
		var input = $( 'input', c );
		input.addEventListener( 'input', function () { c.style.setProperty( '--pos', input.value + '%' ); } );
	} );

	/* Video lightbox */
	var box = $( '[data-lightbox]' );
	if ( box ) {
		var frame = $( '.lightbox__frame', box );
		var close = function () { box.hidden = true; frame.innerHTML = ''; };
		$$( '[data-video]' ).forEach( function ( card ) {
			card.addEventListener( 'click', function () {
				frame.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + card.getAttribute( 'data-video' ) + '?autoplay=1&rel=0" allow="autoplay; encrypted-media; fullscreen" allowfullscreen title="Video"></iframe>';
				box.hidden = false;
				$( '.lightbox__close', box ).focus();
			} );
		} );
		$( '.lightbox__close', box ).addEventListener( 'click', close );
		box.addEventListener( 'click', function ( e ) { if ( e.target === box ) { close(); } } );
		document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key && ! box.hidden ) { close(); } } );
	}

	/* Benefit rows behave as an accordion */
	var rows = $$( '.rows .row' );
	rows.forEach( function ( row ) {
		row.addEventListener( 'toggle', function () {
			if ( row.open ) { rows.forEach( function ( r ) { if ( r !== row ) { r.open = false; } } ); }
		} );
	} );
}() );
