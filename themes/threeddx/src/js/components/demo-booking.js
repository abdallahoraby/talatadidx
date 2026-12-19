/**
 * Demo Booking (Cards: Demo Booking). Draws the month grid from today in the
 * Calendly style: weekdays from today on are bookable (bold cyan), weekends and
 * past days are grey, the chosen day is a cyan circle. Picking a day updates the
 * slot column's date; picking a slot marks it and fills the hidden day/time
 * fields, the summary line and enables Submit. The form posts to the contact
 * handler; with a Calendly link set, Submit opens Calendly for that day
 * (?month=YYYY-MM&date=YYYY-MM-DD, plus the name and email typed here) and
 * still sends the request to the form recipients in the background.
 * With a Calendly link, the days and times come from Calendly itself (through
 * the theme's threeddx/v1/calendly-slots endpoint), so Submit can open Calendly
 * straight on that slot's details step with the name, email and practice filled
 * in. If those times cannot be loaded, the card keeps its own time list.
 */
const pad = ( n ) => String( n ).padStart( 2, '0' );
const iso = ( d ) => `${ d.getFullYear() }-${ pad( d.getMonth() + 1 ) }-${ pad( d.getDate() ) }`;

export default function initDemoBooking() {
	document.querySelectorAll( '[data-demo-booking]' ).forEach( ( root ) => {
		const grid = root.querySelector( '[data-db-grid]' );
		const monthLabel = root.querySelector( '[data-db-month]' );
		const dayLabel = root.querySelector( '[data-db-day]' );
		const prev = root.querySelector( '[data-db-prev]' );
		const next = root.querySelector( '[data-db-next]' );
		let slots = [ ...root.querySelectorAll( '[data-db-slot]' ) ];
		const slotBox = root.querySelector( '[data-db-slots]' );
		const pillClass = slots[ 0 ] ? slots[ 0 ].className : '';
		const base = ( root.dataset.calendly || '' ).replace( /\/+$/, '' );
		const api = root.dataset.slotsApi || '';
		let live = null; // { 'YYYY-MM-DD': [ ISO start, ... ] } from Calendly, once loaded.
		const loaded = new Set(); // months already asked for, 'YYYY-MM'.
		let slotIso = '';
		const dateInput = root.querySelector( '[data-db-date-input]' );
		const timeInput = root.querySelector( '[data-db-time-input]' );
		const summary = root.querySelector( '[data-db-summary]' );
		const submit = root.querySelector( '[data-db-submit]' );
		const nextStep = root.querySelector( '[data-db-next-step]' );
		const prompt = summary?.textContent;
		const defaultSlots = slots;
		const clearStep = () => {
			if ( nextStep ) {
				nextStep.hidden = true;
			}
		};
		root.addEventListener( 'input', clearStep );
		let time = '';
		let lastRequest = '';
		const today = new Date();
		today.setHours( 0, 0, 0, 0 );
		const bookable = ( d ) => {
			if ( d < today ) {
				return false;
			}
			if ( live && loaded.has( iso( d ).slice( 0, 7 ) ) ) {
				return !! live[ iso( d ) ]?.length;
			}
			return d.getDay() !== 0 && d.getDay() !== 6;
		};
		// "2026-12-18T14:30:00-05:00" -> "2:30pm" (Calendly answers in Eastern Time, the card's zone).
		const label = ( s ) => {
			const h = +s.slice( 11, 13 );
			return `${ h % 12 || 12 }:${ s.slice( 14, 16 ) }${ h < 12 ? 'am' : 'pm' }`;
		};
		const pick = ( slot ) => {
			time = slot.dataset.dbSlot;
			slotIso = slot.dataset.dbIso || '';
			updateSlots();
		};
		const drawLiveSlots = () => {
			const list = live[ iso( selected ) ] || [];
			if ( ! list.some( ( s ) => s === slotIso ) ) {
				time = '';
				slotIso = '';
			}
			slotBox.innerHTML = '';
			slots = list.map( ( s ) => {
				const btn = document.createElement( 'button' );
				btn.type = 'button';
				btn.className = pillClass;
				btn.dataset.dbSlot = label( s );
				btn.dataset.dbIso = s;
				btn.textContent = label( s );
				btn.addEventListener( 'click', () => pick( btn ) );
				slotBox.appendChild( btn );
				return btn;
			} );
		};

		let selected = new Date( today );
		while ( ! bookable( selected ) ) {
			selected.setDate( selected.getDate() + 1 );
		}
		let view = new Date( selected.getFullYear(), selected.getMonth(), 1 );

		const longDay = ( d ) => d.toLocaleDateString( 'en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' } );

		const updateSlots = () => {
			if ( live && loaded.has( iso( selected ).slice( 0, 7 ) ) ) {
				if ( ! slotIso || ! live[ iso( selected ) ]?.includes( slotIso ) ) {
					drawLiveSlots();
				}
			} else if ( slots !== defaultSlots ) {
				slots = defaultSlots;
				slotBox.replaceChildren( ...slots );
			}
			clearStep();
			dayLabel.textContent = selected.toLocaleDateString( 'en-US', { weekday: 'long', month: 'long', day: 'numeric' } );
			slots.forEach( ( slot ) => slot.setAttribute( 'aria-pressed', slot.dataset.dbSlot === time ? 'true' : 'false' ) );
			if ( dateInput ) {
				dateInput.value = longDay( selected );
				timeInput.value = time;
			}
			if ( summary && ! time ) {
				summary.textContent = slots.length ? prompt : summary.dataset.empty;
			} else if ( summary ) {
				summary.textContent = `${ longDay( selected ) } at ${ time }`;
			}
			if ( submit ) {
				submit.disabled = ! time;
			}
		};

		slots.forEach( ( slot ) => slot.addEventListener( 'click', () => pick( slot ) ) );

		root.addEventListener( 'submit', ( event ) => {
			if ( ! time ) {
				event.preventDefault();
				return;
			}
			if ( base ) {
				event.preventDefault();
				// A real Calendly slot opens straight on its details step; otherwise the day's times.
				const url = new URL( slotIso ? `${ base }/${ slotIso }` : base );
				url.searchParams.set( 'month', iso( selected ).slice( 0, 7 ) );
				url.searchParams.set( 'date', iso( selected ) );
				// Calendly fills its own form from these, so the visitor types them once
				// (a1 is the event's first question, "Practice/Company Name").
				[ [ 'name', 'name' ], [ 'email', 'email' ], [ 'practice', 'a1' ] ].forEach( ( [ key, param ] ) => {
					const field = root.elements.namedItem( key );
					if ( field && field.value ) {
						url.searchParams.set( param, field.value.trim() );
					}
				} );
				if ( nextStep ) {
					nextStep.hidden = false;
				}
				window.open( url.toString(), '_blank', 'noopener' );
				// Reopening Calendly for the same request must not send another email.
				if ( lastRequest === url.toString() + time ) {
					return;
				}
				lastRequest = url.toString() + time;
				fetch( root.getAttribute( 'action' ), { method: 'POST', body: new FormData( root ), credentials: 'same-origin', keepalive: true } )
					.then( ( response ) => {
						if ( ! response.ok || new URL( response.url ).searchParams.get( 'contact' ) === 'error' ) {
							lastRequest = '';
						}
					} )
					.catch( () => { lastRequest = ''; } );
			}
		} );

		const cell = 'flex h-11 w-11 items-center justify-center rounded-[22px] text-[15px] leading-[1.4] tracking-[-0.15px]';

		const render = () => {
			monthLabel.textContent = view.toLocaleDateString( 'en-US', { month: 'long', year: 'numeric' } );
			prev.disabled = view <= new Date( today.getFullYear(), today.getMonth(), 1 );
			grid.innerHTML = '';
			const head = document.createElement( 'div' );
			head.className = 'flex';
			head.setAttribute( 'role', 'row' );
			[ 'SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT' ].forEach( ( name ) => {
				head.insertAdjacentHTML( 'beforeend', `<span role="columnheader" class="flex flex-1 justify-center"><span class="flex h-6 w-11 items-center justify-center text-[11px] font-medium leading-[1.4] tracking-[-0.11px] text-[rgba(82,82,82,0.8)]">${ name }</span></span>` );
			} );
			grid.appendChild( head );

			const first = view.getDay();
			const days = new Date( view.getFullYear(), view.getMonth() + 1, 0 ).getDate();
			let row;
			// Always six weeks, as Calendly draws it, so the card keeps one height.
			for ( let i = 0; i < 42; i++ ) {
				if ( i % 7 === 0 ) {
					row = document.createElement( 'div' );
					row.className = 'flex';
					row.setAttribute( 'role', 'row' );
					grid.appendChild( row );
				}
				const col = document.createElement( 'span' );
				col.className = 'flex flex-1 justify-center';
				col.setAttribute( 'role', 'gridcell' );
				const n = i - first + 1;
				if ( n >= 1 && n <= days ) {
					const date = new Date( view.getFullYear(), view.getMonth(), n );
					if ( bookable( date ) ) {
						const btn = document.createElement( 'button' );
						btn.type = 'button';
						const on = iso( date ) === iso( selected );
						btn.className = `${ cell } font-bold ${ on ? 'bg-primary-500 text-white' : 'text-primary-500 hover:bg-[rgba(0,161,213,0.08)]' }`;
						btn.textContent = n;
						btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
						btn.setAttribute( 'aria-label', date.toLocaleDateString( 'en-US', { weekday: 'long', month: 'long', day: 'numeric' } ) );
						btn.addEventListener( 'click', () => {
							time = '';
							slotIso = '';
							selected = date;
							render();
							updateSlots();
						} );
						col.appendChild( btn );
					} else {
						col.innerHTML = `<span class="${ cell } font-light text-[rgba(102,107,115,0.45)]">${ n }</span>`;
					}
				} else {
					col.innerHTML = `<span class="${ cell }"></span>`;
				}
				row.appendChild( col );
			}
		};

		// Asks the theme for Calendly's open times in the shown month (once per month).
		const loadMonth = () => {
			const month = iso( view ).slice( 0, 7 );
			if ( ! base || ! api || loaded.has( month ) ) {
				return;
			}
			const first = view < today ? today : view;
			const last = new Date( view.getFullYear(), view.getMonth() + 1, 0 );
			const q = new URLSearchParams( { url: base, start: iso( first ), end: iso( last ) } );
			fetch( `${ api }${ api.includes( '?' ) ? '&' : '?' }${ q }` )
				.then( ( r ) => ( r.ok ? r.json() : Promise.reject() ) )
				.then( ( data ) => {
					live = Object.assign( live || {}, data.days || {} );
					loaded.add( month );
					slotBox.classList.add( 'max-h-[284px]', 'overflow-y-auto', 'pr-1' );
					// Move the chosen day onto the first day Calendly has open, if it is not.
					if ( month !== iso( view ).slice( 0, 7 ) ) {
						if ( month === iso( selected ).slice( 0, 7 ) ) {
							updateSlots();
						}
						return;
					}
					if ( month === iso( selected ).slice( 0, 7 ) && ! bookable( selected ) ) {
						const open = Object.keys( live ).filter( ( d ) => d.startsWith( month ) && live[ d ]?.length ).sort()[ 0 ];
						if ( open ) {
							const [ y, m, dd ] = open.split( '-' ).map( Number );
							selected = new Date( y, m - 1, dd );
						}
					}
					render();
					updateSlots();
				} )
				.catch( () => {} );
		};

		prev.addEventListener( 'click', () => {
			view = new Date( view.getFullYear(), view.getMonth() - 1, 1 );
			render();
			loadMonth();
		} );
		next.addEventListener( 'click', () => {
			view = new Date( view.getFullYear(), view.getMonth() + 1, 1 );
			render();
			loadMonth();
		} );

		render();
		updateSlots();
		loadMonth();
	} );
}
