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
 * Imported posts whose original title and emphasis belong in the article body.
 *
 * @return bool
 */
function threeddx_av4_restore_article_formatting() {
	return is_singular( 'post' ) && is_single( array(
		'what-is-a-stackable-surgical-guide-and-when-do-you-need-one',
		'planning-implants-digitally-why-its-a-must-for-modern-dentistry',
		'all-on-x-a-complete-guide-to-full-arch-guided-surgery',
		'all-on-x-vs-all-on-4-key-differences-in-full-arch-implantology-explained',
		'full-arch-zirconia-vs-acrylic-hybrids-what-dentists-need-to-know',
		'surgical-guides-the-key-to-predictable-implant-success',
		'how-photogrammetry-is-transforming-full-arch-implant-workflows-with-3ddx',
		'how-radiology-reports-enhance-diagnostic-accuracy',
	) );
}

/**
 * Extract inline markup from an article element.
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
	$html = preg_replace( '#</?(span|p|figure|div)(\s[^>]*)?>#i', '', $html );
	if ( threeddx_av4_restore_article_formatting() || ( is_singular( 'post' ) && is_single( array(
		'why-full-arch-zirconia-restorations-are-the-gold-standard-in-dentistry',
		'top-5-freehand-implant-mistakes-and-how-to-avoid-them-with-guided-surgery',
	) ) ) ) {
		$html = preg_replace( '#<b(?:\s[^>]*)?>#i', '<strong>', $html );
		$html = preg_replace( '#</b>#i', '</strong>', $html );
	} else {
		$html = preg_replace( '#</?(b|strong)(\s[^>]*)?>#i', '', $html );
	}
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
			if ( threeddx_av4_restore_article_formatting() ) {
				// Keep the card layout when the markup can be split at the label.
				$whole_bold = preg_match( '#^<strong>([^<]+)</strong>$#i', $html, $bold );
				$content    = $whole_bold ? $bold[1] : $html;
				if ( ! preg_match( '#^(?:[^<]+?|<strong>[^<]+?</strong>)(?:\s*[–—-]\s+|:\s+)(.+)$#us', $content, $parts )
					&& ! preg_match( '#^<strong>[^<]+?:</strong>\s+(.+)$#us', $content, $parts ) ) {
					return null;
				}
				return array( trim( $m[1] ), $whole_bold ? '<strong>' . trim( $parts[1] ) . '</strong>' : trim( $parts[1] ) );
			}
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
	foreach ( $root->getElementsByTagName( 'a' ) as $link ) {
		$href = trim( $link->getAttribute( 'href' ) );
		if ( '' === $href || '#' === $href[0] || preg_match( '#^(?!https?://)[a-z][a-z0-9+.-]*:#i', $href ) ) {
			continue;
		}
		// Links within the site open in the same tab, unless the editor chose a new one.
		if ( ! threeddx_is_external_url( $href ) && '_blank' !== strtolower( $link->getAttribute( 'target' ) ) ) {
			$link->removeAttribute( 'target' );
			continue;
		}
		$rel = preg_split( '/\s+/', strtolower( $link->getAttribute( 'rel' ) ), -1, PREG_SPLIT_NO_EMPTY );
		$rel = array_diff( $rel, array( 'opener' ) );
		$link->setAttribute( 'target', '_blank' );
		$link->setAttribute( 'rel', implode( ' ', array_unique( array_merge( $rel, array( 'noopener' ) ) ) ) );
	}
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
		if ( 'ol' === $tag && is_single( 'all-on-x-vs-all-on-4-key-differences-in-full-arch-implantology-explained' ) ) {
			$previous = end( $tokens );
			if ( 'h' === ( $previous['t'] ?? '' ) && false !== strpos( $previous['text'], 'Key Differences: All-on-X vs All-on-4' ) ) {
				$tokens[ count( $tokens ) - 1 ]['class'] = 'av4-key-differences-heading';
				$n->setAttribute( 'class', 'av4-key-differences-list' );
				$tokens[] = array( 't' => 'key-differences-list', 'html' => $doc->saveHTML( $n ) );
				continue;
			}
		}
		if ( preg_match( '/^h([1-6])$/', $tag, $hm ) ) {
			$text = trim( html_entity_decode( wp_strip_all_tags( $n->textContent ), ENT_QUOTES, 'UTF-8' ) );
			if ( '' !== $text ) {
				$tokens[] = array( 't' => 'h', 'lvl' => (int) $hm[1], 'html' => threeddx_av4_inline( $n ), 'text' => $text );
			}
			// The old blog put many photos in a heading tag of their own: they stay, where they were.
			$imgs( $n, false );
		} elseif ( in_array( $tag, array( 'ul', 'ol' ), true ) ) {
			// "1. Name" as a list of one, then a bullet list: the bullets belong to that name.
			$next = $n->nextElementSibling;
			$prev = $n->previousElementSibling;
			$one  = fn( $e ) => $e && 'ol' === strtolower( $e->nodeName ) && 1 === $e->getElementsByTagName( 'li' )->length;
			$name = $one( $n ) && $next && 'ul' === strtolower( $next->nodeName );
			$own  = 'ul' === $tag && $one( $prev );
			foreach ( $n->getElementsByTagName( 'li' ) as $li ) {
				$inline = threeddx_av4_inline( $li );
				if ( '' !== wp_strip_all_tags( $inline ) ) {
					// 'sub': an item of a list inside another item.
					$tokens[] = array( 't' => 'li', 'html' => $inline, 'ol' => 'ol' === $tag, 'sub' => $own || ! $li->parentNode->isSameNode( $n ), 'name' => $name );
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
	if ( is_single( 'how-photogrammetry-is-transforming-full-arch-implant-workflows-with-3ddx' ) ) {
		$grouped = array();
		for ( $i = 0, $count = count( $tokens ); $i < $count; $i++ ) {
			if ( 'img' !== $tokens[ $i ]['t'] || 'img' !== ( $tokens[ $i + 1 ]['t'] ?? '' ) ) {
				$grouped[] = $tokens[ $i ];
				continue;
			}
			$images = array( $tokens[ $i ] );
			while ( 'img' === ( $tokens[ $i + 1 ]['t'] ?? '' ) ) {
				$images[] = $tokens[ ++$i ];
			}
			$grouped[] = array( 't' => 'image-row', 'images' => $images );
		}
		$tokens = $grouped;
	}
	// Editors use any heading level: the highest one used marks sections, the rest subheads.
	$levels = array_column( array_filter( $tokens, fn( $t ) => 'h' === $t['t'] ), 'lvl' );
	// A level used only once (a stray h1 title) does not split the article.
	$counts = array_count_values( $levels );
	$multi  = array_keys( array_filter( $counts, fn( $c ) => $c > 1 ) );
	$top    = $multi ? min( $multi ) : ( $levels ? min( $levels ) : 2 );
	foreach ( $tokens as &$t ) {
		if ( 'h' === $t['t'] ) {
			$t['t'] = isset( $t['class'] ) || $t['lvl'] <= $top ? 'h2' : 'h3';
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
 * @param string $size  WordPress attachment size.
 * @return string
 */
function threeddx_av4_img( $img, $class, $sizes = '(min-width: 1280px) 960px, 100vw', $size = 'large' ) {
	if ( $img['id'] && wp_attachment_is_image( $img['id'] ) ) {
		$attr = array( 'class' => $class, 'loading' => 'lazy', 'sizes' => $sizes, 'alt' => $img['alt'] );
		$meta = wp_get_attachment_metadata( $img['id'] );
		if ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
			// The photo's own width and shape, so the CSS never enlarges or cuts it.
			if ( false !== strpos( $class, 'stepcard__img' ) && abs( $meta['width'] / $meta['height'] / 1.75 - 1 ) > 0.08 ) {
				$attr['class'] .= ' is-whole';
			}
			$attr['style'] = sprintf( '--w:%dpx;--r:%s', $meta['width'], number_format( $meta['width'] / $meta['height'], 3, '.', '' ) );
		}
		return wp_get_attachment_image( $img['id'], $size, false, $attr );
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
	if ( threeddx_av4_restore_article_formatting() && $html !== wp_strip_all_tags( $html ) ) {
		return wp_kses_post( $html );
	}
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
			$out .= '<li><span class="av4-steps__index' . ( $i === $n - 1 && $n > 2 ? ' is-last' : '' ) . '">' . ( $i + 1 ) . '</span><p>' . threeddx_av4_li_text( $items[ $i ] ) . '</p></li>';
		}
		return $out . '</ol>';
	}

	if ( ! $beside ) {
		// Cards.
		if ( $all_term && $n >= 2 ) {
			$numbered = $n > 2;
			$out      = '<div class="av4-cards' . ( $numbered ? ' av4-cards--numbered' : '' ) . '">';
			foreach ( $terms as $i => $t ) {
				$description = threeddx_av4_restore_article_formatting() ? wp_kses_post( $t[1] ) : esc_html( $t[1] );
				$out .= '<div class="av4-card">' . ( $numbered ? '<p class="av4-card__num">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</p>' : '' ) . '<p class="av4-card__title">' . esc_html( $t[0] ) . '</p><p class="av4-card__text">' . $description . '</p></div>';
			}
			return $out . '</div>';
		}
		// Chips.
		$short = $n >= 3 && count( array_filter( $plain, fn( $s ) => mb_strlen( trim( $s ) ) <= 40 && ! preg_match( '/[.!?]\s*$/', trim( $s ) ) ) ) === $n;
		if ( $short ) {
			$out = '<ul class="av4-chips">';
			foreach ( $plain as $i => $s ) {
				$out .= '<li>' . ( threeddx_av4_restore_article_formatting() ? wp_kses_post( $items[ $i ] ) : esc_html( trim( $s ) ) ) . '</li>';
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
				$in_row = is_single( 'all-on-x-a-complete-guide-to-full-arch-guided-surgery' )
					&& 'Guided Surgical Workflow' === $sub;
				$sizes  = $in_row ? '(min-width: 768px) 25vw, 50vw' : '(min-width: 1280px) 632px, 100vw';
				$out   .= '<div class="' . ( $in_row ? 'av4-image-row' : 'av4-stepgrid' ) . '">';
				foreach ( $run as $n => $pr ) {
					$out .= '<figure class="av4-stepcard">' . threeddx_av4_img( $pr[1], 'av4-stepcard__img', $sizes ) . '<figcaption><span class="av4-stepcard__label">' . esc_html( sprintf( __( 'Step %d', 'threeddx' ), $n + 1 ) ) . '</span><span class="av4-stepcard__text">' . wp_kses_post( $pr[0]['html'] ) . '</span></figcaption></figure>';
				}
				$out .= '</div>';
				$i    = $j - 1;
				continue;
			}
		}

		// Named groups (two or more names, each with its own points): one card each.
		if ( 'li' === $t['t'] && ! empty( $t['name'] ) ) {
			$groups = array();
			$j      = $i;
			while ( $j < $k && 'li' === $tok[ $j ]['t'] && ( ! empty( $tok[ $j ]['name'] ) || ! empty( $tok[ $j ]['sub'] ) ) ) {
				if ( ! empty( $tok[ $j ]['name'] ) ) {
					$groups[] = array( 'name' => $tok[ $j ]['html'], 'items' => array() );
				} else {
					$groups[ count( $groups ) - 1 ]['items'][] = $tok[ $j ]['html'];
				}
				$j++;
			}
			if ( count( $groups ) > 1 ) {
				$out .= '<ol class="av4-groups">';
				foreach ( $groups as $n => $g ) {
					$out .= '<li class="av4-group"><p class="av4-group__name"><span aria-hidden="true">' . ( $n + 1 ) . '</span>' . wp_kses_post( $g['name'] ) . '</p><ul><li>' . implode( '</li><li>', array_map( 'wp_kses_post', $g['items'] ) ) . '</li></ul></li>';
				}
				$out .= '</ol>';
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
			// Two or more photos after the list make a row of their own under it.
			if ( ! $img && $j < $k && 'img' === $tok[ $j ]['t'] && ! $tok[ $j ]['text'] && 'img' !== ( $tok[ $j + 1 ]['t'] ?? '' ) ) {
				$img = $tok[ $j ];
				$j++;
			}
			if ( $img ) {
				$terms    = array_map( 'threeddx_av4_term', $items );
				$numbered = count( $items ) > 1 && ! in_array( null, $terms, true ) && preg_match( '/workflow|process|step|protocol|how it works/i', $heading );
				$angulation = is_single( 'top-5-freehand-implant-mistakes-and-how-to-avoid-them-with-guided-surgery' ) && false !== stripos( $heading, 'Improper Implant Angulation' );
				$modifier   = $angulation ? ' av4-media--angulation' : ( $numbered ? ' av4-media--steps' : '' );
				$image      = $angulation
					? threeddx_av4_img( $img, '', '(min-width: 360px) 300px, 100vw', 'full' )
					: threeddx_av4_img( $img, '', '(min-width: 1280px) 560px, 100vw' );
				$out       .= '<div class="av4-media' . $modifier . '"><div class="av4-media__text">' . threeddx_av4_list( $items, $heading, true ) . '</div><div class="av4-media__img">' . $image . '</div></div>';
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
				$out .= '<div class="av4-gallery av4-gallery--' . ( 4 === $run ? 4 : min( $run, 3 ) ) . '">';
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

		if ( 'image-row' === $t['t'] ) {
			$out  .= '<div class="av4-image-row">';
			$sizes = count( $t['images'] ) > 2 ? '(min-width: 768px) 25vw, 50vw' : '50vw';
			foreach ( $t['images'] as $image ) {
				$out .= threeddx_av4_img( $image, '', $sizes );
			}
			$out .= '</div>';
			continue;
		}

		if ( 'h3' === $t['t'] ) {
			$out .= '<h3 class="av4-h3">' . wp_kses_post( $t['html'] ) . '</h3>';
			continue;
		}

		if ( 'key-differences-list' === $t['t'] ) {
			$list = wp_kses_post( $t['html'] );
			if ( 'img' === ( $tok[ $i + 1 ]['t'] ?? '' ) ) {
				$i++;
				$out .= '<div class="av4-media"><div class="av4-media__text">' . $list . '</div><div class="av4-media__img">' . threeddx_av4_img( $tok[ $i ], '', '(min-width: 1280px) 560px, 100vw' ) . '</div></div>';
			} else {
				$out .= $list;
			}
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
	$side_photo = is_single( 'all-on-x-a-complete-guide-to-full-arch-guided-surgery' );
	foreach ( $intro as $t ) {
		if ( 'img' === $t['t'] && ! $photo ) {
			$photo = $side_photo
				? '<div class="av4-media__img">' . threeddx_av4_img( $t, '', '(min-width: 1280px) 490px, (min-width: 1024px) 44vw, 100vw' ) . '</div>'
				: '<div class="av4-figure av4-figure--panoramic">' . threeddx_av4_img( $t, 'is-panoramic' ) . '</div>';
			continue;
		}
		if ( $photo ) {
			$after[] = $t;
		} else {
			$before[] = $t;
		}
	}
	$intro_html = threeddx_av4_run( $before, '', '', true );
	if ( $side_photo && $photo ) {
		$intro_html = '<div class="av4-media"><div class="av4-media__text av4-intro">' . $intro_html . '</div>' . $photo . '</div>';
		$photo = '';
	}
	$GLOBALS['threeddx_av4_intro_lead'] = false;
	$after_html = $after ? threeddx_av4_run( $after, '', '', false ) : '';

	$body = '';
	foreach ( $sections as $s ) {
		$id    = 'av4-' . sanitize_title( $s['h']['text'] );
		$class = trim( 'av4-h2 ' . ( $s['h']['class'] ?? '' ) );
		$body .= '<section class="av4-section" id="' . esc_attr( $id ) . '"><h2 class="' . esc_attr( $class ) . '">' . wp_kses_post( $s['h']['html'] ) . '</h2>';
		foreach ( $s['runs'] as $r ) {
			$sub = $r['sub'] ? $r['sub']['text'] : '';
			if ( $r['sub'] ) {
				$body .= '<h3 class="av4-h3">' . wp_kses_post( $r['sub']['html'] ) . '</h3>';
			}
			if ( in_array( $id, array( 'av4-zirconia-vs-acrylic-full-arch-the-basics', 'av4-esthetics-translucency', 'av4-patient-centered-factors' ), true )
				&& is_single( 'full-arch-zirconia-vs-acrylic-hybrids-what-dentists-need-to-know' )
				&& count( $r['tok'] ) > 1
				&& 'img' === end( $r['tok'] )['t'] ) {
				$images = array();
				while ( 'img' === ( end( $r['tok'] )['t'] ?? '' ) ) {
					$images[] = array_pop( $r['tok'] );
				}
				$image_row = count( $images ) > 1;
				$photos    = '';
				foreach ( array_reverse( $images ) as $image ) {
					$photos .= threeddx_av4_img( $image, '', $image_row
						? '(min-width: 1280px) 235px, (min-width: 1024px) 22vw, 50vw'
						: '(min-width: 1280px) 490px, (min-width: 1024px) 44vw, 100vw' );
				}
				$body .= '<div class="av4-media"><div class="av4-media__text av4-intro">'
					. threeddx_av4_run( $r['tok'], $s['h']['text'] . ' ' . $sub, $sub, false )
					. '</div><div class="av4-media__img">'
					. ( $image_row ? '<div class="av4-image-row">' . $photos . '</div>' : $photos )
					. '</div></div>';
				continue;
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
