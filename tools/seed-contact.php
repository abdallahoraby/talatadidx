<?php
/**
 * Seeds the "Contact Us" page (Figma 9931:11066, the final frame 9931:11067) at /contact-us/ and points
 * the "Contact Us" menu item at it. Run with:
 *   docker cp tools/seed-lib.php threeddx_app:/tmp/ && docker cp tools/seed-contact.php threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/seed-contact.php
 * Idempotent. "Go to 3DDX Connect" points at "#" until the portal address is given.
 */

require_once __DIR__ . '/seed-lib.php';

$f    = 'batch4/contact/';
$band = fn( $top, $bottom ) => array( 'band_top' => $top, 'band_bottom' => $bottom );

$rows = array(
	array(
		'acf_fc_layout'    => 'cards_centered-hero',
		'label'            => 'Contact Us',
		'heading'          => "Let's Talk About Your Next Case",
		'text'             => 'Our team is here to help with case submissions, workflow questions, and everything in between.',
		'background_image' => seed_media( $f . 'hero.jpg', 'Dental lab workstation' ),
	),
	array(
		'acf_fc_layout' => 'cards_contact-form',
		'layout'        => 'stacked', // Figma 9931:11393 (updated 25 Nov): full-width form, cards in a row below.
		'title'         => 'Send Us a Message',
		'intro'         => 'Fill out the form and our team will get back to you within one business day.',
		'button_label'  => 'Send Message',
		'image'         => '',
		'items'         => array(
			array( 'icon' => 'phone', 'label' => 'Call Us', 'value' => "617-820-5279\nToll-Free: 1-866-834-7925", 'link' => 'tel:6178205279' ),
			array( 'icon' => 'mail', 'label' => 'Email Us', 'value' => 'info@3ddx.com', 'link' => 'mailto:info@3ddx.com' ),
			array( 'icon' => 'pin', 'label' => 'Visit Us', 'value' => '24 Denby Rd, Boston, MA 02134', 'link' => 'https://maps.google.com/?q=24+Denby+Rd,+Boston,+MA+02134' ),
			array( 'icon' => 'printer', 'label' => 'Fax', 'value' => '617-904-1853', 'link' => '' ),
		),
	) + $band( 96, 96 ),
	array(
		'acf_fc_layout'    => 'cards_cta-container',
		'layout_style'     => 'default',
		'badge_text'       => '',
		'title'            => 'Prefer to Start a Case Right Away?',
		'wide'             => 0,
		'medium'           => 0,
		'figma_padding'    => 0,
		'min_height'       => 551,
		'subheading'       => '',
		'description'      => 'Head to the 3DDX Connect portal and submit your case in minutes.',
		'text_color'       => 'light',
		'button'           => array( 'link' => seed_link( 'Go to 3DDX Connect', '#' ), 'style' => 'primary', 'icon' => 'none' ),
		'secondary_button' => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'tertiary_button'  => array( 'link' => '', 'style' => 'outline', 'icon' => 'none' ),
		'bg_image'         => seed_media( $f . 'cta-bg.jpg' ),
		'corner_rounding'  => 'none',
	) + $band( 0, 96 ),
);

seed_page(
	'contact-us',
	'Contact Us',
	$rows,
	'Contact 3DDX: Case Submissions & Workflow Questions | 3DDX',
	'Talk to the 3DDX team about your next case: send a message, call 617-820-5279, email info@3ddx.com or visit us at 24 Denby Rd, Boston.'
);

foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any' ) ) as $item ) {
	if ( 'Contact Us' === $item->post_title && '#' === get_post_meta( $item->ID, '_menu_item_url', true ) && ( $page = get_page_by_path( 'contact-us' ) ) ) {
		update_post_meta( $item->ID, '_menu_item_type', 'post_type' );
		update_post_meta( $item->ID, '_menu_item_object', 'page' );
		update_post_meta( $item->ID, '_menu_item_object_id', $page->ID );
		update_post_meta( $item->ID, '_menu_item_url', '' );
		WP_CLI::log( "Contact Us menu item {$item->ID} -> /contact-us/" );
	}
}
