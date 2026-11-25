<?php
/**
 * Content changes from the full-site QA pass of 2026-11-25
 * (qa-review/qa-pass-full-site-2026-11-25.md). Run with:
 *   docker cp tools/fix-site-qa-2026-11-25.php threeddx_app:/tmp/ && docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/fix-site-qa-2026-11-25.php
 * (Git Bash: prefix with MSYS_NO_PATHCONV=1.) Idempotent. The seed scripts carry the same changes.
 *
 * - Text that differs from Figma (found by comparing every Figma text layer with the page text).
 * - Buttons that pointed at "#" but have a target in the Figma prototype (or an obvious page).
 *   "Start a … Case" buttons use the 3DDX Connect sign-in like every other page's case button
 *   (Figma's prototype sends them to Contact Us only because the portal isn't in the file).
 */

$portal  = 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in';
$contact = home_url( '/contact-us/' );

function sq_page( $slug ) {
	$p = get_page_by_path( $slug );
	if ( ! $p ) {
		WP_CLI::warning( "no page $slug" );
	}
	return $p ? $p->ID : 0;
}

/** Points every link field on the page titled $title whose URL is "#" or empty at $url. */
function sq_link( $slug, $title, $url ) {
	global $wpdb;
	$id = sq_page( $slug );
	if ( ! $id ) {
		return;
	}
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s AND meta_value LIKE %s", $id, 'page_builder%', '%' . $wpdb->esc_like( '"title";s:' . strlen( $title ) . ':"' . $title . '"' ) . '%' ) );
	$n    = 0;
	foreach ( $rows as $r ) {
		$v = maybe_unserialize( $r->meta_value );
		if ( is_array( $v ) && isset( $v['title'] ) && $v['title'] === $title && in_array( $v['url'] ?? '', array( '#', '' ), true ) ) {
			$v['url'] = $url;
			update_metadata_by_mid( 'post', $r->meta_id, $v );
			$n++;
		}
	}
	WP_CLI::log( sprintf( '%s: "%s" -> %s (%d field%s)', $slug, $title, $url, $n, 1 === $n ? '' : 's' ) );
}

/** Replaces a text in every page_builder meta value of a page (exact substring). */
function sq_text( $slug, $old, $new ) {
	global $wpdb;
	$id = sq_page( $slug );
	if ( ! $id ) {
		return;
	}
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s AND meta_value LIKE %s", $id, 'page_builder%', '%' . $wpdb->esc_like( $old ) . '%' ) );
	foreach ( $rows as $r ) {
		if ( is_serialized( $r->meta_value ) ) {
			continue;
		}
		update_metadata_by_mid( 'post', $r->meta_id, str_replace( $old, $new, $r->meta_value ) );
		WP_CLI::log( "$slug {$r->meta_key}: \"" . mb_substr( $old, 0, 50 ) . '" replaced' );
	}
	if ( ! $rows ) {
		WP_CLI::log( "$slug: \"" . mb_substr( $old, 0, 50 ) . '" not found (already applied?)' );
	}
}

// ---- Text (Figma copy) ----------------------------------------------------
sq_text( 'mobile-lab-support', 'available for practices located within approximately a 5-hour driving distance from our Boston, MA laboratory.', 'available for practices nationwide.' );
sq_text( 'home-final', 'restorative success to our users', 'restorative success to our users.' );
sq_text( 'home-final', 'restorative success to our users..', 'restorative success to our users.' );
sq_text( 'crowns-bridges', "Digital Smile Design (DSD).\n\n<strong>Available materials:</strong>\nPMMA, E.max, and Zirconia.", "Digital Smile Design (DSD).\n\n<strong>Available materials:</strong>\nPMMA, E.max, and Zirconia" );
sq_text( 'crowns-bridges', "Digital Smile Design (DSD).\r\n\r\n<strong>Available materials:</strong>\r\nPMMA, E.max, and Zirconia.", "Digital Smile Design (DSD).\r\n\r\n<strong>Available materials:</strong>\r\nPMMA, E.max, and Zirconia" );

// FAQ hero breadcrumb uses the › separator (Figma 10452:13728 "Home › FAQ").
$faq = sq_page( 'faq' );
if ( $faq ) {
	update_post_meta( $faq, 'page_builder_0_breadcrumb_sep', 'chevron' );
	update_post_meta( $faq, '_page_builder_0_breadcrumb_sep', 'field_sh_breadcrumb_sep' );
	WP_CLI::log( 'faq: breadcrumb separator -> chevron' );
}

// ---- Links ----------------------------------------------------------------
// Home (Final): hero buttons pointed at section anchors that don't exist on the page.
global $wpdb;
$home = sq_page( 'home-final' );
foreach ( array( '#what-we-do' => '/contact-us/', '#ways-to-work' => '/company/' ) as $old => $new ) {
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE 'page_builder%%' AND meta_value LIKE %s", $home, '%' . $wpdb->esc_like( '"' . $old . '"' ) . '%' ) );
	foreach ( $rows as $r ) {
		$v = maybe_unserialize( $r->meta_value );
		if ( is_array( $v ) && ( $v['url'] ?? '' ) === $old ) {
			$v['url'] = home_url( $new );
			update_metadata_by_mid( 'post', $r->meta_id, $v );
			WP_CLI::log( "home-final: $old -> $new" );
		}
	}
}
sq_link( 'home-final', 'View all FAQs', home_url( '/faq/' ) );
sq_link( 'home-final', 'Start your AI plan', home_url( '/3ddx-ai-planning/' ) );
sq_link( 'home-final', 'Connect with us', $contact );

sq_link( 'magnetix-guided-surgery', 'Start a Full-Arch Case', $portal );
sq_link( 'magnetix-guided-surgery', 'Book a Fine-Tuning Session', $contact );
sq_link( 'magnetix-guided-surgery', 'Schedule An Induction Session', $contact );
sq_link( 'magnetix-guided-surgery', 'Explore Photogrammetry Workflows', home_url( '/photogrammetry/' ) );

sq_link( 'photogrammetry', 'Start a Photogrammetry Case', $portal );
sq_link( 'photogrammetry', 'Pre-schedule Photogrammetery Design Services', $contact );

foreach ( array( 'crowns-bridges', 'implant-supported-restorations', 'night-guards-splints', 'veneers', 'removable-restorations' ) as $s ) {
	sq_link( $s, 'Request Digital Design Services', $contact );
	sq_link( $s, 'Request Digital Design Service', $contact );
	sq_link( $s, 'Explore Digital Design Services', home_url( '/digital-design-services/' ) );
	sq_link( $s, 'Schedule a restorative design review session', $contact );
}

sq_link( 'b2b-solutions', 'Start Your B2B Partnership', $contact );
sq_link( 'b2b-solutions', 'Submit a Case', $contact );

sq_link( 'all-on-x-guide', 'Start a Case', $portal );
sq_link( 'all-on-x-guide-long-form', 'Start a Case', $portal );
sq_link( 'all-on-x-guide', 'Check It Out', home_url( '/all-on-x-guide-long-form/' ) );
sq_link( 'all-on-x-guide-long-form', 'Check It Out', home_url( '/all-on-x-guide/' ) );
sq_link( 'webinars-articles', 'Check It Out', home_url( '/all-on-x-guide-long-form/' ) );
sq_link( 'workflow-hub', 'Get started now', home_url( '/all-on-x-guide-long-form/' ) );
sq_link( 'workflow-hub', 'Check More', home_url( '/all-on-x-guide-long-form/' ) );

// Shop / product buttons: Figma sends every one to Contact Us (no shop yet).
foreach ( array(
	'guided-surgery-kits'   => array( 'Shop 3DDX Kits', 'Shop the Straight guided Kit', 'Shop the Tapered guided Kit' ),
	'aox-kit'               => array( 'Shop the AOX Kit', 'Request Product Information' ),
	'3d-printing-solutions' => array( 'Shop 3D Printing Solutions', 'Shop All 3D Printers', 'Shop SprintRay Printers', 'Shop SprintRay Wash & Cure Units', 'Shop SprintRay Resins', 'Shop Shining 3D Printers', 'Shop Shining 3D Post-Processing', 'Shop Shining 3D Resins', 'Shop All Shining 3D Products', 'Contact Technical Support', 'Contact Us' ),
	'scanning-solutions'    => array( 'Shop Scanning Solutions', 'Shop Aoralscan Elite', 'Shop MetiSmile', 'Shop Scanning Products', 'Consult Before Purchase' ),
) as $s => $titles ) {
	foreach ( $titles as $t ) {
		sq_link( $s, $t, $contact );
	}
}

// ---- Layout ---------------------------------------------------------------
// "Why Work With 3DDX?" cards on Veneers and Implant-Supported: Figma's card text is
// 360px wide, so one description wrapped to a 4th line live (row +23px). "Hug text"
// gives the text Figma's width (padding-right 22px) and the rows match again.
foreach ( array( 'veneers', 'implant-supported-restorations' ) as $s ) {
	$id = sq_page( $s );
	foreach ( (array) get_post_meta( $id, 'page_builder', true ) as $i => $l ) {
		if ( 'cards_solutions-grid-section-with-icon' === $l ) {
			update_post_meta( $id, "page_builder_{$i}_hug_text", 1 );
			update_post_meta( $id, "_page_builder_{$i}_hug_text", 'field_solutions_icon_hug_text' );
			WP_CLI::log( "$s: icon cards row $i hug_text on" );
		}
	}
}

// ---- Links, second batch (Figma prototype targets) -------------------------
sq_link( 'home-final', 'Explore Restorations', home_url( '/restorative-solutions/' ) );
sq_link( 'home-final', 'Learn More', home_url( '/education-hub/' ) );
foreach ( array( 'Request Mobile Lab Support', 'Schedule a Mobile Lab Visit' ) as $t ) {
	sq_link( 'mobile-lab-support', $t, $contact );
}
foreach ( array( 'Shop Aoralscan Elf', 'Shop Aoralscan 3', 'Shop Aoralscan 3 Wireless' ) as $t ) {
	sq_link( 'scanning-solutions', $t, $contact );
}
sq_link( '3ddx-ai-planning', 'Book a Fine-Tuning Session', $contact );
sq_link( 'guided-surgery-solutions', 'Book a Fine-Tuning Session', $contact );
sq_link( 'chairside-assistance', 'Book Elite IPG Support', $contact );
sq_link( 'chairside-assistance', 'Request Chairside Assistance', $contact );
sq_link( 'contact-us', 'Go to 3DDX Connect', $portal );
// iSmile hero "Schedule a DEMO" scrolls to the Schedule a Demo band (Figma: scroll to it).
sq_link( 'ismile-clear-aligners', 'Schedule a DEMO', '#schedule-demo' );
// Webinars & Articles: the "All-on-X: A Complete Guide" card opens its article page.
$wa = sq_page( 'webinars-articles' );
foreach ( (array) get_post_meta( $wa, 'page_builder', true ) as $i => $l ) {
	for ( $j = 0; $j < 20; $j++ ) {
		if ( 0 === strpos( (string) get_post_meta( $wa, "page_builder_{$i}_articles_{$j}_title", true ), 'All-on-X: A Complete Guide' ) ) {
			$v = get_post_meta( $wa, "page_builder_{$i}_articles_{$j}_link", true );
			if ( is_array( $v ) && in_array( $v['url'] ?? '', array( '#', '' ), true ) ) {
				$v['url'] = home_url( '/all-on-x-guide/' );
				update_post_meta( $wa, "page_builder_{$i}_articles_{$j}_link", $v );
				WP_CLI::log( "webinars-articles: All-on-X guide card -> /all-on-x-guide/" );
			}
		}
	}
}
