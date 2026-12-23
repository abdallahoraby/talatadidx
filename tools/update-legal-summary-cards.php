<?php
/**
 * Replace placeholder text in the Privacy Policy and Terms and Conditions
 * summary cards using the existing 3DDX legal pages as reference.
 *
 * Run on the WordPress server:
 *   docker cp tools/update-legal-summary-cards.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root eval-file /tmp/update-legal-summary-cards.php
 * If WP-CLI is not installed, use:
 *   docker exec threeddx_app php /tmp/update-legal-summary-cards.php
 *
 * Only empty or Lorem ipsum card descriptions are updated.
 */

if ( ! defined( 'ABSPATH' ) ) {
	if ( 'cli' !== PHP_SAPI ) {
		exit;
	}
	require_once '/var/www/html/wp-load.php';
}

$summaries = array(
	'privacy-policy'       => array(
		'Information We Collect' => 'We collect contact, account, payment and device information, as well as health information needed to provide our services.',
		'Data Security'           => 'We use physical, technical and organizational safeguards to protect personal information and retain it where lawfully required.',
		'Your Rights'             => 'You may request access, corrections or deletion of your personal information, subject to applicable law.',
	),
	'terms-and-conditions' => array(
		'Use of Services'         => 'Use our website for personal or internal business purposes in accordance with our Terms of Use and applicable laws.',
		'Orders & Payments'       => 'Order services through 3DDX Connect and purchase products through the 3DDX Product Shop.',
		'Limitation of Liability' => 'Our Terms of Use describe the limits of liability associated with using the website, subject to applicable law.',
	),
);

foreach ( $summaries as $slug => $copy ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		echo "Warning: Page not found: $slug\n";
		continue;
	}

	$rows    = get_field( 'page_builder', $page->ID ) ?: array();
	$matched = array();
	foreach ( $rows as $row_index => $row ) {
		if ( 'cards_reason-grid' !== $row['acf_fc_layout'] ) {
			continue;
		}
		foreach ( $row['cards'] as $card_index => $card ) {
			$title = $card['title'];
			if ( ! isset( $copy[ $title ] ) ) {
				continue;
			}

			$matched[] = $title;
			if ( ! empty( trim( $card['text'] ) ) && false === stripos( $card['text'], 'Lorem ipsum' ) ) {
				echo "$slug: $title already contains content.\n";
				continue;
			}

			// Store only the card text, preserving all other Page Builder fields.
			$key = "page_builder_{$row_index}_cards_{$card_index}_text";
			update_post_meta( $page->ID, $key, $copy[ $title ] );
			if ( get_post_meta( $page->ID, $key, true ) !== $copy[ $title ] ) {
				fwrite( STDERR, "Could not update $slug: $title\n" );
				exit( 1 );
			}
			echo "$slug: updated $title.\n";
		}
	}

	foreach ( array_diff( array_keys( $copy ), $matched ) as $title ) {
		echo "Warning: $slug: card not found: $title\n";
	}
}

echo "Legal summary card update complete.\n";
