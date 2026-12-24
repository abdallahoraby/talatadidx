<?php
/**
 * Article page V5 "Magazine bands" (Figma 11106:15191, the only article frame
 * left in Final Screens on 18 Dec 2026).
 *
 * Turns the editor text of an article (page or post) into full-width bands,
 * each laid out from what the section holds, so the text stays editable in
 * WP admin and needs no hand-made markup. At 1440 every band is 80px in from
 * the sides, 96px over and under:
 *  - intro (text before the first h2): meta row, the first paragraph as a
 *    22/1.5 light lead, the rest 18/1.6, beside the first photo (560x309);
 *  - "options": paragraphs beside two or three "Term – text" items, which
 *    become stacked white cards with a 48x4 accent (cyan, then orange);
 *    tinted band;
 *  - "media": a list with a photo: photo left (560x363), eyebrow, heading,
 *    text and check bullets right;
 *  - "steps": a workflow list ("Term – text" items) with a photo: navy band,
 *    eyebrow and heading beside the photo (697x385), then one card per step,
 *    numbered, with the first number orange by default;
 *  - "tiles": a list on its own: eyebrow and heading (380px) left, 2-up
 *    check tiles right (the first and last tinted);
 *  - "nested": numbered steps, some with their own points: navy band, heading
 *    over 2-up numbered cards, each step's points inside its card;
 *  - "refs": a "References" list: a low band, small heading over a compact
 *    numbered list in two columns;
 *  - "topics": a subhead of a long section, set as its own band (see
 *    threeddx_av5_split()): bold names, each with its text, as cards;
 *  - "case": a section with subheads: tinted band, eyebrow, heading and lead;
 *    the first subhead with a photo becomes a white card, the other subheads
 *    a column beside it (short name lists become chips), step photos (list
 *    items each followed by a photo) a 2-up grid of "Step N" cards. A
 *    "Results" subhead leaves the band and becomes a navy results card in its
 *    own band, with <strong> words orange;
 *  - "columns": "Term – text" items on their own: one column each, 3px top
 *    rule (the first cyan);
 *  - "checklist": paragraphs beside a plain list in a white card; tinted;
 *  - the last section, when the article ends with a call to action
 *    ("Submit your next ..."): navy band, text left, the CTA box right.
 * Any other section falls back to a plain white band with the V4 helpers.
 *
 * Shares the tokenizer and helpers of inc/article-v4.php.
 *
 * @package threeddx
 */

defined( 'ABSPATH' ) || exit;

/**
 * An article view: a post, or a page whose Article Body uses the V5 design
 * (its header then gets the article tone and title position too).
 *
 * @return bool
 */
function threeddx_is_article_view() {
	if ( is_singular( 'post' ) ) {
		return true;
	}
	if ( ! is_page() ) {
		return false;
	}
	$id   = get_queried_object_id();
	$rows = (array) get_post_meta( $id, 'page_builder', true );
	foreach ( $rows as $i => $layout ) {
		if ( 'cards_article-body' === $layout && 'v5' === get_post_meta( $id, 'page_builder_' . $i . '_design', true ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Eyebrow over a band heading (14px cyan caps), from the heading's words.
 *
 * @param string $heading Heading text.
 * @param string $layout  Band layout.
 * @return string
 */
function threeddx_av5_eyebrow( $heading, $layout ) {
	if ( ! in_array( $layout, array( 'media', 'steps', 'tiles', 'case', 'results' ), true ) ) {
		return '';
	}
	$map = array(
		'/case stud/i'                    => __( 'Case study', 'threeddx' ),
		'/^results?|outcome/i'            => __( 'Results', 'threeddx' ),
		'/workflow|process|how it works/i' => __( 'Workflow', 'threeddx' ),
		'/benefit|advantage/i'            => __( 'Benefits', 'threeddx' ),
		'/guided surgery/i'               => __( 'Guided surgery', 'threeddx' ),
	);
	foreach ( $map as $re => $label ) {
		if ( preg_match( $re, $heading ) ) {
			return $label;
		}
	}
	return '';
}

/**
 * Check bullets.
 *
 * @param array  $items Inline HTML items.
 * @param string $class Extra class.
 * @return string
 */
function threeddx_av5_checks( $items, $class = '' ) {
	$out = '<ul class="av5-checks ' . esc_attr( $class ) . '">';
	foreach ( $items as $h ) {
		$out .= '<li>' . threeddx_av5_chk() . '<span>' . threeddx_av4_li_text( $h ) . '</span></li>';
	}
	return $out . '</ul>';
}

/**
 * The 20px check chip.
 *
 * @return string
 */
function threeddx_av5_chk() {
	return '<span class="av5-chk" aria-hidden="true"><svg viewBox="0 0 12 12" width="12" height="12" fill="none"><path d="M10 3 4.5 8.5 2 6" stroke="#00A1D5" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
}

/**
 * Band heading block (eyebrow + h2).
 *
 * @param array  $h      Heading token.
 * @param string $layout Band layout.
 * @param string $size   'lg' (40px), 'md' (36px) or 'sm' (28px).
 * @return string
 */
function threeddx_av5_heading( $h, $layout, $size = 'lg' ) {
	$eyebrow = threeddx_av5_eyebrow( $h['text'], $layout );
	return ( $eyebrow ? '<p class="av5-eyebrow">' . esc_html( $eyebrow ) . '</p>' : '' )
		. '<h2 class="av5-h2 av5-h2--' . $size . '" id="' . esc_attr( 'av5-' . sanitize_title( $h['text'] ) ) . '">' . wp_kses_post( $h['html'] ) . '</h2>';
}

/**
 * Paragraphs.
 *
 * @param array  $tok   Tokens (p only are printed).
 * @param string $class Paragraph class.
 * @return string
 */
function threeddx_av5_paras( $tok, $class = 'av5-p' ) {
	$out = '';
	foreach ( $tok as $t ) {
		if ( 'p' === $t['t'] ) {
			$out .= '<p class="' . esc_attr( $class ) . '">' . wp_kses_post( $t['html'] ) . '</p>';
		}
	}
	return $out;
}

/**
 * Text of a part that is only a bold name ("Risk Management and Legal Protection"), or ''.
 *
 * @param array $t Token.
 * @return string
 */
function threeddx_av5_name( $t ) {
	if ( ! in_array( $t['t'], array( 'p', 'li' ), true ) || ! preg_match( '#^<strong>([^<]+)</strong>$#', trim( $t['html'] ), $m ) ) {
		return '';
	}
	return trim( html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Posts: a section with three or more subheads is too long for one band, so each subhead
 * gets its own. Numbered subheads ("1. ...") are one list and stay together.
 *
 * @param array $s Section { h, runs }.
 * @return array Sections.
 */
function threeddx_av5_split( $s ) {
	$subs = array_slice( $s['runs'], 1 );
	if ( ! is_singular( 'post' ) || count( $subs ) < 3 || ! $s['runs'][0]['tok'] || array_filter( $subs, fn( $r ) => preg_match( '/^\d+[.)]/', $r['sub']['text'] ) ) ) {
		return array( $s );
	}
	$out = array( array( 'h' => $s['h'], 'runs' => array( $s['runs'][0] ) ) );
	for ( $i = 0, $k = count( $subs ); $i < $k; $i++ ) {
		$own = array( 'h' => $subs[ $i ]['sub'], 'runs' => array( array( 'sub' => null, 'tok' => $subs[ $i ]['tok'] ) ), 'split' => true );
		// A subhead with nothing under it leads the next one.
		if ( ! $subs[ $i ]['tok'] && $i + 1 < $k ) {
			$own['runs'][] = $subs[ ++$i ];
		}
		$out[] = $own;
	}
	return $out;
}

/**
 * Pick a band layout from what the section holds.
 *
 * @param array $s     Section { h, runs }.
 * @param bool  $last  Last section.
 * @param bool  $cta   The article ends with a call to action.
 * @return string
 */
function threeddx_av5_layout( $s, $last, $cta ) {
	if ( $last && $cta ) {
		return 'conclusion';
	}
	if ( count( $s['runs'] ) > 1 ) {
		return 'case';
	}
	$tok   = $s['runs'][0]['tok'];
	if ( ! empty( $s['split'] ) && count( array_filter( $tok, 'threeddx_av5_name' ) ) > 1 ) {
		return 'topics';
	}
	$items = array_column( array_filter( $tok, fn( $t ) => 'li' === $t['t'] ), 'html' );
	$terms = $items && ! in_array( null, array_map( 'threeddx_av4_term', $items ), true );
	// The order of the parts decides: a layout that moves parts apart is used only
	// when it keeps their reading order (p = paragraph, l = list item, i = photo).
	$sig  = implode( '', array_map( fn( $t ) => array( 'p' => 'p', 'li' => 'l', 'img' => 'i' )[ $t['t'] ] ?? 'x', $tok ) );
	$bare = str_replace( 'i', '', $sig );
	if ( ! $items || false !== strpos( $sig, 'x' ) ) {
		return 'plain';
	}
	if ( 1 === substr_count( $sig, 'i' ) && $terms && count( $items ) >= 3 && preg_match( '/^p*l+p?$/', $bare ) && preg_match( '/workflow|process|step|protocol|how it works/i', $s['h']['text'] ) ) {
		return 'steps';
	}
	// Named groups with a photo: cards beside it (V4 helpers).
	if ( false !== strpos( $sig, 'i' ) && count( array_filter( array_column( $tok, 'name' ) ) ) > 1 ) {
		return 'plain';
	}
	if ( 1 === substr_count( $sig, 'i' ) && preg_match( '/^p*l+p*$/', $bare ) ) {
		return 'media';
	}
	if ( false !== strpos( $sig, 'i' ) ) {
		return 'plain';
	}
	if ( preg_match( '/^references?$/i', $s['h']['text'] ) && preg_match( '/^l+$/', $sig ) ) {
		return 'refs';
	}
	if ( preg_match( '/^l+$/', $sig ) && $tok[0]['ol'] && empty( $tok[0]['sub'] ) && array_filter( array_column( $tok, 'sub' ) ) ) {
		return 'nested';
	}
	if ( $terms && preg_match( '/^p+l{2,3}$/', $sig ) ) {
		return 'options';
	}
	if ( $terms && preg_match( '/^l{3,}$/', $sig ) ) {
		return 'columns';
	}
	if ( preg_match( '/^l{2,}$/', $sig ) ) {
		return 'tiles';
	}
	if ( preg_match( '/^p+l{2,}$/', $sig ) ) {
		return 'checklist';
	}
	return 'plain';
}

/**
 * Render one band.
 *
 * @param array  $s      Section.
 * @param string $layout Layout.
 * @param array  $ctx    { cta: string, button: array }.
 * @return string
 */
function threeddx_av5_band( $s, $layout, $ctx ) {
	$tok   = $s['runs'][0]['tok'];
	$items = array_column( array_filter( $tok, fn( $t ) => 'li' === $t['t'] ), 'html' );
	$imgs  = array_values( array_filter( $tok, fn( $t ) => 'img' === $t['t'] ) );
	$h     = $s['h'];

	switch ( $layout ) {
		case 'options':
			$cards = '';
			foreach ( $items as $i => $it ) {
				$t      = threeddx_av4_term( $it );
				$cards .= '<div class="av5-option"><span class="av5-option__accent' . ( $i % 2 ? ' is-orange' : '' ) . '" aria-hidden="true"></span><p class="av5-option__title">' . esc_html( $t[0] ) . '</p><p class="av5-option__text">' . wp_kses_post( $t[1] ) . '</p></div>';
			}
			return '<section class="av5-band av5-band--tint"><div class="av5-split av5-split--top"><div class="av5-col">' . threeddx_av5_heading( $h, $layout ) . threeddx_av5_paras( $tok ) . '</div><div class="av5-col av5-options">' . $cards . '</div></div></section>';

		case 'topics':
			$before = array();
			$topics = array();
			foreach ( $tok as $t ) {
				$name = threeddx_av5_name( $t );
				if ( $name ) {
					$topics[] = array( 'name' => $name, 'tok' => array() );
				} elseif ( 'img' !== $t['t'] ) {
					if ( $topics ) {
						$topics[ count( $topics ) - 1 ]['tok'][] = $t;
					} else {
						$before[] = $t;
					}
				}
			}
			$cards = '';
			$long  = false;
			foreach ( $topics as $topic ) {
				$long   = $long || count( array_filter( $topic['tok'], fn( $t ) => 'li' === $t['t'] ) ) > 3;
				$cards .= '<div class="av5-topic"><h3 class="av5-topic__name">' . esc_html( $topic['name'] ) . '</h3>' . threeddx_av5_flow( $topic['tok'], $topic['name'] ) . '</div>';
			}
			$photos = '';
			foreach ( $imgs as $img ) {
				$photos .= '<figure class="av5-figure">' . threeddx_av4_img( $img, '', '(min-width: 1280px) 616px, 100vw' ) . '</figure>';
			}
			return '<section class="av5-band"><div class="av5-plain">' . threeddx_av5_heading( $h, $layout, 'md' ) . threeddx_av5_flow( $before, $h['text'], 'av5-p' ) . '<div class="av5-topics' . ( $long ? ' av5-topics--long' : '' ) . '">' . $cards . '</div>' . $photos . '</div></section>';

		case 'media':
			$before = array();
			$after  = array();
			$seen   = false;
			foreach ( $tok as $t ) {
				if ( 'li' === $t['t'] ) {
					$seen = true;
				} elseif ( 'p' === $t['t'] ) {
					if ( $seen ) {
						$after[] = $t;
					} else {
						$before[] = $t;
					}
				}
			}
			return '<section class="av5-band"><div class="av5-split av5-split--center"><div class="av5-media-img">' . threeddx_av4_img( $imgs[0], '', '(min-width: 1280px) 560px, 100vw' ) . '</div><div class="av5-col">'
				. threeddx_av5_heading( $h, $layout, 'md' ) . threeddx_av5_paras( $before ) . threeddx_av5_checks( $items ) . threeddx_av5_paras( $after, 'av5-p av5-p--sm' ) . '</div></div></section>';

		case 'steps':
			$cards = '';
			$n     = count( $items );
			foreach ( $items as $i => $it ) {
				$t      = threeddx_av4_term( $it );
				$cards .= '<li class="av5-step"><span class="av5-step__index">' . ( $i + 1 ) . '</span><p><strong>' . esc_html( $t[0] ) . '</strong> – ' . wp_kses_post( $t[1] ) . '</p></li>';
			}
			return '<section class="av5-band av5-band--navy"><div class="av5-split av5-split--top"><div class="av5-col">' . threeddx_av5_heading( $h, $layout ) . threeddx_av5_paras( $tok, 'av5-p av5-p--on-navy' ) . '</div>'
		. ( $imgs ? '<div class="av5-steps-img">' . threeddx_av4_img( $imgs[0], '', '(min-width: 1280px) 697px, 100vw' ) . '</div>' : '' ) . '</div><ol class="av5-steps' . ( is_page( 'all-on-x-guide' ) ? ' av5-steps--static' : '' ) . '">' . $cards . '</ol></section>';

		case 'tiles':
			$tiles = '';
			$n     = count( $items );
			foreach ( $items as $i => $it ) {
				$tint   = 0 === $i % 4 || 3 === $i % 4;
				$tiles .= '<li class="av5-tile' . ( $tint ? ' is-tint' : '' ) . '">' . threeddx_av5_chk() . '<span>' . threeddx_av4_li_text( $it ) . '</span></li>';
			}
			return '<section class="av5-band"><div class="av5-split av5-split--top"><div class="av5-col av5-col--narrow">' . threeddx_av5_heading( $h, $layout, 'md' ) . '</div><ul class="av5-tiles">' . $tiles . '</ul></div></section>';

		case 'nested':
			$steps = array();
			foreach ( $tok as $t ) {
				if ( empty( $t['sub'] ) ) {
					$steps[] = array( 'html' => preg_replace( '#<strong>\s*</strong>#', '', $t['html'] ), 'points' => '' );
				} else {
					$steps[ count( $steps ) - 1 ]['points'] .= '<li>' . wp_kses_post( $t['html'] ) . '</li>';
				}
			}
			$cards = '';
			foreach ( $steps as $i => $step ) {
				// A step's opening bold words are its title.
				$title = preg_match( '#^<strong>(.+?)</strong>\s*(.*)$#us', $step['html'], $m ) ? $m[1] : '';
				$text  = $title ? $m[2] : $step['html'];
				$cards .= '<li class="av5-nstep"><span class="av5-nstep__index" aria-hidden="true">' . ( $i + 1 ) . '</span><div class="av5-nstep__body">'
					. ( $title ? '<h3 class="av5-nstep__title">' . wp_kses_post( $title ) . '</h3>' : '' )
					. ( '' !== trim( $text ) ? '<p>' . wp_kses_post( $text ) . '</p>' : '' )
					. ( $step['points'] ? '<ul>' . $step['points'] . '</ul>' : '' ) . '</div></li>';
			}
			return '<section class="av5-band av5-band--navy"><div class="av5-col">' . threeddx_av5_heading( $h, 'steps' ) . '</div><ol class="av5-nsteps">' . $cards . '</ol></section>';

		case 'refs':
			$refs = '';
			foreach ( $items as $it ) {
				$refs .= '<li><span>' . threeddx_av4_li_text( $it ) . '</span></li>';
			}
			return '<section class="av5-band av5-band--refs">' . threeddx_av5_heading( $h, $layout, 'sm' ) . '<ol class="av5-refs">' . $refs . '</ol></section>';

		case 'columns':
			$cols = '';
			foreach ( $items as $it ) {
				$t     = threeddx_av4_term( $it );
				$cols .= '<div class="av5-column"><p class="av5-column__title">' . esc_html( $t[0] ) . '</p><p class="av5-column__text">' . wp_kses_post( $t[1] ) . '</p></div>';
			}
			return '<section class="av5-band av5-band--after-results">' . threeddx_av5_heading( $h, $layout, 'md' ) . '<div class="av5-columns">' . $cols . '</div></section>';

		case 'checklist':
			return '<section class="av5-band av5-band--tint"><div class="av5-split av5-split--top"><div class="av5-col">' . threeddx_av5_heading( $h, $layout, 'md' ) . threeddx_av5_paras( $tok ) . '</div><div class="av5-checklist">' . threeddx_av5_checks( $items, 'av5-checks--lg' ) . '</div></div></section>';

		case 'conclusion':
			$btn = $ctx['button'];
			// Lists stay in the text, in reading order ("You need a stackable system when:" + its items).
			return '<section class="av5-band av5-band--navy"><div class="av5-split av5-split--center"><div class="av5-col">' . threeddx_av5_heading( $h, $layout ) . threeddx_av5_flow( $tok, $h['text'], 'av5-p av5-p--on-navy' ) . '</div>'
				. '<div class="av5-ctabox"><p class="av5-ctabox__title">' . esc_html( $ctx['cta'] ) . '</p>'
				. ( ! empty( $btn['url'] ) ? '<a class="av5-ctabox__button" href="' . esc_url( $btn['url'] ) . '"' . ( ( ! empty( $btn['target'] ) || ( wp_parse_url( $btn['url'], PHP_URL_HOST ) && wp_parse_url( $btn['url'], PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) ) ? ' target="_blank" rel="noopener noreferrer"' : '' ) . '>' . esc_html( $btn['title'] ?: __( 'Start a Case', 'threeddx' ) ) . '</a>' : '' )
				. '</div></div></section>';
	}

	// Plain band.
	return '<section class="av5-band"><div class="av5-plain">' . threeddx_av5_heading( $h, $layout, 'md' ) . '<div class="av4"><div class="av4-section">' . threeddx_av4_run( $tok, $h['text'], '', false ) . '</div></div></div></section>';
}

/**
 * A run of parts in reading order: paragraphs, check bullets (short name
 * lists as chips), photos; anything else through the V4 helpers.
 *
 * @param array  $tok     Tokens.
 * @param string $heading Heading text (for the V4 helpers).
 * @param string $pclass  Paragraph class.
 * @return string
 */
function threeddx_av5_flow( $tok, $heading, $pclass = 'av5-p av5-p--sm' ) {
	$out   = '';
	$items = array();
	foreach ( $tok as $i => $t ) {
		if ( 'li' === $t['t'] ) {
			$items[] = $t['html'];
			if ( 'li' === ( $tok[ $i + 1 ]['t'] ?? '' ) ) {
				continue;
			}
			$plain = array_map( fn( $h ) => trim( html_entity_decode( wp_strip_all_tags( $h ), ENT_QUOTES, 'UTF-8' ) ), $items );
			$chips = count( $items ) >= 3 && count( array_filter( $plain, fn( $p ) => mb_strlen( $p ) <= 40 && ! preg_match( '/[.!?:]$/', $p ) ) ) === count( $items );
			if ( $chips ) {
				$out .= '<ul class="av5-chips">';
				foreach ( $plain as $p ) {
					$out .= '<li>' . esc_html( $p ) . '</li>';
				}
				$out .= '</ul>';
			} else {
				$out .= threeddx_av5_checks( $items, 'av5-checks--sm' );
			}
			$items = array();
		} elseif ( 'p' === $t['t'] ) {
			$out .= '<p class="' . esc_attr( $pclass ) . '">' . wp_kses_post( $t['html'] ) . '</p>';
		} elseif ( 'img' === $t['t'] ) {
			$out .= '<figure class="av5-figure">' . threeddx_av4_img( $t, '', '(min-width: 1280px) 616px, 100vw' ) . '</figure>';
		} else {
			$out .= '<div class="av4">' . threeddx_av4_run( array( $t ), $heading, '', false ) . '</div>';
		}
	}
	return $out;
}

/**
 * The case study band, and the results band that follows it.
 *
 * @param array $s Section.
 * @return string
 */
function threeddx_av5_case( $s ) {
	$lead    = threeddx_av5_flow( $s['runs'][0]['tok'], $s['h']['text'], 'av5-p av5-p--lead' );
	$card    = '';
	$column  = '';
	$grid    = '';
	$results = '';
	foreach ( array_slice( $s['runs'], 1 ) as $n_run => $r ) {
		$sub = $r['sub']['text'];
		$tok = $r['tok'];

		if ( preg_match( '/^(results?|outcomes?)\b/i', $sub ) ) {
			$ps      = array_values( array_filter( $tok, fn( $t ) => 'p' === $t['t'] ) );
			$results = '<section class="av5-band av5-band--results"><div class="av5-results"><p class="av5-eyebrow av5-eyebrow--on-navy">' . esc_html( $sub ) . '</p>';
			foreach ( $ps as $i => $p ) {
				$results .= '<p class="' . ( 0 === $i ? 'av5-results__big' : 'av5-p av5-p--on-navy' ) . '">' . wp_kses_post( $p['html'] ) . '</p>';
			}
			$results .= '</div></section>';
			continue;
		}

		// Step photos: list items each followed by a photo.
		$pairs = array();
		for ( $i = 0, $k = count( $tok ); $i < $k - 1; $i++ ) {
			if ( 'li' === $tok[ $i ]['t'] && 'img' === $tok[ $i + 1 ]['t'] ) {
				$pairs[] = array( $tok[ $i ], $tok[ $i + 1 ] );
			}
		}
		if ( count( $pairs ) >= 2 ) {
			foreach ( $pairs as $n => $pr ) {
				$grid .= '<figure class="av5-stepcard">' . threeddx_av4_img( $pr[1], 'av5-stepcard__img', '(min-width: 1280px) 632px, (min-width: 768px) 50vw, 100vw' ) . '<figcaption><span class="av5-stepcard__label">' . esc_html( sprintf( /* translators: %d: step number. */ __( 'Step %d', 'threeddx' ), $n + 1 ) ) . '</span><span class="av5-stepcard__text">' . wp_kses_post( $pr[0]['html'] ) . '</span></figcaption></figure>';
			}
			$tok = array_values( array_filter( $tok, function ( $t ) use ( $pairs ) {
				foreach ( $pairs as $pr ) {
					if ( $t === $pr[0] || $t === $pr[1] ) {
						return false;
					}
				}
				return true;
			} ) );
			if ( ! $tok ) {
				continue;
			}
		}

		$img = null;
		foreach ( $tok as $t ) {
			if ( 'img' === $t['t'] ) {
				$img = $t;
				break;
			}
		}
		$only = array_unique( array_column( $tok, 't' ) );
		// Only the first sub-section: a later one would jump ahead of those before it.
		if ( $img && 0 === $n_run && ! array_diff( $only, array( 'p', 'img' ) ) && 1 === count( array_filter( $tok, fn( $t ) => 'img' === $t['t'] ) ) ) {
			$card = '<div class="av5-casecard">' . threeddx_av4_img( $img, '', '(min-width: 1280px) 591px, 100vw' ) . '<h3 class="av5-h3">' . wp_kses_post( $r['sub']['html'] ) . '</h3>' . threeddx_av5_paras( $tok, 'av5-p av5-p--sm' ) . '</div>';
			continue;
		}

		// A sub-section with one photo: its text on the left, the photo on the right (stacked on phones).
		$imgs = array_values( array_filter( $tok, fn( $t ) => 'img' === $t['t'] ) );
		if ( 1 === count( $imgs ) ) {
			$text    = array_values( array_filter( $tok, fn( $t ) => 'img' !== $t['t'] ) );
			$column .= '<div class="av5-mediarow"><div class="av5-col av5-mediarow__text"><h3 class="av5-h3">' . wp_kses_post( $r['sub']['html'] ) . '</h3>' . threeddx_av5_flow( $text, $r['sub']['text'] ) . '</div>'
				. '<figure class="av5-figure av5-mediarow__img">' . threeddx_av4_img( $imgs[0], '', '(min-width: 1280px) 400px, (min-width: 1024px) 32vw, 100vw' ) . '</figure></div>';
			continue;
		}

		$column .= '<h3 class="av5-h3">' . wp_kses_post( $r['sub']['html'] ) . '</h3>';
		$column .= threeddx_av5_flow( $tok, $r['sub']['text'] );
	}

	$out = '<section class="av5-band av5-band--tint av5-band--case"><div class="av5-col av5-case-head">' . threeddx_av5_heading( $s['h'], 'case' ) . $lead . '</div>';
	if ( $card || $column ) {
		$out .= '<div class="av5-case-split">' . $card . ( $column ? '<div class="av5-col av5-case-col">' . $column . '</div>' : '' ) . '</div>';
	}
	if ( $grid ) {
		$out .= '<div class="av5-stepgrid">' . $grid . '</div>';
	}
	return $out . '</section>' . $results;
}

/**
 * Build the V5 article from its editor text.
 *
 * @param string $html   Content after the_content.
 * @param array  $button Conclusion CTA button { url, title, target }.
 * @param bool   $lead   A lead is printed above (the excerpt): no lead paragraph from the text.
 * @return array { intro: string, photo: string, row: string, bands: string }
 */
function threeddx_article_v5( $html, $button = array(), $lead = false ) {
	$html   = preg_replace( '/\[\/?vc_[^\]]*\]/', '', (string) $html );
	$html   = preg_replace( '#<p>\s*</p>#', '', $html );
	$tokens = threeddx_av4_tokens( $html );

	// Closing call to action.
	$cta = '';
	for ( $i = count( $tokens ) - 1; $i >= 0; $i-- ) {
		if ( 'p' !== $tokens[ $i ]['t'] ) {
			break;
		}
		$text = trim( html_entity_decode( wp_strip_all_tags( $tokens[ $i ]['html'] ), ENT_QUOTES, 'UTF-8' ) );
		if ( mb_strlen( $text ) <= 200 && preg_match( '/^(submit|send|start|contact|book|schedule|request|get|let|partner|reach|upload|discover|try|ready|join|talk)\b/i', $text ) ) {
			$cta = $text;
			array_splice( $tokens, $i, 1 );
		}
		break;
	}

	$intro    = array();
	$sections = array();
	$cur      = null;
	foreach ( $tokens as $t ) {
		if ( 'h2' === $t['t'] ) {
			if ( $cur ) {
				$sections[] = $cur;
			}
			$cur = array( 'h' => $t, 'runs' => array( array( 'sub' => null, 'tok' => array() ) ) );
			continue;
		}
		if ( ! $cur ) {
			$intro[] = $t;
			continue;
		}
		if ( 'h3' === $t['t'] ) {
			$cur['runs'][] = array( 'sub' => $t, 'tok' => array() );
			continue;
		}
		// A bold line used as a heading: "References", or a new subject after named groups.
		$name = is_singular( 'post' ) ? threeddx_av5_name( $t ) : '';
		if ( $name && 'p' === $t['t'] && ( preg_match( '/^references?$/i', $name ) || array_filter( array_column( $cur['runs'][ count( $cur['runs'] ) - 1 ]['tok'], 'name' ) ) ) ) {
			$sections[] = $cur;
			$cur        = array( 'h' => array( 't' => 'h2', 'html' => esc_html( $name ), 'text' => $name ), 'runs' => array( array( 'sub' => null, 'tok' => array() ) ) );
			continue;
		}
		$cur['runs'][ count( $cur['runs'] ) - 1 ]['tok'][] = $t;
	}
	if ( $cur ) {
		$sections[] = $cur;
	}

	// Intro: the first photo beside the text, the first paragraph as the lead. A subhead
	// or list before the first h2 stays too ("What is Freehand Implant Placement?").
	// Photos the editor placed side by side make a row under the text.
	$photo = '';
	$row   = '';
	$text  = '';
	$first = ! $lead;
	$list  = array();
	foreach ( $intro as $i => $t ) {
		if ( 'img' === $t['t'] ) {
			if ( ! $photo ) {
				$photo = threeddx_av4_img( $t, '', '(min-width: 1280px) 560px, 100vw' );
			}
		} elseif ( 'image-row' === $t['t'] ) {
			$photos = '';
			foreach ( $t['images'] as $image ) {
				$photos .= threeddx_av4_img( $image, '', '(min-width: 1280px) 630px, (min-width: 768px) 50vw, 100vw' );
			}
			$row .= '<div class="av5-intro-row">' . $photos . '</div>';
		} elseif ( 'p' === $t['t'] ) {
			$text .= '<p class="' . ( $first ? 'av5-lead' : 'av5-p' ) . '">' . wp_kses_post( $t['html'] ) . '</p>';
			$first = false;
		} elseif ( 'h3' === $t['t'] ) {
			$text .= '<h3 class="av5-h3">' . wp_kses_post( $t['html'] ) . '</h3>';
		} elseif ( 'li' === $t['t'] ) {
			$list[] = $t;
			if ( 'li' !== ( $intro[ $i + 1 ]['t'] ?? '' ) ) {
				$text .= threeddx_av5_flow( $list, '' );
				$list  = array();
			}
		}
	}

	$sections = array_merge( array(), ...array_map( 'threeddx_av5_split', $sections ) );

	$ctx   = array( 'cta' => $cta, 'button' => $button );
	$bands = '';
	$count = count( $sections );
	foreach ( $sections as $i => $s ) {
		$layout = threeddx_av5_layout( $s, $i === $count - 1, '' !== $cta );
		$bands .= 'case' === $layout ? threeddx_av5_case( $s ) : threeddx_av5_band( $s, $layout, $ctx );
	}

	// Neighbouring bands alternate white and tint (navy bands and the results pair keep theirs).
	$prev  = 'white';
	$bands = preg_replace_callback(
		'/<section class="av5-band([^"]*)"/',
		function ( $m ) use ( &$prev ) {
			$cls = $m[1];
			if ( false !== strpos( $cls, '--navy' ) ) {
				$prev = 'navy';
				return $m[0];
			}
			$bg = false !== strpos( $cls, '--tint' ) ? 'tint' : 'white';
			if ( $bg === $prev && false === strpos( $cls, '--after-results' ) && false === strpos( $cls, '--results' ) ) {
				$bg  = 'tint' === $bg ? 'white' : 'tint';
				$cls = 'tint' === $bg ? $cls . ' av5-band--tint' : str_replace( ' av5-band--tint', '', $cls );
			}
			$prev = $bg;
			return '<section class="av5-band' . $cls . '"';
		},
		$bands
	);

	return array(
		'intro' => $text,
		'photo' => $photo,
		'row'   => $row,
		'bands' => $bands,
	);
}
