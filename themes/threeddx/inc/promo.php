<?php
/**
 * Shared pieces of the Promotions modules (template-parts/modules/promo/*,
 * Figma 10422:14972, Batch 5): the section header, tags, buttons, text
 * links, line lists and the offer-filter group every promo band carries.
 *
 * @package threeddx
 */

/**
 * Splits a textarea into its non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function threeddx_promo_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $text ) ) ) );
}

/**
 * Splits "label | value" lines into pairs (a line without "|" gets an empty value).
 *
 * @param string $text Text.
 * @return array[] Pairs of [ label, value ].
 */
function threeddx_promo_pairs( $text ) {
	return array_map(
		function ( $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			return array( $parts[0], $parts[1] ?? '' );
		},
		threeddx_promo_lines( $text )
	);
}

/**
 * Figma's 18px arrow-narrow-right, in the current text colour.
 *
 * @return string
 */
function threeddx_promo_arrow() {
	return '<svg class="h-[18px] w-[18px] flex-none" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

/**
 * A pill button. Styles: "primary" (orange, white text and an arrow),
 * "white" (white, #188DBA text, no arrow), "full" (orange, 52px, full width).
 *
 * @param array  $link  ACF link array.
 * @param string $style Style.
 * @param string $extra Extra classes.
 */
function threeddx_promo_button( $link, $style = 'primary', $extra = '' ) {
	if ( empty( $link['url'] ) ) {
		return;
	}
	$base = 'inline-flex flex-none items-center justify-center gap-2.5 rounded-full text-base font-medium leading-[1.4] tracking-[-0.16px] transition-colors';
	$map  = array(
		'primary' => 'h-[46px] bg-secondary-500 px-5 text-white hover:bg-secondary-600',
		'white'   => 'h-[46px] bg-white px-6 text-[#188DBA] hover:bg-primary-50',
		'full'    => 'h-[52px] w-full bg-secondary-500 px-5 text-white hover:bg-secondary-600',
		// Figma "Button / Link" (2277:30904): 1px cyan outline, 24x12 padding, soft cyan glow.
		'outline' => 'h-[46px] border border-primary-500 px-6 text-primary-500 shadow-[0_8px_32px_rgba(4,135,179,0.2)] hover:bg-primary-50',
		'outline-white' => 'h-[46px] border border-white px-6 text-white shadow-[0_8px_32px_rgba(4,135,179,0.2)] hover:bg-white/10',
	);
	printf(
		'<a href="%1$s" class="%2$s"%3$s>%4$s%5$s</a>',
		esc_url( $link['url'] ),
		esc_attr( trim( $base . ' ' . ( $map[ $style ] ?? $map['primary'] ) . ' ' . $extra ) ),
		! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener noreferrer"' : '',
		esc_html( $link['title'] ),
		'white' === $style ? '' : threeddx_promo_arrow() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * A 16/1.4 medium text link ending in "→" (cyan, or #66D1ED on dark bands).
 *
 * @param array $link ACF link array.
 * @param bool  $dark On a dark band.
 */
function threeddx_promo_link( $link, $dark = false ) {
	if ( empty( $link['url'] ) || empty( $link['title'] ) ) {
		return;
	}
	printf(
		'<a href="%1$s" class="inline-flex text-base font-medium leading-[1.4] tracking-[-0.16px] %2$s hover:underline"%3$s>%4$s →</a>',
		esc_url( $link['url'] ),
		$dark ? 'text-[#66D1ED]' : 'text-primary-500',
		! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener noreferrer"' : '',
		esc_html( $link['title'] )
	);
}

/**
 * An 11px bold caps tag. Tones: "cyan" (cyan at 14%), "orange" (orange at
 * 12%), "white" (white at 20%), "dark" (orange at 20%, white text).
 *
 * @param string $text Text.
 * @param string $tone Tone.
 */
function threeddx_promo_tag( $text, $tone = 'cyan' ) {
	if ( ! $text ) {
		return;
	}
	$map = array(
		'cyan'   => 'bg-[rgba(0,161,213,0.14)] text-primary-500',
		'cyan12' => 'bg-[rgba(0,161,213,0.12)] text-primary-500',
		'orange' => 'bg-[rgba(242,112,28,0.12)] text-[#F2701C]',
		'white'  => 'bg-white/20 text-white',
		'dark'   => 'bg-[rgba(242,112,28,0.2)] text-white',
	);
	printf(
		'<span class="inline-flex self-start whitespace-nowrap rounded-full px-3 py-1.5 text-[11px] font-bold uppercase leading-[1.4] tracking-[0.66px] %1$s">%2$s</span>',
		esc_attr( $map[ $tone ] ?? $map['cyan'] ),
		esc_html( $text )
	);
}

/**
 * The promo section header: a 13/1.4 bold caps eyebrow, 12px over a 48/1.2
 * bold heading, an optional light 16/1.4 line and a text link.
 *
 * @param array $args eyebrow, heading, intro, link, dark (bool), intro_size ('16'|'18').
 */
function threeddx_promo_head( $args ) {
	$a = wp_parse_args( $args, array( 'eyebrow' => '', 'heading' => '', 'intro' => '', 'link' => null, 'dark' => false, 'intro_size' => '16' ) );
	if ( ! $a['eyebrow'] && ! $a['heading'] ) {
		return;
	}
	$dark = $a['dark'];
	?>
	<div class="flex flex-col items-start gap-3"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ( $a['eyebrow'] ) : ?>
			<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] <?php echo $dark ? 'text-[#66D1ED]' : 'text-primary-500'; ?>"><?php echo esc_html( $a['eyebrow'] ); ?></p>
		<?php endif; ?>
		<?php if ( $a['heading'] ) : ?>
			<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] md:text-[40px] xl:text-[48px] <?php echo $dark ? 'text-white' : 'text-primary-950'; ?>"><?php echo esc_html( $a['heading'] ); ?></h2>
		<?php endif; ?>
		<?php if ( $a['intro'] ) : ?>
			<p class="font-light !leading-[1.4] <?php echo '18' === $a['intro_size'] ? 'text-base tracking-[-0.18px] md:text-[18px]' : 'text-base tracking-[-0.16px]'; ?> <?php echo $dark ? 'text-white/85' : 'text-[#525252]'; ?>"><?php echo esc_html( $a['intro'] ); ?></p>
		<?php endif; ?>
		<?php $dark ? threeddx_promo_link( $a['link'], true ) : threeddx_promo_button( $a['link'], 'outline' ); ?>
	</div>
	<?php
}

/**
 * The opening tag of a promo band: band padding, background and the offer
 * groups the filter row shows it for.
 *
 * @param string $bg    Background classes.
 * @param string $extra Extra classes.
 * @param string $style Extra inline style.
 */
function threeddx_promo_section_open( $bg = 'bg-white', $extra = '', $style = '' ) {
	$band   = threeddx_band();
	$groups = array_filter( (array) get_sub_field( 'offer_groups' ) );
	$css    = $band['style'] . $style;
	printf(
		'<section class="%1$s"%2$s%3$s%4$s>',
		esc_attr( trim( $band['class'] . ' ' . $bg . ' font-sans [font-optical-sizing:none] ' . $extra ) ),
		$css ? ' style="' . esc_attr( $css ) . '"' : '',
		$groups ? ' data-offer-groups="' . esc_attr( implode( ' ', $groups ) ) . '"' : '',
		threeddx_motion_section( 0.1 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * ACF fields shared by every promo layout: the offer groups (for the filter
 * row) and the band padding.
 *
 * @param string $prefix Field key prefix.
 * @return array
 */
function threeddx_promo_common_fields( $prefix ) {
	return array_merge(
		array(
			array(
				'key'          => 'field_' . $prefix . '_offer_groups',
				'label'        => 'Offer Filter Groups',
				'name'         => 'offer_groups',
				'type'         => 'checkbox',
				'choices'      => threeddx_promo_groups(),
				'layout'       => 'horizontal',
				'instructions' => 'Which filter pills show this section. None ticked: it always shows.',
			),
		),
		threeddx_band_fields( $prefix )
	);
}

/**
 * The offer groups of the filter row (Figma "Band · Offer filters").
 *
 * @return array slug => label.
 */
function threeddx_promo_groups() {
	return array(
		'new'       => 'New to 3DDX',
		'planning'  => 'Planning',
		'all-on-x'  => 'All-on-X',
		'crowns'    => 'Crowns',
		'equipment' => 'Equipment',
		'existing'  => 'Existing customers',
		'labs'      => 'For labs',
	);
}
