<?php
/**
 * Cards: Legal Body layout (cards_legal-body).
 *
 * The Legal pages' text (Figma section 10350:14441), 96px over and under, in
 * two designs:
 *
 *  - "divided" (License 10350:15008, and Terms / Privacy V2 11148:15457,
 *    11148:15737 of 17 Dec 2026): the text column first, the cyan-tint
 *    "On this page" card 32px to its right, headings numbered;
 *  - "sidebar" (Privacy Policy 10350:14669): a 320px
 *    "On this page" card (1px #E9EAEA, 20px corners, 24px padding; a 20/1.4
 *    medium navy title, then 8px-padded light 16/1.4 #525252 links, the
 *    current one cyan) 64px from the text: sections 40px apart, each a
 *    24/1.2 bold navy heading over light 16/1.4 #525252 paragraphs and
 *    bullet lists (6px cyan dots, 12px in, 8px apart), 16px apart;
 *  - "numbered" (Terms and Conditions 10350:14761): a centred row of pills
 *    (1px #E9EAEA, 18x10 padded, 14/1.4 medium navy, 12px apart) 40px over a
 *    960px column of section cards, 20px apart (cyan at 5%, 1px #E9EAEA,
 *    24px corners, 32px padding): a 48px cyan number circle (16/1.4 bold
 *    white) 24px from the heading and text.
 *
 * Section text: one paragraph per line; lines starting with "- " make a
 * bullet list. Section numbers in the sidebar design are part of the
 * heading ("1. Introduction"); the numbered design counts 01, 02, ...
 *
 * The links glide to their section and the sidebar follows the reading
 * position (src/js/components/article-body.js, [data-article-body]).
 *
 * @package threeddx
 */

$design   = get_sub_field( 'design' ) ?: 'sidebar';
$divided  = 'divided' === $design; // License (10350:15008): a cyan-tint contents card, sections 32px padded between 1px #E9EAEA rules.
$toc      = get_sub_field( 'toc_title' ) ?: __( 'On this page', 'threeddx' );
$sections = array_values( array_filter( (array) get_sub_field( 'sections' ), fn( $s ) => ! empty( $s['heading'] ) ) );
$band     = threeddx_band();
$uid      = wp_unique_id( 'legal-' );

foreach ( $sections as $i => &$s ) {
	// The License layout numbers its headings ("1. Overview"); add the number where the text has none.
	if ( $divided && ! preg_match( '/^\d/', $s['heading'] ) ) {
		$s['heading'] = ( $i + 1 ) . '. ' . $s['heading'];
	}
	$s['id'] = $uid . '-' . sanitize_title( $s['toc_label'] ?: $s['heading'] );
}
unset( $s );

// Keep legal copy as plain text while making URLs and email addresses clickable.
$link_text = function ( $text ) {
	$html = esc_html( $text );
	// WordPress does not automatically link URLs enclosed in square brackets.
	$html = preg_replace_callback(
		'~\[(https?://[^\s\]]+)\]~',
		fn( $match ) => '[<a href="' . esc_url( $match[1] ) . '">' . $match[1] . '</a>]',
		$html
	);
	$html = make_clickable( $html );
	$html = str_replace( '<a ', '<a class="break-words text-primary-700 underline hover:text-primary-950" ', $html );
	return wp_kses( $html, array( 'a' => array( 'href' => true, 'class' => true, 'rel' => true ) ) );
};

// Paragraphs and "- " bullet lists from the section text.
$body = function ( $text ) use ( $link_text ) {
	$blocks = array();
	foreach ( array_filter( array_map( 'rtrim', explode( "\n", (string) $text ) ), 'strlen' ) as $line ) {
		$line = trim( $line );
		if ( 0 === strpos( $line, '- ' ) ) {
			if ( ! $blocks || 'ul' !== $blocks[ count( $blocks ) - 1 ][0] ) {
				$blocks[] = array( 'ul', array() );
			}
			$blocks[ count( $blocks ) - 1 ][1][] = substr( $line, 2 );
		} else {
			$blocks[] = array( 'p', $line );
		}
	}
	foreach ( $blocks as $b ) {
		if ( 'p' === $b[0] ) {
			echo '<p class="text-base font-light leading-[22px] tracking-[-0.16px] text-[#525252]">' . $link_text( $b[1] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by link_text.
			continue;
		}
		echo '<ul class="flex flex-col gap-2">';
		foreach ( $b[1] as $item ) {
			echo '<li class="flex items-start gap-3 text-base font-light leading-[22px] tracking-[-0.16px] text-[#525252]"><span class="mt-2 h-1.5 w-1.5 flex-none rounded-full bg-primary-500" aria-hidden="true"></span><span class="min-w-0 flex-1">' . $link_text( $item ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by link_text.
		}
		echo '</ul>';
	}
};
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.05 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-article-body>
	<?php if ( 'numbered' === $design ) : ?>
		<div class="mx-auto flex max-w-7xl flex-col items-center gap-10 px-4 md:px-10 xl:px-20">
			<nav class="flex flex-wrap justify-center gap-3" aria-label="<?php echo esc_attr( $toc ); ?>">
				<?php foreach ( $sections as $s ) : ?>
					<a href="#<?php echo esc_attr( $s['id'] ); ?>" class="rounded-full border border-[#E9EAEA] px-[17px] py-[9px] text-sm font-medium leading-[1.4] tracking-[-0.14px] text-primary-950 transition-colors hover:border-primary-300 aria-[current=true]:border-primary-500 aria-[current=true]:text-primary-500" data-ab-toc><?php echo esc_html( $s['toc_label'] ?: $s['heading'] ); ?></a>
				<?php endforeach; ?>
			</nav>
			<div class="flex w-full max-w-[960px] flex-col gap-5">
				<?php foreach ( $sections as $i => $s ) : ?>
					<article id="<?php echo esc_attr( $s['id'] ); ?>" class="flex scroll-mt-28 flex-col gap-4 rounded-3xl border border-[#E9EAEA] bg-[rgba(0,161,213,0.05)] p-6 md:flex-row md:gap-6 md:p-8"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<span class="flex h-12 w-12 flex-none items-center justify-center rounded-3xl bg-primary-500 text-base font-bold leading-[1.4] tracking-[-0.16px] text-white" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div class="flex min-w-0 flex-1 flex-col gap-4">
							<h2 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $s['heading'] ); ?></h2>
							<?php $body( $s['text'] ?? '' ); ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	<?php else : ?>
		<div class="mx-auto flex max-w-7xl flex-col gap-10 px-4 md:px-10 min-[1024px]:flex-row min-[1024px]:items-start <?php echo $divided ? 'min-[1024px]:gap-8' : 'min-[1024px]:gap-16'; ?> xl:px-20">
			<nav class="flex flex-col gap-1 rounded-[20px]<?php echo $divided ? ' min-[1024px]:order-2' : ''; ?> <?php echo $divided ? 'bg-[rgba(0,161,213,0.06)]' : 'border border-[#E9EAEA]'; ?> p-6 min-[1024px]:sticky min-[1024px]:top-28 min-[1024px]:w-[300px] min-[1024px]:flex-none xl:w-[320px]" aria-label="<?php echo esc_attr( $toc ); ?>">
				<p class="pb-3 text-xl font-medium leading-[1.4] text-primary-950"><?php echo esc_html( $toc ); ?></p>
				<?php foreach ( $sections as $s ) : ?>
					<a href="#<?php echo esc_attr( $s['id'] ); ?>" class="py-2 text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252] transition-colors hover:text-primary-500 aria-[current=true]:text-primary-500" data-ab-toc><?php echo esc_html( $s['toc_label'] ?: $s['heading'] ); ?></a>
				<?php endforeach; ?>
			</nav>
			<div class="flex min-w-0 flex-1 flex-col <?php echo $divided ? '' : 'gap-10'; ?>">
				<?php foreach ( $sections as $si => $s ) : ?>
					<div id="<?php echo esc_attr( $s['id'] ); ?>" class="flex scroll-mt-28 flex-col gap-4<?php echo $divided ? ' py-8' . ( $si ? ' border-t border-[#E9EAEA]' : '' ) : ''; ?>">
						<h2 class="text-2xl font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( $s['heading'] ); ?></h2>
						<?php $body( $s['text'] ?? '' ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
