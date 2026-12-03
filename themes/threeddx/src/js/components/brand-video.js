/**
 * Brand video (Cards: Brand Catalog, 2026 designs). A full-width muted,
 * looping video with glass controls: pause/play, a progress bar that follows
 * playback, and sound on/off. Reduced motion starts it paused.
 */
export default function initBrandVideo() {
	document.querySelectorAll( '[data-brand-video]' ).forEach( ( root ) => {
		const video = root.querySelector( 'video' );
		if ( ! video ) {
			return;
		}
		const play = root.querySelector( '[data-bv-play]' );
		const mute = root.querySelector( '[data-bv-mute]' );
		const bar = root.querySelector( '[data-bv-progress]' );
		const show = ( el, on ) => el && el.classList.toggle( 'hidden', ! on );

		const syncPlay = () => {
			const paused = video.paused;
			show( root.querySelector( '[data-bv-icon-pause]' ), ! paused );
			show( root.querySelector( '[data-bv-icon-play]' ), paused );
			play?.setAttribute( 'aria-label', paused ? 'Play video' : 'Pause video' );
		};
		const syncMute = () => {
			show( root.querySelector( '[data-bv-icon-muted]' ), video.muted );
			show( root.querySelector( '[data-bv-icon-sound]' ), ! video.muted );
			mute?.setAttribute( 'aria-label', video.muted ? 'Turn sound on' : 'Turn sound off' );
		};

		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			video.removeAttribute( 'autoplay' );
			video.pause();
		}

		play?.addEventListener( 'click', () => ( video.paused ? video.play() : video.pause() ) );
		mute?.addEventListener( 'click', () => {
			video.muted = ! video.muted;
		} );
		video.addEventListener( 'play', syncPlay );
		video.addEventListener( 'pause', syncPlay );
		video.addEventListener( 'volumechange', syncMute );
		video.addEventListener( 'timeupdate', () => {
			if ( bar && video.duration ) {
				bar.style.width = `${ ( video.currentTime / video.duration ) * 100 }%`;
			}
		} );
		syncPlay();
		syncMute();
	} );
}
