<?php
/**
 * Articles to Figma V5 "Magazine bands" (11106:15191), Aia 2026-12-18.
 *
 * One-off content update, run from wp-admin (Tools → Article V5 update) or
 * WP-CLI (tools/article-v5-2026-12-18.php):
 * 1. Imports the V5 photos (assets/figma-2026-12/article-v5/) into the Media
 *    Library once: the new article header photo and the 8 article photos.
 * 2. All-on-X Guide page: its text becomes the Figma V5 article, design V5,
 *    the new header photo, and "Continue exploring" + the closing banner as
 *    on the Article Template page.
 * 3. Article Template page (draws all posts): design V5, new header photo.
 * 4. The All-on-X post gets the same clean V5 text.
 *
 * Old values are kept in the option threeddx_article_v5_backup. Safe to run twice.
 *
 * @package threeddx
 */

/**
 * Import a theme asset into the Media Library once (matched by _hf_source).
 *
 * @param string $rel Path under assets/.
 * @param string $alt Alt text.
 * @param array  $log Log lines.
 * @return int Attachment id or 0.
 */
function threeddx_av5_import_media( $rel, $alt, &$log ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'any',
			'meta_key'    => '_hf_source', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $rel, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}
	$src = get_template_directory() . '/assets/' . $rel;
	if ( ! file_exists( $src ) ) {
		$log[] = "Missing file $rel";
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( basename( $src ) );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $src ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		$log[] = $rel . ': ' . $id->get_error_message();
		return 0;
	}
	update_post_meta( $id, '_hf_source', $rel );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	$log[] = "Imported $rel (media $id)";
	return (int) $id;
}

/**
 * Run the update.
 *
 * @param bool $guide_only Update only the canonical guide page.
 * @return array|WP_Error Log lines, or an error.
 */
function threeddx_article_v5_migrate( $guide_only = false ) {
	$log   = array();
	$media = function ( $rel, $alt ) use ( &$log ) {
		return threeddx_av5_import_media( $rel, $alt, $log );
	};
	$guide    = get_page_by_path( 'all-on-x-guide' );
	$template = get_page_by_path( 'article-template' );
	$post     = get_page_by_path( 'all-on-x-a-complete-guide-to-full-arch-guided-surgery', OBJECT, 'post' );

	// The Article Body must be row 1 on both pages (hero, body, grid, banner).
	foreach ( array( $guide, $template ) as $p ) {
		if ( ! $p ) {
			return new WP_Error( 'av5', 'Page missing (all-on-x-guide or article-template). Nothing was changed.' );
		}
		$rows = (array) get_post_meta( $p->ID, 'page_builder', true );
		if ( array( 'workflow_solution-hero', 'cards_article-body', 'cards_article-grid', 'cards_cta-container' ) !== array_values( $rows ) ) {
			return new WP_Error( 'av5', "Unexpected page builder rows on page {$p->ID}: " . implode( ', ', $rows ) . '. Nothing was changed.' );
		}
	}

	$dir    = 'figma-2026-12/article-v5/';
	$photos = array(
		'intro-panoramic.jpg'     => 'Panoramic X-ray of an edentulous arch before treatment',
		'guided-surgery-plan.jpg' => 'Guided implant plan on a CBCT cross-section',
		'workflow-waxup.jpg'      => 'Digital wax-up and implant plan for a full-arch case',
		'case-patient.jpg'        => 'Patient’s teeth before treatment',
		'case-step-1.jpg'         => 'Pin positioning and bone reduction guides fixed with pins',
		'case-step-2.jpg'         => 'Arch after extractions and bone reduction',
		'case-step-3.jpg'         => 'Implant placement through the implant surgical guide',
		'case-step-4.jpg'         => 'Multi-unit abutments seated on the six implants',
	);
	$ids = array();
	foreach ( $photos as $file => $alt ) {
		if ( 'guided-surgery-plan.jpg' === $file ) {
			$ids[ $file ] = $media( 'figma-2026-12/photos/guided-surgery-solutions-validate.jpg', 'Clinician reviewing a full-arch guided implant plan' );
		} else {
			$ids[ $file ] = $media( $dir . $file, $alt );
		}
	}
	$hero = $media( $dir . 'hero.jpg', '' );
	if ( $guide_only && ( ! $hero || in_array( 0, $ids, true ) ) ) {
		return new WP_Error( 'av5', 'Article media could not be imported. The guide content was not changed.' );
	}

	$html = file_get_contents( get_template_directory() . '/assets/' . $dir . 'all-on-x-guide.html' );
	$html = preg_replace_callback(
		'/\{img:([^|}]+)\|([^}]*)\}/',
		function ( $m ) use ( $ids ) {
			$id  = $ids[ $m[1] ] ?? 0;
			$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
			return '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $m[2] ) . '" class="wp-image-' . (int) $id . '">';
		},
		$html
	);

	$backup = get_option( 'threeddx_article_v5_backup', array() );

	/**
	 * Keep the old value once, then write the new one.
	 */
	$set_meta = function ( $post_id, $key, $value ) use ( &$backup ) {
		if ( ! isset( $backup[ $post_id ]['meta'][ $key ] ) ) {
			$backup[ $post_id ]['meta'][ $key ] = get_post_meta( $post_id, $key, true );
		}
		update_post_meta( $post_id, $key, $value );
	};
	$set_content = function ( $post_id, $content ) use ( &$backup ) {
		if ( ! isset( $backup[ $post_id ]['content'] ) ) {
			$backup[ $post_id ]['content'] = get_post_field( 'post_content', $post_id );
		}
		wp_update_post( array( 'ID' => $post_id, 'post_content' => $content ) );
	};

	// 2. All-on-X Guide page.
	$set_content( $guide->ID, $html );
	$set_meta( $guide->ID, 'page_builder_1_design', 'v5' );
	// The old demo lead ('A practical guide to ...') is not in Figma: the article's first paragraph is the lead.
	$set_meta( $guide->ID, 'page_builder_1_lead', '' );
	if ( $hero ) {
		$set_meta( $guide->ID, 'page_builder_0_background_image', $hero );
	}
	// Rows 2 and 3 as on the Article Template (every key, the ACF field-key references too).
	global $wpdb;
	$keys = $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key REGEXP '^_?page_builder_[23]_'", $template->ID ) );
	$old  = $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key REGEXP '^_?page_builder_[23]_'", $guide->ID ) );
	foreach ( array_diff( $old, $keys ) as $k ) {
		if ( ! isset( $backup[ $guide->ID ]['meta'][ $k ] ) ) {
			$backup[ $guide->ID ]['meta'][ $k ] = get_post_meta( $guide->ID, $k, true );
		}
		delete_post_meta( $guide->ID, $k );
	}
	foreach ( $keys as $k ) {
		$set_meta( $guide->ID, $k, get_post_meta( $template->ID, $k, true ) );
	}
	$log[] = ( "All-on-X Guide page {$guide->ID}: V5 text, design, header photo, rows 2-3 from the Article Template." );
	if ( $guide_only ) {
		update_option( 'threeddx_article_v5_backup', $backup, false );
		return $log;
	}

	// 3. Article Template.
	$set_meta( $template->ID, 'page_builder_1_design', 'v5' );
	if ( $hero ) {
		$set_meta( $template->ID, 'page_builder_0_background_image', $hero );
	}
	$log[] = ( "Article Template {$template->ID}: design V5 and the new header photo (all posts)." );

	// 4. All-on-X post.
	if ( $post ) {
		$set_content( $post->ID, $html );
		$log[] = ( "All-on-X post {$post->ID}: V5 text." );
	}

	update_option( 'threeddx_article_v5_backup', $backup, false );
	update_option( 'threeddx_article_v5_done', time(), false );
	$log[] = 'Done. Previous values are in the option threeddx_article_v5_backup.';
	return $log;
}

/**
 * Tools → Article V5 update: one button for admins.
 */
add_action(
	'admin_menu',
	function () {
		add_management_page( '3DDX content updates', '3DDX content updates', 'manage_options', 'threeddx-article-v5', 'threeddx_article_v5_admin_page' );
	}
);

/**
 * The admin page.
 */
function threeddx_article_v5_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$jobs = array(
		'threeddx_mega_menu_1221_run' => array(
			'title' => 'Mega menu: Figma navigation content',
			'text'  => 'Updates Solutions and Learning Center menu items, descriptions, and featured product images and captions from Figma. Edit individual category images afterwards in Appearance > Menus.',
			'run'   => 'threeddx_mega_menu_2026_12_21',
			'done'  => 'threeddx_mega_menu_2026_12_21_done',
		),
		'threeddx_articles_1219_run' => array(
			'title' => 'Articles: Planning Implants Digitally on Webinars & Articles',
			'text'  => 'Puts "Planning Implants Digitally: Why It\'s a Must for Modern Dentistry" in the Learning and Education category (its label on the article) and adds its card to the Articles list on Webinars & Articles, in date order.',
			'run'   => 'threeddx_articles_2026_12_19',
			'done'  => 'threeddx_articles_2026_12_19_done',
		),
		'threeddx_av5_run' => array(
			'title' => 'Articles: Figma V5 design',
			'text'  => 'Switches the All-on-X Guide page, the Article Template (all blog posts) and the All-on-X post to the Figma V5 article design, and imports its 9 photos. Old values are saved first.',
			'run'   => 'threeddx_article_v5_migrate',
			'done'  => 'threeddx_article_v5_done',
		),
		'threeddx_ceo_run' => array(
			'title' => 'Education Hub: CEO Videos covers from YouTube',
			'text'  => 'Sets each CEO video\'s own YouTube thumbnail (saved in the theme, full size) as its cover. The 4th card gets the YouTube Short link and its thumbnail.',
			'run'   => 'threeddx_education_hub_ceo_2026_12_18',
			'done'  => 'threeddx_education_hub_ceo_2026_12_18_done',
		),
		'threeddx_media_run' => array(
			'title' => 'Restore missing images from the theme',
			'text'  => 'Finds images the Media Library lists but whose file is missing (broken pictures, e.g. the Education Hub CEO Videos), copies them back from the theme and rebuilds their sizes. Works 40 at a time: click again until it says Done.',
			'run'   => 'threeddx_restore_missing_media',
			'done'  => 'threeddx_restore_missing_media_done',
		),
		'threeddx_webinars_run' => array(
			'title' => 'Webinars & Articles: all 18 previous webinars',
			'text'  => 'Sets Previous Webinars to the 18 cards in the Figma design, updates the topic filters, descriptions and video links, imports the original covers for webinars 7–18, and corrects the artwork on the Zirconia vs. Acrylic article card.',
			'run'   => 'threeddx_webinars_2026_12_18',
			'done'  => 'threeddx_webinars_2026_12_18_done',
		),
	);
	echo '<div class="wrap"><h1>3DDX content updates</h1><p>One-off content updates. Each one is safe to run twice.</p>';
	foreach ( $jobs as $action => $job ) {
		echo '<div class="card" style="max-width:720px"><h2>' . esc_html( $job['title'] ) . '</h2>';
		if ( isset( $_POST[ $action ] ) && check_admin_referer( $action ) ) {
			$result = call_user_func( $job['run'] );
			if ( is_wp_error( $result ) ) {
				echo '<div class="notice notice-error inline"><p>' . esc_html( $result->get_error_message() ) . '</p></div>';
			} else {
				echo '<div class="notice notice-success inline"><p>Done.</p></div><ul>';
				foreach ( $result as $line ) {
					echo '<li>' . esc_html( $line ) . '</li>';
				}
				echo '</ul>';
			}
		}
		echo '<p>' . esc_html( $job['text'] ) . '</p>';
		$done = get_option( $job['done'] );
		if ( $done ) {
			echo '<p><strong>Last run:</strong> ' . esc_html( wp_date( 'j M Y, H:i', (int) $done ) ) . '</p>';
		}
		echo '<form method="post">';
		wp_nonce_field( $action );
		echo '<p><button class="button button-primary" name="' . esc_attr( $action ) . '" value="1">Run</button></p></form></div>';
	}
	echo '</div>';
}
