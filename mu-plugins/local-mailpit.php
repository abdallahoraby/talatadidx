<?php
/**
 * Plugin Name: Local Mailpit (dev only)
 * Description: On the local Docker site, sends every WordPress email to Mailpit
 * (http://localhost:8025) instead of the internet. Does nothing unless the
 * THREEDDX_SMTP_HOST environment variable is set (docker-compose.override.yml),
 * so it never affects the live site even if copied there.
 */

$threeddx_smtp_host = getenv( 'THREEDDX_SMTP_HOST' );

if ( $threeddx_smtp_host ) {
	add_action(
		'phpmailer_init',
		static function ( $phpmailer ) use ( $threeddx_smtp_host ) {
			$phpmailer->isSMTP();
			$phpmailer->Host        = $threeddx_smtp_host;
			$phpmailer->Port        = (int) ( getenv( 'THREEDDX_SMTP_PORT' ) ?: 1025 );
			$phpmailer->SMTPAuth    = false;
			$phpmailer->SMTPSecure  = '';
			$phpmailer->SMTPAutoTLS = false;
		}
	);

	// WordPress sends as wordpress@localhost here, which PHPMailer rejects
	// (no dot in the domain). Give local mail a valid sender instead.
	add_filter(
		'wp_mail_from',
		static function ( $from ) {
			return str_ends_with( $from, '@localhost' ) ? 'wordpress@3ddx.local' : $from;
		}
	);
}
