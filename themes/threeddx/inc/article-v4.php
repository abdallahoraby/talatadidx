<?php
/**
 * Article page V4 (Figma 11105:15161 "Article Page — Desktop · V4 (Integrated
 * images)", in section 11149:69376 "article options").
 *
 * Turns the editor text of an article post into the V4 layout, so every post
 * gets it without hand-made markup:
 *  - intro (text before the first h2): the first paragraph is the 22px lead,
 *    the first photo a 960x343 card centred under it;
 *  - one section per h2 (30px bold), 20px between its parts, h3 subheads 22px;
 *  - bullets become cyan check rows; a run of one-item lists is one list;
 *  - a list beside a photo sits in a row with it (560x363 photo, 40px gap);
 *    in a "workflow / process / steps" section a list of "Term – text" items
 *    is numbered (36px cyan circles, the last orange) beside a 520x287 photo;
 *  - a paragraph that carries a photo puts the photo left (520x293), text right;
 *  - a lone list of "Term – text" items: two become plain cards side by side,
 *    three or more numbered cards ("01") two to a row;
 *  - a short list of names (no full stops, under 40 characters) becomes chips;
 *  - three or more list items each followed by a photo become a 2-up grid of
 *    step cards (632x360 photo, "Step N" caption);
 *  - the first paragraph under a "Results" / "Outcome" subhead is highlighted;
 *  - a closing call to action ("Submit your next ...") leaves the text and
 *    becomes the heading of the CTA banner.
 *
 * @package threeddx
 */

defined( 'ABSPATH' ) || exit;

/**
 * Text of an element with the editor's blanket bold removed.
 *
 * @param DOMNode $node Element.
 * @return string Inline HTML.
 */
function threeddx_av4_inline( DOMNode $node ) {
	$html = '';
	foreach ( $node->childNodes as $c ) {
		if ( $c instanceof DOMElement && in_array( strtolower( $c->nodeName ), array( 'img', 'ul', 'ol' ), true ) ) {
			continue;
		}
		$html .= $node->ownerDocument->saveHTML( $c );
	}
	$html = preg_replace( '#<img[^>]*>#i', '', $html );
	$html = preg_replace( '#</?(b|strong|span|p|figure|div)(\s[^>]*)?>#i', '', $html );
	$html = preg_replace( '#<br\s*/?>#i', ' ', $html );
	$html = str_replace( array( '&nbsp;', "\xC2\xA0" ), ' ', $html );
	return trim( preg_replace( '/\s+/u', ' ', $html ) );
}

/**
 * Split "Term – text" / "Term: text" into its two parts.
 *
 * @param string $html Inline HTML.
 * @return array|null [ term, rest ] or null.
 */
function threeddx_av4_term( $html ) {
	$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' );
	if ( preg_match( '/^(.{2,60}?)\s*[–—]\s+(.+)$/us', $text, $m ) || preg_match( '/^([^:.]{2,60}):\s+(.+)$/us', $text, $m ) ) {
		if ( str_word_count( $m[1] ) <= 7 ) {
			return array( trim( $m[1] ), trim( $m[2] ) );
		}
	}
	return null;
}

/**
 * Flatten post HTML into tokens: h2, h3, p, li, img, raw.
 *
 * @param string $html Post content after the_content.
 * @return array
 */
function threeddx_av4_tokens( $html ) {
	$doc = new DOMDocument();
	libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?><div id="av4">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	$root   = $doc->getElementById( 'av4' );
	$tokens = array();
	$imgs   = function ( DOMNode $n, $with_text ) use ( &$tokens ) {
		foreach ( ( $n instanceof DOMElement ? $n->getElementsByTagName( 'img' ) : array() ) as $img ) {
			$tokens[] = array(
				't'    => 'img',
				'src'  => $img->getAttribute( 'src' ),
				'alt'  => $img->getAttribute( 'alt' ),
				'id'   => preg_match( '/wp-image-(\d+)/', $img->getAttribute( 'class' ), $m ) ? (int) $m[1] : 0,
				'text' => $with_text,
			);
		}
	};
	foreach ( iterator_to_array( $root->childNodes ) as $n ) {
		if ( ! $n instanceof DOMElement ) {
			continue;
		}
		$tag = strtolower( $n->nodeName );
		if ( preg_match( '/^h([1-6])$/', $tag, $hm ) ) {
			$text = trim( html_entity_decode( wp_strip_all_tags( $n->textContent ), ENT_QUOTES, 'UTF-8' ) );
			if ( '' !== $text ) {
				$tokens[] = array( 't' => 'h', 'lvl' => (int) $hm[1], 'html' => threeddx_av4_inline( $n ), 'text' => $text );
			}
		} elseif ( in_array( $tag, array( 'ul', 'ol' ), true ) ) {
			foreach ( $n->getElementsByTagName( 'li' ) as $li ) {
				$inline = threeddx_av4_inline( $li );
				if ( '' !== wp_strip_all_tags( $inline ) ) {
					$tokens[] = array( 't' => 'li', 'html' => $inline, 'ol' => 'ol' === $tag );
				}
				$imgs( $li, false );
			}
		} elseif ( in_array( $tag, array( 'p', 'figure', 'div' ), true ) || 'img' === $tag ) {
			$inline   = 'img' === $tag ? '' : threeddx_av4_inline( $n );
			$has_text = '' !== trim( wp_strip_all_tags( $inline ) );
			if ( $has_text ) {
				$tokens[] = array( 't' => 'p', 'html' => $inline );
			}
			if ( 'img' === $tag ) {
				$tokens[] = array( 't' => 'img', 'src' => $n->getAttribute( 'src' ), 'alt' => $n->getAttribute( 'alt' ), 'id' => preg_match( '/wp-image-(\d+)/', $n->getAttribute( 'class' ), $m ) ? (int) $m[1] : 0, 'text' => false );
			} else {
				$imgs( $n, $has_text );
			}
		} else {
			$tokens[] = array( 't' => 'raw', 'html' => $doc->saveHTML( $n ) );
		}
	}
	// Editors use any heading level: the highest one used marks sections, the rest subheads.
	$levels = array_column( array_filter( $tokens, fn( $t ) => 'h' === $t['t'] ), 'lvl' );
	// A level used only once (a stray h1 title) does not split the article.
	$counts = array_count_values( $levels );
	$multi  = array_keys( array_filter( $counts, fn( $c ) => $c > 1 ) );
	$top    = $multi ? min( $multi ) : ( $levels ? min( $levels ) : 2 );
	foreach ( $tokens as &$t ) {
		if ( 'h' === $t['t'] ) {
			$t['t'] = $t['lvl'] <= $top ? 'h2' : 'h3';
		}
	}
	unset( $t );
	return $tokens;
}

/**
 * Photo markup, from the media library when the id is known.
 *
 * @param array  $img   Token.
 * @param string $class Classes.
 * @param string $sizes Sizes attribute.
 * @return string
 */
function threeddx_av4_img( $img, $class, $sizes = '(min-width: 1280px) 960px, 100vw' ) {
	if ( $img['id'] && wp_attachment_is_image( $img['id'] ) ) {
		return wp_get_attachment_image( $img['id'], 'large', false, array( 'class' => $class, 'loading' => 'lazy', 'sizes' => $sizes, 'alt' => $img['alt'] ) );
	}
	return '<img src="' . esc_url( $img['src'] ) . '" alt="' . esc_attr( $img['alt'] ) . '" class="' . esc_attr( $class ) . '" loading="lazy">';
}

/**
 * List item text with its term in semibold.
 *
 * @param string $html Inline HTML.
 * @return string
 */
function threeddx_av4_li_text( $html ) {
	$term = threeddx_av4_term( $html );
	if ( $term ) {
		return '<strong>' . esc_html( $term[0] ) . '</strong> – ' . esc_html( $term[1] );
	}
	return wp_kses_post( $html );
}

/**
 * Render a list of items in the V4 style.
 *
 * @param array  $items   Inline HTML items.
 * @param string $heading Section and subhead text, to spot workflows.
 * @param bool   $beside  Sits beside a photo.
 * @return string
 */
function threeddx_av4_list( $items, $heading, $beside ) {
	$terms    = array_map( 'threeddx_av4_term', $items );
	$all_term = count( $items ) > 1 && ! in_array( null, $terms, true );
	$plain    = array_map( fn( $h ) => html_entity_decode( wp_strip_all_tags( $h ), ENT_QUOTES, 'UTF-8' ), $items );
	$n        = count( $items );

	// Numbered steps.
	if ( $all_term && preg_match( '/workflow|process|step|protocol|how it works/i', $heading ) ) {
		$out = '<ol class="av4-steps">';
		foreach ( $terms as $i => $t ) {
			$out .= '<li><span class="av4-steps__index' . ( $i === $n - 1 && $n > 2 ? ' is-last' : '' ) . '">' . ( $i + 1 ) . '</span><p><strong>' . esc_html( $t[0] ) . '</strong> – ' . esc_html( $t[1] ) . '</p></li>';
		}
		return $out . '</ol>';
	}

	if ( ! $beside ) {
		// Cards.
		if ( $all_term && $n >= 2 ) {
			$numbered = $n > 2;
			$out      = '<div class="av4-cards' . ( $numbered ? ' av4-cards--numbered' : '' ) . '">';
			foreach ( $terms as $i => $t ) {
				$out .= '<div class="av4-card">' . ( $numbered ? '<p class="av4-card__num">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</p>' : '' ) . '<p class="av4-card__title">' . esc_html( $t[0] ) . '</p><p class="av4-card__text">' . esc_html( $t[1] ) . '</p></div>';
			}
			return $out . '</div>';
		}
		// Chips.
		$short = $n >= 3 && count( array_filter( $plain, fn( $s ) => mb_strlen( trim( $s ) ) <= 40 && ! preg_match( '/[.!?]\s*$/', trim( $s ) ) ) ) === $n;
		if ( $short ) {
			$out = '<ul class="av4-chips">';
			foreach ( $plain as $s ) {
				$out .= '<li>' . esc_html( trim( $s ) ) . '</li>';
			}
			return $out . '</ul>';
		}
	}

	$out = '<ul class="av4-checks">';
	foreach ( $items as $h ) {
		$out .= '<li><span class="av4-checks__chk" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none"><path d="M10 3 4.5 8.5 2 6" stroke="#00A1D5" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span>' . threeddx_av4_li_text( $h ) . '</span></li>';
	}
	return $out . '</ul>';
}

/**
 * Render one run of tokens (between headings).
 *
 * @param array  $tok     Tokens.
 * @param string $heading Section + subhead text.
 * @param string $sub     Subhead text.
 * @param bool   $intro   The text before the first h2.
 * @return string
 */
function threeddx_av4_run( $tok, $heading, $sub, $intro ) {
	$out = '';
	$k   = count( $tok );

	// Step grid: li, img pairs (3 or more in a row).
	$pairs = array();
	for ( $i = 0; $i < $k - 1; $i++ ) {
		if ( 'li' === $tok[ $i ]['t'] && 'img' === $tok[ $i + 1 ]['t'] ) {
			$pairs[ $i ] = true;
		}
	}

	$p_count = 0;
	for ( $i = 0; $i < $k; $i++ ) {
		$t = $tok[ $i ];

		// Step grid.
		if ( isset( $pairs[ $i ] ) ) {
			$run = array();
			$j   = $i;
			while ( isset( $pairs[ $j ] ) ) {
				$run[] = array( $tok[ $j ], $tok[ $j + 1 ] );
				$j    += 2;
			}
			if ( count( $run ) >= 3 ) {
				$out .= '<div class="av4-stepgrid">';
				foreach ( $run as $n => $pr ) {
					$out .= '<figure class="av4-stepcard">' . threeddx_av4_img( $pr[1], 'av4-stepcard__img', '(min-width: 1280px) 632px, 100vw' ) . '<figcaption><span class="av4-stepcard__label">' . esc_html( sprintf( __( 'Step %d', 'threeddx' ), $n + 1 ) ) . '</span><span class="av4-stepcard__text">' . wp_kses_post( $pr[0]['html'] ) . '</span></figcaption></figure>';
				}
				$out .= '</div>';
				$i    = $j - 1;
				continue;
			}
		}

		if ( 'li' === $t['t'] ) {
			// Gather the list, a photo inside it, and "Term – text" paragraphs that carry on its pattern.
			$items = array();
			$img   = null;
			$j     = $i;
			while ( $j < $k ) {
				$c = $tok[ $j ];
				if ( 'li' === $c['t'] ) {
					$items[] = $c['html'];
				} elseif ( 'img' === $c['t'] && ! $img && $j + 1 < $k && 'li' === $tok[ $j + 1 ]['t'] && ! isset( $pairs[ $j + 1 ] ) ) {
					$img = $c;
				} elseif ( 'p' === $c['t'] && $items && threeddx_av4_term( $items[0] ) && threeddx_av4_term( $c['html'] ) && threeddx_av4_term( end( $items ) ) && preg_match( '/workflow|process|step|protocol/i', $heading ) ) {
					$items[] = $c['html'];
				} else {
					break;
				}
				$j++;
			}
			if ( ! $img && $j < $k && 'img' === $tok[ $j ]['t'] && ! $tok[ $j ]['text'] ) {
				$img = $tok[ $j ];
				$j++;
			}
			if ( $img ) {
				$terms    = array_map( 'threeddx_av4_term', $items );
				$numbered = count( $items ) > 1 && ! in_array( null, $terms, true ) && preg_match( '/workflow|process|step|protocol|how it works/i', $heading );
				$out     .= '<div class="av4-media' . ( $numbered ? ' av4-media--steps' : '' ) . '"><div class="av4-media__text">' . threeddx_av4_list( $items, $heading, true ) . '</div><div class="av4-media__img">' . threeddx_av4_img( $img, '', '(min-width: 1280px) 560px, 100vw' ) . '</div></div>';
			} else {
				$out .= threeddx_av4_list( $items, $heading, false );
			}
			$i = $j - 1;
			continue;
		}

		if ( 'p' === $t['t'] ) {
			$p_count++;
			// Paragraph with its own photo: photo left, text right.
			if ( $i + 1 < $k && 'img' === $tok[ $i + 1 ]['t'] && $tok[ $i + 1 ]['text'] ) {
				$out .= '<div class="av4-media av4-media--text"><div class="av4-media__img">' . threeddx_av4_img( $tok[ $i + 1 ], '', '(min-width: 1280px) 520px, 100vw' ) . '</div><div class="av4-media__text"><p class="av4-p av4-p--lg">' . wp_kses_post( $t['html'] ) . '</p></div></div>';
				$i++;
				continue;
			}
			if ( 1 === $p_count && preg_match( '/^(results?|outcomes?|key takeaway)/i', $sub ) ) {
				$out .= '<div class="av4-highlight"><span class="av4-highlight__bar" aria-hidden="true"></span><p>' . wp_kses_post( $t['html'] ) . '</p></div>';
				continue;
			}
			$lead = $intro && 1 === $p_count && ! empty( $GLOBALS['threeddx_av4_intro_lead'] );
			$out .= '<p class="av4-p' . ( $lead ? ' av4-lead' : '' ) . '">' . wp_kses_post( $t['html'] ) . '</p>';
			continue;
		}

		if ( 'img' === $t['t'] ) {
			// Two or more photos in a row with no words between them (product shots, as on the
			// photogrammetry article): one row of equal cards, each photo whole inside its card.
			$run = 1;
			while ( ! $intro && $i + $run < $k && 'img' === $tok[ $i + $run ]['t'] && ! $tok[ $i + $run ]['text'] && ! $t['text'] ) {
				$run++;
			}
			if ( $run > 1 ) {
				$out .= '<div class="av4-gallery av4-gallery--' . min( $run, 3 ) . '">';
				for ( $g = 0; $g < $run; $g++ ) {
					$out .= '<figure class="av4-gallery__item">' . threeddx_av4_img( $tok[ $i + $g ], '', '(min-width: 1280px) 416px, (min-width: 768px) 33vw, 100vw' ) . '</figure>';
				}
				$out .= '</div>';
				$i  += $run - 1;
				continue;
			}
			$out .= '<div class="av4-figure">' . threeddx_av4_img( $t, $intro ? 'is-panoramic' : '' ) . '</div>';
			continue;
		}

		if ( 'h3' === $t['t'] ) {
			$out .= '<h3 class="av4-h3">' . wp_kses_post( $t['html'] ) . '</h3>';
			continue;
		}

		if ( 'raw' === $t['t'] ) {
			$out .= '<div class="av4-raw">' . wp_kses_post( $t['html'] ) . '</div>';
		}
	}
	return $out;
}

/**
 * Build the V4 article body from post content.
 *
 * @param string $html     Post content after the_content.
 * @param bool   $use_lead The first intro paragraph is the lead (no excerpt lead shown).
 * @return array { intro: string (lead paragraphs), photo: string, sections: string, cta: string }
 */
function threeddx_article_v4( $html, $use_lead = true ) {
	// Posts imported from the old site still hold WPBakery tags ([vc_row] …), which
	// WordPress prints as text when that plugin is not installed.
	$html   = preg_replace( '/\[\/?vc_[^\]]*\]/', '', (string) $html );
	$html   = preg_replace( '#<p>\s*</p>#', '', $html );
	$tokens = threeddx_av4_tokens( $html );

	// Closing call to action: the last paragraph, when it asks the reader to act.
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

	// Intro, then one group per h2 split by h3.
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
		$cur['runs'][ count( $cur['runs'] ) - 1 ]['tok'][] = $t;
	}
	if ( $cur ) {
		$sections[] = $cur;
	}

	// Intro: paragraphs before the first photo go above it, the rest below.
	$GLOBALS['threeddx_av4_intro_lead'] = $use_lead;
	$before = array();
	$after  = array();
	$photo  = '';
	foreach ( $intro as $t ) {
		if ( 'img' === $t['t'] && ! $photo ) {
			$photo = '<div class="av4-figure av4-figure--panoramic">' . threeddx_av4_img( $t, 'is-panoramic' ) . '</div>';
			continue;
		}
		if ( $photo ) {
			$after[] = $t;
		} else {
			$before[] = $t;
		}
	}
	$intro_html = threeddx_av4_run( $before, '', '', true );
	$GLOBALS['threeddx_av4_intro_lead'] = false;
	$after_html = $after ? threeddx_av4_run( $after, '', '', false ) : '';

	$body = '';
	foreach ( $sections as $s ) {
		$id    = 'av4-' . sanitize_title( $s['h']['text'] );
		$body .= '<section class="av4-section" id="' . esc_attr( $id ) . '"><h2 class="av4-h2">' . wp_kses_post( $s['h']['html'] ) . '</h2>';
		foreach ( $s['runs'] as $r ) {
			$sub = $r['sub'] ? $r['sub']['text'] : '';
			if ( $r['sub'] ) {
				$body .= '<h3 class="av4-h3">' . wp_kses_post( $r['sub']['html'] ) . '</h3>';
			}
			$body .= threeddx_av4_run( $r['tok'], $s['h']['text'] . ' ' . $sub, $sub, false );
		}
		$body .= '</section>';
	}

	return array(
		'intro'    => $intro_html,
		'photo'    => $photo . ( $after_html ? '<div class="av4-section">' . $after_html . '</div>' : '' ),
		'sections' => $body,
		'cta'      => $cta,
	);
}

/**
 * CTA banner heading with its closing phrase in cyan, as in Figma
 * ("... the precision of <cyan>guided full-arch rehabilitation</cyan>.").
 *
 * @param string $text Heading.
 * @return string HTML.
 */
function threeddx_av4_cta_heading( $text ) {
	$text = rtrim( trim( $text ), '.' );
	if ( preg_match( '/^(.*\s(?:of|with|for|to))\s+(\S+(?:\s+\S+){0,4})$/u', $text, $m ) ) {
		return esc_html( $m[1] ) . ' <span class="text-[#4FC2F2]">' . esc_html( $m[2] ) . '</span>.';
	}
	$words = preg_split( '/\s+/u', $text );
	$tail  = array_splice( $words, max( 0, count( $words ) - 3 ) );
	return esc_html( implode( ' ', $words ) ) . ' <span class="text-[#4FC2F2]">' . esc_html( implode( ' ', $tail ) ) . '</span>.';
}
