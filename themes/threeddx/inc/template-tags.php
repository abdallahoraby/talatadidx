<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package threeddx
 */

if ( ! function_exists( 'threeddx_is_external_url' ) ) :
	/**
	 * Whether a URL points to another site (http/https on a host other than this one).
	 *
	 * @param string $url URL.
	 */
	function threeddx_is_external_url( $url ) {
		$host = wp_parse_url( (string) $url, PHP_URL_HOST );
		return $host && strtolower( $host ) !== strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	}
endif;

if ( ! function_exists( 'threeddx_link_target' ) ) :
	/**
	 * target/rel attributes (with a leading space) for a link: links to other
	 * sites always open in a new tab; others keep the given target, if any.
	 *
	 * @param string $url    URL.
	 * @param string $target Target the editor chose ('' for none).
	 */
	function threeddx_link_target( $url, $target = '' ) {
		if ( '_blank' === $target || threeddx_is_external_url( $url ) ) {
			return ' target="_blank" rel="noopener noreferrer"';
		}
		return $target ? ' target="' . esc_attr( $target ) . '"' : '';
	}
endif;

if ( ! function_exists( 'threeddx_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function threeddx_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'threeddx' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'threeddx_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function threeddx_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'threeddx' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'threeddx_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function threeddx_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'threeddx' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'threeddx' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'threeddx' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'threeddx' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'threeddx' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'threeddx' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'threeddx_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function threeddx_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
					the_post_thumbnail(
						'post-thumbnail',
						array(
							'alt' => the_title_attribute(
								array(
									'echo' => false,
								)
							),
						)
					);
				?>
			</a>

			<?php
		endif; // End is_singular().
	}
endif;

if ( ! function_exists( 'threeddx_social_icon' ) ) :
	/**
	 * Returns an inline SVG icon for a footer social-link platform key.
	 *
	 * @param string $platform One of: linkedin, facebook, x, youtube, instagram, tiktok.
	 * @return string Inline SVG markup, or an empty string if unknown.
	 */
	function threeddx_social_icon( $platform ) {
		$icons = array(
			'linkedin'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.03-1.85-3.03-1.86 0-2.14 1.45-2.14 2.94v5.66H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.38-1.85 3.61 0 4.28 2.38 4.28 5.47zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56z"/></svg>',
			'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.2h-3.1V7.7c0-.9.3-1.6 1.7-1.6h1.5V3.2c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1v2.6H7.3V13h2.5v8z"/></svg>',
			'x'         => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 3l7.5 9.1L3.4 21h2.3l5.9-6.8 4.6 6.8H21l-7.8-9.7L20 3h-2.3l-5.5 6.3L7 3z"/></svg>',
			'youtube'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2s-.2-1.5-.8-2.1c-.8-.8-1.7-.8-2.1-.9C15.9 4 12 4 12 4s-3.9 0-6.7.2c-.4 0-1.3.1-2.1.9-.6.6-.8 2.1-.8 2.1S2.2 9 2.2 10.8v1.4c0 1.8.2 3.6.2 3.6s.2 1.5.8 2.1c.8.8 1.8.8 2.3.9 1.7.1 7.5.2 7.5.2s3.9 0 6.7-.2c.4 0 1.3-.1 2.1-.9.6-.6.8-2.1.8-2.1s.2-1.8.2-3.6v-1.4c0-1.8-.2-3.6-.2-3.6zM9.9 14.6V8.9l5.4 2.9z"/></svg>',
			'instagram' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2c2.7 0 3.1 0 4.1.1 1 .1 1.7.2 2.3.5.6.3 1.1.6 1.6 1.1.5.5.8 1 1.1 1.6.3.6.4 1.3.5 2.3.1 1 .1 1.4.1 4.1s0 3.1-.1 4.1c-.1 1-.2 1.7-.5 2.3-.3.6-.6 1.1-1.1 1.6-.5.5-1 .8-1.6 1.1-.6.3-1.3.4-2.3.5-1 .1-1.4.1-4.1.1s-3.1 0-4.1-.1c-1-.1-1.7-.2-2.3-.5-.6-.3-1.1-.6-1.6-1.1-.5-.5-.8-1-1.1-1.6-.3-.6-.4-1.3-.5-2.3C2 15.1 2 14.7 2 12s0-3.1.1-4.1c.1-1 .2-1.7.5-2.3.3-.6.6-1.1 1.1-1.6.5-.5 1-.8 1.6-1.1.6-.3 1.3-.4 2.3-.5C8.9 2 9.3 2 12 2zm0 1.8c-2.6 0-2.9 0-4 .1-.8 0-1.3.2-1.6.3-.4.2-.7.3-1 .6-.3.3-.5.6-.6 1-.1.3-.3.8-.3 1.6-.1 1.1-.1 1.4-.1 4s0 2.9.1 4c0 .8.2 1.3.3 1.6.2.4.3.7.6 1 .3.3.6.5 1 .6.3.1.8.3 1.6.3 1.1.1 1.4.1 4 .1s2.9 0 4-.1c.8 0 1.3-.2 1.6-.3.4-.2.7-.3 1-.6.3-.3.5-.6.6-1 .1-.3.3-.8.3-1.6.1-1.1.1-1.4.1-4s0-2.9-.1-4c0-.8-.2-1.3-.3-1.6-.2-.4-.3-.7-.6-1-.3-.3-.6-.5-1-.6-.3-.1-.8-.3-1.6-.3-1.1-.1-1.4-.1-4-.1zm0 3.5a4.7 4.7 0 1 1 0 9.4 4.7 4.7 0 0 1 0-9.4zm0 1.8a2.9 2.9 0 1 0 0 5.8 2.9 2.9 0 0 0 0-5.8zm4.9-2a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2z"/></svg>',
			'tiktok'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 5.8c-.9-.9-1.4-2.1-1.4-3.5h-3v13.4c0 1.5-1.2 2.6-2.6 2.6a2.6 2.6 0 0 1 0-5.2c.3 0 .5 0 .8.1v-3c-.3 0-.5-.1-.8-.1a5.6 5.6 0 1 0 5.6 5.6V9.1c1.1.8 2.4 1.3 3.9 1.3v-3c-.9 0-1.7-.3-2.5-.6z"/></svg>',
		);

		return isset( $icons[ $platform ] ) ? $icons[ $platform ] : '';
	}
endif;

if ( ! function_exists( 'threeddx_social_label' ) ) :
	/**
	 * Human-readable platform name for an icon-only social link's aria-label.
	 *
	 * @param string $platform One of: linkedin, facebook, x, youtube, instagram, tiktok.
	 * @return string Label, e.g. "LinkedIn (opens in a new tab)".
	 */
	function threeddx_social_label( $platform ) {
		$names = array(
			'linkedin'  => 'LinkedIn',
			'facebook'  => 'Facebook',
			'x'         => 'X (Twitter)',
			'youtube'   => 'YouTube',
			'instagram' => 'Instagram',
			'tiktok'    => 'TikTok',
		);

		$name = isset( $names[ $platform ] ) ? $names[ $platform ] : ucfirst( (string) $platform );

		/* translators: %s: social network name. */
		return sprintf( __( '%s (opens in a new tab)', 'threeddx' ), $name );
	}
endif;

if ( ! function_exists( 'threeddx_icon' ) ) :
	/**
	 * Returns an inline SVG icon by name. Sized via the wrapping element
	 * (h-full w-full baked in), so wrap the output in a fixed-size span,
	 * e.g. <span class="h-4 w-4"><?php echo threeddx_icon( 'calendar' ); ?></span>.
	 *
	 * @param string $name One of: calendar, person, arrow-diagonal, quote, star,
	 *                     mail, document, phone, chevron-down, search.
	 * @return string Inline SVG markup, or an empty string if unknown.
	 */
	function threeddx_icon( $name ) {
		$icons = array(
			'calendar'       => '<svg class="h-full w-full" viewBox="0 0 18 18" fill="none"><path d="M5.3633 1.15192C5.1353 1.21192 4.9463 1.32592 4.7963 1.49392C4.6463 1.66192 4.5533 1.85992 4.5173 2.08792L4.4993 2.24992H3.8333C3.4613 2.24992 3.1913 2.26492 3.0233 2.29492C2.8553 2.32492 2.6813 2.38792 2.5013 2.48392C2.2973 2.59192 2.1143 2.73892 1.9523 2.92492C1.7903 3.11092 1.6733 3.31192 1.6013 3.52792C1.5773 3.61192 1.5593 3.74992 1.5473 3.94192C1.5353 4.18192 1.5293 4.71592 1.5293 5.54392V13.5899C1.5293 14.4059 1.5353 14.9399 1.5473 15.1919C1.5593 15.3839 1.5773 15.5159 1.6013 15.5879C1.6733 15.8039 1.7903 16.0079 1.9523 16.1999C2.1143 16.3919 2.2973 16.5419 2.5013 16.6499L2.5733 16.6859C2.6813 16.7459 2.7833 16.7819 2.8793 16.7939C3.0233 16.8299 3.2813 16.8509 3.6533 16.8569C4.0253 16.8629 4.6373 16.8659 5.4893 16.8659H14.9933L15.2273 16.7759C15.5033 16.6799 15.7463 16.5239 15.9563 16.3079C16.1663 16.0919 16.3133 15.8519 16.3973 15.5879C16.4213 15.5159 16.4393 15.3839 16.4513 15.1919C16.4633 14.9399 16.4693 14.4059 16.4693 13.5899V5.54392C16.4693 4.71592 16.4633 4.18192 16.4513 3.94192C16.4393 3.74992 16.4213 3.61192 16.3973 3.52792C16.3133 3.26392 16.1663 3.02392 15.9563 2.80792C15.7463 2.59192 15.5033 2.43592 15.2273 2.33992C15.1073 2.31592 14.9993 2.29792 14.9033 2.28592C14.7833 2.27392 14.5673 2.26192 14.2553 2.24992H13.4993L13.4813 2.08792C13.4573 1.97992 13.4123 1.85392 13.3463 1.70992C13.2803 1.56592 13.2173 1.46992 13.1573 1.42192C13.0973 1.37392 12.9953 1.31392 12.8513 1.24192C12.7793 1.19392 12.7193 1.16692 12.6713 1.16092C12.6233 1.15492 12.5273 1.15192 12.3833 1.15192C12.2393 1.15192 12.1403 1.15492 12.0863 1.16092C12.0323 1.16692 11.9693 1.18792 11.8973 1.22392C11.7293 1.30792 11.5883 1.42792 11.4743 1.58392C11.3603 1.73992 11.2913 1.90792 11.2673 2.08792L11.2493 2.24992H6.7493L6.7313 2.08792C6.6713 1.71592 6.4793 1.43992 6.1553 1.25992C6.0353 1.19992 5.9003 1.16092 5.7503 1.14292C5.6003 1.12492 5.4713 1.12792 5.3633 1.15192ZM5.7773 1.92592C5.8733 1.96192 5.9363 2.02792 5.9663 2.12392C5.9963 2.21992 6.0113 2.38192 6.0113 2.60992C6.0113 2.87392 5.9933 3.05392 5.9573 3.14992C5.9333 3.20992 5.8883 3.26092 5.8223 3.30292C5.7563 3.34492 5.6903 3.36592 5.6243 3.36592C5.5583 3.36592 5.4923 3.34492 5.4263 3.30292C5.3603 3.26092 5.3153 3.20992 5.2913 3.14992C5.2553 3.05392 5.2373 2.87392 5.2373 2.60992C5.2373 2.38192 5.2523 2.21992 5.2823 2.12392C5.3123 2.02792 5.3663 1.96192 5.4443 1.92592C5.5223 1.88992 5.5793 1.87192 5.6153 1.87192C5.6513 1.87192 5.7053 1.88992 5.7773 1.92592ZM12.5273 1.92592C12.6233 1.96192 12.6863 2.02792 12.7163 2.12392C12.7463 2.21992 12.7613 2.38192 12.7613 2.60992C12.7613 2.87392 12.7433 3.05392 12.7073 3.14992C12.6833 3.20992 12.6383 3.26092 12.5723 3.30292C12.5063 3.34492 12.4403 3.36592 12.3743 3.36592C12.3083 3.36592 12.2423 3.34492 12.1763 3.30292C12.1103 3.26092 12.0653 3.20992 12.0413 3.14992C12.0053 3.05392 11.9873 2.87392 11.9873 2.60992C11.9873 2.38192 12.0023 2.21992 12.0323 2.12392C12.0623 2.02792 12.1163 1.96192 12.1943 1.92592C12.2723 1.88992 12.3293 1.87192 12.3653 1.87192C12.4013 1.87192 12.4553 1.88992 12.5273 1.92592ZM4.5173 3.14992C4.5413 3.32992 4.6073 3.49792 4.7153 3.65392C4.8233 3.80992 4.9673 3.92992 5.1473 4.01392C5.2073 4.04992 5.2643 4.07092 5.3183 4.07692C5.3723 4.08292 5.4743 4.08592 5.6243 4.08592C5.7743 4.08592 5.8763 4.08292 5.9303 4.07692C5.9843 4.07092 6.0473 4.04992 6.1193 4.01392C6.2873 3.91792 6.4283 3.79492 6.5423 3.64492C6.6563 3.49492 6.7193 3.32992 6.7313 3.14992L6.7673 2.98792H11.2313L11.2673 3.14992C11.2913 3.32992 11.3573 3.49792 11.4653 3.65392C11.5733 3.80992 11.7173 3.92992 11.8973 4.01392C12.0053 4.06192 12.1643 4.08592 12.3743 4.08592C12.5843 4.08592 12.7493 4.06192 12.8693 4.01392C13.0373 3.91792 13.1783 3.79492 13.2923 3.64492C13.4063 3.49492 13.4693 3.32992 13.4813 3.14992L13.5173 2.98792H14.1833C14.6273 2.99992 14.9063 3.02992 15.0203 3.07792C15.1343 3.12592 15.2543 3.20692 15.3803 3.32092C15.5063 3.43492 15.5933 3.53992 15.6413 3.63592C15.6893 3.73192 15.7163 3.82792 15.7223 3.92392C15.7283 4.01992 15.7373 4.27792 15.7493 4.69792V5.61592H2.2493V4.69792C2.2613 4.28992 2.2703 4.03492 2.2763 3.93292C2.2823 3.83092 2.3093 3.74392 2.3573 3.67192C2.4293 3.49192 2.5793 3.31792 2.8073 3.14992C2.9033 3.08992 3.0293 3.04792 3.1853 3.02392C3.3413 2.99992 3.5753 2.98792 3.8873 2.98792H4.4813L4.5173 3.14992ZM15.7493 10.8179L15.7313 15.2819L15.6413 15.4619C15.5933 15.5819 15.5063 15.6989 15.3803 15.8129C15.2543 15.9269 15.1373 16.0019 15.0293 16.0379C14.9213 16.0739 14.5853 16.0979 14.0213 16.1099C13.2893 16.1219 11.6183 16.1279 9.0083 16.1279C6.3983 16.1279 4.7213 16.1219 3.9773 16.1099C3.4133 16.0979 3.0773 16.0739 2.9693 16.0379C2.8613 16.0019 2.7443 15.9269 2.6183 15.8129C2.4923 15.6989 2.4053 15.5819 2.3573 15.4619L2.2673 15.2819L2.2493 10.8179V6.35392H15.7493V10.8179ZM4.2113 7.93792C4.0433 7.99792 3.9173 8.11792 3.8333 8.29792C3.7973 8.35792 3.7763 8.43292 3.7703 8.52292C3.7643 8.61292 3.7613 8.84992 3.7613 9.23392L3.7793 10.0079L3.8873 10.1699C3.9473 10.2539 4.0373 10.3319 4.1573 10.4039C4.2293 10.4519 4.3043 10.4789 4.3823 10.4849C4.4603 10.4909 4.6883 10.4939 5.0663 10.4939C5.4443 10.4939 5.6693 10.4909 5.7413 10.4849C5.8133 10.4789 5.8853 10.4549 5.9573 10.4129C6.0293 10.3709 6.1253 10.2899 6.2453 10.1699L6.3533 10.0079V9.26992C6.3653 8.86192 6.3623 8.59492 6.3443 8.46892C6.3263 8.34292 6.2693 8.22592 6.1733 8.11792C6.0773 8.00992 5.9663 7.94092 5.8403 7.91092C5.7143 7.88092 5.4533 7.87192 5.0573 7.88392H4.4633C4.3433 7.89592 4.2593 7.91392 4.2113 7.93792ZM5.6333 9.17992V9.73792H4.4993V8.60392H5.6333V9.17992ZM8.1533 7.93792C7.9973 7.98592 7.8653 8.10592 7.7573 8.29792C7.7333 8.35792 7.7183 8.43292 7.7123 8.52292C7.7063 8.61292 7.7033 8.84992 7.7033 9.23392L7.7213 10.0079L7.8293 10.1699C7.8773 10.2419 7.9613 10.3199 8.0813 10.4039C8.1653 10.4519 8.2463 10.4789 8.3243 10.4849C8.4023 10.4909 8.6273 10.4939 8.9993 10.4939C9.3713 10.4939 9.5963 10.4909 9.6743 10.4849C9.7523 10.4789 9.8363 10.4489 9.9263 10.3949C10.0163 10.3409 10.0973 10.2659 10.1693 10.1699L10.2773 10.0079L10.2953 9.26992C10.3073 8.86192 10.3043 8.59492 10.2863 8.46892C10.2683 8.34292 10.2113 8.22592 10.1153 8.11792C10.0193 8.00992 9.9083 7.94092 9.7823 7.91092C9.6563 7.88092 9.3953 7.87192 8.9993 7.88392H8.4053C8.2733 7.89592 8.1893 7.91392 8.1533 7.93792ZM9.5573 9.17992V9.73792H8.4413V8.60392H9.5573V9.17992ZM12.0953 7.93792C11.9393 7.98592 11.8073 8.10592 11.6993 8.29792C11.6753 8.36992 11.6573 8.44792 11.6453 8.53192C11.6333 8.65192 11.6333 8.88592 11.6453 9.23392L11.6633 10.0079L11.7533 10.1699C11.8733 10.2899 11.9693 10.3709 12.0413 10.4129C12.1133 10.4549 12.1883 10.4789 12.2663 10.4849C12.3443 10.4909 12.5693 10.4939 12.9413 10.4939C13.3133 10.4939 13.5383 10.4909 13.6163 10.4849C13.6943 10.4789 13.7753 10.4519 13.8593 10.4039C13.9793 10.3199 14.0633 10.2419 14.1113 10.1699L14.2193 10.0079L14.2373 9.26992C14.2373 8.86192 14.2283 8.59492 14.2103 8.46892C14.1923 8.34292 14.1413 8.23192 14.0573 8.13592C13.9493 8.01592 13.8353 7.94092 13.7153 7.91092C13.5953 7.88092 13.3373 7.87192 12.9413 7.88392H12.3293C12.2213 7.89592 12.1433 7.91392 12.0953 7.93792ZM13.4993 9.17992V9.73792H12.3833V8.60392H13.4993V9.17992ZM4.3193 12.0239C4.0793 12.0959 3.9113 12.2399 3.8153 12.4559C3.7793 12.5639 3.7613 12.8519 3.7613 13.3199C3.7613 13.7279 3.7733 13.9889 3.7973 14.1029C3.8213 14.2169 3.8843 14.3189 3.9863 14.4089C4.0883 14.4989 4.1993 14.5559 4.3193 14.5799C4.4393 14.6039 4.6943 14.6159 5.0843 14.6159C5.4743 14.6159 5.7293 14.6039 5.8493 14.5799C5.9693 14.5559 6.0773 14.4899 6.1733 14.3819C6.2693 14.2739 6.3263 14.1569 6.3443 14.0309C6.3623 13.9049 6.3653 13.6379 6.3533 13.2299V12.4919L6.2453 12.3299C6.1733 12.2339 6.0833 12.1559 5.9753 12.0959C5.9033 12.0479 5.8283 12.0209 5.7503 12.0149C5.6723 12.0089 5.4593 12.0059 5.1113 12.0059C4.9313 11.9939 4.7633 11.9909 4.6073 11.9969C4.4513 12.0029 4.3553 12.0119 4.3193 12.0239ZM5.6333 13.3199V13.8779H4.4993V12.7619H5.6333V13.3199ZM8.2613 12.0239C8.0213 12.0959 7.8533 12.2399 7.7573 12.4559C7.7333 12.5039 7.7153 12.5879 7.7033 12.7079V13.3199C7.7033 13.7279 7.7153 13.9889 7.7393 14.1029C7.7633 14.2169 7.8263 14.3219 7.9283 14.4179C8.0303 14.5139 8.1383 14.5709 8.2523 14.5889C8.3663 14.6069 8.6213 14.6159 9.0173 14.6159C9.4133 14.6159 9.6713 14.6039 9.7913 14.5799C9.9113 14.5559 10.0193 14.4899 10.1153 14.3819C10.2113 14.2739 10.2683 14.1569 10.2863 14.0309C10.3043 13.9049 10.3073 13.6379 10.2953 13.2299L10.2773 12.4919L10.1693 12.3299C10.1213 12.2459 10.0373 12.1679 9.9173 12.0959C9.8333 12.0479 9.7553 12.0209 9.6833 12.0149C9.6113 12.0089 9.4013 12.0059 9.0533 12.0059C8.8733 11.9939 8.7053 11.9909 8.5493 11.9969C8.3933 12.0029 8.2973 12.0119 8.2613 12.0239ZM9.5573 13.3199V13.8779H8.4413V12.7619H9.5573V13.3199ZM12.2033 12.0239C11.9633 12.0959 11.7893 12.2399 11.6813 12.4559C11.6693 12.5039 11.6573 12.5879 11.6453 12.7079V13.3199C11.6453 13.7279 11.6573 13.9889 11.6813 14.1029C11.7053 14.2169 11.7653 14.3189 11.8613 14.4089C11.9573 14.4989 12.0653 14.5559 12.1853 14.5799C12.3053 14.6039 12.5633 14.6159 12.9593 14.6159C13.3553 14.6159 13.6103 14.6039 13.7243 14.5799C13.8383 14.5559 13.9493 14.4839 14.0573 14.3639C14.1413 14.2679 14.1923 14.1569 14.2103 14.0309C14.2283 13.9049 14.2373 13.6379 14.2373 13.2299L14.2193 12.4919L14.1113 12.3299C14.0753 12.2699 13.9973 12.1979 13.8773 12.1139L13.8593 12.0959C13.7753 12.0479 13.6943 12.0209 13.6163 12.0149C13.5383 12.0089 13.3313 12.0059 12.9953 12.0059C12.8153 11.9939 12.6473 11.9909 12.4913 11.9969C12.3353 12.0029 12.2393 12.0119 12.2033 12.0239ZM13.4993 13.3199V13.8779H12.3833V12.7619H13.4993V13.3199Z" fill="#3368C6"/></svg>',
			'person'         => '<svg class="h-full w-full" viewBox="0 0 18 18" fill="none"><path d="M7.398 8.676C8.586 8.676 9.606 8.25 10.458 7.398C11.31 6.546 11.736 5.523 11.736 4.329C11.736 3.135 11.307 2.115 10.449 1.269C9.591 0.423 8.565 0 7.371 0C6.177 0 5.16 0.432 4.32 1.296C3.48 2.16 3.06 3.18 3.06 4.356C3.06 5.532 3.48 6.546 4.32 7.398C5.16 8.25 6.186 8.676 7.398 8.676ZM5.076 2.016C5.712 1.38 6.486 1.062 7.398 1.062C8.31 1.062 9.084 1.38 9.72 2.016C10.356 2.652 10.674 3.426 10.674 4.338C10.674 5.25 10.356 6.024 9.72 6.66C9.084 7.296 8.31 7.614 7.398 7.614C6.486 7.614 5.712 7.296 5.076 6.66C4.44 6.024 4.122 5.25 4.122 4.338C4.122 3.426 4.44 2.652 5.076 2.016ZM14.976 13.842C14.964 13.53 14.916 13.152 14.832 12.708C14.76 12.312 14.667 11.934 14.553 11.574C14.439 11.214 14.286 10.854 14.094 10.494C13.866 10.122 13.626 9.816 13.374 9.576C13.11 9.312 12.774 9.096 12.366 8.928C11.982 8.772 11.544 8.694 11.052 8.694C10.956 8.694 10.857 8.715 10.755 8.757C10.653 8.799 10.518 8.88 10.35 9L9.612 9.468C9.348 9.624 9.036 9.762 8.676 9.882C8.256 10.014 7.863 10.08 7.497 10.08C7.131 10.08 6.753 10.017 6.363 9.891C5.973 9.765 5.652 9.624 5.4 9.468C5.1 9.264 4.86 9.105 4.68 8.991C4.5 8.877 4.359 8.799 4.257 8.757C4.155 8.715 4.056 8.694 3.96 8.694C3.48 8.694 3.045 8.772 2.655 8.928C2.265 9.084 1.932 9.294 1.656 9.558C1.38 9.822 1.14 10.134 0.936 10.494C0.732 10.854 0.573 11.205 0.459 11.547C0.345 11.889 0.249 12.279 0.171 12.717C0.093 13.155 0.048 13.53 0.036 13.842C0.012 14.298 0 14.652 0 14.904C0 15.852 0.3 16.605 0.9 17.163C1.5 17.721 2.256 18 3.168 18H11.844C12.78 18 13.542 17.724 14.13 17.172C14.718 16.62 15.012 15.864 15.012 14.904C15.012 14.424 15 14.07 14.976 13.842ZM13.41 16.398C13.038 16.758 12.516 16.938 11.844 16.938H3.168C2.496 16.938 1.977 16.758 1.611 16.398C1.245 16.038 1.062 15.54 1.062 14.904C1.062 14.46 1.074 14.13 1.098 13.914C1.122 13.542 1.164 13.2 1.224 12.888C1.272 12.6 1.35 12.264 1.458 11.88C1.59 11.52 1.722 11.232 1.854 11.016C1.998 10.74 2.169 10.509 2.367 10.323C2.565 10.137 2.79 9.996 3.042 9.9C3.294 9.804 3.57 9.756 3.87 9.756C3.906 9.768 3.978 9.81 4.086 9.882L4.824 10.35C5.16 10.554 5.562 10.734 6.03 10.89C6.498 11.046 6.993 11.124 7.515 11.124C8.037 11.124 8.532 11.046 9 10.89C9.504 10.71 9.9 10.53 10.188 10.35L10.926 9.882C10.998 9.834 11.07 9.792 11.142 9.756C11.442 9.756 11.724 9.804 11.988 9.9C12.252 9.996 12.477 10.137 12.663 10.323C12.849 10.509 13.02 10.74 13.176 11.016C13.344 11.34 13.47 11.628 13.554 11.88C13.662 12.24 13.746 12.576 13.806 12.888C13.878 13.368 13.92 13.71 13.932 13.914C13.956 14.346 13.968 14.676 13.968 14.904C13.968 15.54 13.782 16.038 13.41 16.398Z" fill="#3368C6"/></svg>',
			'arrow-diagonal' => '<svg class="h-full w-full" viewBox="0 0 13 13" fill="none"><path d="M0.741 0.429L0.338 0.845L0.871 1.3C1.74633 2.028 2.743 2.58267 3.861 2.964C4.28567 3.11133 4.654 3.20667 4.966 3.25C5.304 3.302 5.79367 3.33233 6.435 3.341C6.88567 3.341 7.31033 3.33233 7.709 3.315C8.125 3.29767 8.40667 3.27167 8.554 3.237C8.66667 3.211 8.73167 3.21533 8.749 3.25C8.76633 3.28467 8.7165 3.37567 8.5995 3.523C8.4825 3.67033 8.27233 3.90867 7.969 4.238C7.67433 4.54133 7.241 4.98333 6.669 5.564L4.55 7.696L0 12.246L0.364 12.636L0.754 13L5.304 8.45L7.436 6.331C8.01667 5.759 8.45867 5.32567 8.762 5.031C9.09133 4.72767 9.32967 4.5175 9.477 4.4005C9.62433 4.2835 9.71533 4.23367 9.75 4.251C9.78467 4.26833 9.789 4.33333 9.763 4.446C9.72833 4.59333 9.70233 4.875 9.685 5.291C9.66767 5.68967 9.659 6.11433 9.659 6.565C9.66767 7.20633 9.698 7.696 9.75 8.034C9.79333 8.346 9.88867 8.71433 10.036 9.139C10.4173 10.257 10.972 11.2537 11.7 12.129L12.155 12.662L12.571 12.259L13 11.856L12.675 11.505C12.5017 11.3403 12.2243 10.9503 11.843 10.335C11.2883 9.41633 10.9417 8.42833 10.803 7.371C10.6643 6.32233 10.7358 5.2845 11.0175 4.2575C11.2992 3.2305 11.778 2.288 12.454 1.43L12.987 0.754L12.636 0.377L12.272 0.013L11.921 0.286C11.5223 0.589333 11.0933 0.881833 10.634 1.1635C10.1747 1.44517 9.79333 1.64667 9.49 1.768C9.022 1.95 8.42617 2.09083 7.7025 2.1905C6.97883 2.29017 6.383 2.30967 5.915 2.249C5.109 2.15367 4.29217 1.92617 3.4645 1.5665C2.63683 1.20683 1.98033 0.793 1.495 0.325L1.144 0L0.741 0.429Z" fill="white"/></svg>',
			'quote'          => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.6 8.4c-2.4 0-4.32 1.92-4.32 4.32 0 2.28 1.8 4.08 4.08 4.08.24 1.68-1.2 3.24-3.36 3.6v2.4c3.84-.36 6.72-3.12 6.72-6.96V12.6c0-2.4-1.44-4.2-3.12-4.2zm10.8 0c-2.4 0-4.32 1.92-4.32 4.32 0 2.28 1.8 4.08 4.08 4.08.24 1.68-1.2 3.24-3.36 3.6v2.4c3.84-.36 6.72-3.12 6.72-6.96V12.6c0-2.4-1.44-4.2-3.12-4.2z"/></svg>',
			'star'           => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2 2.9 6.26L21.5 9l-5 4.87L17.8 21 12 17.27 6.2 21l1.3-7.13-5-4.87 6.6-.74z"/></svg>',
			'mail'           => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/></svg>',
			'document'       => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6m-6 4h6"/></svg>',
			'phone'          => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>',
			'chevron-down'   => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>',
			'chevron-right'  => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6"/></svg>',
			'search'         => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m21 21-4.3-4.3"/></svg>',
			'sun'            => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4 1.4-1.4"/></svg>',
			'check-circle'   => '<svg class="h-full w-full" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.5 2.3 2.3L15.5 9.5"/></svg>',
		);

		return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
	}
endif;

if ( ! function_exists( 'threeddx_corner_class' ) ) :
	/**
	 * Tailwind classes for the shared "Corner Rounding" component field
	 * (group_component_section_settings, field name `corner_rounding`).
	 *
	 * @param string $value One of: none, all, top, bottom.
	 * @return string Tailwind classes, or an empty string for 'none'/unknown.
	 */
	function threeddx_corner_class( $value ) {
		$classes = array(
			'all'    => 'rounded-[32px] md:rounded-[40px]',
			'top'    => 'rounded-t-[32px] md:rounded-t-[40px]',
			'bottom' => 'rounded-b-[32px] md:rounded-b-[40px]',
		);

		return isset( $classes[ $value ] ) ? $classes[ $value ] : '';
	}
endif;

if ( ! function_exists( 'threeddx_motion' ) ) :
	/**
	 * Attributes that give an element a scroll/page-load reveal, one call per
	 * row of the animation spec ("Fade In + Move Y 24 -> 0, 600ms, delay 120ms").
	 * The element starts hidden/offset and transitions to its natural state
	 * once its enclosing threeddx_motion_section() is triggered (see
	 * src/js/components/motion.js and src/scss/components/_motion.scss).
	 *
	 * Don't use on an element that already has a style="" attribute; pass
	 * 'extra_style' instead so both end up in the one attribute.
	 *
	 * @param array $args {
	 *     @type float  $x         Start offset on X in px (0 -> natural).
	 *     @type float  $y         Start offset on Y in px.
	 *     @type float  $scale     Start scale (1 -> natural).
	 *     @type float  $end_scale End scale, for zoom-only motion such as a hero background.
	 *     @type int    $delay     Delay in ms.
	 *     @type int    $duration  Duration in ms.
	 *     @type bool   $fade      Animate opacity (false for scale-only motion).
	 *     @type bool   $clip      Reveal through a clip mask as well as fading.
	 *     @type bool   $accent    Animate the .text-primary-500 phrases inside the element instead of the element.
	 *     @type bool   $keep      Keep the end state (needed when end_scale != 1).
	 *     @type string $ease      Override the easing curve.
	 *     @type string $extra_style Extra declarations to merge into the style attribute.
	 * }
	 * @return string Escaped attribute string, safe to echo inside a tag.
	 */
	function threeddx_motion( $args = array() ) {
		$a = wp_parse_args(
			$args,
			array(
				'x'         => 0,
				'y'         => 0,
				'scale'     => 1,
				'end_scale' => 1,
				'delay'     => 0,
				'duration'  => 600,
				'fade'      => true,
				'clip'      => false,
				'accent'    => false,
				'keep'      => false,
				'ease'      => '',
				'extra_style' => '',
			)
		);

		// Every variable is set explicitly, even at its default: custom properties
		// inherit, so a nested motion element would otherwise pick up its
		// parent's offset on top of its own.
		$vars = array(
			'--m-x:' . (float) $a['x'] . 'px',
			'--m-y:' . (float) $a['y'] . 'px',
			'--m-s:' . (float) $a['scale'],
			'--m-es:' . (float) $a['end_scale'],
			'--m-delay:' . (int) $a['delay'] . 'ms',
			'--m-dur:' . (int) $a['duration'] . 'ms',
		);

		$vars[] = '--m-ease:' . ( $a['ease'] ? preg_replace( '/[^a-z0-9(),.\- ]/i', '', $a['ease'] ) : 'var(--motion-ease)' );

		if ( $a['extra_style'] ) {
			$vars[] = rtrim( trim( $a['extra_style'] ), ';' );
		}

		if ( $a['accent'] ) {
			$type = 'accent';
		} elseif ( $a['clip'] ) {
			$type = 'clip';
		} else {
			$type = $a['fade'] ? 'fade' : 'no-fade';
		}

		return ' data-motion="' . esc_attr( $type ) . '"'
			. ( $a['keep'] ? ' data-motion-keep' : '' )
			. ' style="' . esc_attr( implode( ';', $vars ) ) . '"';
	}
endif;

if ( ! function_exists( 'threeddx_motion_section' ) ) :
	/**
	 * Marks a section as the trigger for the threeddx_motion() elements inside
	 * it: 'load' plays on page load, a number (0-1) plays once when that
	 * fraction of the section is in view.
	 *
	 * @param float|string $trigger 'load' or a visibility fraction such as 0.15.
	 * @return string Escaped attribute string.
	 */
	function threeddx_motion_section( $trigger = 0.15 ) {
		$value = 'load' === $trigger ? 'load' : (string) (float) $trigger;

		return ' data-motion-section="' . esc_attr( $value ) . '"';
	}
endif;

if ( ! function_exists( 'threeddx_reveal_group' ) ) :
	/**
	 * Attributes that make the direct children of a grid or list reveal one
	 * after another as they scroll into view (see
	 * src/js/components/scroll-reveal.js and src/scss/components/_motion.scss).
	 * Put it on the container, not on the items.
	 *
	 * @param string $type    'card' for a card grid (cascades left to right, then
	 *                        row by row), 'step' for a step list (line by line) or
	 *                        'point' for a bullet list (one by one; inside a card
	 *                        it waits for the card).
	 * @param string $dir     'x' to slide in sideways, for a horizontally
	 *                        scrolling track; anything else rises from below.
	 * @param bool|string $outline Whether the items get the hover outline (see
	 *                        src/scss/components/_card-outline.scss). Cards have
	 *                        it by default -- pass false for items with no visible
	 *                        box of their own. Steps and points don't -- pass true
	 *                        for steps that are drawn as boxed cards. Pass 'face'
	 *                        for tiles whose visible card is one element inside
	 *                        (an image): mark that element with
	 *                        data-outline-face and the whole tile becomes the
	 *                        hover target.
	 * @param int    $stagger Gap in ms between neighbours, when the default for the
	 *                        type is too quick to read as one by one. 0 keeps it.
	 * @return string Escaped attribute string, safe to echo inside a tag.
	 */
	function threeddx_reveal_group( $type = 'card', $dir = '', $outline = null, $stagger = 0 ) {
		$type    = in_array( $type, array( 'step', 'point' ), true ) ? $type : 'card';
		$default = 'card' === $type;

		if ( 'face' === $outline ) {
			$outline_attr = ' data-reveal-outline="face"';
		} else {
			$outline      = null === $outline ? $default : (bool) $outline;
			$outline_attr = $outline === $default ? '' : ' data-reveal-outline="' . ( $outline ? 'on' : 'off' ) . '"';
		}

		return ' data-reveal-group="' . esc_attr( $type ) . '"'
			. ( 'x' === $dir ? ' data-reveal-dir="x"' : '' )
			. $outline_attr
			. ( (int) $stagger > 0 ? ' data-reveal-stagger="' . (int) $stagger . '"' : '' );
	}
endif;

if ( ! function_exists( 'threeddx_card_outline' ) ) :
	/**
	 * Attribute that gives a single card the hover outline (see
	 * src/js/components/card-outline.js), for cards that aren't part of a
	 * threeddx_reveal_group() grid.
	 *
	 * @param string $color Hex colour for the ends of the line, for a card with its
	 *                      own theme. Empty keeps the brand gradient (cyan to blue).
	 * @param string $mid   Hex colour for the middle of the line -- the deeper half
	 *                      of the gradient. Empty derives a darker shade of $color.
	 * @return string Escaped attribute string, safe to echo inside a tag.
	 */
	function threeddx_card_outline( $color = '', $mid = '' ) {
		$color = sanitize_hex_color( $color );
		$mid   = sanitize_hex_color( $mid );

		return ' data-card-outline="' . esc_attr( $color ? $color : '' ) . '"'
			. ( $color && $mid ? ' data-card-outline-mid="' . esc_attr( $mid ) . '"' : '' );
	}
endif;

if ( ! function_exists( 'threeddx_has_motion_hero' ) ) :
	/**
	 * True when the current page opens with the animated solution hero, so the
	 * header can play its entrance together with it.
	 *
	 * @return bool
	 */
	function threeddx_has_motion_hero() {
		static $result = null;

		if ( null !== $result ) {
			return $result;
		}

		$result = false;

		if ( is_singular() ) {
			$layouts = get_post_meta( get_queried_object_id(), 'page_builder', true );

			if ( is_array( $layouts ) && ! empty( $layouts[0] ) && 'workflow_solution-hero' === $layouts[0] ) {
				$result = true;
			}
		}

		return $result;
	}
endif;

if ( ! function_exists( 'threeddx_has_full_bleed_hero' ) ) :
	/**
	 * True when the current page opens with the solution hero or the hero
	 * banner and its "Full-Bleed Backdrop" option is on (e.g. Photogrammetry,
	 * Figma 4215:42219; the All-on-X hub, Figma 6912:14444): the utility bar
	 * then turns into a transparent glass strip over the hero image instead
	 * of a black bar above it.
	 *
	 * @return bool
	 */
	function threeddx_has_full_bleed_hero() {
		static $result = null;

		if ( null === $result ) {
			$result = false;

			if ( is_singular() ) {
				// Posts are drawn by the Article Template page (single.php), so its hero decides.
				$source  = is_singular( 'post' ) && function_exists( 'threeddx_article_template_id' ) && threeddx_article_template_id() ? threeddx_article_template_id() : get_queried_object_id();
				$layouts = get_post_meta( $source, 'page_builder', true );
				$first   = is_array( $layouts ) && ! empty( $layouts[0] ) ? $layouts[0] : '';

				$result = in_array( $first, array( 'workflow_solution-hero', 'workflow_hero-banner' ), true )
					&& (bool) get_post_meta( $source, 'page_builder_0_full_bleed', true );
			}
		}

		return $result;
	}
endif;

if ( ! function_exists( 'threeddx_button' ) ) :
	/**
	 * Renders a button from the shared "Button" component field
	 * (group_component_button, cloned via ACF into module layouts).
	 *
	 * @param array $button Value of a `link`/`style`/`icon` clone field.
	 */
	function threeddx_button( $button ) {
		if ( empty( $button['link']['url'] ) ) {
			return;
		}

		$link   = $button['link'];
		$style  = ! empty( $button['style'] ) ? $button['style'] : 'primary';
		$icon   = ! empty( $button['icon'] ) ? $button['icon'] : 'none';
		$target = threeddx_is_external_url( $link['url'] ) ? '_blank' : ( ! empty( $link['target'] ) ? $link['target'] : '_self' ); // Other sites (e.g. NewConnect) open in a new tab.

		$variants = array(
			'primary'   => 'bg-secondary-500 text-white hover:bg-secondary-600',
			'secondary' => 'bg-primary-500 text-white hover:bg-primary-600',
			'outline'   => 'border border-neutral-900 text-neutral-900 hover:bg-neutral-900 hover:text-white',
			'text'      => 'text-primary-500 hover:text-primary-600',
		);
		$variant_class = isset( $variants[ $style ] ) ? $variants[ $style ] : $variants['primary'];

		$arrows = array(
			'arrow-right' => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>',
			'arrow-left'  => '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>',
		);
		$icon_markup = isset( $arrows[ $icon ] ) ? $arrows[ $icon ] : '';
		?>
		<a
			href="<?php echo esc_url( $link['url'] ); ?>"
			class="inline-flex items-center gap-2.5 rounded-lg px-4 py-3 font-medium transition-colors <?php echo esc_attr( $variant_class ); ?>"
			target="<?php echo esc_attr( $target ); ?>"
			<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
		>
			<?php if ( 'arrow-left' === $icon ) : ?>
				<?php echo $icon_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php echo esc_html( $link['title'] ); ?>
			<?php if ( 'arrow-right' === $icon ) : ?>
				<?php echo $icon_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</a>
		<?php
	}
endif;

if ( ! function_exists( 'threeddx_pill' ) ) :
	/**
	 * Pill link used by the 2026 home page modules (Figma "CTA Container"):
	 * 24px / 16px padding, Inter 500 16px, fully rounded.
	 *
	 * @param array|null $link    ACF link array (url, title, target).
	 * @param string     $variant orange | outline | cyan | blue.
	 * @param string     $class   Extra classes.
	 */
	function threeddx_pill( $link, $variant = 'orange', $class = '' ) {
		if ( empty( $link['url'] ) ) {
			return;
		}
		$target = threeddx_is_external_url( $link['url'] ) ? '_blank' : ( ! empty( $link['target'] ) ? $link['target'] : '_self' ); // Other sites (e.g. NewConnect) open in a new tab.
		printf(
			'<a class="hf-pill hf-pill--%1$s %2$s" href="%3$s" target="%4$s"%5$s>%6$s</a>',
			esc_attr( $variant ),
			esc_attr( $class ),
			esc_url( $link['url'] ),
			esc_attr( $target ),
			'_blank' === $target ? ' rel="noopener noreferrer"' : '',
			esc_html( ! empty( $link['title'] ) ? $link['title'] : __( 'Learn More', 'threeddx' ) )
		);
	}
endif;

if ( ! function_exists( 'threeddx_paragraphs' ) ) :
	/**
	 * Plain-text field to escaped paragraphs: a blank line starts a new
	 * paragraph, a single line break stays a <br>.
	 *
	 * @param string $text  Raw field value.
	 * @param string $class Class for each <p>.
	 * @return string Safe HTML.
	 */
	function threeddx_paragraphs( $text, $class = '' ) {
		$text = trim( str_replace( "\r", '', (string) $text ) );
		if ( '' === $text ) {
			return '';
		}
		$out = '';
		foreach ( preg_split( "/\n\s*\n/", $text ) as $para ) {
			$out .= '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . nl2br( esc_html( trim( $para ) ), false ) . '</p>';
		}
		return $out;
	}
endif;

if ( ! function_exists( 'threeddx_image_alt' ) ) :
	/**
	 * Alt text for an ACF image: the Media Library alt, else the fallback
	 * (usually the card or section title next to the image), else ''.
	 *
	 * Reads the attachment's alt directly when the ACF array has an ID, so a
	 * stale or missing 'alt' key in the array can't hide it.
	 *
	 * @param array|int|null $image    ACF image array or attachment ID.
	 * @param string         $fallback Text to use when the image has no alt (HTML is stripped).
	 * @return string Plain text, not escaped.
	 */
	function threeddx_image_alt( $image, $fallback = '' ) {
		$id  = is_array( $image ) ? (int) ( $image['ID'] ?? $image['id'] ?? 0 ) : (int) $image;
		$alt = $id ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : '';

		if ( '' === trim( $alt ) && is_array( $image ) ) {
			$alt = (string) ( $image['alt'] ?? '' );
		}

		if ( '' === trim( $alt ) ) {
			$alt = (string) $fallback;
		}

		return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( preg_replace( '/<br\s*\/?>/i', ' ', $alt ) ) ) );
	}
endif;

if ( ! function_exists( 'threeddx_video_label' ) ) :
	/**
	 * aria-label attribute for a muted, looping section video, named after
	 * the section it illustrates. Empty when there's no heading to use.
	 *
	 * @param string $heading Section heading or title (may contain HTML).
	 * @return string Safe attribute string with a leading space, or ''.
	 */
	function threeddx_video_label( $heading ) {
		$heading = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( preg_replace( '/<br\s*\/?>/i', ' ', (string) $heading ) ) ) );
		if ( '' === $heading ) {
			return '';
		}
		/* translators: %s: section heading */
		return ' aria-label="' . esc_attr( sprintf( __( 'Video: %s', 'threeddx' ), $heading ) ) . '"';
	}
endif;

if ( ! function_exists( 'threeddx_band' ) ) :
	/**
	 * Batch 3 "band" spacing (Guided Surgery, Figma 8202:35328). The Batch 3
	 * pages are a stack of full-width bands, each with its own top and bottom
	 * padding (96, 56, 48...), instead of the uniform 80px gap between
	 * sections. A layout with the Band Padding fields (threeddx_band_fields())
	 * set becomes a .band: it sits flush against its neighbours and pads
	 * itself, at Figma's values from 1440, capped at 64px on tablets and 48px
	 * on phones (_section-spacing.scss).
	 *
	 * @return array { @type string $class Classes for the <section>. @type string $style Inline custom properties, or ''. }
	 */
	function threeddx_band() {
		$top    = get_sub_field( 'band_top' );
		$bottom = get_sub_field( 'band_bottom' );

		if ( '' === $top || null === $top || false === $top ) {
			return array( 'class' => '', 'style' => '' );
		}

		return array(
			'class' => 'band',
			'style' => '--band-pt:' . max( 0, (int) $top ) . 'px;--band-pb:' . max( 0, (int) $bottom ) . 'px;',
		);
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;

if ( ! function_exists( 'threeddx_article_template_id' ) ) :
	/**
	 * The "Article Template" page whose sections draw every article post
	 * (single.php). Found by its slug, article-template, in any status.
	 *
	 * @return int Page ID, or 0.
	 */
	function threeddx_article_template_id() {
		$page = get_page_by_path( 'article-template', OBJECT, 'page' );
		return $page && 'trash' !== $page->post_status ? (int) $page->ID : 0;
	}
endif;
