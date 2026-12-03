import isScrollingUp from './scroll-direction';

// Gap between one word starting to reveal and the next (ms).
const WORD_STEP = 90;
const SOFT_STEP = 45;

/**
 * Splits each section title into one <span> per word and fades + un-blurs
 * them in sequence (see _title-reveal.scss) when the title scrolls into
 * view, reversing (also word by word, thanks to the shared per-word delay)
 * when it scrolls back out. The split content lives in an aria-hidden inner
 * wrapper; the heading itself carries an aria-label with the plain text
 * so screen readers hear the real title.
 */
function wrapWords( node, counter ) {
	Array.from( node.childNodes ).forEach( ( child ) => {
		if ( child.nodeType === Node.TEXT_NODE ) {
			const fragment = document.createDocumentFragment();

			child.textContent.split( /(\s+)/ ).forEach( ( segment ) => {
				if ( ! segment ) {
					return;
				}

				if ( ! segment.trim() ) {
					fragment.appendChild( document.createTextNode( segment ) );
					return;
				}

				const span = document.createElement( 'span' );
				span.className = 'title-reveal__word';
				span.style.setProperty( '--word-delay', `${ counter.i * counter.step }ms` );
				span.textContent = segment;
				fragment.appendChild( span );
				counter.i += 1;
			} );

			node.replaceChild( fragment, child );
		} else if ( child.nodeType === Node.ELEMENT_NODE ) {
			wrapWords( child, counter );
		}
	} );
}

function prepareTitle( title ) {
	const originalText = title.textContent.replace( /\s+/g, ' ' ).trim();
	const inner = document.createElement( 'span' );
	inner.className = 'title-reveal__inner';
	inner.setAttribute( 'aria-hidden', 'true' );

	while ( title.firstChild ) {
		inner.appendChild( title.firstChild );
	}

	title.appendChild( inner );
	title.setAttribute( 'aria-label', originalText );
	title.classList.add( 'title-reveal' );

	// data-title-reveal="soft": a gentler reveal -- words follow each other much
	// more closely, so a long heading is readable sooner.
	const soft = 'soft' === title.getAttribute( 'data-title-reveal' );

	title.classList.toggle( 'title-reveal--soft', soft );
	wrapWords( inner, { i: 0, step: soft ? SOFT_STEP : WORD_STEP } );
}

export default function initTitleReveal() {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	// Headings inside a [data-motion-section] have their own choreography
	// (see components/motion.js), and the new home page (.home-v2) runs its
	// mockup's own word reveal (see components/home-v2.js), as does the
	// MagnetiX Redesign template (.mx, assets/magnetix-v2/magnetix-v2.js), so
	// all three are left out of this one. So are the 2026 home page modules
	// (.hf-section), which fade their headings up instead (home-final.js).
	const titles = Array.from(
		document.querySelectorAll(
			'.site-main h1:not(.entry-title):not(.page-title), .site-main h2:not(.entry-title):not(.page-title)'
		)
	).filter( ( title ) => ! title.closest( '[data-motion-section], .home-v2, .mx, .hf-section' ) );

	if ( ! titles.length ) {
		return;
	}

	titles.forEach( prepareTitle );

	const observer = new IntersectionObserver( ( entries ) => {
		// Heading back up over a title just shows it: replaying the word reveal
		// for something the reader has already read only makes them wait.
		const instant = isScrollingUp();

		entries.forEach( ( entry ) => {
			entry.target.classList.toggle( 'title-reveal--instant', instant );
			entry.target.classList.toggle( 'title-reveal--in-view', entry.isIntersecting );
		} );
	}, { threshold: 0.3, rootMargin: '0px 0px -10% 0px' } );

	titles.forEach( ( title ) => observer.observe( title ) );
}
