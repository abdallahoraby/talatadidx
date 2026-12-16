<?php
/**
 * Fills placeholders with what the old live site (https://www.3ddx.com, crawled 2026-12-16) already has
 * (Aia, 2026-12-16: "take any missed links or content from the old site"). Run with:
 *   docker cp tools/fill-from-old-site-2026-12-16.php threeddx_app:/tmp/ ; docker cp tools/old-site-legal.json threeddx_app:/tmp/
 *   docker exec threeddx_app wp --allow-root --user=1 eval-file /tmp/fill-from-old-site-2026-12-16.php
 * Idempotent. Only placeholders change; layouts stay as in Figma.
 *
 * - Privacy Policy and Terms and Conditions: the old site's text (tools/old-site-legal.json, from
 *   /privacy-policy/ and /terms-of-service/). License has no page on the old site and stays Lorem ipsum.
 * - Footer and top-bar socials: Facebook, X, YouTube, Instagram from the old site footer. The old site has
 *   no LinkedIn or TikTok, so those stay "#" (the icons stay, as in Figma).
 * - "Join fine-tune" (top bar): the old site's Fine-Tune booking link (calendly.com/3ddx-ft).
 * - Mega menu "Shop": the old site's PRODUCT SHOP (shop.3ddx.com).
 * - "My account" and every "Start a ... Case" button: the old site's ORDER SERVICES address
 *   (3ddiagnostix.com/newconnect-ui/), which answers 200; /newconnect-ui/auth/sign-in answers 404.
 * - Webinars & Articles: video links matched by YouTube title (oEmbed) to the old /company/webinars/ page.
 */

// 1. Legal text.
$legal = json_decode( file_get_contents( __DIR__ . '/old-site-legal.json' ), true );
foreach ( array( 'privacy-policy' => array( 'privacy', true ), 'terms-and-conditions' => array( 'terms', false ) ) as $slug => $cfg ) {
	$page = get_page_by_path( $slug );
	$rows = get_field( 'page_builder', $page->ID );
	foreach ( $rows as &$row ) {
		if ( 'cards_legal-body' !== $row['acf_fc_layout'] ) {
			continue;
		}
		$row['sections'] = array();
		foreach ( $legal[ $cfg[0] ] as $i => $s ) {
			$row['sections'][] = array(
				'heading'   => $cfg[1] ? ( $i + 1 ) . '. ' . $s['heading'] : $s['heading'],
				'toc_label' => '',
				'text'      => $s['text'],
			);
		}
	}
	unset( $row );
	update_field( 'page_builder', $rows, $page->ID );
	WP_CLI::log( "$slug: " . count( $legal[ $cfg[0] ] ) . ' sections from the old site' );
}

// 2. Socials (footer: Figma order linkedin, facebook, x, youtube, instagram, tiktok; top bar: linkedin, x, youtube, instagram).
$real = array(
	'linkedin'  => 'https://www.linkedin.com/company/3d-diagnostix/', // From Aia, 2026-12-16.
	'facebook'  => 'https://www.facebook.com/3D.Diagnostix/',
	'x'         => 'https://x.com/3ddx_3ddx',
	'youtube'   => 'https://www.youtube.com/channel/UCK34ASlbOEhpIIkjGCTdoqQ',
	'instagram' => 'https://www.instagram.com/3ddx_3ddx',
);
$rows_for = fn( $platforms ) => array_map( fn( $p ) => array( 'platform' => $p, 'url' => $real[ $p ] ?? '#' ), $platforms );
update_field( 'social_links', $rows_for( array( 'linkedin', 'facebook', 'x', 'youtube', 'instagram', 'tiktok' ) ), 'option' );
update_field( 'utility_socials', $rows_for( array( 'linkedin', 'x', 'youtube', 'instagram' ) ), 'option' );
WP_CLI::log( 'Socials set (LinkedIn and TikTok stay #)' );

// 3. Top-bar links (same four as the template defaults; only Join fine-tune gets a target).
update_field(
	'utility_links',
	array(
		array( 'icon' => 'mail', 'label' => 'Remote access', 'url' => '#' ),
		array( 'icon' => 'route', 'label' => 'Join fine-tune', 'url' => 'https://calendly.com/3ddx-ft' ),
		array( 'icon' => 'mail', 'label' => 'info@3ddx.com', 'url' => 'mailto:info@3ddx.com' ),
		array( 'icon' => 'phone', 'label' => '617-820-5279', 'url' => 'tel:6178205279' ),
	),
	'option'
);

// 4. My account.
$account                   = get_field( 'account_button', 'option' ) ?: array();
$account['link']           = array( 'title' => 'My account', 'url' => 'https://3ddiagnostix.com/newconnect-ui/', 'target' => '' );
$account['icon']           = 'none';
$account['style']          = $account['style'] ?? 'primary';
update_field( 'account_button', $account, 'option' );
WP_CLI::log( 'My account -> 3DDX Connect' );

// 5. Shop menu item.
$menu = wp_get_nav_menu_object( 'Primary' );
foreach ( wp_get_nav_menu_items( $menu->term_id ) as $item ) {
	if ( 'Shop' === $item->title ) {
		update_post_meta( $item->ID, '_menu_item_type', 'custom' );
		update_post_meta( $item->ID, '_menu_item_object', 'custom' );
		update_post_meta( $item->ID, '_menu_item_url', 'https://shop.3ddx.com/' );
		WP_CLI::log( "{$item->ID} Shop -> shop.3ddx.com" );
	}
}

// 6. Webinars & Articles video links.
$videos = array(
	'Fully Guided Digital Surgical & Restorative Full-Arch Reconstruction' => 'https://www.youtube.com/watch?v=x_CmUlV7mOY',
	'Beyond the PROS Concepts: Achieving Optimal Tissue Stability with Socket Shielding and Surgical Guides' => 'https://www.youtube.com/watch?v=u5BbBWXGZUk',
	'Full-Arch Computer Guided Implant Planning' => 'https://www.youtube.com/watch?v=2x5G6Z8uHnQ',
	'Introduction to Surgical Guides and Implant Case Planning' => 'https://www.youtube.com/watch?v=6oxFG3FE1qA',
	'Computer Guided Implant Treatment Planning' => 'https://www.youtube.com/watch?v=sb3MDcycmCE',
);
$page = get_page_by_path( 'webinars-articles' );
$rows = get_field( 'page_builder', $page->ID );
$n    = 0;
foreach ( $rows as &$row ) {
	$key = array( 'cards_featured-videos' => 'videos', 'cards_webinar-library' => 'webinars' )[ $row['acf_fc_layout'] ] ?? '';
	if ( ! $key ) {
		continue;
	}
	foreach ( $row[ $key ] as &$v ) {
		$url = $videos[ html_entity_decode( $v['title'], ENT_QUOTES, 'UTF-8' ) ] ?? '';
		if ( $url && empty( $v['link']['url'] ) ) {
			$v['link'] = array( 'title' => $v['title'], 'url' => $url, 'target' => '' );
			++$n;
		}
	}
	unset( $v );
}
unset( $row );
update_field( 'page_builder', $rows, $page->ID );
WP_CLI::log( "Webinars & Articles: $n video links" );

// 7. 3DDX Connect address on every page (serialized ACF data, so through search-replace).
WP_CLI::runcommand( "search-replace 'https://3ddiagnostix.com/newconnect-ui/auth/sign-in' 'https://3ddiagnostix.com/newconnect-ui/' wp_postmeta wp_posts --precise --report-changed-only" );
