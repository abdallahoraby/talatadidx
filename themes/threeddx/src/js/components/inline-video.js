/**
 * Click-to-play video: replaces a poster+play-button with the actual
 * player (self-hosted <video> or an oEmbed iframe) on click. Used by the
 * Workflow: Hub floating card.
 */
export default function initInlineVideos() {
	document.querySelectorAll( '[data-video-trigger]' ).forEach( ( trigger ) => {
		trigger.addEventListener( 'click', () => {
			const wrapper = trigger.closest( '[data-video-wrapper]' );
			const player = wrapper ? wrapper.querySelector( '[data-video-player]' ) : null;

			trigger.classList.add( 'hidden' );

			if ( player ) {
				player.classList.remove( 'hidden' );
				const videoEl = player.querySelector( 'video' );
				if ( videoEl ) {
					videoEl.play();
				}
			}
		} );
	} );
}
