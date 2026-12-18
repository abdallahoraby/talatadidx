<?php
/**
 * Webinars & Articles "Previous Webinars": the 12 older webinars from
 * https://www.3ddx.com/company/webinars/ (Aia 2026-12-18: 18 in all, the
 * server had the first 6). Run from wp-admin: Tools → Article V5 update.
 *
 * Adds each webinar that is not already listed (matched by its video link),
 * after the existing ones, so it is safe to run twice. Covers are left empty:
 * the card then shows the video's YouTube thumbnail.
 *
 * @package threeddx
 */

/**
 * The 12 webinars, in the order of the live page.
 *
 * @return array[]
 */
function threeddx_webinars_2026_12_18_list() {
	return array(
		array( 'Introduction To Computer Guided Surgery', 'Dr. Todd Engel, DDS', 'Learn the fundamentals of digital implant planning with Dr. Engel as he covers the basic steps of the digital workflow.', 'https://www.youtube.com/watch?v=mzBwlgvVpvY', array( 'Guided Surgery' ) ),
		array( 'CBCT Treatment Planning', 'Dr. Randolph R. Resnik, DMD, MDS', 'A webinar that presents a comprehensive overview of two clinical cases. Dr. Resnik guides us from medical history evaluation until treatment plan & surgical guide design.', 'https://www.youtube.com/watch?v=hIckdbcW31c', array( 'CBCT Treatment Planning' ) ),
		array( 'Advanced Guided Implant Treatment Planning', 'Dr. Shadi Hassan, BDS', 'Planning complex, fully edentulous implant cases is easier when we use implant planning software. Dr. Hassan walks us through the entire process of planning an all-on-x case.', 'https://www.youtube.com/watch?v=sg5BX2rIS-I', array( 'Full-Arch & All-on-X', 'CBCT Treatment Planning' ) ),
		array( 'Session 2: CBCT Implant Treatment Planning', 'Dr. Randolph R. Resnik, DMD, MDS', 'In continuation of his previous session, Dr. Resnik goes over more CBCT implant planning cases. This time with even more questions and answers.', 'https://www.youtube.com/watch?v=MoUblNgLoaQ', array( 'CBCT Treatment Planning' ) ),
		array( 'Pitfalls of Computer Guided Surgery', 'Dr. Ahmed El Abbasy, BDS, MSc, FICOI', 'Dr. Abbasy discusses what to look out for when performing guided surgery and shares tips and tricks for optimal surgical and aesthetic outcomes.', 'https://www.youtube.com/watch?v=i9wF3efS0n4', array( 'Guided Surgery' ) ),
		array( 'COVID-19... Dentistry’s Digital Influencer', 'Dr. Todd Engel, DDS', 'Dr. Todd Engel tackles getting back into dental implant surgery in the time of COVID-19.', 'https://www.youtube.com/watch?v=iymXm5MqFBc', array( 'Digital Dentistry' ) ),
		array( 'Locator Solutions To Everyday Problems', 'Dr. Chris Haggerty', 'Here we demonstrate the benefits of guided implant placement for locator abutments, virtual surgical planning, alveoloplasty reduction guides, and custom guide fabrication.', 'https://www.youtube.com/watch?v=gL4zDQkdVTQ', array( 'Guided Surgery', 'Full-Arch & All-on-X' ) ),
		array( 'Getting Started With Computer Guided Surgery', 'Dr. Kareem Farag, BDS, M.Sc.', 'In this entry-level webinar, Dr. Farag will walk you through the first steps of preparing and planning your cases for guided surgery using implant planning software.', 'https://www.youtube.com/watch?v=u3plud5_fcg', array( 'Guided Surgery' ) ),
		array( 'Guided Full Mouth Rehabilitation', 'Dr. Todd Engel, DDS', 'Giving your edentulous patients fixed teeth in one visit is now possible thanks to advancements in digital dentistry. Dr. Engel covers the basics of this advanced subject.', 'https://www.youtube.com/watch?v=qvq9tXgZfkY', array( 'Full-Arch & All-on-X', 'Guided Surgery' ) ),
		array( 'Orthodontic Aligner Case Planning', 'Dr. Ahmad Mostafa, BDS, MSc', 'Dr. Mostafa presents the basic concepts of planning ortho cases for aligners, how to avoid the most common impression errors, & how to troubleshoot STL file errors when they occur.', 'https://www.youtube.com/watch?v=UicjqGdpcXQ', array( 'Digital Dentistry' ) ),
		array( 'Advanced CAD Technology and Full Mouth Rehabilitation', 'Dr. Todd Engel, DDS', 'Dr. Todd Engel guides us through the entire process of using advanced CAD technology to make full arch rehabilitation cases safer, stress-free and predictable from start to finish.', 'https://www.youtube.com/watch?v=rPdaU2jhN0Y', array( 'Full-Arch & All-on-X', 'Digital Dentistry' ) ),
		array( 'CBCT Treatment Planning', 'Dr. Randolph R. Resnik, DMD, MDS', 'This advanced treatment planning webinar includes overview of actual cases. Attendees were able to answer questions concerning areas of case evaluation & planning.', 'https://www.youtube.com/watch?v=4YoeS70w0lg', array( 'CBCT Treatment Planning' ) ),
	);
}

/**
 * Add the webinars.
 *
 * @return array|WP_Error Log lines, or an error (nothing changed).
 */
function threeddx_webinars_2026_12_18() {
	$page = get_page_by_path( 'webinars-articles' );
	if ( ! $page ) {
		return new WP_Error( 'webinars', 'Page webinars-articles not found. Nothing was changed.' );
	}
	$row = array_search( 'cards_webinar-library', array_values( (array) get_post_meta( $page->ID, 'page_builder', true ) ), true );
	if ( false === $row ) {
		return new WP_Error( 'webinars', 'No Webinar Library row on the Webinars & Articles page. Nothing was changed.' );
	}
	$base  = "page_builder_{$row}_webinars";
	$count = (int) get_post_meta( $page->ID, $base, true );
	$have  = array();
	for ( $i = 0; $i < $count; $i++ ) {
		$link = get_post_meta( $page->ID, "{$base}_{$i}_link", true );
		$url  = is_array( $link ) ? ( $link['url'] ?? '' ) : (string) $link;
		if ( preg_match( '~(?:youtu\.be/|[?&]v=)([\w-]{11})~', $url, $m ) ) {
			$have[ $m[1] ] = true;
		}
	}
	// ACF field keys, so the rows open normally in the page editor.
	$keys = array(
		'image'     => 'field_webinar_library_webinar_image',
		'presenter' => 'field_webinar_library_webinar_presenter',
		'title'     => 'field_webinar_library_webinar_title',
		'text'      => 'field_webinar_library_webinar_text',
		'link'      => 'field_webinar_library_webinar_link',
		'topics'    => 'field_webinar_library_webinar_topics',
	);
	foreach ( $keys as $name => $key ) {
		$found = get_post_meta( $page->ID, "_{$base}_0_{$name}", true );
		if ( $found ) {
			$keys[ $name ] = $found;
		}
	}

	$log   = array();
	$added = 0;
	foreach ( threeddx_webinars_2026_12_18_list() as $w ) {
		list( $title, $presenter, $text, $url, $topics ) = $w;
		preg_match( '~v=([\w-]{11})~', $url, $m );
		if ( isset( $have[ $m[1] ] ) ) {
			$log[] = "Already listed: $title";
			continue;
		}
		$i      = $count + $added;
		$values = array(
			'image'     => '',
			'presenter' => $presenter,
			'title'     => $title,
			'text'      => $text,
			'link'      => array( 'title' => $title, 'url' => $url, 'target' => '' ),
			'topics'    => $topics,
		);
		foreach ( $values as $name => $value ) {
			update_post_meta( $page->ID, "{$base}_{$i}_{$name}", $value );
			update_post_meta( $page->ID, "_{$base}_{$i}_{$name}", $keys[ $name ] );
		}
		++$added;
		$log[] = "Added: $title ($presenter)";
	}
	update_post_meta( $page->ID, $base, $count + $added );
	update_option( 'threeddx_webinars_2026_12_18_done', time(), false );
	$log[] = sprintf( 'Done: %d webinars in the list (%d added).', $count + $added, $added );
	return $log;
}
