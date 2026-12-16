<?php
/**
 * Contact form handler (Cards: Contact Form, template-parts/modules/cards/contact-form.php).
 *
 * The form posts to admin-post.php with action "threeddx_contact". The message
 * is emailed to the address in the "Contact Form Recipient" option (Settings >
 * General: threeddx_contact_recipient), falling back to the site admin email,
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

	if ( ! isset( $_POST['threeddx_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['threeddx_contact_nonce'] ) ), 'threeddx_contact' ) ) {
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
	$offer    = sanitize_text_field( wp_unslash( $_POST['offer'] ?? '' ) ); // Promo: Claim an Offer; its message is optional.
	// Demo Booking (iSmile "Schedule a Demo"): the chosen day and time; its message is optional too.
	$demo = trim( sanitize_text_field( wp_unslash( $_POST['demo_date'] ?? '' ) ) . ' ' . sanitize_text_field( wp_unslash( $_POST['demo_time'] ?? '' ) ) );
	$zone = sanitize_text_field( wp_unslash( $_POST['demo_zone'] ?? '' ) );

	if ( '' === $name || ! is_email( $email ) || ( '' === $message && '' === $offer && '' === $demo ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $back ) );
		exit;
	}

	$to      = get_option( 'threeddx_contact_recipient' ) ?: get_option( 'admin_email' );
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
 * "Contact Form Recipient" on Settings > General.
 */
add_action(
	'admin_init',
	function () {
		register_setting( 'general', 'threeddx_contact_recipient', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email' ) );
		add_settings_field(
			'threeddx_contact_recipient',
			__( 'Contact Form Recipient', 'threeddx' ),
			function () {
				printf( '<input type="email" class="regular-text" name="threeddx_contact_recipient" value="%s" placeholder="%s"><p class="description">%s</p>', esc_attr( get_option( 'threeddx_contact_recipient' ) ), esc_attr( get_option( 'admin_email' ) ), esc_html__( 'Where the Contact Us form sends messages. Empty: the administration email address.', 'threeddx' ) );
			},
			'general'
		);
	}
);
