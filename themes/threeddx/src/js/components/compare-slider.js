/**
 * Before/after image compare slider (Workflow: Process Workflow Section).
 * Dragging [data-compare-handle] (mouse, touch, or arrow keys when focused)
 * updates the `--split` CSS custom property that the "after" image's
 * clip-path reads, revealing more or less of it.
 */
export default function initCompareSlider() {
	document.querySelectorAll( '[data-compare-slider]' ).forEach( ( slider ) => {
		const handle = slider.querySelector( '[data-compare-handle]' );

		if ( ! handle ) {
			return;
		}

		const setSplit = ( percent ) => {
			const clamped = Math.min( 100, Math.max( 0, percent ) );
			slider.style.setProperty( '--split', clamped + '%' );
			handle.setAttribute( 'aria-valuenow', Math.round( clamped ) );
			return clamped;
		};

		const currentSplit = () => {
			const value = parseFloat( slider.style.getPropertyValue( '--split' ) || getComputedStyle( slider ).getPropertyValue( '--split' ) );
			return Number.isFinite( value ) ? value : 50;
		};
		const initialSplit = setSplit( currentSplit() );
		const resetOnRelease = slider.hasAttribute( 'data-compare-reset-on-release' );

		const percentFromPointer = ( clientX ) => {
			const rect = slider.getBoundingClientRect();
			return ( ( clientX - rect.left ) / rect.width ) * 100;
		};

		let isDragging = false;

		handle.addEventListener( 'pointerdown', ( event ) => {
			isDragging = true;
			slider.classList.add( 'is-dragging' );
			handle.setPointerCapture( event.pointerId );
			setSplit( percentFromPointer( event.clientX ) );
		} );

		handle.addEventListener( 'pointermove', ( event ) => {
			if ( isDragging ) {
				setSplit( percentFromPointer( event.clientX ) );
			}
		} );

		const stopDragging = ( event ) => {
			if ( ! isDragging ) {
				return;
			}
			isDragging = false;
			slider.classList.remove( 'is-dragging' );
			handle.releasePointerCapture( event.pointerId );
			if ( resetOnRelease ) {
				setSplit( initialSplit );
			}
		};

		handle.addEventListener( 'pointerup', stopDragging );
		handle.addEventListener( 'pointercancel', stopDragging );

		// Clicking/tapping anywhere else on the slider jumps the handle there.
		slider.addEventListener( 'pointerdown', ( event ) => {
			if ( event.target === handle || handle.contains( event.target ) ) {
				return;
			}
			setSplit( percentFromPointer( event.clientX ) );
		} );

		handle.addEventListener( 'keydown', ( event ) => {
			if ( 'ArrowLeft' === event.key ) {
				event.preventDefault();
				setSplit( currentSplit() - 5 );
			} else if ( 'ArrowRight' === event.key ) {
				event.preventDefault();
				setSplit( currentSplit() + 5 );
			}
		} );
	} );
}
