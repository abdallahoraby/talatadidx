<?php
/**
 * Contact form handler (Cards: Contact Form, template-parts/modules/cards/contact-form.php).
 *
 * The Contact Us, Promotions "Claim an Offer" and iSmile "Schedule a Demo" forms
 * all post to admin-post.php with action "threeddx_contact". The message is
 * emailed to every address in the "Form Recipients" option (Settings > General:
 * threeddx_contact_recipient, comma-separated), falling back to the site admin email,
 * with Reply-To set to the sender. A hidden "website" field catches bots. The
 * visitor returns to the page with ?contact=sent or ?contact=error.
 *
 * @package threeddx
 */

/**
 * Handles a contact form submission.
 */
function threeddx_handle_contact_form() {
	$back = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );

	// Bind validation to the rendered form. Older message layouts have no consent field.
	$type = sanitize_key( wp_unslash( $_POST['contact_type'] ?? '' ) );
	$nonce_action = $type ? 'threeddx_contact_' . $type : 'threeddx_contact';
	if ( ! in_array( $type, array( '', 'message', 'offer', 'demo' ), true )
		|| ! isset( $_POST['threeddx_contact_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['threeddx_contact_nonce'] ) ), $nonce_action ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $back ) . '#contact' );
		exit;
	}

	// Bots fill the hidden field; pretend it went through.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'sent', $back ) );
		exit;
	}

	$name     = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$practice = sanitize_text_field( wp_unslash( $_POST['practice'] ?? '' ) );
	$message  = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$offer    = 'offer' === $type ? sanitize_text_field( wp_unslash( $_POST['offer'] ?? '' ) ) : ''; // Promo: Claim an Offer; its message is optional.
	// Demo Booking (iSmile "Schedule a Demo"): the chosen day and time; its message is optional too.
	$date = sanitize_text_field( wp_unslash( $_POST['demo_date'] ?? '' ) );
	$time = sanitize_text_field( wp_unslash( $_POST['demo_time'] ?? '' ) );
	$demo = 'demo' === $type ? trim( $date . ' ' . $time ) : '';
	$zone = sanitize_text_field( wp_unslash( $_POST['demo_zone'] ?? '' ) );

	$requires_consent = in_array( $type, array( 'message', 'offer' ), true );
	if ( '' === $name || ! is_email( $email )
		|| ( $requires_consent && '1' !== ( $_POST['consent'] ?? '' ) )
		|| ( 'demo' === $type && ( '' === $date || '' === $time ) )
		|| ( 'demo' !== $type && 'offer' !== $type && '' === $message ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $back ) );
		exit;
	}

	$to      = threeddx_form_recipients();
	$subject = $demo
		/* translators: %s: sender name. */
		? sprintf( __( 'New demo request from %s', 'threeddx' ), $name )
		/* translators: %s: sender name. */
		: sprintf( __( 'New website message from %s', 'threeddx' ), $name );
	$body    = implode(
		"\n",
		array(
			__( 'Name:', 'threeddx' ) . ' ' . $name,
			__( 'Email:', 'threeddx' ) . ' ' . $email,
			__( 'Phone:', 'threeddx' ) . ' ' . $phone,
			__( 'Practice:', 'threeddx' ) . ' ' . $practice,
			__( 'Offer:', 'threeddx' ) . ' ' . $offer,
			__( 'Demo:', 'threeddx' ) . ' ' . $demo . ( $zone ? ' (' . $zone . ')' : '' ),
			'',
			$message,
			'',
			__( 'Sent from:', 'threeddx' ) . ' ' . $back,
		)
	);
	$sent = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	wp_safe_redirect( add_query_arg( 'contact', $sent ? 'sent' : 'error', $back ) );
	exit;
}
add_action( 'admin_post_threeddx_contact', 'threeddx_handle_contact_form' );
add_action( 'admin_post_nopriv_threeddx_contact', 'threeddx_handle_contact_form' );

/**
 * The addresses every form submission goes to: the "Form Recipients" option,
 * or the administration email when it is empty.
 *
 * @return string[]
 */
function threeddx_form_recipients() {
	$list = array_filter( array_map( 'trim', explode( ',', (string) get_option( 'threeddx_contact_recipient' ) ) ), 'is_email' );
	return $list ? array_values( $list ) : array( get_option( 'admin_email' ) );
}

/**
 * Keeps only valid addresses, comma-separated.
 *
 * @param string $value Raw option value.
 * @return string
 */
function threeddx_sanitize_recipients( $value ) {
	$list = array_filter( array_map( 'sanitize_email', explode( ',', (string) $value ) ), 'is_email' );
	return implode( ', ', array_unique( $list ) );
}

/**
 * "Form Recipients" on Settings > General.
 */
add_action(
	'admin_init',
	function () {
		register_setting( 'general', 'threeddx_contact_recipient', array( 'type' => 'string', 'sanitize_callback' => 'threeddx_sanitize_recipients' ) );
		add_settings_field(
			'threeddx_contact_recipient',
			__( 'Form Recipients', 'threeddx' ),
			function () {
				printf( '<input type="text" class="large-text" name="threeddx_contact_recipient" value="%s" placeholder="%s"><p class="description">%s</p>', esc_attr( get_option( 'threeddx_contact_recipient' ) ), esc_attr( get_option( 'admin_email' ) ), esc_html__( 'Who receives the Contact Us, Promotions "Claim an Offer" and iSmile demo request forms. Separate addresses with commas. Empty: the administration email address.', 'threeddx' ) );
			},
			'general'
		);
	}
);

/**
 * "You're scheduled!" overlay (Aia, 2026-12-16, design "Overlay · Form Success · Booking").
 * Opens after a booking: when the iSmile "Schedule a Demo" form comes back sent
 * (?contact=sent&via=demo), or when an embedded Calendly widget reports
 * calendly.event_scheduled. Close, the X, the backdrop or Esc hide it.
 * The same overlay thanks visitors for the Contact Us and Promotions "Claim an
 * offer" forms (?contact=sent), with Aia's message wording.
 */
function threeddx_booking_success_modal() {
	?>
	<div class="tdx-booked" data-booked hidden role="dialog" aria-modal="true" aria-labelledby="tdx-booked-title" aria-describedby="tdx-booked-text">
		<div class="tdx-booked__card">
			<button type="button" class="tdx-booked__x" data-booked-close aria-label="<?php esc_attr_e( 'Close', 'threeddx' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
			</button>
			<span class="tdx-booked__badge" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.25" stroke="currentColor" stroke-width="1.5"/><path d="m8.2 12.3 2.6 2.6 5-5.4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</span>
			<h2 class="tdx-booked__title" id="tdx-booked-title"><?php esc_html_e( "You're scheduled!", 'threeddx' ); ?></h2>
			<p class="tdx-booked__text" id="tdx-booked-text"><?php esc_html_e( 'Your meeting is booked. A calendar invitation has been sent to your email.', 'threeddx' ); ?></p>
			<button type="button" class="tdx-booked__btn" data-booked-close><?php esc_html_e( 'Close', 'threeddx' ); ?></button>
		</div>
	</div>
	<style>
		.tdx-booked { position: fixed; inset: 0; z-index: 100000; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(0, 0, 0, 0.6); }
		.tdx-booked[hidden] { display: none; }
		.tdx-booked__card { position: relative; display: flex; width: 100%; max-width: 560px; flex-direction: column; align-items: center; gap: 0; padding: 48px 40px 40px; border-radius: 28px; background: #fff; text-align: center; box-shadow: 0 32px 64px rgba(3, 20, 31, 0.35); }
		.tdx-booked__x { position: absolute; top: 24px; right: 24px; display: flex; width: 32px; height: 32px; align-items: center; justify-content: center; color: #0e2a38; background: none; border: 0; cursor: pointer; }
		.tdx-booked__x svg { width: 24px; height: 24px; }
		.tdx-booked__badge { display: flex; width: 78px; height: 78px; align-items: center; justify-content: center; border-radius: 50%; background: #e1f1f9; color: #2f9fd6; }
		.tdx-booked__badge svg { width: 36px; height: 36px; }
		.tdx-booked__title { margin-top: 28px; color: #0e2a38; font-size: 26px; font-weight: 700; line-height: 1.2; letter-spacing: -0.26px; }
		.tdx-booked__text { max-width: 460px; margin-top: 24px; color: #1f2f38; font-size: 16px; font-weight: 400; line-height: 1.6; }
		.tdx-booked__btn { margin-top: 40px; min-width: 172px; padding: 14px 40px; border: 0; border-radius: 999px; background: #e57936; color: #fff; font-size: 16px; font-weight: 500; line-height: 1.4; cursor: pointer; transition: background-color 0.2s ease; }
		.tdx-booked__btn:hover { background: #d0682a; }
		@media (max-width: 480px) { .tdx-booked__card { padding: 44px 24px 28px; } .tdx-booked__title { font-size: 22px; } .tdx-booked__text { font-size: 15px; } }
	</style>
	<script>
	( function () {
		var modal = document.querySelector( '[data-booked]' );
		if ( ! modal ) {
			return;
		}
		var last = null;
		var texts = {
			booked: [ <?php echo wp_json_encode( __( "You're scheduled!", 'threeddx' ) ); ?>, <?php echo wp_json_encode( __( 'Your meeting is booked. A calendar invitation has been sent to your email.', 'threeddx' ) ); ?> ],
			request: [ <?php echo wp_json_encode( __( 'Demo request sent', 'threeddx' ) ); ?>, <?php echo wp_json_encode( __( 'Your time is pending. We will confirm availability by email.', 'threeddx' ) ); ?> ],
			message: [ <?php echo wp_json_encode( __( 'Thank you! Your message has been sent.', 'threeddx' ) ); ?>, <?php echo wp_json_encode( __( 'Our team will get back to you as soon as possible.', 'threeddx' ) ); ?> ]
		};
		function open( kind ) {
			var t = texts[ kind ] || texts.message;
			modal.querySelector( '.tdx-booked__title' ).textContent = t[0];
			modal.querySelector( '.tdx-booked__text' ).textContent = t[1];
			last = document.activeElement;
			modal.hidden = false;
			document.documentElement.style.overflow = 'hidden';
			modal.querySelector( '.tdx-booked__btn' ).focus();
		}
		function close() {
			modal.hidden = true;
			document.documentElement.style.overflow = '';
			if ( last && last.focus ) {
				last.focus();
			}
		}
		modal.querySelectorAll( '[data-booked-close]' ).forEach( function ( b ) { b.addEventListener( 'click', close ); } );
		modal.addEventListener( 'click', function ( e ) { if ( e.target === modal ) { close(); } } );
		document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key && ! modal.hidden ) { close(); } } );

		// A form came back sent (iSmile demo, Contact Us, Claim an offer): show the
		// overlay once, drop the no-JS thank-you line, then tidy the address.
		var q = new URLSearchParams( location.search );
		if ( 'sent' === q.get( 'contact' ) ) {
			open( 'demo' === q.get( 'via' ) ? 'request' : 'message' );
			document.querySelectorAll( 'p[role=status]' ).forEach( function ( line ) {
				if ( /^\s*Thank/.test( line.textContent ) ) {
					line.remove();
				}
			} );
			q.delete( 'contact' );
			q.delete( 'via' );
			history.replaceState( null, '', location.pathname + ( q.toString() ? '?' + q : '' ) + location.hash );
		}
		// An embedded Calendly widget finished a booking.
		window.addEventListener( 'message', function ( e ) {
			if ( /(^|\.)calendly\.com$/.test( ( e.origin || '' ).replace( /^https?:\/\//, '' ) ) && e.data && 'calendly.event_scheduled' === e.data.event ) {
				open( 'booked' );
			}
		} );
	}() );
	</script>
	<?php
}
add_action( 'wp_footer', 'threeddx_booking_success_modal', 30 );

/**
 * Real Calendly times for the iSmile "Schedule a Demo" card (Aia, 18 Dec): GET
 * /wp-json/threeddx/v1/calendly-slots?url=<calendly event link>&start=YYYY-MM-DD&end=YYYY-MM-DD.
 * Reads the event's open times from Calendly's public booking endpoints (the
 * same ones its own booking page uses; there is no CORS, so the server asks),
 * in Eastern Time, cached for 5 minutes. Returns { "days": { "YYYY-MM-DD": [ ISO start, ... ] } }.
 * The card then opens Calendly straight on the chosen slot's details step. If
 * Calendly changes or is down, the card falls back to its own time list.
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'threeddx/v1',
			'/calendly-slots',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => 'threeddx_calendly_slots',
			)
		);
	}
);

/**
 * REST callback for threeddx/v1/calendly-slots.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function threeddx_calendly_slots( $request ) {
	$parts = wp_parse_url( (string) $request->get_param( 'url' ) );
	$path  = array_values( array_filter( explode( '/', $parts['path'] ?? '' ) ) );
	$day   = '/^\d{4}-\d{2}-\d{2}$/';
	$start = (string) $request->get_param( 'start' );
	$end   = (string) $request->get_param( 'end' );
	if ( 'calendly.com' !== ( $parts['host'] ?? '' ) || count( $path ) < 2 || ! preg_match( $day, $start ) || ! preg_match( $day, $end ) ) {
		return new WP_Error( 'bad_request', 'Bad request', array( 'status' => 400 ) );
	}
	$profile = sanitize_title( $path[0] );
	$event   = sanitize_title( $path[1] );
	$key     = 'threeddx_cal_' . md5( $profile . $event . $start . $end );
	$out     = get_transient( $key );
	if ( false === $out ) {
		$api  = 'https://calendly.com/api/booking/event_types/';
		$res  = wp_remote_get( $api . 'lookup?' . http_build_query( array( 'event_type_slug' => $event, 'profile_slug' => $profile ) ), array( 'timeout' => 8 ) );
		$uuid = json_decode( wp_remote_retrieve_body( $res ), true )['uuid'] ?? '';
		if ( ! $uuid ) {
			return new WP_Error( 'unavailable', 'Calendly unavailable', array( 'status' => 502 ) );
		}
		$res  = wp_remote_get( $api . rawurlencode( $uuid ) . '/calendar/range?' . http_build_query( array( 'timezone' => 'America/New_York', 'diagnostics' => 'false', 'range_start' => $start, 'range_end' => $end ) ), array( 'timeout' => 8 ) );
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! isset( $data['days'] ) ) {
			return new WP_Error( 'unavailable', 'Calendly unavailable', array( 'status' => 502 ) );
		}
		$out = array( 'days' => array() );
		foreach ( $data['days'] as $d ) {
			$spots = array();
			foreach ( (array) ( $d['spots'] ?? array() ) as $s ) {
				if ( 'available' === ( $s['status'] ?? '' ) && ! empty( $s['start_time'] ) ) {
					$spots[] = $s['start_time'];
				}
			}
			if ( $spots ) {
				$out['days'][ $d['date'] ] = $spots;
			}
		}
		set_transient( $key, $out, 5 * MINUTE_IN_SECONDS );
	}
	return rest_ensure_response( $out );
}
