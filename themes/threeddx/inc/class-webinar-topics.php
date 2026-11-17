<?php
/**
 * Webinar Library categories (Cards: Webinar Library, cards_webinar-library).
 *
 * Each webinar picks the categories it is listed under from a checkbox list
 * built from the topic tabs on the same page, so the editor never has to type
 * a tab name. The tabs come from the page's saved "Topic Tabs" rows; a newly
 * added tab shows up here once the page is saved.
 *
 * @package threeddx
 */

add_filter(
	'acf/load_field/key=field_webinar_library_webinar_topics',
	function ( $field ) {
		$post_id = 0;
		if ( is_admin() ) {
			$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : ( isset( $_POST['post_ID'] ) ? (int) $_POST['post_ID'] : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
		}
		if ( ! $post_id ) {
			$post_id = (int) get_the_ID();
		}
		$choices = array();
		if ( $post_id ) {
			foreach ( (array) get_post_meta( $post_id ) as $key => $values ) {
				if ( preg_match( '/^page_builder_\d+_topics_\d+_name$/', $key ) && '' !== trim( (string) $values[0] ) ) {
					$name             = trim( (string) $values[0] );
					$choices[ $name ] = $name;
				}
			}
		}
		$field['choices'] = $choices;
		if ( ! $choices ) {
			$field['instructions'] = __( 'Add topic tabs above and save the page; they then appear here to tick.', 'threeddx' );
		}
		return $field;
	}
);
