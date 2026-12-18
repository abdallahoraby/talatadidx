<?php
/**
 * MagnetiX Redesign: case studies (cards_case-studies).
 *
 * Dark section: heading and description, the highlights as a row of chips,
 * then the case-study cards as documents with a big index number, author
 * and a download link. A soft light follows the pointer over each card.
 *
 * @package threeddx
 */

$badge            = get_sub_field( 'badge' );
$heading          = get_sub_field( 'heading' );
$description      = get_sub_field( 'description' );
$highlights_label = get_sub_field( 'highlights_label' );
$highlights       = get_sub_field( 'highlights' );
$pdf_label        = get_sub_field( 'pdf_label' );
$case_studies     = get_sub_field( 'case_studies' );
?>

<section<?php if ( is_page( 'magnetix-guided-surgery' ) ) : ?> id="case-studies"<?php endif; ?> class="mx-section mx-dark mx-cases">
	<span class="mx-aurora mx-aurora--d" aria-hidden="true"></span>
	<div class="mx-shell">
		<header class="mx-head mx-head--split">
			<div>
				<?php threeddx_mx_eyebrow( $badge, 'dark' ); ?>
				<?php if ( $heading ) : ?>
					<h2 class="mx-h2" data-mx-split><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( $description ) : ?>
				<div class="mx-lead" data-mx-reveal><?php echo wp_kses_post( wpautop( $description ) ); ?></div>
			<?php endif; ?>
		</header>

		<?php if ( ! empty( $highlights ) && is_array( $highlights ) ) : ?>
			<div class="mx-chips" data-mx-reveal>
				<?php if ( $highlights_label ) : ?>
					<span class="mx-chips__label"><?php echo esc_html( $highlights_label ); ?></span>
				<?php endif; ?>
				<?php foreach ( $highlights as $highlight ) : ?>
					<?php if ( ! empty( $highlight['text'] ) ) : ?>
						<span class="mx-chip"><?php echo threeddx_mx_check(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( preg_replace( '/\s+/', ' ', $highlight['text'] ) ); ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $case_studies ) && is_array( $case_studies ) ) : ?>
			<div class="mx-cases__grid">
				<?php foreach ( $case_studies as $i => $case_study ) : ?>
					<article class="mx-case mx-spot" data-mx-spot data-mx-reveal style="--mx-delay:<?php echo (int) $i * 110; ?>ms">
						<div class="mx-case__top">
							<span class="mx-case__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<?php if ( $pdf_label ) : ?>
								<span class="mx-case__tag"><?php echo esc_html( $pdf_label ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $case_study['title'] ) ) : ?>
							<p class="mx-case__kicker"><?php echo esc_html( $case_study['title'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $case_study['description'] ) ) : ?>
							<h3 class="mx-case__title"><?php echo esc_html( trim( $case_study['description'] ) ); ?></h3>
						<?php endif; ?>
						<div class="mx-case__foot">
							<?php if ( ! empty( $case_study['author_name'] ) || ! empty( $case_study['author_title'] ) ) : ?>
								<div class="mx-case__author">
									<?php if ( ! empty( $case_study['author_avatar']['url'] ) ) : ?>
										<span class="mx-case__avatar"><?php threeddx_mx_img( $case_study['author_avatar'], '' ); ?></span>
									<?php endif; ?>
									<span>
										<strong><?php echo esc_html( isset( $case_study['author_name'] ) ? trim( $case_study['author_name'] ) : '' ); ?></strong>
										<?php if ( ! empty( $case_study['author_title'] ) ) : ?>
											<small><?php echo esc_html( $case_study['author_title'] ); ?></small>
										<?php endif; ?>
									</span>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $case_study['button']['url'] ) ) : ?>
								<a
									class="mx-case__dl"
									href="<?php echo esc_url( $case_study['button']['url'] ); ?>"
									target="<?php echo esc_attr( ! empty( $case_study['button']['target'] ) ? $case_study['button']['target'] : '_self' ); ?>"
									aria-label="<?php echo esc_attr( sprintf( '%s: %s', ! empty( $case_study['button']['title'] ) ? $case_study['button']['title'] : __( 'Download', 'threeddx' ), isset( $case_study['title'] ) ? $case_study['title'] : '' ) ); ?>"
								>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0-5-5m5 5 5-5M5 20h14"/></svg>
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
