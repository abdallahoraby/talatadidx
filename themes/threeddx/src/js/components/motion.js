/**
 * Plays the reveal animations described in _motion.scss.
 *
 * - [data-motion-section="load"]  plays as soon as the page has painted.
 * - [data-motion-section="0.15"]  plays once when that fraction of the
 *   section is visible, then stops observing (no replay on scroll back).
 *
 * After the longest transition finishes, [data-motion] is removed from each
 * element so its normal classes (hover colours, transforms) work untouched.
 * Elements marked data-motion-keep hold their end state instead.
 */
import isScrollingUp from './scroll-direction';

const CLEANUP_PADDING = 80;

function longestTransition( elements ) {
	let longest = 0;

	elements.forEach( ( element ) => {
		const styles = window.getComputedStyle( element );
		const durations = styles.transitionDuration.split( ',' ).map( parseFloat );
		const delays = styles.transitionDelay.split( ',' ).map( parseFloat );

		durations.forEach( ( duration, index ) => {
			const delay = delays[ index ] !== undefined ? delays[ index ] : delays[ 0 ];
			longest = Math.max( longest, ( duration + delay ) * 1000 );
		} );
	} );

	return longest;
}

function reveal( section, instant = false ) {
	const elements = Array.from( section.querySelectorAll( '[data-motion]' ) );

	// Scrolling back up: the heading block (a heading, or the wrapper holding
	// one) is simply there instead of playing. The rest of the section still
	// plays as usual.
	if ( instant ) {
		elements.forEach( ( element ) => {
			if ( element.matches( 'h1, h2' ) || element.querySelector( 'h1, h2' ) ) {
				element.setAttribute( 'data-motion-instant', '' );
			}
		} );
	}

	section.classList.add( 'is-in' );

	const wait = longestTransition( elements ) + CLEANUP_PADDING;

	window.setTimeout( () => {
		elements.forEach( ( element ) => {
			if ( ! element.hasAttribute( 'data-motion-keep' ) ) {
				element.removeAttribute( 'data-motion' );
			}
		} );
	}, wait );
}

function observe( section, fraction ) {
	// A section taller than the viewport can never show `fraction` of itself
	// at once, so cap the threshold at what the viewport can actually reveal.
	const height = section.getBoundingClientRect().height || 1;
	const threshold = Math.max( 0.01, Math.min( fraction, ( window.innerHeight * 0.9 ) / height ) );

	const observer = new window.IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				observer.unobserve( entry.target );
				reveal( entry.target, isScrollingUp() );
			}
		} );
	}, { threshold } );

	observer.observe( section );
}

export default function initMotion() {
	// Confirms to the inline <head> script that this bundle is running, so the
	// hidden start states stay in force.
	window.__threeddxMotion = true;

	const sections = Array.from( document.querySelectorAll( '[data-motion-section]' ) );

	sections.forEach( ( section ) => {
		const trigger = section.getAttribute( 'data-motion-section' );

		if ( 'load' === trigger ) {
			window.requestAnimationFrame( () => window.requestAnimationFrame( () => reveal( section ) ) );
			return;
		}

		if ( ! ( 'IntersectionObserver' in window ) ) {
			reveal( section );
			return;
		}

		// Restored above the fold (reload mid-page, anchor jump): nothing to wait for.
		if ( section.getBoundingClientRect().bottom < 0 ) {
			reveal( section );
			return;
		}

		observe( section, parseFloat( trigger ) || 0.15 );
	} );
}
