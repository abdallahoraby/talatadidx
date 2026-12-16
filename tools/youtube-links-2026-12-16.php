<?php
/**
 * Video links from the 3DDX YouTube channel (youtube.com/@3ddiagnostix654),
 * Aia 2026-12-16. Any video row on any page whose title matches a channel
 * video's title (case and punctuation ignored, the channel's " | ..." suffix
 * optional) and whose link is empty or "#" gets that video. Rows that already
 * have a link are left alone. Idempotent.
 * Run: wp --user=1 eval-file tools/youtube-links-2026-12-16.php
 */
global $wpdb;
$channel = array(
	'AFKz37pjAIE' => 'How to upload a case on iSmile Portal',
	'F2R20m9WN9Q' => '3DDX AI™ Planning | Complete Step-by-Step Guide to Case Submission & Review',
	'zr6TX9EcINg' => 'The Complete Restorative Journey for Full-Arch Implants | From AOX Surgery to Final Zirconia',
	'wcBaLkRhegU' => 'MAGNETiX™ GFMR Fully Guided Digital Surgical & Restorative Full-Arch Reconstruction',
	'teFwA2WYmiM' => 'Single Implant Planning Masterclass | Surgical Guide & Screw-Retained Restoration Workflow',
	'BuSQ2FZU7Sk' => 'CAD, GUIDES, & PHOTOGRAMMETRY | Digital-Driven Stackable Workflow for Full-Arch Implant Success',
	'x_CmUlV7mOY' => 'Fully Guided Digital Surgical & Restorative Full-Arch Reconstruction - By Dr. Michael A. Pikos',
	'lgNsYmKIYXE' => 'Utilizing OPTISPLINT® for All-on-X Restoration Records (GFMP – FMP) | 3DDX Digital Workflow',
	'fR-ICZ-JwJw' => 'Shining 3D’s Aoralscan Elite & 3DDX’s Digital Workflow For Immediate All-on-X Temporization',
	'u5BbBWXGZUk' => 'Achieving Optimal Tissue Stability with Socket Shielding and Surgical Guides',
	'kGu9_i4M5do' => 'MagnetiX™ Stackable Guides & PMMA | Hands-On Digital Surgery Tutorial',
	'd9LoNrryai4' => 'How to Create a Final Restoration Order on Your 3DDX Connect Account | Step-by-Step Tutorial',
	'9gO8oVZ2f9I' => 'How to Create a Standalone Order VS Adding to an Existing Order | Step-by-Step Upload Tutorial',
	'g5YlqmP0ogA' => 'How to Create a Temporary Restoration Order with 3DDX | Step-by-Step Upload Tutorial',
	'sMQC--oshoA' => 'How to Submit an iSmile Case on 3DDX Connect | Step-by-Step Workflow',
	'oRAy1bZ3qFs' => 'How to Create a Radiology Report Order with 3DDX | Step-by-Step Workflow',
	'hge5fRmISY8' => 'How to Create a Fully Guided Case Order on Your 3DDX Connect Account | Step-by-Step Workflow',
	'GIXv79Y9QsU' => 'How to Add Account/Billing Details on 3DDX Connect | Step-by-Step Upload Tutorial',
	'ptrREBunB18' => 'From A Scan to A Plan | 3DDX Step-by-Step Treatment Planning Guide',
	'y3pryghElQM' => 'Why 3D Diagnostix Is Trusted by Dental Professionals Worldwide',
	'J7p_DccBX1o' => 'Complete Workflow for Placement of 5 Maxillary Implants Using 3DDX Guided Surgical Kit',
	'v7jfN0VQX8g' => 'Understanding the Magnetix Design Technology - Guardian CE Webinar III',
	'Vyqh5OBff70' => 'Give Your Patients a Perfectly Straight Smile',
	'ayhHjEwAmO4' => 'LIVE Full Arch Case Planning',
	'6oxFG3FE1qA' => 'Introduction to Surgical Guides and Implant Case Planning',
	'ZjozSQ9TYxY' => 'Dr.Todd Engel sharing his experience with 3D Diagnostix',
	'rPdaU2jhN0Y' => 'Advanced CAD Technology and Full Mouth Rehabilitation - by Dr. Todd Engel, DDS, May 5th, 2022',
	'UicjqGdpcXQ' => 'Orthodontic Aligner Case Planning - by Dr. Ahmad Mostafa BDS , MSC - April 14 , 2022',
	'R3XaPe7JoJc' => "Dr Kaufman's Testimonial on 3D Diagnostix",
	'OQVn_Kv1bHw' => 'iSmile Clear Ortho Aligners',
);
$norm = static fn( $s ) => trim( preg_replace( '/[^a-z0-9]+/', ' ', strtolower( html_entity_decode( wp_strip_all_tags( (string) $s ) ) ) ) );
$keys = array();
foreach ( $channel as $id => $t ) {
	$keys[ $norm( $t ) ] = $id;
	$keys[ $norm( explode( ' | ', $t )[0] ) ] = $id; // Title without the channel's suffix.
}
// Short card titles (Workflow Hub's 3DDX Connect cards) for the same tutorials.
$aliases = array(
	'Fully Guided Case Order'      => 'hge5fRmISY8',
	'Add Account / Billing Details' => 'GIXv79Y9QsU',
	'Radiology Report Order'       => 'oRAy1bZ3qFs',
	'Submit an iSmile Case'        => 'sMQC--oshoA',
	'Understanding the MagnetiX Design Technology' => 'v7jfN0VQX8g',
);
// The channel has three Shorts named like the Education Hub CEO cards: one each, in order.
$repeated = array( 'ALL-ON-X: Case Acceptance & Common Failure Reasons' => array( '1abYZUvbj8w', 'umWAbtWAOw4', 'poRiPk9VoSM' ) );
$used     = array();
foreach ( $aliases as $t => $id ) {
	$keys[ $norm( $t ) ] = $id;
}
$done = 0;
// Video rows: a "title" sub field next to an empty "link" (or video_url) sub field.
$titles = $wpdb->get_results( "SELECT m.post_id, m.meta_key, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE p.post_type IN ('page','post') AND p.post_status IN ('publish','private') AND m.meta_key LIKE 'page\\_builder\\_%\\_title'" );
foreach ( $titles as $t ) {
	$base  = substr( $t->meta_key, 0, -strlen( 'title' ) );
	$title = $t->meta_value;
	// A feature row splits its title in two (title + subtitle).
	$sub = get_post_meta( $t->post_id, $base . 'subtitle', true );
	$id  = $keys[ $norm( $title ) ] ?? ( $sub ? ( $keys[ $norm( $title . ' ' . $sub ) ] ?? null ) : null );
	foreach ( $repeated as $rt => $ids ) {
		if ( $norm( $rt ) === $norm( $title ) ) {
			$id = null;
			foreach ( $ids as $cand ) {
				if ( empty( $used[ $t->post_id . $cand ] ) ) {
					$id = $cand;
					break;
				}
			}
		}
	}
	if ( ! $id ) {
		continue;
	}
	$url = 'https://www.youtube.com/watch?v=' . $id;
	foreach ( array( 'link', 'video_url', 'video' ) as $f ) {
		if ( ! metadata_exists( 'post', $t->post_id, $base . $f ) ) {
			continue;
		}
		$v   = get_post_meta( $t->post_id, $base . $f, true );
		$cur = is_array( $v ) ? ( $v['url'] ?? '' ) : (string) $v;
		if ( '' !== trim( $cur ) && '#' !== trim( $cur ) ) {
			if ( preg_match( '/[?&]v=([\w-]{11})|youtu\.be\/([\w-]{11})|shorts\/([\w-]{11})/', $cur, $m ) ) {
				$used[ $t->post_id . ( $m[1] ?: ( $m[2] ?: $m[3] ) ) ] = true;
			}
			break;
		}
		$used[ $t->post_id . $id ] = true;
		$new = is_array( $v ) ? array_merge( $v, array( 'url' => $url, 'target' => '_blank' ) ) : $url;
		update_post_meta( $t->post_id, $base . $f, $new );
		WP_CLI::log( get_post_field( 'post_name', $t->post_id ) . ": $title -> $url" );
		$done++;
		break;
	}
}
wp_cache_flush();
WP_CLI::log( "$done video link(s) filled" );
